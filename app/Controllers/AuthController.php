<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Models\SystemLog;

class AuthController extends Controller
{
    public function showLogin(): void
    {
        $this->view('auth/login', [
            'title' => 'Entrar no Painel',
        ], 'layouts/guest');
    }

    public function login(): void
    {
        verify_csrf();

        $email = trim($_POST['email'] ?? '');
        $password = $_POST['senha'] ?? '';
        $_SESSION['_old'] = ['email' => $email];

        if (Auth::attempt($email, $password)) {
            SystemLog::record((int) (Auth::user()['id'] ?? 0), 'login', 'Usuário acessou o painel administrativo.');
            unset($_SESSION['_old']);
            redirect('painel');
        }

        flash('error', 'E-mail ou senha invalidos.');
        redirect('login');
    }

    public function logout(): void
    {
        verify_csrf();
        SystemLog::record((int) (Auth::user()['id'] ?? 0), 'logout', 'Usuário saiu do painel administrativo.');
        Auth::logout();
        redirect('login');
    }
}
