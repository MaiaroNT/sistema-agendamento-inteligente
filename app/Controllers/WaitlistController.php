<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Models\Doctor;
use App\Models\Offer;
use App\Models\Patient;
use App\Models\Specialty;
use App\Models\SystemLog;
use App\Models\Waitlist;
use RuntimeException;
use Throwable;

class WaitlistController extends Controller
{
    public function index(): void
    {
        $offers = Offer::all();
        $filters = [
            'q' => nullable($_GET['q'] ?? ''),
            'status' => nullable($_GET['status'] ?? ''),
            'especialidade_id' => nullable($_GET['especialidade_id'] ?? ''),
            'medico_id' => nullable($_GET['medico_id'] ?? ''),
            'preferencial' => nullable($_GET['preferencial'] ?? ''),
            'data_inicio' => nullable($_GET['data_inicio'] ?? ''),
            'data_fim' => nullable($_GET['data_fim'] ?? ''),
        ];

        $this->view('waitlist/index', [
            'title' => 'Fila de Espera',
            'items' => Waitlist::all($filters),
            'filters' => $filters,
            'specialties' => Specialty::active(),
            'doctors' => Doctor::active(),
            'pendingOffers' => $this->pendingOffers($offers),
            'closedOffers' => $this->closedOffers($offers),
            'offerSummary' => $this->offerSummary($offers),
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
            SystemLog::record((int) (Auth::user()['id'] ?? 0), 'fila_cadastro', 'Paciente #' . $data['paciente_id'] . ' inserido na fila de espera pela equipe.');
            flash('success', 'Paciente inserido na fila de espera.');
            redirect('fila-espera');
        } catch (Throwable $exception) {
            flash('error', $exception->getMessage() ?: 'Não foi possível inserir na fila. Verifique os dados informados.');
            redirect('fila-espera/novo');
        }
    }

    public function process(): void
    {
        verify_csrf();

        try {
            $offer = Offer::processSchedule((int) ($_POST['agenda_id'] ?? 0));
            $type = strtolower(offer_type_label($offer['tipo'] ?? 'fila_espera'));
            SystemLog::record((int) (Auth::user()['id'] ?? 0), 'fila_chamada', 'Oferta de ' . $type . ' gerada para ' . $offer['paciente'] . ' na agenda #' . (int) ($_POST['agenda_id'] ?? 0) . '.');
            flash('success', 'Oferta de ' . $type . ' gerada para ' . $offer['paciente'] . '. Link público: ' . url('oferta?token=' . $offer['token']));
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
            SystemLog::record((int) (Auth::user()['id'] ?? 0), 'fila_cancelamento', 'Entrada #' . (int) ($_POST['id'] ?? 0) . ' removida da fila pela equipe.');
            flash('success', 'Entrada removida da fila.');
        } catch (Throwable) {
            flash('error', 'Não foi possível cancelar a entrada na fila.');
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
            'data_limite' => nullable($_POST['data_limite'] ?? ''),
            'hora_inicio' => null,
            'hora_fim' => null,
            'aceita_outro_medico' => nullable($_POST['medico_id'] ?? '') === null || isset($_POST['aceita_outro_medico']) ? 1 : 0,
            'status' => 'aguardando',
            'prioridade_manual' => (int) ($_POST['prioridade_manual'] ?? 0),
        ];
    }

    private function validateWaitlistData(array $data): void
    {
        if ($data['paciente_id'] <= 0 || $data['especialidade_id'] <= 0 || $data['data_desejada'] === '') {
            throw new RuntimeException('Informe paciente, especialidade e a data inicial desejada.');
        }

        if ($data['data_desejada'] < date('Y-m-d')) {
            throw new RuntimeException('A data inicial desejada não pode estar no passado.');
        }

        if ($data['data_limite'] !== null && $data['data_limite'] < $data['data_desejada']) {
            throw new RuntimeException('A data limite deve ser igual ou posterior à data inicial desejada.');
        }

        if ($data['medico_id'] && !Doctor::hasSpecialty((int) $data['medico_id'], (int) $data['especialidade_id'])) {
            throw new RuntimeException('O médico desejado não atende à especialidade escolhida.');
        }
    }

    private function pendingOffers(array $offers): array
    {
        return array_values(array_filter($offers, fn (array $offer): bool => ($offer['status'] ?? '') === 'pendente'));
    }

    private function closedOffers(array $offers): array
    {
        return array_values(array_filter($offers, fn (array $offer): bool => ($offer['status'] ?? '') !== 'pendente'));
    }

    private function offerSummary(array $offers): array
    {
        $summary = [
            'pendente' => 0,
            'aceita' => 0,
            'recusada' => 0,
            'expirada' => 0,
        ];

        foreach ($offers as $offer) {
            $status = $offer['status'] ?? '';

            if (isset($summary[$status])) {
                $summary[$status]++;
            }
        }

        return $summary;
    }
}
