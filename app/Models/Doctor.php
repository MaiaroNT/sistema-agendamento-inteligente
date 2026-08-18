<?php

namespace App\Models;

use App\Core\Database;

class Doctor
{
    public static function all(): array
    {
        $sql = "
            SELECT m.*,
                (
                    SELECT GROUP_CONCAT(e.nome ORDER BY e.nome SEPARATOR ', ')
                    FROM medico_especialidade me
                    INNER JOIN especialidades e ON e.id = me.especialidade_id
                    WHERE me.medico_id = m.id
                ) AS especialidades
            FROM medicos m
            ORDER BY m.nome
        ";

        return Database::connection()->query($sql)->fetchAll();
    }

    public static function active(): array
    {
        $sql = "
            SELECT m.id, m.nome, m.crm,
                (
                    SELECT GROUP_CONCAT(me.especialidade_id ORDER BY me.especialidade_id)
                    FROM medico_especialidade me
                    WHERE me.medico_id = m.id
                ) AS especialidade_ids
            FROM medicos m
            WHERE m.status = 'ativo'
            ORDER BY m.nome
        ";

        return Database::connection()->query($sql)->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $statement = Database::connection()->prepare('SELECT * FROM medicos WHERE id = :id LIMIT 1');
        $statement->execute(['id' => $id]);
        $doctor = $statement->fetch();

        return $doctor ?: null;
    }

    public static function specialtyIds(int $id): array
    {
        $statement = Database::connection()->prepare('SELECT especialidade_id FROM medico_especialidade WHERE medico_id = :id');
        $statement->execute(['id' => $id]);

        return array_map('intval', array_column($statement->fetchAll(), 'especialidade_id'));
    }

    public static function hasSpecialty(int $doctorId, int $specialtyId): bool
    {
        $statement = Database::connection()->prepare('
            SELECT COUNT(*)
            FROM medico_especialidade
            WHERE medico_id = :medico_id AND especialidade_id = :especialidade_id
        ');
        $statement->execute([
            'medico_id' => $doctorId,
            'especialidade_id' => $specialtyId,
        ]);

        return (int) $statement->fetchColumn() > 0;
    }

    public static function create(array $data, array $specialtyIds): void
    {
        $pdo = Database::connection();
        $pdo->beginTransaction();

        try {
            $sql = 'INSERT INTO medicos (nome, crm, email, telefone, status)
                    VALUES (:nome, :crm, :email, :telefone, :status)';
            $pdo->prepare($sql)->execute($data);
            self::syncSpecialties((int) $pdo->lastInsertId(), $specialtyIds);
            $pdo->commit();
        } catch (\Throwable $exception) {
            $pdo->rollBack();
            throw $exception;
        }
    }

    public static function update(int $id, array $data, array $specialtyIds): void
    {
        $pdo = Database::connection();
        $pdo->beginTransaction();

        try {
            $data['id'] = $id;
            $sql = 'UPDATE medicos SET nome = :nome, crm = :crm, email = :email, telefone = :telefone, status = :status WHERE id = :id';
            $pdo->prepare($sql)->execute($data);
            self::syncSpecialties($id, $specialtyIds);
            $pdo->commit();
        } catch (\Throwable $exception) {
            $pdo->rollBack();
            throw $exception;
        }
    }

    public static function delete(int $id): void
    {
        Database::connection()->prepare('DELETE FROM medicos WHERE id = :id')->execute(['id' => $id]);
    }

    private static function syncSpecialties(int $doctorId, array $specialtyIds): void
    {
        $pdo = Database::connection();
        $pdo->prepare('DELETE FROM medico_especialidade WHERE medico_id = :id')->execute(['id' => $doctorId]);

        $statement = $pdo->prepare('INSERT INTO medico_especialidade (medico_id, especialidade_id) VALUES (:medico_id, :especialidade_id)');

        foreach (array_unique(array_map('intval', $specialtyIds)) as $specialtyId) {
            if ($specialtyId > 0) {
                $statement->execute([
                    'medico_id' => $doctorId,
                    'especialidade_id' => $specialtyId,
                ]);
            }
        }
    }
}
