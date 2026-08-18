<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Doctor;
use App\Models\Offer;
use App\Models\Patient;
use App\Models\Specialty;
use App\Models\SystemLog;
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
                'data_limite' => nullable($_POST['data_limite'] ?? ''),
                'hora_inicio' => null,
                'hora_fim' => null,
                'aceita_outro_medico' => nullable($_POST['medico_id'] ?? '') === null || isset($_POST['aceita_outro_medico']) ? 1 : 0,
                'status' => 'aguardando',
                'prioridade_manual' => 0,
            ];
            $this->validateWaitlistData($waitlistData);

            $patientId = Patient::createAndReturnId([
                'nome' => trim($_POST['nome'] ?? ''),
                'cpf' => format_cpf($_POST['cpf'] ?? ''),
                'email' => normalize_email($_POST['email'] ?? ''),
                'telefone' => format_phone($_POST['telefone'] ?? ''),
                'data_nascimento' => nullable($_POST['data_nascimento'] ?? ''),
                'preferencial' => isset($_POST['preferencial']) ? 1 : 0,
                'observacoes' => $this->patientNotes(),
            ]);

            Waitlist::create($waitlistData + [
                'paciente_id' => $patientId,
            ]);

            unset($_SESSION['_old']);
            SystemLog::record(null, 'fila_publica', 'Paciente #' . $patientId . ' entrou na fila de espera pelo site.');
            flash('success', 'Solicitação registrada. A clínica entrará em contato quando houver oferta de vaga.');
            redirect('/');
        } catch (Throwable $exception) {
            flash('error', $exception->getMessage() ?: 'Não foi possível registrar a solicitação. Confira os dados e tente novamente.');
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
            SystemLog::record(null, 'oferta_aceita', 'Paciente aceitou uma oferta de vaga pelo link público.');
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
            SystemLog::record(null, 'oferta_recusada', 'Paciente recusou uma oferta de vaga pelo link público.');
            flash('success', 'Oferta recusada. A vaga poderá ser oferecida ao próximo paciente da fila.');
        } catch (Throwable $exception) {
            flash('error', $exception->getMessage());
        }

        redirect('oferta?token=' . $token);
    }

    private function validateWaitlistData(array $data): void
    {
        if (
            trim($_POST['nome'] ?? '') === ''
            || nullable($_POST['cpf'] ?? '') === null
            || nullable($_POST['telefone'] ?? '') === null
            || nullable($_POST['email'] ?? '') === null
            || nullable($_POST['data_nascimento'] ?? '') === null
        ) {
            throw new RuntimeException('Informe nome, CPF, telefone, e-mail e data de nascimento para entrar na fila.');
        }

        if (!is_valid_cpf($_POST['cpf'] ?? '')) {
            throw new RuntimeException('Informe um CPF válido no formato 000.000.000-00.');
        }

        if (!is_valid_phone($_POST['telefone'] ?? '')) {
            throw new RuntimeException('Informe um telefone válido com DDD.');
        }

        if (!is_valid_email_value($_POST['email'] ?? '')) {
            throw new RuntimeException('Informe um e-mail válido.');
        }

        if (isset($_POST['preferencial']) && nullable($_POST['motivo_preferencial'] ?? '') === null) {
            throw new RuntimeException('Informe o motivo do atendimento preferencial nas observações.');
        }

        if ($data['especialidade_id'] <= 0 || $data['data_desejada'] === '') {
            throw new RuntimeException('Informe especialidade e a data inicial desejada.');
        }

        if ($data['data_desejada'] < date('Y-m-d')) {
            throw new RuntimeException('A data inicial desejada não pode estar no passado.');
        }

        if ($data['data_limite'] !== null && $data['data_limite'] < $data['data_desejada']) {
            throw new RuntimeException('A data limite deve ser igual ou posterior à data inicial desejada.');
        }

        if ($data['medico_id'] && !Doctor::hasSpecialty((int) $data['medico_id'], (int) $data['especialidade_id'])) {
            throw new RuntimeException('O médico escolhido não atende à especialidade selecionada.');
        }
    }

    private function patientNotes(): string
    {
        $notes = 'Cadastro realizado pelo site público.';
        $reason = nullable($_POST['motivo_preferencial'] ?? '');

        if (isset($_POST['preferencial']) && $reason !== null) {
            $notes .= "\nPaciente declarou atendimento preferencial. Motivo: " . $reason;
        }

        return $notes;
    }
}
