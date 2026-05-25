<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
 
iniciarSessao();
 
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . baseUrl('index.php#login'));
    exit;
}
 
$email = trim($_POST['email'] ?? '');
$senha = $_POST['senha'] ?? '';
 
if ($email === '' || $senha === '') {
    header('Location: ' . baseUrl('index.php?erro=credenciais#login'));
    exit;
}
 
try {
    $pdo = conectarBanco();
} catch (Throwable $e) {
    header('Location: ' . baseUrl('index.php?erro=conexao#login'));
    exit;
}
 
$stmt = $pdo->prepare('SELECT id, nome, senha FROM administradores WHERE email = ? AND ativo = 1');
$stmt->execute([$email]);
$admin = $stmt->fetch();
 
if (!$admin || !password_verify($senha, $admin['senha'])) {
    header('Location: ' . baseUrl('index.php?erro=credenciais&email=' . rawurlencode($email) . '#login'));
    exit;
}
 
$_SESSION['admin_id']   = (int) $admin['id'];
$_SESSION['admin_nome'] = $admin['nome'];
header('Location: ' . baseUrl('pages/dashboard.php'));
exit;