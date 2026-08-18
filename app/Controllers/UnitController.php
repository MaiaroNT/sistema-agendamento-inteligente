<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Unit;
use PDOException;
use RuntimeException;
use Throwable;

class UnitController extends Controller
{
    public function index(): void
    {
        $filters = [
            'q' => nullable($_GET['q'] ?? ''),
            'status' => nullable($_GET['status'] ?? ''),
        ];

        $this->view('units/index', [
            'title' => 'Unidades',
            'units' => Unit::all($filters),
            'filters' => $filters,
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
        } catch (Throwable $exception) {
            flash('error', $exception instanceof PDOException ? 'Não foi possível salvar a unidade.' : $exception->getMessage());
            redirect('unidades/novo');
        }
    }

    public function edit(): void
    {
        $unit = Unit::find((int) ($_GET['id'] ?? 0));

        if (!$unit) {
            flash('error', 'Unidade não encontrada.');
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
        } catch (Throwable $exception) {
            flash('error', $exception instanceof PDOException ? 'Não foi possível atualizar a unidade.' : $exception->getMessage());
            redirect('unidades/editar?id=' . $id);
        }
    }

    public function destroy(): void
    {
        verify_csrf();

        try {
            Unit::delete((int) ($_POST['id'] ?? 0));
            flash('success', 'Unidade excluída com sucesso.');
        } catch (PDOException) {
            flash('error', 'Não foi possível excluir. A unidade pode estar vinculada a agendas.');
        }

        redirect('unidades');
    }

    private function data(): array
    {
        $data = [
            'nome' => trim($_POST['nome'] ?? ''),
            'sala' => nullable($_POST['sala'] ?? ''),
            'endereco' => nullable($_POST['endereco'] ?? ''),
            'bairro' => nullable($_POST['bairro'] ?? ''),
            'cidade' => nullable($_POST['cidade'] ?? ''),
            'telefone' => format_phone($_POST['telefone'] ?? ''),
            'status' => $_POST['status'] ?? 'ativo',
        ];

        if ($data['telefone'] !== null && !is_valid_phone($data['telefone'])) {
            throw new RuntimeException('Informe um telefone valido com DDD.');
        }

        return $data;
    }
}
