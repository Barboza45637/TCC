<?php

function iniciarSessao(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

function estaLogado(): bool
{
    iniciarSessao();
    return !empty($_SESSION['admin_id']);
}

function requireLogin(): void
{
    if (!estaLogado()) {
        header('Location: ' . baseUrl('pages/login.php'));
        exit;
    }
}

function logout(): void
{
    iniciarSessao();
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }
    session_destroy();
}

function baseUrl(string $path = ''): string
{
    if (!defined('BASE_PATH')) {
        define('BASE_PATH', getBasePath());
    }
    $base = BASE_PATH === '' ? '' : rtrim(BASE_PATH, '/');
    $path = ltrim($path, '/');
    return $base === '' ? '/' . $path : $base . '/' . $path;
}

function getBasePath(): string
{
    $script = $_SERVER['SCRIPT_NAME'] ?? '';
    if (strpos($script, '/pages/') !== false) {
        return rtrim(dirname($script, 2), '\\/');
    }
    $dir = rtrim(dirname($script), '\\/');
    return $dir === '' ? '' : $dir;
}

function url(string $path): string
{
    $host = ($_SERVER['HTTPS'] ?? '') === 'on' ? 'https' : 'http';
    $host .= '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost');
    return $host . baseUrl($path);
}
