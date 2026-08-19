<?php

namespace App\Models;

use App\Core\Database;

class Report
{
    public static function appointmentSummary(array $filters): array
    {
        $where = self::appointmentWhere($filters);

        $sql = "
            SELECT
                COUNT(*) AS total,
                SUM(a.status = 'agendado') AS agendadas,
                SUM(a.status = 'cancelado') AS canceladas,
                SUM(a.status = 'concluido') AS concluidas,
                SUM(a.status = 'faltou') AS faltas
            FROM agendamentos a
            INNER JOIN agendas ag ON ag.id = a.agenda_id
            WHERE {$where['sql']}
        ";

        $statement = Database::connection()->prepare($sql);
        $statement->execute($where['params']);

        $summary = $statement->fetch() ?: [];

        return [
            'total' => (int) ($summary['total'] ?? 0),
            'agendadas' => (int) ($summary['agendadas'] ?? 0),
            'canceladas' => (int) ($summary['canceladas'] ?? 0),
            'concluidas' => (int) ($summary['concluidas'] ?? 0),
            'faltas' => (int) ($summary['faltas'] ?? 0),
            'taxa_cancelamento' => self::percentage((int) ($summary['canceladas'] ?? 0), (int) ($summary['total'] ?? 0)),
            'taxa_conclusao' => self::percentage((int) ($summary['concluidas'] ?? 0), (int) ($summary['total'] ?? 0)),
            'taxa_falta' => self::percentage((int) ($summary['faltas'] ?? 0), (int) ($summary['total'] ?? 0)),
        ];
    }

    public static function appointments(array $filters): array
    {
        $where = self::appointmentWhere($filters);

        $sql = "
            SELECT a.*, ag.data_consulta, ag.hora_inicio, ag.hora_fim,
                p.nome AS paciente, m.nome AS medico, e.nome AS especialidade, u.nome AS unidade
            FROM agendamentos a
            INNER JOIN agendas ag ON ag.id = a.agenda_id
            INNER JOIN pacientes p ON p.id = a.paciente_id
            INNER JOIN medicos m ON m.id = ag.medico_id
            INNER JOIN especialidades e ON e.id = ag.especialidade_id
            INNER JOIN unidades u ON u.id = ag.unidade_id
            WHERE {$where['sql']}
            ORDER BY ag.data_consulta ASC, ag.hora_inicio ASC
        ";

        $statement = Database::connection()->prepare($sql);
        $statement->execute($where['params']);

        return $statement->fetchAll();
    }

    public static function appointmentStatusBreakdown(array $filters): array
    {
        $where = self::appointmentWhere($filters);

        $sql = "
            SELECT a.status, COUNT(*) AS total
            FROM agendamentos a
            INNER JOIN agendas ag ON ag.id = a.agenda_id
            WHERE {$where['sql']}
            GROUP BY a.status
            ORDER BY FIELD(a.status, 'agendado', 'cancelado', 'concluido', 'faltou')
        ";

        $statement = Database::connection()->prepare($sql);
        $statement->execute($where['params']);

        return $statement->fetchAll();
    }

    public static function appointmentOriginBreakdown(array $filters): array
    {
        $where = self::appointmentWhere($filters);

        $sql = "
            SELECT
                a.origem,
                COUNT(*) AS total,
                SUM(a.status = 'agendado') AS agendadas,
                SUM(a.status = 'cancelado') AS canceladas,
                SUM(a.status = 'concluido') AS concluidas,
                SUM(a.status = 'faltou') AS faltas
            FROM agendamentos a
            INNER JOIN agendas ag ON ag.id = a.agenda_id
            WHERE {$where['sql']}
            GROUP BY a.origem
            ORDER BY total DESC, a.origem ASC
        ";

        $statement = Database::connection()->prepare($sql);
        $statement->execute($where['params']);

        return $statement->fetchAll();
    }

    public static function appointmentDoctorPerformance(array $filters): array
    {
        $where = self::appointmentWhere($filters);

        $sql = "
            SELECT
                m.nome AS medico,
                COUNT(*) AS total,
                SUM(a.status = 'agendado') AS agendadas,
                SUM(a.status = 'cancelado') AS canceladas,
                SUM(a.status = 'concluido') AS concluidas,
                SUM(a.status = 'faltou') AS faltas
            FROM agendamentos a
            INNER JOIN agendas ag ON ag.id = a.agenda_id
            INNER JOIN medicos m ON m.id = ag.medico_id
            WHERE {$where['sql']}
            GROUP BY m.id, m.nome
            ORDER BY total DESC, m.nome ASC
        ";

        $statement = Database::connection()->prepare($sql);
        $statement->execute($where['params']);

        return array_map(function (array $row): array {
            $row['taxa_cancelamento'] = self::percentage((int) ($row['canceladas'] ?? 0), (int) ($row['total'] ?? 0));
            $row['taxa_falta'] = self::percentage((int) ($row['faltas'] ?? 0), (int) ($row['total'] ?? 0));

            return $row;
        }, $statement->fetchAll());
    }

    public static function appointmentsByStatus(array $filters, string $status, int $limit = 8): array
    {
        if (!in_array($status, ['agendado', 'cancelado', 'concluido', 'faltou'], true)) {
            return [];
        }

        $filters['status'] = $status;
        $where = self::appointmentWhere($filters);
        $limit = max(1, min($limit, 50));

        $sql = "
            SELECT a.*, ag.data_consulta, ag.hora_inicio, ag.hora_fim,
                p.nome AS paciente, m.nome AS medico, e.nome AS especialidade, u.nome AS unidade
            FROM agendamentos a
            INNER JOIN agendas ag ON ag.id = a.agenda_id
            INNER JOIN pacientes p ON p.id = a.paciente_id
            INNER JOIN medicos m ON m.id = ag.medico_id
            INNER JOIN especialidades e ON e.id = ag.especialidade_id
            INNER JOIN unidades u ON u.id = ag.unidade_id
            WHERE {$where['sql']}
            ORDER BY ag.data_consulta DESC, ag.hora_inicio DESC
            LIMIT {$limit}
        ";

        $statement = Database::connection()->prepare($sql);
        $statement->execute($where['params']);

        return $statement->fetchAll();
    }

    public static function waitlistSummary(array $filters): array
    {
        Offer::expirePending();
        Waitlist::expireDeadlines();

        $where = self::waitlistWhere($filters);

        $waitlistSql = "
            SELECT
                COUNT(*) AS total,
                SUM(f.status = 'aguardando') AS aguardando,
                SUM(f.status = 'ofertado') AS ofertado,
                SUM(f.status = 'agendado') AS agendado,
                SUM(f.status = 'recusado') AS recusado,
                SUM(f.status = 'expirado') AS expirado,
                SUM(f.status = 'vencido') AS vencido,
                SUM(f.status = 'cancelado') AS cancelado
            FROM fila_espera f
            WHERE {$where['sql']}
        ";

        $statement = Database::connection()->prepare($waitlistSql);
        $statement->execute($where['params']);
        $waitlist = $statement->fetch() ?: [];

        $offerWhere = self::offerWhere($filters);
        $offerSql = "
            SELECT
                COUNT(*) AS total_ofertas,
                SUM(o.status = 'pendente') AS pendentes,
                SUM(o.status = 'aceita') AS aceitas,
                SUM(o.status = 'recusada') AS recusadas,
                SUM(o.status = 'expirada') AS expiradas
            FROM ofertas_vaga o
            LEFT JOIN fila_espera f ON f.id = o.fila_espera_id
            INNER JOIN agendas ag ON ag.id = o.agenda_id
            WHERE {$offerWhere['sql']}
        ";

        $offerStatement = Database::connection()->prepare($offerSql);
        $offerStatement->execute($offerWhere['params']);
        $offers = $offerStatement->fetch() ?: [];

        return [
            'total' => (int) ($waitlist['total'] ?? 0),
            'aguardando' => (int) ($waitlist['aguardando'] ?? 0),
            'ofertado' => (int) ($waitlist['ofertado'] ?? 0),
            'agendado' => (int) ($waitlist['agendado'] ?? 0),
            'recusado' => (int) ($waitlist['recusado'] ?? 0),
            'expirado' => (int) ($waitlist['expirado'] ?? 0),
            'vencido' => (int) ($waitlist['vencido'] ?? 0),
            'cancelado' => (int) ($waitlist['cancelado'] ?? 0),
            'total_ofertas' => (int) ($offers['total_ofertas'] ?? 0),
            'pendentes' => (int) ($offers['pendentes'] ?? 0),
            'aceitas' => (int) ($offers['aceitas'] ?? 0),
            'recusadas' => (int) ($offers['recusadas'] ?? 0),
            'expiradas' => (int) ($offers['expiradas'] ?? 0),
        ];
    }

    public static function waitlistItems(array $filters): array
    {
        Waitlist::expireDeadlines();

        $where = self::waitlistWhere($filters);

        $sql = "
            SELECT f.*, p.nome AS paciente, p.telefone, p.preferencial,
                e.nome AS especialidade, m.nome AS medico
            FROM fila_espera f
            INNER JOIN pacientes p ON p.id = f.paciente_id
            INNER JOIN especialidades e ON e.id = f.especialidade_id
            LEFT JOIN medicos m ON m.id = f.medico_id
            WHERE {$where['sql']}
            ORDER BY f.criado_em DESC
        ";

        $statement = Database::connection()->prepare($sql);
        $statement->execute($where['params']);

        return $statement->fetchAll();
    }

    public static function offers(array $filters): array
    {
        Offer::expirePending();
        $where = self::offerWhere($filters);

        $sql = "
            SELECT o.*, p.nome AS paciente, e.nome AS especialidade,
                GREATEST(TIMESTAMPDIFF(SECOND, NOW(), o.expira_em), 0) AS segundos_restantes,
                ag.data_consulta, ag.hora_inicio, m.nome AS medico
            FROM ofertas_vaga o
            LEFT JOIN fila_espera f ON f.id = o.fila_espera_id
            INNER JOIN pacientes p ON p.id = COALESCE(o.paciente_id, f.paciente_id)
            INNER JOIN agendas ag ON ag.id = o.agenda_id
            INNER JOIN especialidades e ON e.id = ag.especialidade_id
            INNER JOIN medicos m ON m.id = ag.medico_id
            WHERE {$where['sql']}
            ORDER BY o.criado_em DESC
        ";

        $statement = Database::connection()->prepare($sql);
        $statement->execute($where['params']);

        return $statement->fetchAll();
    }

    private static function appointmentWhere(array $filters): array
    {
        $clauses = ['1 = 1'];
        $params = [];

        if (!empty($filters['data_inicio'])) {
            $clauses[] = 'ag.data_consulta >= :data_inicio';
            $params['data_inicio'] = $filters['data_inicio'];
        }

        if (!empty($filters['data_fim'])) {
            $clauses[] = 'ag.data_consulta <= :data_fim';
            $params['data_fim'] = $filters['data_fim'];
        }

        if (!empty($filters['medico_id'])) {
            $clauses[] = 'ag.medico_id = :medico_id';
            $params['medico_id'] = (int) $filters['medico_id'];
        }

        if (!empty($filters['especialidade_id'])) {
            $clauses[] = 'ag.especialidade_id = :especialidade_id';
            $params['especialidade_id'] = (int) $filters['especialidade_id'];
        }

        if (!empty($filters['status'])) {
            $clauses[] = 'a.status = :status';
            $params['status'] = $filters['status'];
        }

        return ['sql' => implode(' AND ', $clauses), 'params' => $params];
    }

    private static function percentage(int $value, int $total): float
    {
        if ($total <= 0) {
            return 0.0;
        }

        return round(($value / $total) * 100, 1);
    }

    private static function waitlistWhere(array $filters): array
    {
        $clauses = ['1 = 1'];
        $params = [];

        if (!empty($filters['data_inicio'])) {
            $clauses[] = 'DATE(f.criado_em) >= :fila_data_inicio';
            $params['fila_data_inicio'] = $filters['data_inicio'];
        }

        if (!empty($filters['data_fim'])) {
            $clauses[] = 'DATE(f.criado_em) <= :fila_data_fim';
            $params['fila_data_fim'] = $filters['data_fim'];
        }

        if (!empty($filters['especialidade_id'])) {
            $clauses[] = 'f.especialidade_id = :fila_especialidade_id';
            $params['fila_especialidade_id'] = (int) $filters['especialidade_id'];
        }

        if (!empty($filters['status_fila'])) {
            $clauses[] = 'f.status = :status_fila';
            $params['status_fila'] = $filters['status_fila'];
        }

        return ['sql' => implode(' AND ', $clauses), 'params' => $params];
    }

    private static function offerWhere(array $filters): array
    {
        $clauses = ['1 = 1'];
        $params = [];

        if (!empty($filters['data_inicio'])) {
            $clauses[] = 'DATE(o.criado_em) >= :oferta_data_inicio';
            $params['oferta_data_inicio'] = $filters['data_inicio'];
        }

        if (!empty($filters['data_fim'])) {
            $clauses[] = 'DATE(o.criado_em) <= :oferta_data_fim';
            $params['oferta_data_fim'] = $filters['data_fim'];
        }

        if (!empty($filters['especialidade_id'])) {
            $clauses[] = 'ag.especialidade_id = :oferta_especialidade_id';
            $params['oferta_especialidade_id'] = (int) $filters['especialidade_id'];
        }

        if (!empty($filters['status_oferta'])) {
            $clauses[] = 'o.status = :status_oferta';
            $params['status_oferta'] = $filters['status_oferta'];
        }

        return ['sql' => implode(' AND ', $clauses), 'params' => $params];
    }
}
