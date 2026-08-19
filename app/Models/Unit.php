<?php

namespace App\Models;

use App\Core\Database;

class Unit
{
    public static function all(array $filters = []): array
    {
        $sql = 'SELECT * FROM unidades WHERE 1 = 1';
        $params = [];

        if (!empty($filters['q'])) {
            $sql .= ' AND (nome LIKE :q_nome OR sala LIKE :q_sala OR endereco LIKE :q_endereco OR bairro LIKE :q_bairro OR cidade LIKE :q_cidade OR telefone LIKE :q_telefone)';
            $search = '%' . $filters['q'] . '%';
            $params['q_nome'] = $search;
            $params['q_sala'] = $search;
            $params['q_endereco'] = $search;
            $params['q_bairro'] = $search;
            $params['q_cidade'] = $search;
            $params['q_telefone'] = $search;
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
            ->query("SELECT * FROM unidades WHERE status = 'ativo' ORDER BY nome")
            ->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $statement = Database::connection()->prepare('SELECT * FROM unidades WHERE id = :id LIMIT 1');
        $statement->execute(['id' => $id]);
        $unit = $statement->fetch();

        return $unit ?: null;
    }

    public static function create(array $data): void
    {
        $sql = 'INSERT INTO unidades (nome, sala, endereco, bairro, cidade, telefone, status)
                VALUES (:nome, :sala, :endereco, :bairro, :cidade, :telefone, :status)';
        Database::connection()->prepare($sql)->execute($data);
    }

    public static function update(int $id, array $data): void
    {
        $data['id'] = $id;
        $sql = 'UPDATE unidades
                SET nome = :nome, sala = :sala, endereco = :endereco, bairro = :bairro,
                    cidade = :cidade, telefone = :telefone, status = :status
                WHERE id = :id';
        Database::connection()->prepare($sql)->execute($data);
    }

    public static function delete(int $id): void
    {
        Database::connection()->prepare('DELETE FROM unidades WHERE id = :id')->execute(['id' => $id]);
    }
}
