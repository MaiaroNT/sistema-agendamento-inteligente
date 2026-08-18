<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Models\AccessAttempt;
use App\Models\SystemLog;

class AuthController extends Controller
{
    private const MAX_ATTEMPTS = 5;
    private const DECAY_MINUTES = 15;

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
        $key = 'login:' . client_ip() . ':' . strtolower($email);

        if (AccessAttempt::tooManyAttempts($key)) {
            flash('error', rate_limit_wait_message(AccessAttempt::secondsUntilAvailable($key)));
            redirect('login');
        }

        if (Auth::attempt($email, $password)) {
            AccessAttempt::clear($key);
            SystemLog::record((int) (Auth::user()['id'] ?? 0), 'login', 'Usuário acessou o painel administrativo.');
            unset($_SESSION['_old']);
            redirect('painel');
        }

        AccessAttempt::hit($key, self::MAX_ATTEMPTS, self::DECAY_MINUTES);

        if (AccessAttempt::tooManyAttempts($key)) {
            SystemLog::record(null, 'login_bloqueado', 'Bloqueio temporário por excesso de tentativas de login para ' . $email . '.');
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
