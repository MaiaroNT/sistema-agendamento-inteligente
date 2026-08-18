<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Patient;
use PDOException;

class PatientController extends Controller
{
    public function index(): void
    {
        $this->view('patients/index', [
            'title' => 'Pacientes',
            'patients' => Patient::all(),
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
        } catch (PDOException) {
            flash('error', 'Nao foi possivel salvar. Verifique se o CPF ja foi cadastrado.');
            redirect('pacientes/novo');
        }
    }

    public function edit(): void
    {
        $patient = Patient::find((int) ($_GET['id'] ?? 0));

        if (!$patient) {
            flash('error', 'Paciente nao encontrado.');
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
        } catch (PDOException) {
            flash('error', 'Nao foi possivel atualizar. Verifique os dados informados.');
            redirect('pacientes/editar?id=' . $id);
        }
    }

    public function destroy(): void
    {
        verify_csrf();

        try {
            Patient::delete((int) ($_POST['id'] ?? 0));
            flash('success', 'Paciente excluido com sucesso.');
        } catch (PDOException) {
            flash('error', 'Nao foi possivel excluir. O paciente pode estar vinculado a consultas ou fila.');
        }

        redirect('pacientes');
    }

    private function data(): array
    {
        return [
            'nome' => trim($_POST['nome'] ?? ''),
            'cpf' => nullable($_POST['cpf'] ?? ''),
            'email' => nullable($_POST['email'] ?? ''),
            'telefone' => nullable($_POST['telefone'] ?? ''),
            'data_nascimento' => nullable($_POST['data_nascimento'] ?? ''),
            'preferencial' => isset($_POST['preferencial']) ? 1 : 0,
            'observacoes' => nullable($_POST['observacoes'] ?? ''),
        ];
    }
}
