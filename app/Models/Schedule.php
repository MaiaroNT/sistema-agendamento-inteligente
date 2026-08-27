<?php

namespace App\Models;

use App\Core\Database;

class Schedule
{
    public static function all(array $filters = []): array
    {
        $sql = "
            SELECT ag.*, m.nome AS medico, e.nome AS especialidade, u.nome AS unidade,
                u.sala, u.endereco, u.bairro, u.cidade, u.telefone AS unidade_telefone,
                p.nome AS paciente, a.id AS agendamento_id, a.status AS agendamento_status
            FROM agendas ag
            INNER JOIN medicos m ON m.id = ag.medico_id
            INNER JOIN especialidades e ON e.id = ag.especialidade_id
            INNER JOIN unidades u ON u.id = ag.unidade_id
            LEFT JOIN agendamentos a ON a.agenda_id = ag.id AND a.status = 'agendado'
            LEFT JOIN pacientes p ON p.id = a.paciente_id
            WHERE 1 = 1
        ";

        $params = [];

        if (!empty($filters['data_inicio'])) {
            $sql .= ' AND ag.data_consulta >= :data_inicio';
            $params['data_inicio'] = $filters['data_inicio'];
        }

        if (!empty($filters['data_fim'])) {
            $sql .= ' AND ag.data_consulta <= :data_fim';
            $params['data_fim'] = $filters['data_fim'];
        }

        if (!empty($filters['medico_id'])) {
            $sql .= ' AND ag.medico_id = :medico_id';
            $params['medico_id'] = (int) $filters['medico_id'];
        }

        if (!empty($filters['especialidade_id'])) {
            $sql .= ' AND ag.especialidade_id = :especialidade_id';
            $params['especialidade_id'] = (int) $filters['especialidade_id'];
        }

        if (!empty($filters['status'])) {
            $sql .= ' AND ag.status = :status';
            $params['status'] = $filters['status'];
        }

        $sql .= ' ORDER BY ag.data_consulta ASC, ag.hora_inicio ASC, m.nome ASC';

        $statement = Database::connection()->prepare($sql);
        $statement->execute($params);

        return $statement->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $statement = Database::connection()->prepare('SELECT * FROM agendas WHERE id = :id LIMIT 1');
        $statement->execute(['id' => $id]);
        $schedule = $statement->fetch();

        return $schedule ?: null;
    }

    public static function findDetailed(int $id): ?array
    {
        $sql = "
            SELECT ag.*, m.nome AS medico, e.nome AS especialidade, u.nome AS unidade,
                u.sala, u.endereco, u.bairro, u.cidade, u.telefone AS unidade_telefone
            FROM agendas ag
            INNER JOIN medicos m ON m.id = ag.medico_id
            INNER JOIN especialidades e ON e.id = ag.especialidade_id
            INNER JOIN unidades u ON u.id = ag.unidade_id
            WHERE ag.id = :id
            LIMIT 1
        ";

        $statement = Database::connection()->prepare($sql);
        $statement->execute(['id' => $id]);
        $schedule = $statement->fetch();

        return $schedule ?: null;
    }

    public static function availableForQueue(): array
    {
        Offer::expirePending();

        $sql = "
            SELECT ag.*, m.nome AS medico, e.nome AS especialidade, u.nome AS unidade,
                u.sala, u.endereco, u.bairro, u.cidade, u.telefone AS unidade_telefone
            FROM agendas ag
            INNER JOIN medicos m ON m.id = ag.medico_id
            INNER JOIN especialidades e ON e.id = ag.especialidade_id
            INNER JOIN unidades u ON u.id = ag.unidade_id
            WHERE ag.status = 'disponivel'
              AND NOT EXISTS (
                    SELECT 1
                    FROM ofertas_vaga o
                    WHERE o.agenda_id = ag.id AND o.status = 'pendente'
              )
            ORDER BY ag.data_consulta ASC, ag.hora_inicio ASC
        ";

        return Database::connection()->query($sql)->fetchAll();
    }

    public static function publicAvailable(array $filters = []): array
    {
        Offer::expirePending();

        $sql = "
            SELECT ag.*, m.nome AS medico, e.nome AS especialidade, u.nome AS unidade,
                u.sala, u.endereco, u.bairro, u.cidade, u.telefone AS unidade_telefone
            FROM agendas ag
            INNER JOIN medicos m ON m.id = ag.medico_id
            INNER JOIN especialidades e ON e.id = ag.especialidade_id
            INNER JOIN unidades u ON u.id = ag.unidade_id
            WHERE ag.status = 'disponivel'
              AND ag.data_consulta >= CURDATE()
              AND NOT EXISTS (
                    SELECT 1
                    FROM ofertas_vaga o
                    WHERE o.agenda_id = ag.id AND o.status = 'pendente'
              )
        ";

        $params = [];

        if (!empty($filters['data_consulta'])) {
            $sql .= ' AND ag.data_consulta = :data_consulta';
            $params['data_consulta'] = $filters['data_consulta'];
        } else {
            if (!empty($filters['data_inicio'])) {
                $sql .= ' AND ag.data_consulta >= :data_inicio';
                $params['data_inicio'] = $filters['data_inicio'];
            }

            if (!empty($filters['data_fim'])) {
                $sql .= ' AND ag.data_consulta <= :data_fim';
                $params['data_fim'] = $filters['data_fim'];
            }
        }

        if (!empty($filters['unidade_id'])) {
            $sql .= ' AND ag.unidade_id = :unidade_id';
            $params['unidade_id'] = (int) $filters['unidade_id'];
        }

        if (!empty($filters['medico_id'])) {
            $sql .= ' AND ag.medico_id = :medico_id';
            $params['medico_id'] = (int) $filters['medico_id'];
        }

        if (!empty($filters['especialidade_id'])) {
            $sql .= ' AND ag.especialidade_id = :especialidade_id';
            $params['especialidade_id'] = (int) $filters['especialidade_id'];
        }

        $sql .= ' ORDER BY ag.data_consulta ASC, ag.hora_inicio ASC, m.nome ASC LIMIT 40';

        $statement = Database::connection()->prepare($sql);
        $statement->execute($params);

        return $statement->fetchAll();
    }

    public static function create(array $data): void
    {
        $sql = 'INSERT INTO agendas (medico_id, especialidade_id, unidade_id, data_consulta, hora_inicio, hora_fim, status)
                VALUES (:medico_id, :especialidade_id, :unidade_id, :data_consulta, :hora_inicio, :hora_fim, :status)';

        Database::connection()->prepare($sql)->execute($data);
    }

    public static function createMany(array $rows): array
    {
        if (!$rows) {
            return ['created' => 0, 'skipped' => 0];
        }

        $pdo = Database::connection();
        $pdo->beginTransaction();

        $created = 0;
        $sql = 'INSERT IGNORE INTO agendas
                (medico_id, especialidade_id, unidade_id, data_consulta, hora_inicio, hora_fim, status)
                VALUES (:medico_id, :especialidade_id, :unidade_id, :data_consulta, :hora_inicio, :hora_fim, :status)';
        $statement = $pdo->prepare($sql);

        try {
            foreach ($rows as $row) {
                $statement->execute($row);
                $created += $statement->rowCount();
            }

            $pdo->commit();
        } catch (\Throwable $exception) {
            $pdo->rollBack();
            throw $exception;
        }

        return [
            'created' => $created,
            'skipped' => count($rows) - $created,
        ];
    }

    public static function update(int $id, array $data): void
    {
        $data['id'] = $id;
        $sql = 'UPDATE agendas
                SET medico_id = :medico_id, especialidade_id = :especialidade_id, unidade_id = :unidade_id,
                    data_consulta = :data_consulta, hora_inicio = :hora_inicio, hora_fim = :hora_fim, status = :status
                WHERE id = :id';

        Database::connection()->prepare($sql)->execute($data);
    }

    public static function delete(int $id): void
    {
        Database::connection()->prepare('DELETE FROM agendas WHERE id = :id')->execute(['id' => $id]);
    }
}
