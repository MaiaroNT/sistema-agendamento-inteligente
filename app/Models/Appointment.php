<?php

namespace App\Models;

use App\Core\Database;
use Throwable;

class Appointment
{
    public static function create(int $scheduleId, int $patientId, ?int $userId, ?string $notes = null, string $origin = 'painel'): void
    {
        $pdo = Database::connection();
        $pdo->beginTransaction();

        try {
            $statement = $pdo->prepare('SELECT status FROM agendas WHERE id = :id FOR UPDATE');
            $statement->execute(['id' => $scheduleId]);
            $schedule = $statement->fetch();

            if (!$schedule || $schedule['status'] !== 'disponivel') {
                throw new \RuntimeException('Horario indisponivel.');
            }

            if (Offer::hasPendingForSchedule($scheduleId)) {
                throw new \RuntimeException('Existe uma oferta pendente para esta vaga.');
            }

            $sql = 'INSERT INTO agendamentos (agenda_id, paciente_id, usuario_id, origem, status, observacoes)
                    VALUES (:agenda_id, :paciente_id, :usuario_id, :origem, :status, :observacoes)';
            $pdo->prepare($sql)->execute([
                'agenda_id' => $scheduleId,
                'paciente_id' => $patientId,
                'usuario_id' => $userId,
                'origem' => $origin,
                'status' => 'agendado',
                'observacoes' => $notes,
            ]);

            $pdo->prepare("UPDATE agendas SET status = 'agendado' WHERE id = :id")->execute(['id' => $scheduleId]);
            $pdo->commit();
        } catch (Throwable $exception) {
            $pdo->rollBack();
            throw $exception;
        }
    }

    public static function createWithPatientData(int $scheduleId, array $patientData, ?string $notes = null, string $origin = 'site'): void
    {
        $pdo = Database::connection();
        $pdo->beginTransaction();

        try {
            $statement = $pdo->prepare('SELECT status FROM agendas WHERE id = :id FOR UPDATE');
            $statement->execute(['id' => $scheduleId]);
            $schedule = $statement->fetch();

            if (!$schedule || $schedule['status'] !== 'disponivel') {
                throw new \RuntimeException('Horario indisponivel.');
            }

            if (Offer::hasPendingForSchedule($scheduleId)) {
                throw new \RuntimeException('Existe uma oferta pendente para esta vaga.');
            }

            $patientId = Patient::createAndReturnId($patientData);

            $sql = 'INSERT INTO agendamentos (agenda_id, paciente_id, usuario_id, origem, status, observacoes)
                    VALUES (:agenda_id, :paciente_id, NULL, :origem, :status, :observacoes)';
            $pdo->prepare($sql)->execute([
                'agenda_id' => $scheduleId,
                'paciente_id' => $patientId,
                'origem' => $origin,
                'status' => 'agendado',
                'observacoes' => $notes,
            ]);

            $pdo->prepare("UPDATE agendas SET status = 'agendado' WHERE id = :id")->execute(['id' => $scheduleId]);
            $pdo->commit();
        } catch (Throwable $exception) {
            $pdo->rollBack();
            throw $exception;
        }
    }

    public static function cancelBySchedule(int $scheduleId): void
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
                throw new \RuntimeException('Consulta ativa nao encontrada.');
            }

            $pdo->prepare("UPDATE agendas SET status = 'disponivel' WHERE id = :id")->execute(['id' => $scheduleId]);
            $pdo->commit();
        } catch (Throwable $exception) {
            $pdo->rollBack();
            throw $exception;
        }
    }

    public static function finishBySchedule(int $scheduleId, string $status): void
    {
        if (!in_array($status, ['concluido', 'faltou'], true)) {
            throw new \RuntimeException('Status de finalizacao invalido.');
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
                throw new \RuntimeException('Consulta ativa nao encontrada.');
            }

            $pdo->prepare("UPDATE agendas SET status = 'concluido' WHERE id = :id")->execute(['id' => $scheduleId]);
            $pdo->commit();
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
}
