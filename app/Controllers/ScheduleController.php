<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Offer;
use App\Models\Schedule;
use App\Models\Specialty;
use App\Models\Unit;
use PDOException;
use RuntimeException;
use Throwable;

class ScheduleController extends Controller
{
    public function index(): void
    {
        $viewMode = ($_GET['visualizacao'] ?? '5dias') === 'toda' ? 'toda' : '5dias';
        $hasCustomDate = isset($_GET['data_inicio']) || isset($_GET['data_fim']);

        $filters = [
            'data_inicio' => nullable($_GET['data_inicio'] ?? ''),
            'data_fim' => nullable($_GET['data_fim'] ?? ''),
            'medico_id' => nullable($_GET['medico_id'] ?? ''),
            'especialidade_id' => nullable($_GET['especialidade_id'] ?? ''),
            'status' => nullable($_GET['status'] ?? ''),
        ];

        if ($viewMode === '5dias' && !$hasCustomDate) {
            $filters['data_inicio'] = date('Y-m-d');
            $filters['data_fim'] = date('Y-m-d', strtotime('+4 days'));
        }

        $schedules = Schedule::all($filters);

        $this->view('schedules/index', [
            'title' => 'Agenda',
            'schedules' => $schedules,
            'groupedSchedules' => $this->groupByDate($schedules),
            'summary' => $this->summary($schedules),
            'filters' => $filters,
            'viewMode' => $viewMode,
            'doctors' => Doctor::active(),
            'specialties' => Specialty::active(),
        ]);
    }

    public function create(): void
    {
        $this->view('schedules/form', $this->formData('Novo Horário', null, 'agenda/salvar'));
    }

    public function bulkCreate(): void
    {
        $this->view('schedules/bulk', [
            'title' => 'Gerar Horários',
            'doctors' => Doctor::active(),
            'specialties' => Specialty::active(),
            'units' => Unit::active(),
        ]);
    }

    public function bulkStore(): void
    {
        verify_csrf();
        $_SESSION['_old'] = $_POST;

        try {
            $data = $this->bulkData();
            $this->validateBulkData($data);
            $result = Schedule::createMany($this->buildScheduleRows($data));

            unset($_SESSION['_old']);
            flash('success', 'Horários gerados: ' . $result['created'] . '. Duplicados ignorados: ' . $result['skipped'] . '.');
            redirect('agenda');
        } catch (Throwable $exception) {
            flash('error', $exception->getMessage());
            redirect('agenda/gerar');
        }
    }

    public function store(): void
    {
        verify_csrf();
        $_SESSION['_old'] = $_POST;

        try {
            $data = $this->data();
            $this->validateScheduleData($data);
            Schedule::create($data);
            unset($_SESSION['_old']);
            flash('success', 'Horário cadastrado com sucesso.');
            redirect('agenda');
        } catch (Throwable $exception) {
            flash('error', $exception instanceof PDOException ? 'Não foi possível salvar. Verifique se o médico já possui horário nessa data.' : $exception->getMessage());
            redirect('agenda/novo');
        }
    }

    public function edit(): void
    {
        $schedule = Schedule::find((int) ($_GET['id'] ?? 0));

        if (!$schedule) {
            flash('error', 'Horário não encontrado.');
            redirect('agenda');
        }

        if ($schedule['status'] === 'agendado') {
            flash('error', 'Não edite um horário já agendado. Cancele a consulta antes, se necessário.');
            redirect('agenda');
        }

        if (Offer::hasPendingForSchedule((int) $schedule['id'])) {
            flash('error', 'Não edite um horário com oferta pendente na fila.');
            redirect('agenda');
        }

        $this->view('schedules/form', $this->formData('Editar Horário', $schedule, 'agenda/atualizar?id=' . $schedule['id']));
    }

    public function update(): void
    {
        verify_csrf();
        $id = (int) ($_GET['id'] ?? 0);
        $_SESSION['_old'] = $_POST;

        if (Appointment::hasActiveForSchedule($id)) {
            flash('error', 'Não foi possível atualizar. O horário possui consulta ativa.');
            redirect('agenda');
        }

        if (Offer::hasPendingForSchedule($id)) {
            flash('error', 'Não foi possível atualizar. O horário possui oferta pendente.');
            redirect('agenda');
        }

        try {
            $data = $this->data();
            $this->validateScheduleData($data);
            Schedule::update($id, $data);
            unset($_SESSION['_old']);
            flash('success', 'Horário atualizado com sucesso.');
            redirect('agenda');
        } catch (Throwable $exception) {
            flash('error', $exception instanceof PDOException ? 'Não foi possível atualizar. Verifique os dados informados.' : $exception->getMessage());
            redirect('agenda/editar?id=' . $id);
        }
    }

    public function destroy(): void
    {
        verify_csrf();
        $id = (int) ($_POST['id'] ?? 0);
        $schedule = Schedule::find($id);

        if (!$schedule) {
            flash('error', 'Horário não encontrado.');
            redirect('agenda');
        }

        if ($schedule['status'] !== 'agendado' && Appointment::hasActiveForSchedule($id)) {
            flash('error', 'Não foi possível excluir. Cancele a consulta antes.');
            redirect('agenda');
        }

        if (Offer::hasPendingForSchedule($id)) {
            flash('error', 'Não foi possível excluir. A vaga possui oferta pendente.');
            redirect('agenda');
        }

        try {
            if ($schedule['status'] === 'agendado' && Appointment::hasActiveForSchedule($id)) {
                Appointment::cancelByScheduleAndCloseSlot($id);
                flash('success', 'Horário agendado excluído da disponibilidade. Avise o paciente e realoque a consulta em um novo horário.');
                redirect('agenda');
            }

            Schedule::delete($id);
            flash('success', 'Horário excluído com sucesso.');
        } catch (Throwable $exception) {
            flash('error', 'Não foi possível excluir este horário.');
        }

        redirect('agenda');
    }

    private function formData(string $title, ?array $schedule, string $action): array
    {
        return [
            'title' => $title,
            'schedule' => $schedule,
            'action' => $action,
            'doctors' => Doctor::active(),
            'specialties' => Specialty::active(),
            'units' => Unit::active(),
        ];
    }

    private function data(): array
    {
        return [
            'medico_id' => (int) ($_POST['medico_id'] ?? 0),
            'especialidade_id' => (int) ($_POST['especialidade_id'] ?? 0),
            'unidade_id' => (int) ($_POST['unidade_id'] ?? 0),
            'data_consulta' => trim($_POST['data_consulta'] ?? ''),
            'hora_inicio' => trim($_POST['hora_inicio'] ?? ''),
            'hora_fim' => trim($_POST['hora_fim'] ?? ''),
            'status' => $_POST['status'] ?? 'disponivel',
        ];
    }

    private function bulkData(): array
    {
        return [
            'medico_id' => (int) ($_POST['medico_id'] ?? 0),
            'especialidade_id' => (int) ($_POST['especialidade_id'] ?? 0),
            'unidade_id' => (int) ($_POST['unidade_id'] ?? 0),
            'data_inicio' => trim($_POST['data_inicio'] ?? ''),
            'data_fim' => trim($_POST['data_fim'] ?? ''),
            'hora_inicio' => trim($_POST['hora_inicio'] ?? ''),
            'hora_fim' => trim($_POST['hora_fim'] ?? ''),
            'duracao' => (int) ($_POST['duracao'] ?? 30),
            'dias_semana' => array_map('intval', $_POST['dias_semana'] ?? []),
        ];
    }

    private function validateScheduleData(array $data): void
    {
        if ($data['medico_id'] <= 0 || $data['especialidade_id'] <= 0 || $data['unidade_id'] <= 0) {
            throw new RuntimeException('Informe médico, especialidade e unidade.');
        }

        if ($data['data_consulta'] === '' || $data['hora_inicio'] === '' || $data['hora_fim'] === '') {
            throw new RuntimeException('Informe data, horário inicial e horário final.');
        }

        if ($data['data_consulta'] < date('Y-m-d')) {
            throw new RuntimeException('A data da agenda não pode estar no passado.');
        }

        if ($data['hora_fim'] <= $data['hora_inicio']) {
            throw new RuntimeException('O horário final deve ser maior que o horário inicial.');
        }

        if (!in_array($this->durationInMinutes($data['hora_inicio'], $data['hora_fim']), [30, 60], true)) {
            throw new RuntimeException('O horário deve ter duração de 30 ou 60 minutos.');
        }

        if (!Doctor::hasSpecialty($data['medico_id'], $data['especialidade_id'])) {
            throw new RuntimeException('A especialidade escolhida não está vinculada ao médico selecionado.');
        }
    }

    private function validateBulkData(array $data): void
    {
        if ($data['medico_id'] <= 0 || $data['especialidade_id'] <= 0 || $data['unidade_id'] <= 0) {
            throw new RuntimeException('Informe médico, especialidade e unidade.');
        }

        if ($data['data_inicio'] === '' || $data['data_fim'] === '' || $data['hora_inicio'] === '' || $data['hora_fim'] === '') {
            throw new RuntimeException('Informe período e faixa de horários.');
        }

        if ($data['data_inicio'] < date('Y-m-d')) {
            throw new RuntimeException('A data inicial não pode estar no passado.');
        }

        if ($data['data_fim'] < $data['data_inicio']) {
            throw new RuntimeException('A data final deve ser igual ou posterior a data inicial.');
        }

        $intervalDays = (new \DateTimeImmutable($data['data_inicio']))->diff(new \DateTimeImmutable($data['data_fim']))->days;

        if ($intervalDays > 180) {
            throw new RuntimeException('O período de geração não pode ultrapassar 180 dias.');
        }

        if ($data['hora_fim'] <= $data['hora_inicio']) {
            throw new RuntimeException('O horário final deve ser maior que o horário inicial.');
        }

        if (!in_array($data['duracao'], [30, 60], true)) {
            throw new RuntimeException('A duração deve ser de 30 ou 60 minutos.');
        }

        if (!$data['dias_semana']) {
            throw new RuntimeException('Selecione pelo menos um dia da semana.');
        }

        if (!Doctor::hasSpecialty($data['medico_id'], $data['especialidade_id'])) {
            throw new RuntimeException('A especialidade escolhida não está vinculada ao médico selecionado.');
        }
    }

    private function buildScheduleRows(array $data): array
    {
        $rows = [];
        $current = new \DateTimeImmutable($data['data_inicio']);
        $end = new \DateTimeImmutable($data['data_fim']);
        $duration = $data['duracao'] * 60;

        while ($current <= $end) {
            $weekDay = (int) $current->format('N');

            if (in_array($weekDay, $data['dias_semana'], true)) {
                $start = strtotime($current->format('Y-m-d') . ' ' . $data['hora_inicio']);
                $limit = strtotime($current->format('Y-m-d') . ' ' . $data['hora_fim']);

                while (($start + $duration) <= $limit) {
                    $rows[] = [
                        'medico_id' => $data['medico_id'],
                        'especialidade_id' => $data['especialidade_id'],
                        'unidade_id' => $data['unidade_id'],
                        'data_consulta' => $current->format('Y-m-d'),
                        'hora_inicio' => date('H:i:s', $start),
                        'hora_fim' => date('H:i:s', $start + $duration),
                        'status' => 'disponivel',
                    ];

                    $start += $duration;
                }
            }

            $current = $current->modify('+1 day');
        }

        if (!$rows) {
            throw new RuntimeException('Nenhum horário foi gerado com os parâmetros informados.');
        }

        return $rows;
    }

    private function durationInMinutes(string $start, string $end): int
    {
        return (int) ((strtotime($end) - strtotime($start)) / 60);
    }

    private function summary(array $schedules): array
    {
        $summary = [
            'total' => count($schedules),
            'disponivel' => 0,
            'agendado' => 0,
            'cancelado' => 0,
            'concluido' => 0,
        ];

        foreach ($schedules as $schedule) {
            if (isset($summary[$schedule['status']])) {
                $summary[$schedule['status']]++;
            }
        }

        return $summary;
    }

    private function groupByDate(array $schedules): array
    {
        $groups = [];

        foreach ($schedules as $schedule) {
            $date = $schedule['data_consulta'];

            if (!isset($groups[$date])) {
                $groups[$date] = [
                    'date' => $date,
                    'items' => [],
                    'summary' => [
                        'disponivel' => 0,
                        'agendado' => 0,
                        'cancelado' => 0,
                        'concluido' => 0,
                    ],
                ];
            }

            $groups[$date]['items'][] = $schedule;

            if (isset($groups[$date]['summary'][$schedule['status']])) {
                $groups[$date]['summary'][$schedule['status']]++;
            }
        }

        return $groups;
    }
}
