<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Specialty;
use PDOException;

class SpecialtyController extends Controller
{
    public function index(): void
    {
        $filters = [
            'q' => nullable($_GET['q'] ?? ''),
            'status' => nullable($_GET['status'] ?? ''),
        ];

        $this->view('specialties/index', [
            'title' => 'Especialidades',
            'specialties' => Specialty::all($filters),
            'filters' => $filters,
        ]);
    }

    public function create(): void
    {
        $this->view('specialties/form', [
            'title' => 'Nova Especialidade',
            'specialty' => null,
            'action' => 'especialidades/salvar',
        ]);
    }

    public function store(): void
    {
        verify_csrf();
        $_SESSION['_old'] = $_POST;

        try {
            Specialty::create($this->data());
            unset($_SESSION['_old']);
            flash('success', 'Especialidade cadastrada com sucesso.');
            redirect('especialidades');
        } catch (PDOException) {
            flash('error', 'Não foi possível salvar. Verifique se o nome já foi cadastrado.');
            redirect('especialidades/novo');
        }
    }

    public function edit(): void
    {
        $specialty = Specialty::find((int) ($_GET['id'] ?? 0));

        if (!$specialty) {
            flash('error', 'Especialidade não encontrada.');
            redirect('especialidades');
        }

        $this->view('specialties/form', [
            'title' => 'Editar Especialidade',
            'specialty' => $specialty,
            'action' => 'especialidades/atualizar?id=' . $specialty['id'],
        ]);
    }

    public function update(): void
    {
        verify_csrf();
        $id = (int) ($_GET['id'] ?? 0);
        $_SESSION['_old'] = $_POST;

        try {
            Specialty::update($id, $this->data());
            unset($_SESSION['_old']);
            flash('success', 'Especialidade atualizada com sucesso.');
            redirect('especialidades');
        } catch (PDOException) {
            flash('error', 'Não foi possível atualizar. Verifique os dados informados.');
            redirect('especialidades/editar?id=' . $id);
        }
    }

    public function destroy(): void
    {
        verify_csrf();

        try {
            Specialty::delete((int) ($_POST['id'] ?? 0));
            flash('success', 'Especialidade excluída com sucesso.');
        } catch (PDOException) {
            flash('error', 'Não foi possível excluir. A especialidade pode estar vinculada a médicos ou agendas.');
        }

        redirect('especialidades');
    }

    private function data(): array
    {
        return [
            'nome' => trim($_POST['nome'] ?? ''),
            'descricao' => nullable($_POST['descricao'] ?? ''),
            'status' => $_POST['status'] ?? 'ativo',
        ];
    }
}
