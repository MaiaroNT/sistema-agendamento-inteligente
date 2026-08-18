<?php

namespace App\Models;

use App\Core\Database;

class AdminUser
{
    public static function all(): array
    {
        return Database::connection()
            ->query('SELECT id, nome, email, perfil, status, criado_em FROM usuarios ORDER BY nome')
            ->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $statement = Database::connection()->prepare('SELECT id, nome, email, perfil, status FROM usuarios WHERE id = :id LIMIT 1');
        $statement->execute(['id' => $id]);
        $user = $statement->fetch();

        return $user ?: null;
    }

    public static function create(array $data): void
    {
        $sql = 'INSERT INTO usuarios (nome, email, senha, perfil, status)
                VALUES (:nome, :email, :senha, :perfil, :status)';
        Database::connection()->prepare($sql)->execute($data);
    }

    public static function update(int $id, array $data): void
    {
        $data['id'] = $id;

        if (!empty($data['senha'])) {
            $sql = 'UPDATE usuarios SET nome = :nome, email = :email, senha = :senha, perfil = :perfil, status = :status WHERE id = :id';
        } else {
            unset($data['senha']);
            $sql = 'UPDATE usuarios SET nome = :nome, email = :email, perfil = :perfil, status = :status WHERE id = :id';
        }

        Database::connection()->prepare($sql)->execute($data);
    }

    public static function delete(int $id): void
    {
        Database::connection()->prepare('DELETE FROM usuarios WHERE id = :id')->execute(['id' => $id]);
    }
}
