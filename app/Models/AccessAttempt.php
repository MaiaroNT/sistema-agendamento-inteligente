<?php

namespace App\Models;

use App\Core\Database;

class AccessAttempt
{
    public static function tooManyAttempts(string $key): bool
    {
        $statement = Database::connection()->prepare('
            SELECT 1
            FROM tentativas_acesso
            WHERE chave = :chave AND bloqueado_ate IS NOT NULL AND bloqueado_ate > NOW()
            LIMIT 1
        ');
        $statement->execute(['chave' => $key]);

        return (bool) $statement->fetchColumn();
    }

    public static function hit(string $key, int $maxAttempts, int $decayMinutes): void
    {
        $pdo = Database::connection();

        if (random_int(1, 20) === 1) {
            self::cleanupExpired();
        }

        $pdo->prepare('
            INSERT INTO tentativas_acesso (chave, tentativas, primeira_tentativa, ultima_tentativa)
            VALUES (:chave, 1, NOW(), NOW())
            ON DUPLICATE KEY UPDATE
                tentativas = IF(ultima_tentativa < NOW() - INTERVAL :decay1 MINUTE, 1, tentativas + 1),
                primeira_tentativa = IF(ultima_tentativa < NOW() - INTERVAL :decay2 MINUTE, NOW(), primeira_tentativa),
                bloqueado_ate = IF(ultima_tentativa < NOW() - INTERVAL :decay3 MINUTE, NULL, bloqueado_ate),
                ultima_tentativa = NOW()
        ')->execute([
            'chave' => $key,
            'decay1' => $decayMinutes,
            'decay2' => $decayMinutes,
            'decay3' => $decayMinutes,
        ]);

        $pdo->prepare('
            UPDATE tentativas_acesso
            SET bloqueado_ate = NOW() + INTERVAL :decay MINUTE
            WHERE chave = :chave
              AND tentativas >= :max_attempts
              AND (bloqueado_ate IS NULL OR bloqueado_ate <= NOW())
        ')->execute([
            'chave' => $key,
            'max_attempts' => $maxAttempts,
            'decay' => $decayMinutes,
        ]);
    }

    public static function cleanupExpired(): void
    {
        Database::connection()
            ->prepare("DELETE FROM tentativas_acesso WHERE ultima_tentativa < NOW() - INTERVAL 7 DAY")
            ->execute();
    }

    public static function clear(string $key): void
    {
        Database::connection()
            ->prepare('DELETE FROM tentativas_acesso WHERE chave = :chave')
            ->execute(['chave' => $key]);
    }

    public static function secondsUntilAvailable(string $key): int
    {
        $statement = Database::connection()->prepare('
            SELECT GREATEST(TIMESTAMPDIFF(SECOND, NOW(), bloqueado_ate), 0)
            FROM tentativas_acesso
            WHERE chave = :chave AND bloqueado_ate IS NOT NULL
        ');
        $statement->execute(['chave' => $key]);
        $seconds = $statement->fetchColumn();

        return $seconds !== false ? (int) $seconds : 0;
    }
}
