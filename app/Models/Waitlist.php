<?php

namespace App\Models;

use App\Core\Database;

class Waitlist
{
    public static function all(array $filters = []): array
    {
        self::expireDeadlines();

        $sql = "
            SELECT f.*, p.nome AS paciente, p.cpf, p.telefone, p.email, p.preferencial,
                e.nome AS especialidade, m.nome AS medico
            FROM fila_espera f
            INNER JOIN pacientes p ON p.id = f.paciente_id
            INNER JOIN especialidades e ON e.id = f.especialidade_id
            LEFT JOIN medicos m ON m.id = f.medico_id
            WHERE 1 = 1
        ";

        $params = [];

        if (!empty($filters['q'])) {
            $sql .= "
                AND (
                    p.nome LIKE :q_nome
                    OR p.cpf LIKE :q_cpf
                    OR REPLACE(REPLACE(p.cpf, '.', ''), '-', '') LIKE :q_digits
                    OR p.email LIKE :q_email
                    OR p.telefone LIKE :q_telefone
                    OR REPLACE(REPLACE(REPLACE(REPLACE(p.telefone, '(', ''), ')', ''), '-', ''), ' ', '') LIKE :q_digits_phone
                )
            ";
            $search = '%' . $filters['q'] . '%';
            $digits = '%' . only_digits($filters['q']) . '%';
            $params['q_nome'] = $search;
            $params['q_cpf'] = $search;
            $params['q_digits'] = $digits;
            $params['q_email'] = $search;
            $params['q_telefone'] = $search;
            $params['q_digits_phone'] = $digits;
        }

        if (!empty($filters['status'])) {
            $sql .= ' AND f.status = :status';
            $params['status'] = $filters['status'];
        }

        if (!empty($filters['especialidade_id'])) {
            $sql .= ' AND f.especialidade_id = :especialidade_id';
            $params['especialidade_id'] = (int) $filters['especialidade_id'];
        }

        if (!empty($filters['medico_id'])) {
            $sql .= ' AND f.medico_id = :medico_id';
            $params['medico_id'] = (int) $filters['medico_id'];
        }

        if (($filters['preferencial'] ?? null) !== null && $filters['preferencial'] !== '') {
            $sql .= ' AND p.preferencial = :preferencial';
            $params['preferencial'] = (int) $filters['preferencial'];
        }

        if (!empty($filters['data_inicio'])) {
            $sql .= ' AND f.data_desejada >= :data_inicio';
            $params['data_inicio'] = $filters['data_inicio'];
        }

        if (!empty($filters['data_fim'])) {
            $sql .= ' AND f.data_desejada <= :data_fim';
            $params['data_fim'] = $filters['data_fim'];
        }

        $sql .= "
            ORDER BY
                FIELD(f.status, 'aguardando', 'ofertado', 'agendado', 'recusado', 'expirado', 'vencido', 'cancelado'),
                p.preferencial DESC,
                f.prioridade_manual DESC,
                f.criado_em ASC
        ";

        $statement = Database::connection()->prepare($sql);
        $statement->execute($params);

        return $statement->fetchAll();
    }

    public static function create(array $data): void
    {
        $sql = 'INSERT INTO fila_espera
                (paciente_id, especialidade_id, medico_id, data_desejada, data_limite, hora_inicio, hora_fim, aceita_outro_medico, status, prioridade_manual)
                VALUES
                (:paciente_id, :especialidade_id, :medico_id, :data_desejada, :data_limite, :hora_inicio, :hora_fim, :aceita_outro_medico, :status, :prioridade_manual)';

        Database::connection()->prepare($sql)->execute($data);
    }

    public static function expireDeadlines(): void
    {
        Database::connection()
            ->prepare("
                UPDATE fila_espera
                SET status = 'vencido'
                WHERE status = 'aguardando'
                  AND data_limite IS NOT NULL
                  AND data_limite < CURDATE()
            ")
            ->execute();
    }

    public static function cancel(int $id): void
    {
        Database::connection()
            ->prepare("UPDATE fila_espera SET status = 'cancelado' WHERE id = :id")
            ->execute(['id' => $id]);
    }

    public static function findByPatientCpf(string $cpf): array
    {
        self::expireDeadlines();
        $cpf = only_digits($cpf);

        if ($cpf === '') {
            return [];
        }

        $statement = Database::connection()->prepare("
            SELECT f.*, p.nome AS paciente, p.cpf, p.telefone, p.email, p.preferencial,
                e.nome AS especialidade, m.nome AS medico
            FROM fila_espera f
            INNER JOIN pacientes p ON p.id = f.paciente_id
            INNER JOIN especialidades e ON e.id = f.especialidade_id
            LEFT JOIN medicos m ON m.id = f.medico_id
            WHERE REPLACE(REPLACE(REPLACE(p.cpf, '.', ''), '-', ''), ' ', '') = :cpf
            ORDER BY
                FIELD(f.status, 'aguardando', 'ofertado', 'agendado', 'vencido', 'cancelado'),
                f.data_desejada ASC,
                f.criado_em DESC
        ");
        $statement->execute(['cpf' => $cpf]);

        return $statement->fetchAll();
    }

    public static function cancelByCpf(int $waitlistId, string $cpf): array
    {
        $cpf = only_digits($cpf);
        $pdo = Database::connection();
        $pdo->beginTransaction();

        try {
            $statement = $pdo->prepare("
                SELECT f.id, f.status
                FROM fila_espera f
                INNER JOIN pacientes p ON p.id = f.paciente_id
                WHERE f.id = :id
                  AND REPLACE(REPLACE(REPLACE(p.cpf, '.', ''), '-', ''), ' ', '') = :cpf
                LIMIT 1
                FOR UPDATE
            ");
            $statement->execute([
                'id' => $waitlistId,
                'cpf' => $cpf,
            ]);
            $item = $statement->fetch();

            if (!$item || !in_array($item['status'], ['aguardando', 'ofertado'], true)) {
                throw new \RuntimeException('Solicitação indisponível para cancelamento.');
            }

            $offerStatement = $pdo->prepare("
                SELECT agenda_id
                FROM ofertas_vaga
                WHERE fila_espera_id = :id
                  AND status = 'pendente'
            ");
            $offerStatement->execute(['id' => $waitlistId]);
            $scheduleIds = array_map('intval', array_column($offerStatement->fetchAll(), 'agenda_id'));

            $pdo->prepare("
                UPDATE ofertas_vaga
                SET status = 'recusada', respondida_em = NOW()
                WHERE fila_espera_id = :id
                  AND status = 'pendente'
            ")->execute(['id' => $waitlistId]);

            $pdo->prepare("UPDATE fila_espera SET status = 'cancelado' WHERE id = :id")->execute(['id' => $waitlistId]);
            $pdo->commit();

            return array_values(array_unique($scheduleIds));
        } catch (\Throwable $exception) {
            $pdo->rollBack();
            throw $exception;
        }
    }
}
