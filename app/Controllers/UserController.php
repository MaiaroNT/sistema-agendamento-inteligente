<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Models\AdminUser;
use PDOException;
use RuntimeException;
use Throwable;

class UserController extends Controller
{
    public function index(): void
    {
        $filters = [
            'q' => nullable($_GET['q'] ?? ''),
            'perfil' => nullable($_GET['perfil'] ?? ''),
            'status' => nullable($_GET['status'] ?? ''),
        ];

        $this->view('users/index', [
            'title' => 'Usuários',
            'users' => AdminUser::all($filters),
            'filters' => $filters,
        ]);
    }

    public function create(): void
    {
        $this->view('users/form', [
            'title' => 'Novo Usuário',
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
            flash('success', 'Usuário cadastrado com sucesso.');
            redirect('usuarios');
        } catch (Throwable $exception) {
            flash('error', $exception instanceof PDOException ? 'Não foi possível salvar. Verifique se o e-mail já foi cadastrado.' : $exception->getMessage());
            redirect('usuarios/novo');
        }
    }

    public function edit(): void
    {
        $adminUser = AdminUser::find((int) ($_GET['id'] ?? 0));

        if (!$adminUser) {
            flash('error', 'Usuário não encontrado.');
            redirect('usuarios');
        }

        $this->view('users/form', [
            'title' => 'Editar Usuário',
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
            flash('success', 'Usuário atualizado com sucesso.');
            redirect('usuarios');
        } catch (Throwable $exception) {
            flash('error', $exception instanceof PDOException ? 'Não foi possível atualizar. Verifique os dados informados.' : $exception->getMessage());
            redirect('usuarios/editar?id=' . $id);
        }
    }

    public function destroy(): void
    {
        verify_csrf();
        $id = (int) ($_POST['id'] ?? 0);

        if ($id === (int) (Auth::user()['id'] ?? 0)) {
            flash('error', 'Você não pode excluir o próprio usuário logado.');
            redirect('usuarios');
        }

        try {
            AdminUser::delete($id);
            flash('success', 'Usuário excluído com sucesso.');
        } catch (PDOException) {
            flash('error', 'Não foi possível excluir. O usuário pode estar vinculado a registros.');
        }

        redirect('usuarios');
    }

    private function data(bool $passwordRequired): array
    {
        $password = trim($_POST['senha'] ?? '');

        if ($password === '' && $passwordRequired) {
            throw new RuntimeException('Informe uma senha para o novo usuário.');
        }

        if ($password !== '' && strlen($password) < 6) {
            throw new RuntimeException('A senha deve ter pelo menos 6 caracteres.');
        }

        $data = [
            'nome' => trim($_POST['nome'] ?? ''),
            'email' => normalize_email($_POST['email'] ?? '') ?? '',
            'senha' => $password !== '' ? password_hash($password, PASSWORD_DEFAULT) : '',
            'perfil' => $_POST['perfil'] ?? 'atendente',
            'status' => $_POST['status'] ?? 'ativo',
        ];

        if ($data['email'] === '' || !is_valid_email_value($data['email'])) {
            throw new RuntimeException('Informe um e-mail valido.');
        }

        return $data;
    }
}
