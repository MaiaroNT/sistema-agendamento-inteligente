<?php

namespace App\Models;

use App\Core\Database;
use RuntimeException;
use Throwable;

class Offer
{
    public static function all(): array
    {
        self::expirePending();

        $sql = "
            SELECT o.*, p.nome AS paciente, p.telefone, e.nome AS especialidade,
                ag.data_consulta, ag.hora_inicio, m.nome AS medico
            FROM ofertas_vaga o
            INNER JOIN fila_espera f ON f.id = o.fila_espera_id
            INNER JOIN pacientes p ON p.id = f.paciente_id
            INNER JOIN especialidades e ON e.id = f.especialidade_id
            INNER JOIN agendas ag ON ag.id = o.agenda_id
            INNER JOIN medicos m ON m.id = ag.medico_id
            ORDER BY o.criado_em DESC
        ";

        return Database::connection()->query($sql)->fetchAll();
    }

    public static function processSchedule(int $scheduleId): array
    {
        self::expirePending();

        $pdo = Database::connection();
        $pdo->beginTransaction();

        try {
            $scheduleStatement = $pdo->prepare('SELECT * FROM agendas WHERE id = :id AND status = :status FOR UPDATE');
            $scheduleStatement->execute([
                'id' => $scheduleId,
                'status' => 'disponivel',
            ]);
            $schedule = $scheduleStatement->fetch();

            if (!$schedule) {
                throw new RuntimeException('Horario indisponivel para oferta.');
            }

            $pendingStatement = $pdo->prepare("
                SELECT COUNT(*)
                FROM ofertas_vaga
                WHERE agenda_id = :agenda_id AND status = 'pendente'
            ");
            $pendingStatement->execute(['agenda_id' => $scheduleId]);

            if ((int) $pendingStatement->fetchColumn() > 0) {
                throw new RuntimeException('Ja existe uma oferta pendente para esta vaga.');
            }

            $candidateStatement = $pdo->prepare("
                SELECT f.id, f.paciente_id
                FROM fila_espera f
                INNER JOIN pacientes p ON p.id = f.paciente_id
                WHERE f.status = 'aguardando'
                  AND f.especialidade_id = :especialidade_id
                  AND f.data_desejada = :data_consulta
                  AND (f.hora_inicio IS NULL OR f.hora_inicio <= :hora_inicio)
                  AND (f.hora_fim IS NULL OR f.hora_fim >= :hora_inicio)
                  AND (
                        f.medico_id = :medico_id
                        OR f.medico_id IS NULL
                        OR f.aceita_outro_medico = 1
                  )
                ORDER BY p.preferencial DESC, f.prioridade_manual DESC, f.criado_em ASC
                LIMIT 1
                FOR UPDATE
            ");
            $candidateStatement->execute([
                'especialidade_id' => $schedule['especialidade_id'],
                'data_consulta' => $schedule['data_consulta'],
                'hora_inicio' => $schedule['hora_inicio'],
                'medico_id' => $schedule['medico_id'],
            ]);
            $candidate = $candidateStatement->fetch();

            if (!$candidate) {
                throw new RuntimeException('Nenhum paciente compativel encontrado na fila.');
            }

            $token = bin2hex(random_bytes(32));

            $pdo->prepare("
                INSERT INTO ofertas_vaga (fila_espera_id, agenda_id, token, status, expira_em)
                VALUES (:fila_espera_id, :agenda_id, :token, 'pendente', DATE_ADD(NOW(), INTERVAL 24 HOUR))
            ")->execute([
                'fila_espera_id' => $candidate['id'],
                'agenda_id' => $scheduleId,
                'token' => $token,
            ]);

            $offerId = (int) $pdo->lastInsertId();
            $pdo->prepare("UPDATE fila_espera SET status = 'ofertado' WHERE id = :id")->execute(['id' => $candidate['id']]);
            $pdo->commit();

            return self::find($offerId);
        } catch (Throwable $exception) {
            $pdo->rollBack();
            throw $exception;
        }
    }

    public static function hasPendingForSchedule(int $scheduleId): bool
    {
        self::expirePending();

        $statement = Database::connection()->prepare("
            SELECT COUNT(*)
            FROM ofertas_vaga
            WHERE agenda_id = :agenda_id AND status = 'pendente'
        ");
        $statement->execute(['agenda_id' => $scheduleId]);

        return (int) $statement->fetchColumn() > 0;
    }

    public static function find(int $id): array
    {
        $statement = Database::connection()->prepare("
            SELECT o.*, p.nome AS paciente, p.cpf, p.telefone, p.email, a.token_cancelamento,
                e.nome AS especialidade, ag.data_consulta, ag.hora_inicio, ag.hora_fim,
                m.nome AS medico, u.nome AS unidade, u.sala, u.endereco, u.bairro, u.cidade,
                u.telefone AS unidade_telefone
            FROM ofertas_vaga o
            INNER JOIN fila_espera f ON f.id = o.fila_espera_id
            INNER JOIN pacientes p ON p.id = f.paciente_id
            INNER JOIN especialidades e ON e.id = f.especialidade_id
            INNER JOIN agendas ag ON ag.id = o.agenda_id
            INNER JOIN medicos m ON m.id = ag.medico_id
            INNER JOIN unidades u ON u.id = ag.unidade_id
            LEFT JOIN agendamentos a ON a.agenda_id = ag.id
                AND a.paciente_id = p.id
                AND a.status = 'agendado'
            WHERE o.id = :id
            LIMIT 1
        ");
        $statement->execute(['id' => $id]);

        return $statement->fetch() ?: [];
    }

    public static function findByToken(string $token): ?array
    {
        self::expirePending();

        $statement = Database::connection()->prepare("
            SELECT o.*, p.nome AS paciente, p.cpf, p.telefone, p.email, a.token_cancelamento,
                e.nome AS especialidade, ag.data_consulta, ag.hora_inicio, ag.hora_fim,
                m.nome AS medico, u.nome AS unidade, u.sala, u.endereco, u.bairro, u.cidade,
                u.telefone AS unidade_telefone
            FROM ofertas_vaga o
            INNER JOIN fila_espera f ON f.id = o.fila_espera_id
            INNER JOIN pacientes p ON p.id = f.paciente_id
            INNER JOIN especialidades e ON e.id = f.especialidade_id
            INNER JOIN agendas ag ON ag.id = o.agenda_id
            INNER JOIN medicos m ON m.id = ag.medico_id
            INNER JOIN unidades u ON u.id = ag.unidade_id
            LEFT JOIN agendamentos a ON a.agenda_id = ag.id
                AND a.paciente_id = p.id
                AND a.status = 'agendado'
            WHERE o.token = :token
            LIMIT 1
        ");
        $statement->execute(['token' => $token]);
        $offer = $statement->fetch();

        return $offer ?: null;
    }

    public static function accept(string $token): void
    {
        self::expirePending();

        $pdo = Database::connection();
        $pdo->beginTransaction();

        try {
            $statement = $pdo->prepare("
                SELECT o.*, f.paciente_id
                FROM ofertas_vaga o
                INNER JOIN fila_espera f ON f.id = o.fila_espera_id
                WHERE o.token = :token
                LIMIT 1
                FOR UPDATE
            ");
            $statement->execute(['token' => $token]);
            $offer = $statement->fetch();

            if (!$offer || $offer['status'] !== 'pendente' || strtotime($offer['expira_em']) < time()) {
                throw new RuntimeException('Oferta indisponivel.');
            }

            $scheduleStatement = $pdo->prepare("SELECT status FROM agendas WHERE id = :id FOR UPDATE");
            $scheduleStatement->execute(['id' => $offer['agenda_id']]);
            $schedule = $scheduleStatement->fetch();

            if (!$schedule || $schedule['status'] !== 'disponivel') {
                throw new RuntimeException('A vaga ja nao esta disponivel.');
            }

            $cancellationToken = bin2hex(random_bytes(32));

            $pdo->prepare("
                INSERT INTO agendamentos (agenda_id, paciente_id, usuario_id, origem, status, observacoes, token_cancelamento)
                VALUES (:agenda_id, :paciente_id, NULL, 'fila', 'agendado', :observacoes, :token_cancelamento)
            ")->execute([
                'agenda_id' => $offer['agenda_id'],
                'paciente_id' => $offer['paciente_id'],
                'observacoes' => 'Agendamento confirmado por oferta da fila de espera.',
                'token_cancelamento' => $cancellationToken,
            ]);

            $pdo->prepare("UPDATE agendas SET status = 'agendado' WHERE id = :id")->execute(['id' => $offer['agenda_id']]);

            $pdo->prepare("UPDATE ofertas_vaga SET status = 'aceita', respondida_em = NOW() WHERE id = :id")->execute(['id' => $offer['id']]);
            $pdo->prepare("UPDATE fila_espera SET status = 'agendado' WHERE id = :id")->execute(['id' => $offer['fila_espera_id']]);

            $pdo->commit();
        } catch (Throwable $exception) {
            $pdo->rollBack();
            throw $exception;
        }
    }

    public static function refuse(string $token): void
    {
        self::expirePending();

        $pdo = Database::connection();
        $pdo->beginTransaction();

        try {
            $statement = $pdo->prepare("SELECT * FROM ofertas_vaga WHERE token = :token LIMIT 1 FOR UPDATE");
            $statement->execute(['token' => $token]);
            $offer = $statement->fetch();

            if (!$offer || $offer['status'] !== 'pendente') {
                throw new RuntimeException('Oferta indisponivel.');
            }

            $pdo->prepare("UPDATE ofertas_vaga SET status = 'recusada', respondida_em = NOW() WHERE id = :id")->execute(['id' => $offer['id']]);
            $pdo->prepare("UPDATE fila_espera SET status = 'cancelado' WHERE id = :id")->execute(['id' => $offer['fila_espera_id']]);

            $pdo->commit();
        } catch (Throwable $exception) {
            $pdo->rollBack();
            throw $exception;
        }
    }

    public static function expirePending(): void
    {
        $pdo = Database::connection();

        $offers = $pdo->query("
            SELECT id, fila_espera_id
            FROM ofertas_vaga
            WHERE status = 'pendente' AND expira_em < NOW()
        ")->fetchAll();

        foreach ($offers as $offer) {
            $pdo->prepare("UPDATE ofertas_vaga SET status = 'expirada' WHERE id = :id")->execute(['id' => $offer['id']]);
            $pdo->prepare("UPDATE fila_espera SET status = 'cancelado' WHERE id = :id AND status = 'ofertado'")->execute(['id' => $offer['fila_espera_id']]);
        }
    }
}
