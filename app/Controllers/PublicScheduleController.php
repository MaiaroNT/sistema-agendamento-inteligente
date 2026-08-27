<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\AccessAttempt;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Offer;
use App\Models\Schedule;
use App\Models\Specialty;
use App\Models\SystemLog;
use App\Models\Unit;
use App\Models\Waitlist;
use RuntimeException;
use Throwable;

class PublicScheduleController extends Controller
{
    private const CPF_LOOKUP_MAX_ATTEMPTS = 20;
    private const CPF_LOOKUP_DECAY_MINUTES = 10;

    public function index(): void
    {
        $viewMode = ($_GET['visualizacao'] ?? 'proximos') === 'toda' ? 'toda' : 'proximos';

        $filters = [
            'data_consulta' => nullable($_GET['data_consulta'] ?? ''),
            'unidade_id' => nullable($_GET['unidade_id'] ?? ''),
            'medico_id' => nullable($_GET['medico_id'] ?? ''),
            'especialidade_id' => nullable($_GET['especialidade_id'] ?? ''),
        ];

        if ($viewMode === 'proximos' && !$filters['data_consulta']) {
            $filters['data_inicio'] = date('Y-m-d');
            $filters['data_fim'] = date('Y-m-d', strtotime('+6 days'));
        }

        $this->view('public_schedules/index', [
            'title' => 'Horários Disponíveis',
            'filters' => $filters,
            'viewMode' => $viewMode,
            'schedules' => Schedule::publicAvailable($filters),
            'units' => Unit::active(),
            'specialties' => Specialty::active(),
            'doctors' => Doctor::active(),
        ]);
    }

    public function create(): void
    {
        $schedule = Schedule::findDetailed((int) ($_GET['agenda_id'] ?? 0));

        if (!$schedule || $schedule['status'] !== 'disponivel') {
            flash('error', 'Horário não encontrado ou indisponível.');
            redirect('horarios');
        }

        if (Offer::hasPendingForSchedule((int) $schedule['id'])) {
            flash('error', 'Horário indisponível no momento.');
            redirect('horarios');
        }

        $this->view('public_schedules/form', [
            'title' => 'Solicitar Agendamento',
            'schedule' => $schedule,
        ]);
    }

    public function store(): void
    {
        verify_csrf();
        $_SESSION['_old'] = $_POST;
        $scheduleId = (int) ($_POST['agenda_id'] ?? 0);

        try {
            $appointmentNotes = nullable($_POST['observacoes'] ?? '');
            $patientData = [
                'nome' => trim($_POST['nome'] ?? ''),
                'cpf' => format_cpf($_POST['cpf'] ?? ''),
                'email' => normalize_email($_POST['email'] ?? ''),
                'telefone' => format_phone($_POST['telefone'] ?? ''),
                'data_nascimento' => nullable($_POST['data_nascimento'] ?? ''),
                'preferencial' => isset($_POST['preferencial']) ? 1 : 0,
                'observacoes' => $this->patientNotes('Cadastro realizado pelo agendamento público.'),
            ];
            $this->validatePatientData($patientData);
            $appointmentNotes = $this->appointmentNotesWithPreference($appointmentNotes);

            Appointment::createWithPatientData(
                $scheduleId,
                $patientData,
                $appointmentNotes,
                'site'
            );

            unset($_SESSION['_old']);
            SystemLog::record(null, 'agendamento_publico', 'Paciente solicitou agendamento pelo site para a agenda #' . $scheduleId . '.');
            flash('success', 'Agendamento confirmado. Use seu CPF para consultar ou cancelar a consulta pelo site.');
            redirect('minhas-consultas?cpf=' . urlencode((string) $patientData['cpf']));
        } catch (Throwable $exception) {
            flash('error', $exception->getMessage() ?: 'Não foi possível concluir o agendamento. O horário pode ter sido ocupado.');
            redirect('agendar?agenda_id=' . $scheduleId);
        }
    }

    public function myAppointments(): void
    {
        $cpf = format_cpf($_GET['cpf'] ?? '') ?? '';
        $blocked = $cpf !== '' && !$this->guardCpfLookup();

        if ($blocked) {
            $cpf = '';
        }

        $this->view('public_schedules/my_appointments', [
            'title' => 'Minhas Consultas',
            'cpf' => $cpf,
            'appointments' => !$blocked && $cpf !== '' && is_valid_cpf($cpf) ? Appointment::findByPatientCpf($cpf) : [],
            'waitlistItems' => !$blocked && $cpf !== '' && is_valid_cpf($cpf) ? Waitlist::findByPatientCpf($cpf) : [],
            'searched' => !$blocked && $cpf !== '',
        ]);
    }

    public function cancelMyAppointment(): void
    {
        verify_csrf();
        $cpf = format_cpf($_POST['cpf'] ?? '') ?? '';

        if (!$this->guardCpfLookup()) {
            redirect('minhas-consultas');
        }

        try {
            if (!is_valid_cpf($cpf)) {
                throw new RuntimeException('Informe um CPF válido.');
            }

            $scheduleId = Appointment::cancelByCpf((int) ($_POST['agendamento_id'] ?? 0), $cpf);
            $this->processReleasedSchedule($scheduleId);
            SystemLog::record(null, 'cancelamento_publico', 'Paciente cancelou consulta pelo CPF na agenda #' . $scheduleId . '.');
            flash('success', 'Consulta cancelada com sucesso. A vaga foi liberada e a clínica foi notificada para chamar o próximo paciente.');
        } catch (Throwable $exception) {
            flash('error', $exception->getMessage() ?: 'Não foi possível cancelar a consulta.');
        }

        redirect('minhas-consultas?cpf=' . urlencode($cpf));
    }

    public function cancelMyWaitlistEntry(): void
    {
        verify_csrf();
        $cpf = format_cpf($_POST['cpf'] ?? '') ?? '';

        if (!$this->guardCpfLookup()) {
            redirect('minhas-consultas');
        }

        try {
            if (!is_valid_cpf($cpf)) {
                throw new RuntimeException('Informe um CPF válido.');
            }

            $scheduleIds = Waitlist::cancelByCpf((int) ($_POST['fila_id'] ?? 0), $cpf);

            foreach ($scheduleIds as $scheduleId) {
                $this->processReleasedSchedule($scheduleId);
            }

            SystemLog::record(null, 'fila_cancelamento_publico', 'Paciente cancelou solicitação na fila pelo CPF.');
            flash('success', 'Solicitação removida da fila de espera.');
        } catch (Throwable $exception) {
            flash('error', $exception->getMessage() ?: 'Não foi possível cancelar a solicitação na fila.');
        }

        redirect('minhas-consultas?cpf=' . urlencode($cpf));
    }

    public function appointment(): void
    {
        $token = trim($_GET['token'] ?? '');

        $this->view('public_schedules/appointment', [
            'title' => 'Minha Consulta',
            'token' => $token,
            'appointment' => Appointment::findByCancellationToken($token),
        ]);
    }

    public function cancelAppointment(): void
    {
        verify_csrf();
        $token = trim($_POST['token'] ?? '');

        try {
            $scheduleId = Appointment::cancelByToken($token);
            $this->processReleasedSchedule($scheduleId);
            SystemLog::record(null, 'cancelamento_publico', 'Paciente cancelou consulta pelo link na agenda #' . $scheduleId . '.');
            flash('success', 'Consulta cancelada com sucesso. A vaga foi liberada e a clínica foi notificada para chamar o próximo paciente.');
        } catch (Throwable $exception) {
            flash('error', $exception->getMessage() ?: 'Não foi possível cancelar a consulta.');
        }

        redirect('minha-consulta?token=' . $token);
    }

    private function validatePatientData(array $data): void
    {
        if ($data['nome'] === '' || $data['cpf'] === null || $data['telefone'] === null || $data['email'] === null || $data['data_nascimento'] === null) {
            throw new RuntimeException('Informe nome, CPF, telefone, e-mail e data de nascimento para confirmar o agendamento.');
        }

        validate_contact_formats($data['cpf'], $data['telefone'], $data['email']);

        if ((int) $data['preferencial'] === 1 && nullable($_POST['motivo_preferencial'] ?? '') === null) {
            throw new RuntimeException('Informe o motivo do atendimento preferencial nas observações.');
        }
    }

    private function patientNotes(string $base): string
    {
        $reason = nullable($_POST['motivo_preferencial'] ?? '');

        if (!isset($_POST['preferencial']) || $reason === null) {
            return $base;
        }

        return $base . "\nPaciente declarou atendimento preferencial. Motivo: " . $reason;
    }

    private function appointmentNotesWithPreference(?string $notes): ?string
    {
        $reason = nullable($_POST['motivo_preferencial'] ?? '');

        if (!isset($_POST['preferencial']) || $reason === null) {
            return $notes;
        }

        $preferenceNote = 'Paciente declarou atendimento preferencial. Motivo: ' . $reason;

        return $notes ? $notes . "\n" . $preferenceNote : $preferenceNote;
    }

    private function guardCpfLookup(): bool
    {
        $key = 'cpf_lookup:' . client_ip();

        if (AccessAttempt::tooManyAttempts($key)) {
            flash('error', rate_limit_wait_message(AccessAttempt::secondsUntilAvailable($key)));
            return false;
        }

        AccessAttempt::hit($key, self::CPF_LOOKUP_MAX_ATTEMPTS, self::CPF_LOOKUP_DECAY_MINUTES);

        return true;
    }

    private function processReleasedSchedule(int $scheduleId): void
    {
        try {
            $offer = Offer::processSchedule($scheduleId);
            $type = strtolower(offer_type_label($offer['tipo'] ?? 'fila_espera'));
            SystemLog::record(null, 'fila_chamada_automatica', 'Cancelamento público acionou oferta de ' . $type . ' para ' . $offer['paciente'] . ' na agenda #' . $scheduleId . '.');
        } catch (Throwable) {
            // A equipe acompanha pelo painel quando não há paciente compatível.
        }
    }
}
