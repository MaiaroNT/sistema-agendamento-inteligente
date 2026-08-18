<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Doctor;
use App\Models\Specialty;
use PDOException;
use RuntimeException;
use Throwable;

class DoctorController extends Controller
{
    public function index(): void
    {
        $filters = [
            'q' => nullable($_GET['q'] ?? ''),
            'status' => nullable($_GET['status'] ?? ''),
            'especialidade_id' => nullable($_GET['especialidade_id'] ?? ''),
        ];

        $this->view('doctors/index', [
            'title' => 'Médicos',
            'doctors' => Doctor::all($filters),
            'specialties' => Specialty::active(),
            'filters' => $filters,
        ]);
    }

    public function create(): void
    {
        $this->view('doctors/form', [
            'title' => 'Novo Médico',
            'doctor' => null,
            'selectedSpecialties' => [],
            'specialties' => Specialty::active(),
            'action' => 'medicos/salvar',
        ]);
    }

    public function store(): void
    {
        verify_csrf();
        $_SESSION['_old'] = $_POST;

        try {
            $specialtyIds = $_POST['especialidades'] ?? [];
            $this->validateSpecialties($specialtyIds);
            Doctor::create($this->data(), $specialtyIds);
            unset($_SESSION['_old']);
            flash('success', 'Médico cadastrado com sucesso.');
            redirect('medicos');
        } catch (Throwable $exception) {
            flash('error', $exception instanceof PDOException ? 'Não foi possível salvar. Verifique CRM e especialidades.' : $exception->getMessage());
            redirect('medicos/novo');
        }
    }

    public function edit(): void
    {
        $doctor = Doctor::find((int) ($_GET['id'] ?? 0));

        if (!$doctor) {
            flash('error', 'Médico não encontrado.');
            redirect('medicos');
        }

        $this->view('doctors/form', [
            'title' => 'Editar Médico',
            'doctor' => $doctor,
            'selectedSpecialties' => Doctor::specialtyIds((int) $doctor['id']),
            'specialties' => Specialty::active(),
            'action' => 'medicos/atualizar?id=' . $doctor['id'],
        ]);
    }

    public function update(): void
    {
        verify_csrf();
        $id = (int) ($_GET['id'] ?? 0);
        $_SESSION['_old'] = $_POST;

        try {
            $specialtyIds = $_POST['especialidades'] ?? [];
            $this->validateSpecialties($specialtyIds);
            Doctor::update($id, $this->data(), $specialtyIds);
            unset($_SESSION['_old']);
            flash('success', 'Médico atualizado com sucesso.');
            redirect('medicos');
        } catch (Throwable $exception) {
            flash('error', $exception instanceof PDOException ? 'Não foi possível atualizar. Verifique CRM e especialidades.' : $exception->getMessage());
            redirect('medicos/editar?id=' . $id);
        }
    }

    public function destroy(): void
    {
        verify_csrf();

        try {
            Doctor::delete((int) ($_POST['id'] ?? 0));
            flash('success', 'Médico excluído com sucesso.');
        } catch (PDOException) {
            flash('error', 'Não foi possível excluir. O médico pode estar vinculado a agendas.');
        }

        redirect('medicos');
    }

    private function data(): array
    {
        $data = [
            'nome' => trim($_POST['nome'] ?? ''),
            'crm' => trim($_POST['crm'] ?? ''),
            'email' => normalize_email($_POST['email'] ?? ''),
            'telefone' => format_phone($_POST['telefone'] ?? ''),
            'status' => $_POST['status'] ?? 'ativo',
        ];

        if (!is_valid_email_value($data['email'])) {
            throw new RuntimeException('Informe um e-mail valido.');
        }

        if ($data['telefone'] !== null && !is_valid_phone($data['telefone'])) {
            throw new RuntimeException('Informe um telefone valido com DDD.');
        }

        return $data;
    }

    private function validateSpecialties(array $specialtyIds): void
    {
        $specialtyIds = array_filter(array_map('intval', $specialtyIds));

        if (!$specialtyIds) {
            throw new RuntimeException('Selecione pelo menos uma especialidade para o médico.');
        }
    }
}
