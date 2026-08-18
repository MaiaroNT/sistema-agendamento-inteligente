<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Unit;
use PDOException;

class UnitController extends Controller
{
    public function index(): void
    {
        $this->view('units/index', [
            'title' => 'Unidades',
            'units' => Unit::all(),
        ]);
    }

    public function create(): void
    {
        $this->view('units/form', [
            'title' => 'Nova Unidade',
            'unit' => null,
            'action' => 'unidades/salvar',
        ]);
    }

    public function store(): void
    {
        verify_csrf();
        $_SESSION['_old'] = $_POST;

        try {
            Unit::create($this->data());
            unset($_SESSION['_old']);
            flash('success', 'Unidade cadastrada com sucesso.');
            redirect('unidades');
        } catch (PDOException) {
            flash('error', 'Nao foi possivel salvar a unidade.');
            redirect('unidades/novo');
        }
    }

    public function edit(): void
    {
        $unit = Unit::find((int) ($_GET['id'] ?? 0));

        if (!$unit) {
            flash('error', 'Unidade nao encontrada.');
            redirect('unidades');
        }

        $this->view('units/form', [
            'title' => 'Editar Unidade',
            'unit' => $unit,
            'action' => 'unidades/atualizar?id=' . $unit['id'],
        ]);
    }

    public function update(): void
    {
        verify_csrf();
        $id = (int) ($_GET['id'] ?? 0);
        $_SESSION['_old'] = $_POST;

        try {
            Unit::update($id, $this->data());
            unset($_SESSION['_old']);
            flash('success', 'Unidade atualizada com sucesso.');
            redirect('unidades');
        } catch (PDOException) {
            flash('error', 'Nao foi possivel atualizar a unidade.');
            redirect('unidades/editar?id=' . $id);
        }
    }

    public function destroy(): void
    {
        verify_csrf();

        try {
            Unit::delete((int) ($_POST['id'] ?? 0));
            flash('success', 'Unidade excluida com sucesso.');
        } catch (PDOException) {
            flash('error', 'Nao foi possivel excluir. A unidade pode estar vinculada a agendas.');
        }

        redirect('unidades');
    }

    private function data(): array
    {
        return [
            'nome' => trim($_POST['nome'] ?? ''),
            'sala' => nullable($_POST['sala'] ?? ''),
            'endereco' => nullable($_POST['endereco'] ?? ''),
            'bairro' => nullable($_POST['bairro'] ?? ''),
            'cidade' => nullable($_POST['cidade'] ?? ''),
            'telefone' => nullable($_POST['telefone'] ?? ''),
            'status' => $_POST['status'] ?? 'ativo',
        ];
    }
}
