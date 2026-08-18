<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Offer;
use App\Models\Schedule;
use App\Models\Specialty;
use RuntimeException;
use Throwable;

class PublicScheduleController extends Controller
{
    public function index(): void
    {
        $filters = [
            'data_consulta' => nullable($_GET['data_consulta'] ?? ''),
            'medico_id' => nullable($_GET['medico_id'] ?? ''),
            'especialidade_id' => nullable($_GET['especialidade_id'] ?? ''),
        ];

        $this->view('public_schedules/index', [
            'title' => 'Horarios Disponiveis',
            'filters' => $filters,
            'schedules' => Schedule::publicAvailable($filters),
            'specialties' => Specialty::active(),
            'doctors' => Doctor::active(),
        ]);
    }

    public function create(): void
    {
        $schedule = Schedule::findDetailed((int) ($_GET['agenda_id'] ?? 0));

        if (!$schedule || $schedule['status'] !== 'disponivel') {
            flash('error', 'Horario nao encontrado ou indisponivel.');
            redirect('horarios');
        }

        if (Offer::hasPendingForSchedule((int) $schedule['id'])) {
            flash('error', 'Horario indisponivel no momento.');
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
            $patientData = [
                'nome' => trim($_POST['nome'] ?? ''),
                'cpf' => nullable($_POST['cpf'] ?? ''),
                'email' => nullable($_POST['email'] ?? ''),
                'telefone' => nullable($_POST['telefone'] ?? ''),
                'data_nascimento' => nullable($_POST['data_nascimento'] ?? ''),
                'preferencial' => isset($_POST['preferencial']) ? 1 : 0,
                'observacoes' => 'Cadastro realizado pelo agendamento publico.',
            ];
            $this->validatePatientData($patientData);

            Appointment::createWithPatientData(
                $scheduleId,
                $patientData,
                nullable($_POST['observacoes'] ?? ''),
                'site'
            );

            unset($_SESSION['_old']);
            flash('success', 'Agendamento solicitado com sucesso. A consulta foi registrada na agenda.');
            redirect('horarios');
        } catch (Throwable $exception) {
            flash('error', $exception->getMessage() ?: 'Nao foi possivel concluir o agendamento. O horario pode ter sido ocupado.');
            redirect('agendar?agenda_id=' . $scheduleId);
        }
    }

    private function validatePatientData(array $data): void
    {
        if ($data['nome'] === '' || $data['telefone'] === null) {
            throw new RuntimeException('Informe nome e telefone para confirmar o agendamento.');
        }
    }
}
