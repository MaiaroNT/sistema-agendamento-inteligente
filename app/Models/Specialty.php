<?php

namespace App\Models;

use App\Core\Database;

class Specialty
{
    public static function all(array $filters = []): array
    {
        $sql = 'SELECT * FROM especialidades WHERE 1 = 1';
        $params = [];

        if (!empty($filters['q'])) {
            $sql .= ' AND (nome LIKE :q_nome OR descricao LIKE :q_descricao)';
            $search = '%' . $filters['q'] . '%';
            $params['q_nome'] = $search;
            $params['q_descricao'] = $search;
        }

        if (!empty($filters['status'])) {
            $sql .= ' AND status = :status';
            $params['status'] = $filters['status'];
        }

        $sql .= ' ORDER BY nome';

        $statement = Database::connection()->prepare($sql);
        $statement->execute($params);

        return $statement->fetchAll();
    }

    public static function active(): array
    {
        return Database::connection()
            ->query("SELECT * FROM especialidades WHERE status = 'ativo' ORDER BY nome")
            ->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $statement = Database::connection()->prepare('SELECT * FROM especialidades WHERE id = :id LIMIT 1');
        $statement->execute(['id' => $id]);
        $specialty = $statement->fetch();

        return $specialty ?: null;
    }

    public static function create(array $data): void
    {
        $sql = 'INSERT INTO especialidades (nome, descricao, status) VALUES (:nome, :descricao, :status)';
        Database::connection()->prepare($sql)->execute($data);
    }

    public static function update(int $id, array $data): void
    {
        $data['id'] = $id;
        $sql = 'UPDATE especialidades SET nome = :nome, descricao = :descricao, status = :status WHERE id = :id';
        Database::connection()->prepare($sql)->execute($data);
    }

    public static function delete(int $id): void
    {
        Database::connection()->prepare('DELETE FROM especialidades WHERE id = :id')->execute(['id' => $id]);
    }
}
