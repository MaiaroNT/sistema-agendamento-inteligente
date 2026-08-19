<?php

namespace App\Models;

use App\Core\Database;

class Dashboard
{
    public static function counters(): array
    {
        $pdo = Database::connection();
        Waitlist::expireDeadlines();

        return [
            'pacientes' => (int) $pdo->query('SELECT COUNT(*) FROM pacientes')->fetchColumn(),
            'medicos' => (int) $pdo->query('SELECT COUNT(*) FROM medicos')->fetchColumn(),
            'agendas_disponiveis' => (int) $pdo->query("SELECT COUNT(*) FROM agendas WHERE status = 'disponivel'")->fetchColumn(),
            'fila_aguardando' => (int) $pdo->query("SELECT COUNT(*) FROM fila_espera WHERE status = 'aguardando'")->fetchColumn(),
        ];
    }

    public static function upcomingAppointments(): array
    {
        $sql = "
            SELECT a.id, ag.data_consulta, ag.hora_inicio, p.nome AS paciente, m.nome AS medico, e.nome AS especialidade, a.status
            FROM agendamentos a
            INNER JOIN agendas ag ON ag.id = a.agenda_id
            INNER JOIN pacientes p ON p.id = a.paciente_id
            INNER JOIN medicos m ON m.id = ag.medico_id
            INNER JOIN especialidades e ON e.id = ag.especialidade_id
            WHERE a.status = 'agendado'
            ORDER BY ag.data_consulta ASC, ag.hora_inicio ASC
            LIMIT 5
        ";

        return Database::connection()->query($sql)->fetchAll();
    }
}
