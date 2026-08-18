<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Models\Appointment;
use App\Models\Offer;
use App\Models\Patient;
use App\Models\Schedule;
use Throwable;

class AppointmentController extends Controller
{
    public function create(): void
    {
        $schedule = Schedule::findDetailed((int) ($_GET['agenda_id'] ?? 0));

        if (!$schedule) {
            flash('error', 'Horario nao encontrado.');
            redirect('agenda');
        }

        if ($schedule['status'] !== 'disponivel') {
            flash('error', 'Este horario nao esta disponivel para agendamento.');
            redirect('agenda');
        }

        if (Offer::hasPendingForSchedule((int) $schedule['id'])) {
            flash('error', 'Este horario possui uma oferta pendente para paciente da fila.');
            redirect('agenda');
        }

        $this->view('appointments/form', [
            'title' => 'Marcar Consulta',
            'schedule' => $schedule,
            'patients' => Patient::all(),
        ]);
    }

    public function store(): void
    {
        verify_csrf();
        $scheduleId = (int) ($_POST['agenda_id'] ?? 0);

        try {
            Appointment::create(
                $scheduleId,
                (int) ($_POST['paciente_id'] ?? 0),
                (int) (Auth::user()['id'] ?? 0),
                nullable($_POST['observacoes'] ?? '')
            );

            flash('success', 'Consulta agendada com sucesso.');
        } catch (Throwable) {
            flash('error', 'Nao foi possivel marcar a consulta. Verifique se a vaga ainda esta disponivel.');
        }

        redirect('agenda');
    }

    public function cancel(): void
    {
        verify_csrf();

        try {
            Appointment::cancelBySchedule((int) ($_POST['agenda_id'] ?? 0));
            flash('success', 'Consulta cancelada e vaga liberada para a agenda.');
        } catch (Throwable) {
            flash('error', 'Nao foi possivel cancelar a consulta.');
        }

        redirect('agenda');
    }

    public function complete(): void
    {
        verify_csrf();
        $this->finish('concluido', 'Consulta marcada como concluida.');
    }

    public function noShow(): void
    {
        verify_csrf();
        $this->finish('faltou', 'Consulta marcada como falta.');
    }

    private function finish(string $status, string $successMessage): void
    {
        try {
            Appointment::finishBySchedule((int) ($_POST['agenda_id'] ?? 0), $status);
            flash('success', $successMessage);
        } catch (Throwable $exception) {
            flash('error', $exception->getMessage() ?: 'Nao foi possivel atualizar a consulta.');
        }

        redirect('agenda');
    }
}
