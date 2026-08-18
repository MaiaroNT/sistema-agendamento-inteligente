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
            flash('error', 'Horário não encontrado.');
            redirect('agenda');
        }

        if ($schedule['status'] !== 'disponivel') {
            flash('error', 'Este horário não está disponível para agendamento.');
            redirect('agenda');
        }

        if (Offer::hasPendingForSchedule((int) $schedule['id'])) {
            flash('error', 'Este horário possui uma oferta pendente para paciente da fila.');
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
            flash('error', 'Não foi possível marcar a consulta. Verifique se a vaga ainda está disponível.');
        }

        redirect('agenda');
    }

    public function cancel(): void
    {
        verify_csrf();

        try {
            $scheduleId = Appointment::cancelBySchedule((int) ($_POST['agenda_id'] ?? 0));
            $message = 'Consulta cancelada e vaga liberada para a agenda.';

            try {
                $offer = Offer::processSchedule($scheduleId);
                $type = ($offer['tipo'] ?? 'fila_espera') === 'antecipacao' ? 'antecipacao' : 'fila de espera';
                $message .= ' O sistema chamou ' . $offer['paciente'] . ' por ' . $type . '. Link: ' . url('oferta?token=' . $offer['token']);
                $message .= ' Aguardando resposta até ' . date('d/m/Y H:i', strtotime($offer['expira_em'])) . '.';
            } catch (Throwable) {
                $message .= ' Nenhum paciente compatível foi encontrado automaticamente.';
            }

            flash('success', $message);
        } catch (Throwable) {
            flash('error', 'Não foi possível cancelar a consulta.');
        }

        redirect('agenda');
    }

    public function complete(): void
    {
        verify_csrf();
        $this->finish('concluido', 'Consulta marcada como concluída.');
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
            flash('error', $exception->getMessage() ?: 'Não foi possível atualizar a consulta.');
        }

        redirect('agenda');
    }
}
