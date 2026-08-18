<?php

namespace App\Models;

use App\Core\Database;
use Throwable;

class Appointment
{
    public static function create(int $scheduleId, int $patientId, ?int $userId, ?string $notes = null, string $origin = 'painel'): string
    {
        $pdo = Database::connection();
        $pdo->beginTransaction();

        try {
            $statement = $pdo->prepare('SELECT status FROM agendas WHERE id = :id FOR UPDATE');
            $statement->execute(['id' => $scheduleId]);
            $schedule = $statement->fetch();

            if (!$schedule || $schedule['status'] !== 'disponivel') {
                throw new \RuntimeException('Horário indisponível.');
            }

            if (Offer::hasPendingForSchedule($scheduleId)) {
                throw new \RuntimeException('Existe uma oferta pendente para esta vaga.');
            }

            $token = self::generateCancellationToken();

            $sql = 'INSERT INTO agendamentos (agenda_id, paciente_id, usuario_id, origem, status, observacoes, token_cancelamento)
                    VALUES (:agenda_id, :paciente_id, :usuario_id, :origem, :status, :observacoes, :token_cancelamento)';
            $pdo->prepare($sql)->execute([
                'agenda_id' => $scheduleId,
                'paciente_id' => $patientId,
                'usuario_id' => $userId,
                'origem' => $origin,
                'status' => 'agendado',
                'observacoes' => $notes,
                'token_cancelamento' => $token,
            ]);

            $pdo->prepare("UPDATE agendas SET status = 'agendado' WHERE id = :id")->execute(['id' => $scheduleId]);
            $pdo->commit();

            return $token;
        } catch (Throwable $exception) {
            $pdo->rollBack();
            throw $exception;
        }
    }

    public static function createWithPatientData(int $scheduleId, array $patientData, ?string $notes = null, string $origin = 'site'): string
    {
        $pdo = Database::connection();
        $pdo->beginTransaction();

        try {
            $statement = $pdo->prepare('SELECT status FROM agendas WHERE id = :id FOR UPDATE');
            $statement->execute(['id' => $scheduleId]);
            $schedule = $statement->fetch();

            if (!$schedule || $schedule['status'] !== 'disponivel') {
                throw new \RuntimeException('Horário indisponível.');
            }

            if (Offer::hasPendingForSchedule($scheduleId)) {
                throw new \RuntimeException('Existe uma oferta pendente para esta vaga.');
            }

            $patientId = Patient::createAndReturnId($patientData);
            $token = self::generateCancellationToken();

            $sql = 'INSERT INTO agendamentos (agenda_id, paciente_id, usuario_id, origem, status, observacoes, token_cancelamento)
                    VALUES (:agenda_id, :paciente_id, NULL, :origem, :status, :observacoes, :token_cancelamento)';
            $pdo->prepare($sql)->execute([
                'agenda_id' => $scheduleId,
                'paciente_id' => $patientId,
                'origem' => $origin,
                'status' => 'agendado',
                'observacoes' => $notes,
                'token_cancelamento' => $token,
            ]);

            $pdo->prepare("UPDATE agendas SET status = 'agendado' WHERE id = :id")->execute(['id' => $scheduleId]);
            $pdo->commit();

            return $token;
        } catch (Throwable $exception) {
            $pdo->rollBack();
            throw $exception;
        }
    }

    public static function cancelBySchedule(int $scheduleId): int
    {
        $pdo = Database::connection();
        $pdo->beginTransaction();

        try {
            $statement = $pdo->prepare("
                UPDATE agendamentos
                SET status = 'cancelado', cancelado_em = NOW()
                WHERE agenda_id = :agenda_id AND status = 'agendado'
            ");
            $statement->execute(['agenda_id' => $scheduleId]);

            if ($statement->rowCount() === 0) {
                throw new \RuntimeException('Consulta ativa não encontrada.');
            }

            $pdo->prepare("UPDATE agendas SET status = 'disponivel' WHERE id = :id")->execute(['id' => $scheduleId]);
            $pdo->commit();

            return $scheduleId;
        } catch (Throwable $exception) {
            $pdo->rollBack();
            throw $exception;
        }
    }

    public static function cancelByScheduleAndCloseSlot(int $scheduleId): void
    {
        $pdo = Database::connection();
        $pdo->beginTransaction();

        try {
            $statement = $pdo->prepare("
                UPDATE agendamentos
                SET status = 'cancelado', cancelado_em = NOW()
                WHERE agenda_id = :agenda_id AND status = 'agendado'
            ");
            $statement->execute(['agenda_id' => $scheduleId]);

            if ($statement->rowCount() === 0) {
                throw new \RuntimeException('Consulta ativa não encontrada.');
            }

            $pdo->prepare("UPDATE agendas SET status = 'cancelado' WHERE id = :id")->execute(['id' => $scheduleId]);
            $pdo->commit();
        } catch (Throwable $exception) {
            $pdo->rollBack();
            throw $exception;
        }
    }

    public static function finishBySchedule(int $scheduleId, string $status): void
    {
        if (!in_array($status, ['concluido', 'faltou'], true)) {
            throw new \RuntimeException('Status de finalização inválido.');
        }

        $pdo = Database::connection();
        $pdo->beginTransaction();

        try {
            $statement = $pdo->prepare("
                UPDATE agendamentos
                SET status = :status
                WHERE agenda_id = :agenda_id AND status = 'agendado'
            ");
            $statement->execute([
                'status' => $status,
                'agenda_id' => $scheduleId,
            ]);

            if ($statement->rowCount() === 0) {
                throw new \RuntimeException('Consulta ativa não encontrada.');
            }

            $pdo->prepare("UPDATE agendas SET status = 'concluido' WHERE id = :id")->execute(['id' => $scheduleId]);
            $pdo->commit();
        } catch (Throwable $exception) {
            $pdo->rollBack();
            throw $exception;
        }
    }

    public static function findByCancellationToken(string $token): ?array
    {
        if ($token === '') {
            return null;
        }

        $statement = Database::connection()->prepare("
            SELECT a.*, a.status AS agendamento_status, p.nome AS paciente, p.cpf, p.telefone, p.email,
                e.nome AS especialidade, ag.data_consulta, ag.hora_inicio, ag.hora_fim,
                m.nome AS medico, u.nome AS unidade, u.sala, u.endereco, u.bairro, u.cidade,
                u.telefone AS unidade_telefone
            FROM agendamentos a
            INNER JOIN pacientes p ON p.id = a.paciente_id
            INNER JOIN agendas ag ON ag.id = a.agenda_id
            INNER JOIN especialidades e ON e.id = ag.especialidade_id
            INNER JOIN medicos m ON m.id = ag.medico_id
            INNER JOIN unidades u ON u.id = ag.unidade_id
            WHERE a.token_cancelamento = :token
            LIMIT 1
        ");
        $statement->execute(['token' => $token]);
        $appointment = $statement->fetch();

        return $appointment ?: null;
    }

    public static function cancelByToken(string $token): int
    {
        $pdo = Database::connection();
        $pdo->beginTransaction();

        try {
            $statement = $pdo->prepare("
                SELECT id, agenda_id, status
                FROM agendamentos
                WHERE token_cancelamento = :token
                LIMIT 1
                FOR UPDATE
            ");
            $statement->execute(['token' => $token]);
            $appointment = $statement->fetch();

            if (!$appointment || $appointment['status'] !== 'agendado') {
                throw new \RuntimeException('Consulta indisponível para cancelamento.');
            }

            $pdo->prepare("
                UPDATE agendamentos
                SET status = 'cancelado', cancelado_em = NOW()
                WHERE id = :id
            ")->execute(['id' => $appointment['id']]);

            $pdo->prepare("UPDATE agendas SET status = 'disponivel' WHERE id = :id")->execute(['id' => $appointment['agenda_id']]);
            $pdo->commit();

            return (int) $appointment['agenda_id'];
        } catch (Throwable $exception) {
            $pdo->rollBack();
            throw $exception;
        }
    }

    public static function findByPatientCpf(string $cpf): array
    {
        $cpf = self::onlyDigits($cpf);

        if ($cpf === '') {
            return [];
        }

        $statement = Database::connection()->prepare("
            SELECT a.*, a.status AS agendamento_status, p.nome AS paciente, p.cpf, p.telefone, p.email,
                e.nome AS especialidade, ag.data_consulta, ag.hora_inicio, ag.hora_fim,
                m.nome AS medico, u.nome AS unidade, u.sala, u.endereco, u.bairro, u.cidade,
                u.telefone AS unidade_telefone
            FROM agendamentos a
            INNER JOIN pacientes p ON p.id = a.paciente_id
            INNER JOIN agendas ag ON ag.id = a.agenda_id
            INNER JOIN especialidades e ON e.id = ag.especialidade_id
            INNER JOIN medicos m ON m.id = ag.medico_id
            INNER JOIN unidades u ON u.id = ag.unidade_id
            WHERE REPLACE(REPLACE(REPLACE(p.cpf, '.', ''), '-', ''), ' ', '') = :cpf
            ORDER BY
                FIELD(a.status, 'agendado', 'cancelado', 'concluido', 'faltou'),
                ag.data_consulta ASC,
                ag.hora_inicio ASC
        ");
        $statement->execute(['cpf' => $cpf]);

        return $statement->fetchAll();
    }

    public static function cancelByCpf(int $appointmentId, string $cpf): int
    {
        $cpf = self::onlyDigits($cpf);
        $pdo = Database::connection();
        $pdo->beginTransaction();

        try {
            $statement = $pdo->prepare("
                SELECT a.id, a.agenda_id, a.status
                FROM agendamentos a
                INNER JOIN pacientes p ON p.id = a.paciente_id
                WHERE a.id = :id
                  AND REPLACE(REPLACE(REPLACE(p.cpf, '.', ''), '-', ''), ' ', '') = :cpf
                LIMIT 1
                FOR UPDATE
            ");
            $statement->execute([
                'id' => $appointmentId,
                'cpf' => $cpf,
            ]);
            $appointment = $statement->fetch();

            if (!$appointment || $appointment['status'] !== 'agendado') {
                throw new \RuntimeException('Consulta indisponível para cancelamento.');
            }

            $pdo->prepare("
                UPDATE agendamentos
                SET status = 'cancelado', cancelado_em = NOW()
                WHERE id = :id
            ")->execute(['id' => $appointment['id']]);

            $pdo->prepare("UPDATE agendas SET status = 'disponivel' WHERE id = :id")->execute(['id' => $appointment['agenda_id']]);
            $pdo->commit();

            return (int) $appointment['agenda_id'];
        } catch (Throwable $exception) {
            $pdo->rollBack();
            throw $exception;
        }
    }

    public static function hasActiveForSchedule(int $scheduleId): bool
    {
        $statement = Database::connection()->prepare("
            SELECT COUNT(*)
            FROM agendamentos
            WHERE agenda_id = :agenda_id AND status = 'agendado'
        ");
        $statement->execute(['agenda_id' => $scheduleId]);

        return (int) $statement->fetchColumn() > 0;
    }

    private static function generateCancellationToken(): string
    {
        return bin2hex(random_bytes(32));
    }

    private static function onlyDigits(string $value): string
    {
        return preg_replace('/\D+/', '', $value) ?? '';
    }
}
