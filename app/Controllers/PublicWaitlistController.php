<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Doctor;
use App\Models\Offer;
use App\Models\Patient;
use App\Models\Specialty;
use App\Models\Waitlist;
use RuntimeException;
use Throwable;

class PublicWaitlistController extends Controller
{
    public function create(): void
    {
        $this->view('public_waitlist/form', [
            'title' => 'Entrar na Fila de Espera',
            'specialties' => Specialty::active(),
            'doctors' => Doctor::active(),
        ]);
    }

    public function store(): void
    {
        verify_csrf();
        $_SESSION['_old'] = $_POST;

        try {
            $waitlistData = [
                'especialidade_id' => (int) ($_POST['especialidade_id'] ?? 0),
                'medico_id' => nullable($_POST['medico_id'] ?? ''),
                'data_desejada' => trim($_POST['data_desejada'] ?? ''),
                'hora_inicio' => nullable($_POST['hora_inicio'] ?? ''),
                'hora_fim' => nullable($_POST['hora_fim'] ?? ''),
                'aceita_outro_medico' => isset($_POST['aceita_outro_medico']) ? 1 : 0,
                'status' => 'aguardando',
                'prioridade_manual' => 0,
            ];
            $this->validateWaitlistData($waitlistData);

            $patientId = Patient::createAndReturnId([
                'nome' => trim($_POST['nome'] ?? ''),
                'cpf' => null,
                'email' => nullable($_POST['email'] ?? ''),
                'telefone' => nullable($_POST['telefone'] ?? ''),
                'data_nascimento' => nullable($_POST['data_nascimento'] ?? ''),
                'preferencial' => isset($_POST['preferencial']) ? 1 : 0,
                'observacoes' => 'Cadastro realizado pelo site publico.',
            ]);

            Waitlist::create($waitlistData + [
                'paciente_id' => $patientId,
            ]);

            unset($_SESSION['_old']);
            flash('success', 'Solicitacao registrada. A clinica entrara em contato quando houver oferta de vaga.');
            redirect('/');
        } catch (Throwable $exception) {
            flash('error', $exception->getMessage() ?: 'Nao foi possivel registrar a solicitacao. Confira os dados e tente novamente.');
            redirect('entrar-fila');
        }
    }

    public function offer(): void
    {
        $offer = Offer::findByToken(trim($_GET['token'] ?? ''));

        $this->view('public_waitlist/offer', [
            'title' => 'Oferta de Vaga',
            'offer' => $offer,
        ]);
    }

    public function acceptOffer(): void
    {
        verify_csrf();
        $token = trim($_POST['token'] ?? '');

        try {
            Offer::accept($token);
            flash('success', 'Vaga aceita. Sua consulta foi agendada automaticamente.');
        } catch (Throwable $exception) {
            flash('error', $exception->getMessage());
        }

        redirect('oferta?token=' . $token);
    }

    public function refuseOffer(): void
    {
        verify_csrf();
        $token = trim($_POST['token'] ?? '');

        try {
            Offer::refuse($token);
            flash('success', 'Oferta recusada. A vaga podera ser oferecida ao proximo paciente da fila.');
        } catch (Throwable $exception) {
            flash('error', $exception->getMessage());
        }

        redirect('oferta?token=' . $token);
    }

    private function validateWaitlistData(array $data): void
    {
        if (trim($_POST['nome'] ?? '') === '' || nullable($_POST['telefone'] ?? '') === null) {
            throw new RuntimeException('Informe nome e telefone para contato.');
        }

        if ($data['especialidade_id'] <= 0 || $data['data_desejada'] === '') {
            throw new RuntimeException('Informe especialidade e data desejada.');
        }

        if ($data['data_desejada'] < date('Y-m-d')) {
            throw new RuntimeException('A data desejada nao pode estar no passado.');
        }

        if ($data['hora_inicio'] && $data['hora_fim'] && $data['hora_fim'] < $data['hora_inicio']) {
            throw new RuntimeException('A hora final da preferencia deve ser maior que a hora inicial.');
        }

        if ($data['medico_id'] && !Doctor::hasSpecialty((int) $data['medico_id'], (int) $data['especialidade_id'])) {
            throw new RuntimeException('O medico escolhido nao atende a especialidade selecionada.');
        }
    }
}
