<?php

function base_url(string $path = ''): string
{
    $base = $GLOBALS['APP_BASE_URL'] ?? '/PatientBookingPlatform/public';
    $path = ltrim($path, '/');
    return $path ? $base . '/' . $path : $base;
}

function asset(string $path): string
{
    return base_url('assets/' . ltrim($path, '/'));
}

function sanitize(string $value): string
{
    return htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
}

function redirect(string $url, int $code = 302): void
{
    header('Location: ' . $url, true, $code);
    exit;
}

function flash_get(string $key)
{
    $k = 'flash_' . $key;
    if (isset($_SESSION[$k])) {
        $v = $_SESSION[$k];
        unset($_SESSION[$k]);
        return $v;
    }
    return null;
}

function flash_set(string $key, $value): void
{
    $_SESSION['flash_' . $key] = $value;
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . sanitize(csrf_token()) . '">';
}

function csrf_verify(): bool
{
    $token = $_POST['csrf_token'] ?? '';
    return !empty($token) && hash_equals($_SESSION['csrf_token'] ?? '', $token);
}

function auth_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function auth_role(): ?string
{
    return $_SESSION['user']['role'] ?? null;
}

function auth_id(): ?int
{
    return isset($_SESSION['user']['id']) ? (int) $_SESSION['user']['id'] : null;
}

function is_guest(): bool
{
    return empty($_SESSION['user']);
}

function require_guest(): void
{
    if (!is_guest()) {
        $role = auth_role();
        $url = $role === 'admin' ? base_url('admin') : ($role === 'doctor' ? base_url('doctor') : base_url('patient'));
        redirect($url);
    }
}

function require_auth(?string $role = null): void
{
    if (is_guest()) {
        flash_set('error', 'Please log in.');
        redirect(base_url('login'));
    }
    if ($role !== null && auth_role() !== $role) {
        flash_set('error', 'Access denied.');
        redirect(base_url());
    }
}
