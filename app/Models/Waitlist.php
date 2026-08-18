<?php

namespace App\Models;

use App\Core\Database;

class Waitlist
{
    public static function all(): array
    {
        $sql = "
            SELECT f.*, p.nome AS paciente, p.telefone, p.email, p.preferencial,
                e.nome AS especialidade, m.nome AS medico
            FROM fila_espera f
            INNER JOIN pacientes p ON p.id = f.paciente_id
            INNER JOIN especialidades e ON e.id = f.especialidade_id
            LEFT JOIN medicos m ON m.id = f.medico_id
            ORDER BY
                FIELD(f.status, 'aguardando', 'ofertado', 'agendado', 'cancelado'),
                p.preferencial DESC,
                f.prioridade_manual DESC,
                f.criado_em ASC
        ";

        return Database::connection()->query($sql)->fetchAll();
    }

    public static function create(array $data): void
    {
        $sql = 'INSERT INTO fila_espera
                (paciente_id, especialidade_id, medico_id, data_desejada, hora_inicio, hora_fim, aceita_outro_medico, status, prioridade_manual)
                VALUES
                (:paciente_id, :especialidade_id, :medico_id, :data_desejada, :hora_inicio, :hora_fim, :aceita_outro_medico, :status, :prioridade_manual)';

        Database::connection()->prepare($sql)->execute($data);
    }

    public static function cancel(int $id): void
    {
        Database::connection()
            ->prepare("UPDATE fila_espera SET status = 'cancelado' WHERE id = :id")
            ->execute(['id' => $id]);
    }
}
