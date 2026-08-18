<?php

namespace App\Models;

use App\Core\Database;

class Patient
{
    public static function all(): array
    {
        return Database::connection()
            ->query('SELECT * FROM pacientes ORDER BY nome')
            ->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $statement = Database::connection()->prepare('SELECT * FROM pacientes WHERE id = :id LIMIT 1');
        $statement->execute(['id' => $id]);
        $patient = $statement->fetch();

        return $patient ?: null;
    }

    public static function findReusableId(array $data): ?int
    {
        if (!empty($data['cpf'])) {
            $statement = Database::connection()->prepare('SELECT id FROM pacientes WHERE cpf = :cpf LIMIT 1');
            $statement->execute(['cpf' => $data['cpf']]);
            $id = $statement->fetchColumn();

            if ($id) {
                return (int) $id;
            }
        }

        if (!empty($data['email'])) {
            $statement = Database::connection()->prepare('SELECT id FROM pacientes WHERE email = :email LIMIT 1');
            $statement->execute(['email' => $data['email']]);
            $id = $statement->fetchColumn();

            if ($id) {
                return (int) $id;
            }
        }

        if (!empty($data['telefone'])) {
            $statement = Database::connection()->prepare('SELECT id FROM pacientes WHERE telefone = :telefone LIMIT 1');
            $statement->execute(['telefone' => $data['telefone']]);
            $id = $statement->fetchColumn();

            if ($id) {
                return (int) $id;
            }
        }

        return null;
    }

    public static function create(array $data): void
    {
        $sql = 'INSERT INTO pacientes (nome, cpf, email, telefone, data_nascimento, preferencial, observacoes)
                VALUES (:nome, :cpf, :email, :telefone, :data_nascimento, :preferencial, :observacoes)';

        Database::connection()->prepare($sql)->execute($data);
    }

    public static function createAndReturnId(array $data): int
    {
        $existingId = self::findReusableId($data);

        if ($existingId !== null) {
            return $existingId;
        }

        self::create($data);

        return (int) Database::connection()->lastInsertId();
    }

    public static function update(int $id, array $data): void
    {
        $data['id'] = $id;
        $sql = 'UPDATE pacientes
                SET nome = :nome, cpf = :cpf, email = :email, telefone = :telefone,
                    data_nascimento = :data_nascimento, preferencial = :preferencial, observacoes = :observacoes
                WHERE id = :id';

        Database::connection()->prepare($sql)->execute($data);
    }

    public static function delete(int $id): void
    {
        Database::connection()->prepare('DELETE FROM pacientes WHERE id = :id')->execute(['id' => $id]);
    }
}
