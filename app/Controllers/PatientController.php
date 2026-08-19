<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Patient;
use PDOException;
use RuntimeException;
use Throwable;

class PatientController extends Controller
{
    public function index(): void
    {
        $filters = [
            'q' => nullable($_GET['q'] ?? ''),
            'preferencial' => nullable($_GET['preferencial'] ?? ''),
        ];

        $this->view('patients/index', [
            'title' => 'Pacientes',
            'patients' => Patient::all($filters),
            'filters' => $filters,
        ]);
    }

    public function create(): void
    {
        $this->view('patients/form', [
            'title' => 'Novo Paciente',
            'patient' => null,
            'action' => 'pacientes/salvar',
        ]);
    }

    public function store(): void
    {
        verify_csrf();
        $_SESSION['_old'] = $_POST;

        try {
            Patient::create($this->data());
            unset($_SESSION['_old']);
            flash('success', 'Paciente cadastrado com sucesso.');
            redirect('pacientes');
        } catch (Throwable $exception) {
            flash('error', $exception instanceof PDOException ? 'Não foi possível salvar. Verifique se o CPF já foi cadastrado.' : $exception->getMessage());
            redirect('pacientes/novo');
        }
    }

    public function edit(): void
    {
        $patient = Patient::find((int) ($_GET['id'] ?? 0));

        if (!$patient) {
            flash('error', 'Paciente não encontrado.');
            redirect('pacientes');
        }

        $this->view('patients/form', [
            'title' => 'Editar Paciente',
            'patient' => $patient,
            'action' => 'pacientes/atualizar?id=' . $patient['id'],
        ]);
    }

    public function update(): void
    {
        verify_csrf();
        $id = (int) ($_GET['id'] ?? 0);
        $_SESSION['_old'] = $_POST;

        try {
            Patient::update($id, $this->data());
            unset($_SESSION['_old']);
            flash('success', 'Paciente atualizado com sucesso.');
            redirect('pacientes');
        } catch (Throwable $exception) {
            flash('error', $exception instanceof PDOException ? 'Não foi possível atualizar. Verifique os dados informados.' : $exception->getMessage());
            redirect('pacientes/editar?id=' . $id);
        }
    }

    public function destroy(): void
    {
        verify_csrf();

        try {
            Patient::delete((int) ($_POST['id'] ?? 0));
            flash('success', 'Paciente excluído com sucesso.');
        } catch (PDOException) {
            flash('error', 'Não foi possível excluir. O paciente pode estar vinculado a consultas ou fila.');
        }

        redirect('pacientes');
    }

    private function data(): array
    {
        $data = [
            'nome' => trim($_POST['nome'] ?? ''),
            'cpf' => format_cpf($_POST['cpf'] ?? ''),
            'email' => normalize_email($_POST['email'] ?? ''),
            'telefone' => format_phone($_POST['telefone'] ?? ''),
            'data_nascimento' => nullable($_POST['data_nascimento'] ?? ''),
            'preferencial' => isset($_POST['preferencial']) ? 1 : 0,
            'observacoes' => nullable($_POST['observacoes'] ?? ''),
        ];

        $this->validateContactData($data);

        return $data;
    }

    private function validateContactData(array $data): void
    {
        if ($data['cpf'] !== null && !is_valid_cpf($data['cpf'])) {
            throw new RuntimeException('Informe um CPF valido no formato 000.000.000-00.');
        }

        if ($data['telefone'] !== null && !is_valid_phone($data['telefone'])) {
            throw new RuntimeException('Informe um telefone valido com DDD.');
        }

        if (!is_valid_email_value($data['email'])) {
            throw new RuntimeException('Informe um e-mail valido.');
        }
    }
}
