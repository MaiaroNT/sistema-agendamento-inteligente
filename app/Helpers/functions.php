<?php

function url(string $path = ''): string
{
    $base = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
    $base = $base === '/' ? '' : $base;

    return $base . '/' . ltrim($path, '/');
}

function redirect(string $path): never
{
    header('Location: ' . url($path));
    exit;
}

function old(string $key, mixed $default = ''): mixed
{
    return $_SESSION['_old'][$key] ?? $default;
}

function flash(string $key, ?string $message = null): ?string
{
    if ($message !== null) {
        $_SESSION['_flash'][$key] = $message;
        return null;
    }

    $value = $_SESSION['_flash'][$key] ?? null;
    unset($_SESSION['_flash'][$key]);

    return $value;
}

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function nullable(mixed $value): ?string
{
    $value = trim((string) $value);

    return $value === '' ? null : $value;
}

function only_digits(mixed $value): string
{
    return preg_replace('/\D+/', '', (string) $value) ?? '';
}

function format_cpf(mixed $value): ?string
{
    $digits = only_digits($value);

    if ($digits === '') {
        return null;
    }

    return preg_replace('/(\d{3})(\d{3})(\d{3})(\d{2})/', '$1.$2.$3-$4', $digits);
}

function is_valid_cpf(mixed $value): bool
{
    $cpf = only_digits($value);

    return strlen($cpf) === 11;
}

function is_valid_cpf_checksum(mixed $value): bool
{
    $cpf = only_digits($value);

    if (strlen($cpf) !== 11 || preg_match('/^(\d)\1{10}$/', $cpf) === 1) {
        return false;
    }

    for ($position = 9; $position <= 10; $position++) {
        $sum = 0;

        for ($i = 0; $i < $position; $i++) {
            $sum += ((int) $cpf[$i]) * (($position + 1) - $i);
        }

        $checkDigit = ($sum * 10) % 11;
        $checkDigit = $checkDigit === 10 ? 0 : $checkDigit;

        if ($checkDigit !== (int) $cpf[$position]) {
            return false;
        }
    }

    return true;
}

function format_phone(mixed $value): ?string
{
    $digits = only_digits($value);

    if ($digits === '') {
        return null;
    }

    if (strlen($digits) === 10) {
        return preg_replace('/(\d{2})(\d{4})(\d{4})/', '($1) $2-$3', $digits);
    }

    if (strlen($digits) === 11) {
        return preg_replace('/(\d{2})(\d{5})(\d{4})/', '($1) $2-$3', $digits);
    }

    return (string) $value;
}

function is_valid_phone(mixed $value): bool
{
    $digits = only_digits($value);

    return in_array(strlen($digits), [10, 11], true) && !preg_match('/^(\d)\1+$/', $digits);
}

function normalize_email(mixed $value): ?string
{
    $email = nullable($value);

    return $email === null ? null : strtolower($email);
}

function is_valid_email_value(mixed $value): bool
{
    $email = nullable($value);

    return $email === null || filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

function validate_contact_formats(?string $cpf, ?string $telefone, ?string $email): void
{
    if (!is_valid_cpf_checksum($cpf)) {
        throw new RuntimeException('Informe um CPF válido no formato 000.000.000-00.');
    }

    if (!is_valid_phone($telefone)) {
        throw new RuntimeException('Informe um telefone válido com DDD.');
    }

    if (!is_valid_email_value($email)) {
        throw new RuntimeException('Informe um e-mail válido.');
    }
}

function active_route(string $path): string
{
    $current = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '', '/');
    $target = trim(url($path), '/');

    return ($current === $target || str_starts_with($current, $target . '/')) ? 'active' : '';
}

function status_badge_class(string $status): string
{
    return match ($status) {
        'disponivel', 'ativo', 'agendado', 'aceita' => 'text-bg-success',
        'pendente', 'ofertado', 'aguardando' => 'text-bg-warning',
        'cancelado', 'recusado', 'recusada', 'expirado', 'expirada', 'vencido', 'inativo' => 'text-bg-danger',
        'concluido' => 'text-bg-primary',
        'faltou' => 'text-bg-dark',
        default => 'text-bg-secondary',
    };
}

function status_label(?string $status): string
{
    return match ($status) {
        'disponivel' => 'Disponível',
        'ativo' => 'Ativo',
        'inativo' => 'Inativo',
        'agendado' => 'Agendado',
        'cancelado' => 'Cancelado',
        'recusado' => 'Recusado',
        'expirado' => 'Expirado',
        'vencido' => 'Vencido',
        'concluido' => 'Concluído',
        'faltou' => 'Faltou',
        'pendente' => 'Pendente',
        'aguardando' => 'Aguardando',
        'ofertado' => 'Ofertado',
        'aceita' => 'Aceita',
        'recusada' => 'Recusada',
        'expirada' => 'Expirada',
        default => $status ? ucfirst($status) : '-',
    };
}

function offer_type_label(?string $type): string
{
    return match ($type) {
        'antecipacao' => 'Antecipação',
        'fila_espera' => 'Fila de espera',
        default => $type ? ucfirst($type) : '-',
    };
}

function origin_label(?string $origin): string
{
    return match ($origin) {
        'painel' => 'Painel',
        'site' => 'Site',
        'fila' => 'Fila',
        default => $origin ? ucfirst($origin) : '-',
    };
}

function system_action_label(?string $action): string
{
    return match ($action) {
        'login' => 'Login',
        'login_bloqueado' => 'Login bloqueado por excesso de tentativas',
        'logout' => 'Logout',
        'agendamento_criado' => 'Agendamento criado',
        'agendamento_publico' => 'Agendamento público',
        'consulta_cancelada' => 'Consulta cancelada',
        'cancelamento_publico' => 'Cancelamento público',
        'consulta_concluido' => 'Consulta concluída',
        'consulta_faltou' => 'Falta registrada',
        'fila_cadastro' => 'Cadastro na fila',
        'fila_publica' => 'Entrada pública na fila',
        'fila_chamada' => 'Chamada manual da fila',
        'fila_chamada_automatica' => 'Chamada automática da fila',
        'fila_cancelamento' => 'Remoção da fila',
        'fila_cancelamento_publico' => 'Cancelamento público da fila',
        'oferta_aceita' => 'Oferta aceita',
        'oferta_recusada' => 'Oferta recusada',
        'email_oferta_enviado' => 'E-mail de oferta enviado',
        'email_oferta_falhou' => 'Falha no envio de e-mail',
        'erro_sistema' => 'Erro do sistema',
        default => $action ? str_replace('_', ' ', ucfirst($action)) : '-',
    };
}

function csv_safe_value(mixed $value): mixed
{
    if (!is_string($value) || $value === '') {
        return $value;
    }

    if (in_array($value[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
        return "'" . $value;
    }

    return $value;
}

function csrf_token(): string
{
    if (empty($_SESSION['_csrf'])) {
        $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['_csrf'];
}

function verify_csrf(): void
{
    $token = $_POST['_csrf'] ?? '';

    if (!hash_equals($_SESSION['_csrf'] ?? '', $token)) {
        http_response_code(419);
        exit('Sessao expirada. Volte e tente novamente.');
    }
}

function client_ip(): string
{
    return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
}

function rate_limit_wait_message(int $seconds): string
{
    $minutes = max(1, (int) ceil($seconds / 60));

    return 'Muitas tentativas. Aguarde ' . $minutes . ' minuto' . ($minutes > 1 ? 's' : '') . ' e tente novamente.';
}
