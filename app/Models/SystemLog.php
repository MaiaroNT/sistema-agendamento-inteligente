<?php

namespace App\Models;

use App\Core\Database;
use Throwable;

class SystemLog
{
    public static function record(?int $userId, string $action, ?string $description = null): void
    {
        try {
            Database::connection()
                ->prepare('INSERT INTO logs_sistema (usuario_id, acao, descricao) VALUES (:usuario_id, :acao, :descricao)')
                ->execute([
                    'usuario_id' => $userId,
                    'acao' => $action,
                    'descricao' => $description,
                ]);
        } catch (Throwable) {
            // O log não deve interromper a operação principal do sistema.
        }
    }

    public static function latest(array $filters = []): array
    {
        $sql = "
            SELECT l.*, u.nome AS usuario, u.perfil
            FROM logs_sistema l
            LEFT JOIN usuarios u ON u.id = l.usuario_id
            WHERE 1 = 1
        ";
        $params = [];

        if (!empty($filters['data_inicio'])) {
            $sql .= ' AND DATE(l.criado_em) >= :data_inicio';
            $params['data_inicio'] = $filters['data_inicio'];
        }

        if (!empty($filters['data_fim'])) {
            $sql .= ' AND DATE(l.criado_em) <= :data_fim';
            $params['data_fim'] = $filters['data_fim'];
        }

        if (!empty($filters['acao'])) {
            $sql .= ' AND l.acao = :acao';
            $params['acao'] = $filters['acao'];
        }

        $sql .= ' ORDER BY l.criado_em DESC LIMIT 200';

        $statement = Database::connection()->prepare($sql);
        $statement->execute($params);

        return $statement->fetchAll();
    }

    public static function actions(): array
    {
        return Database::connection()
            ->query('SELECT DISTINCT acao FROM logs_sistema ORDER BY acao ASC')
            ->fetchAll(\PDO::FETCH_COLUMN);
    }
}
