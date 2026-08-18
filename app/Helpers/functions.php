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
        'cancelado', 'recusada', 'expirada', 'inativo' => 'text-bg-danger',
        'concluido' => 'text-bg-primary',
        'faltou' => 'text-bg-dark',
        default => 'text-bg-secondary',
    };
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
