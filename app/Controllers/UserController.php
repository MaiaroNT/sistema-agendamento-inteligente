<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Models\AdminUser;
use PDOException;

class UserController extends Controller
{
    public function index(): void
    {
        $this->view('users/index', [
            'title' => 'Usuarios',
            'users' => AdminUser::all(),
        ]);
    }

    public function create(): void
    {
        $this->view('users/form', [
            'title' => 'Novo Usuario',
            'adminUser' => null,
            'action' => 'usuarios/salvar',
        ]);
    }

    public function store(): void
    {
        verify_csrf();
        $_SESSION['_old'] = $_POST;

        try {
            AdminUser::create($this->data(true));
            unset($_SESSION['_old']);
            flash('success', 'Usuario cadastrado com sucesso.');
            redirect('usuarios');
        } catch (PDOException) {
            flash('error', 'Nao foi possivel salvar. Verifique se o e-mail ja foi cadastrado.');
            redirect('usuarios/novo');
        }
    }

    public function edit(): void
    {
        $adminUser = AdminUser::find((int) ($_GET['id'] ?? 0));

        if (!$adminUser) {
            flash('error', 'Usuario nao encontrado.');
            redirect('usuarios');
        }

        $this->view('users/form', [
            'title' => 'Editar Usuario',
            'adminUser' => $adminUser,
            'action' => 'usuarios/atualizar?id=' . $adminUser['id'],
        ]);
    }

    public function update(): void
    {
        verify_csrf();
        $id = (int) ($_GET['id'] ?? 0);
        $_SESSION['_old'] = $_POST;

        try {
            AdminUser::update($id, $this->data(false));
            unset($_SESSION['_old']);
            flash('success', 'Usuario atualizado com sucesso.');
            redirect('usuarios');
        } catch (PDOException) {
            flash('error', 'Nao foi possivel atualizar. Verifique os dados informados.');
            redirect('usuarios/editar?id=' . $id);
        }
    }

    public function destroy(): void
    {
        verify_csrf();
        $id = (int) ($_POST['id'] ?? 0);

        if ($id === (int) (Auth::user()['id'] ?? 0)) {
            flash('error', 'Voce nao pode excluir o proprio usuario logado.');
            redirect('usuarios');
        }

        try {
            AdminUser::delete($id);
            flash('success', 'Usuario excluido com sucesso.');
        } catch (PDOException) {
            flash('error', 'Nao foi possivel excluir. O usuario pode estar vinculado a registros.');
        }

        redirect('usuarios');
    }

    private function data(bool $passwordRequired): array
    {
        $password = trim($_POST['senha'] ?? '');

        return [
            'nome' => trim($_POST['nome'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'senha' => $password !== '' ? password_hash($password, PASSWORD_DEFAULT) : ($passwordRequired ? password_hash('123456', PASSWORD_DEFAULT) : ''),
            'perfil' => $_POST['perfil'] ?? 'atendente',
            'status' => $_POST['status'] ?? 'ativo',
        ];
    }
}
