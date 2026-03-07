<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';

iniciarSessao();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . baseUrl('login.php'));
    exit;
}

$email = trim($_POST['email'] ?? '');
$senha = $_POST['senha'] ?? '';

if ($email === '' || $senha === '') {
    header('Location: ' . baseUrl('login.php?erro=credenciais'));
    exit;
}

try {
    $pdo = conectarBanco();
} catch (Throwable $e) {
    header('Location: ' . baseUrl('login.php?erro=conexao'));
    exit;
}

$stmt = $pdo->prepare('SELECT id, nome, senha FROM administradores WHERE email = ? AND ativo = 1');
$stmt->execute([$email]);
$admin = $stmt->fetch();

if (!$admin || !password_verify($senha, $admin['senha'])) {
    header('Location: ' . baseUrl('login.php?erro=credenciais&email=' . rawurlencode($email)));
    exit;
}

$_SESSION['admin_id'] = (int) $admin['id'];
$_SESSION['admin_nome'] = $admin['nome'];
header('Location: ' . baseUrl('pages/dashboard.php'));
exit;
