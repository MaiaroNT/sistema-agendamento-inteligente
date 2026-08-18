<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Doctor;
use App\Models\Offer;
use App\Models\Patient;
use App\Models\Schedule;
use App\Models\Specialty;
use App\Models\Waitlist;
use RuntimeException;
use Throwable;

class WaitlistController extends Controller
{
    public function index(): void
    {
        $this->view('waitlist/index', [
            'title' => 'Fila de Espera',
            'items' => Waitlist::all(),
            'offers' => Offer::all(),
            'availableSchedules' => Schedule::availableForQueue(),
        ]);
    }

    public function create(): void
    {
        $this->view('waitlist/form', [
            'title' => 'Nova Entrada na Fila',
            'patients' => Patient::all(),
            'specialties' => Specialty::active(),
            'doctors' => Doctor::active(),
            'action' => 'fila-espera/salvar',
        ]);
    }

    public function store(): void
    {
        verify_csrf();
        $_SESSION['_old'] = $_POST;

        try {
            $data = $this->data();
            $this->validateWaitlistData($data);
            Waitlist::create($data);
            unset($_SESSION['_old']);
            flash('success', 'Paciente inserido na fila de espera.');
            redirect('fila-espera');
        } catch (Throwable $exception) {
            flash('error', $exception->getMessage() ?: 'Nao foi possivel inserir na fila. Verifique os dados informados.');
            redirect('fila-espera/novo');
        }
    }

    public function process(): void
    {
        verify_csrf();

        try {
            $offer = Offer::processSchedule((int) ($_POST['agenda_id'] ?? 0));
            flash('success', 'Oferta gerada para ' . $offer['paciente'] . '. Link publico: ' . url('oferta?token=' . $offer['token']));
        } catch (Throwable $exception) {
            flash('error', $exception->getMessage());
        }

        redirect('fila-espera');
    }

    public function cancel(): void
    {
        verify_csrf();

        try {
            Waitlist::cancel((int) ($_POST['id'] ?? 0));
            flash('success', 'Entrada removida da fila.');
        } catch (Throwable) {
            flash('error', 'Nao foi possivel cancelar a entrada na fila.');
        }

        redirect('fila-espera');
    }

    private function data(): array
    {
        return [
            'paciente_id' => (int) ($_POST['paciente_id'] ?? 0),
            'especialidade_id' => (int) ($_POST['especialidade_id'] ?? 0),
            'medico_id' => nullable($_POST['medico_id'] ?? ''),
            'data_desejada' => trim($_POST['data_desejada'] ?? ''),
            'hora_inicio' => nullable($_POST['hora_inicio'] ?? ''),
            'hora_fim' => nullable($_POST['hora_fim'] ?? ''),
            'aceita_outro_medico' => isset($_POST['aceita_outro_medico']) ? 1 : 0,
            'status' => 'aguardando',
            'prioridade_manual' => (int) ($_POST['prioridade_manual'] ?? 0),
        ];
    }

    private function validateWaitlistData(array $data): void
    {
        if ($data['paciente_id'] <= 0 || $data['especialidade_id'] <= 0 || $data['data_desejada'] === '') {
            throw new RuntimeException('Informe paciente, especialidade e data desejada.');
        }

        if ($data['data_desejada'] < date('Y-m-d')) {
            throw new RuntimeException('A data desejada nao pode estar no passado.');
        }

        if ($data['hora_inicio'] && $data['hora_fim'] && $data['hora_fim'] < $data['hora_inicio']) {
            throw new RuntimeException('A hora final da preferencia deve ser maior que a hora inicial.');
        }

        if ($data['medico_id'] && !Doctor::hasSpecialty((int) $data['medico_id'], (int) $data['especialidade_id'])) {
            throw new RuntimeException('O medico desejado nao atende a especialidade escolhida.');
        }
    }
}
