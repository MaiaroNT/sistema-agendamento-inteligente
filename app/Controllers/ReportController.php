<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Doctor;
use App\Models\Report;
use App\Models\Specialty;
use App\Models\SystemLog;

class ReportController extends Controller
{
    public function appointments(): void
    {
        $viewMode = ($_GET['visualizacao'] ?? 'mes') === 'tudo' ? 'tudo' : 'mes';

        $filters = [
            'data_inicio' => nullable($_GET['data_inicio'] ?? ''),
            'data_fim' => nullable($_GET['data_fim'] ?? ''),
            'medico_id' => nullable($_GET['medico_id'] ?? ''),
            'especialidade_id' => nullable($_GET['especialidade_id'] ?? ''),
            'status' => nullable($_GET['status'] ?? ''),
        ];

        if ($viewMode === 'mes' && !$filters['data_inicio'] && !$filters['data_fim']) {
            $filters['data_inicio'] = date('Y-m-01');
            $filters['data_fim'] = date('Y-m-d');
        }

        $appointments = Report::appointments($filters);

        if (($_GET['export'] ?? '') === 'csv') {
            $this->csv('relatorio_consultas.csv', [
                ['Data', 'Horário', 'Paciente', 'Médico', 'Especialidade', 'Unidade', 'Origem', 'Status'],
                ...array_map(fn (array $item): array => [
                    date('d/m/Y', strtotime($item['data_consulta'])),
                    substr($item['hora_inicio'], 0, 5),
                    $item['paciente'],
                    $item['medico'],
                    $item['especialidade'],
                    $item['unidade'],
                    $item['origem'],
                    $item['status'],
                ], $appointments),
            ]);
        }

        $this->view('reports/appointments', [
            'title' => 'Relatório de Consultas',
            'filters' => $filters,
            'viewMode' => $viewMode,
            'doctors' => Doctor::active(),
            'specialties' => Specialty::active(),
            'summary' => Report::appointmentSummary($filters),
            'statusBreakdown' => Report::appointmentStatusBreakdown($filters),
            'originBreakdown' => Report::appointmentOriginBreakdown($filters),
            'doctorPerformance' => Report::appointmentDoctorPerformance($filters),
            'cancelledAppointments' => Report::appointmentsByStatus($filters, 'cancelado'),
            'completedAppointments' => Report::appointmentsByStatus($filters, 'concluido'),
            'noShowAppointments' => Report::appointmentsByStatus($filters, 'faltou'),
            'appointments' => $appointments,
        ]);
    }

    public function waitlist(): void
    {
        $viewMode = ($_GET['visualizacao'] ?? 'mes') === 'tudo' ? 'tudo' : 'mes';

        $filters = [
            'data_inicio' => nullable($_GET['data_inicio'] ?? ''),
            'data_fim' => nullable($_GET['data_fim'] ?? ''),
            'especialidade_id' => nullable($_GET['especialidade_id'] ?? ''),
            'status_fila' => nullable($_GET['status_fila'] ?? ''),
            'status_oferta' => nullable($_GET['status_oferta'] ?? ''),
        ];

        if ($viewMode === 'mes' && !$filters['data_inicio'] && !$filters['data_fim']) {
            $filters['data_inicio'] = date('Y-m-01');
            $filters['data_fim'] = date('Y-m-d');
        }

        $items = Report::waitlistItems($filters);
        $offers = Report::offers($filters);

        if (($_GET['export'] ?? '') === 'csv') {
            $rows = [['Tipo', 'Paciente', 'Especialidade', 'Médico', 'Atendimento a partir de/Data da vaga', 'Status', 'Enviado em', 'Prazo resposta']];

            foreach ($items as $item) {
                $period = 'A partir de ' . date('d/m/Y', strtotime($item['data_desejada']));

                if (!empty($item['data_limite'])) {
                    $period .= ' ate ' . date('d/m/Y', strtotime($item['data_limite']));
                }

                $rows[] = [
                    'Fila',
                    $item['paciente'],
                    $item['especialidade'],
                    $item['medico'] ?? 'Qualquer médico',
                    $period,
                    $item['status'],
                    '',
                    '',
                ];
            }

            foreach ($offers as $offer) {
                $rows[] = [
                    offer_type_label($offer['tipo'] ?? 'fila_espera'),
                    $offer['paciente'],
                    $offer['especialidade'],
                    $offer['medico'],
                    date('d/m/Y', strtotime($offer['data_consulta'])),
                    $offer['status'],
                    date('d/m/Y H:i', strtotime($offer['criado_em'])),
                    date('d/m/Y H:i', strtotime($offer['expira_em'])),
                ];
            }

            $this->csv('relatorio_fila_espera.csv', $rows);
        }

        $this->view('reports/waitlist', [
            'title' => 'Relatório de Fila de Espera',
            'filters' => $filters,
            'viewMode' => $viewMode,
            'specialties' => Specialty::active(),
            'summary' => Report::waitlistSummary($filters),
            'items' => $items,
            'offers' => $offers,
        ]);
    }

    public function logs(): void
    {
        $filters = [
            'data_inicio' => nullable($_GET['data_inicio'] ?? ''),
            'data_fim' => nullable($_GET['data_fim'] ?? ''),
            'acao' => nullable($_GET['acao'] ?? ''),
        ];

        $logs = SystemLog::latest($filters);

        if (($_GET['export'] ?? '') === 'csv') {
            $this->csv('relatorio_logs_sistema.csv', [
                ['Data', 'Usuário', 'Perfil', 'Ação', 'Descrição'],
                ...array_map(fn (array $log): array => [
                    date('d/m/Y H:i', strtotime($log['criado_em'])),
                    $log['usuario'] ?? 'Sistema/Público',
                    $log['perfil'] ?? '-',
                    $log['acao'],
                    $log['descricao'] ?? '',
                ], $logs),
            ]);
        }

        $this->view('reports/logs', [
            'title' => 'Logs do Sistema',
            'filters' => $filters,
            'actions' => SystemLog::actions(),
            'logs' => $logs,
        ]);
    }

    private function csv(string $filename, array $rows): never
    {
        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        $output = fopen('php://output', 'w');
        fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF));

        foreach ($rows as $row) {
            fputcsv($output, array_map('csv_safe_value', $row), ';');
        }

        fclose($output);
        exit;
    }
}
