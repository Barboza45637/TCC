<?php
/**
 * cadastro_action.php
 * Processa o formulário de cadastro de novo administrador.
 * Todos os redirecionamentos apontam para index.php (página única).
 */
 
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
 
iniciarSessao();
 
// Só aceita POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . baseUrl('index.php#cadastro'));
    exit;
}
 
$nome          = trim($_POST['nome']          ?? '');
$email         = trim($_POST['email']         ?? '');
$senha         = $_POST['senha']              ?? '';
$senhaConfirma = $_POST['senha_confirma']     ?? '';
 
// ── Validações ────────────────────────────────────────────────────────────
if ($nome === '' || $email === '' || $senha === '') {
    header('Location: ' . baseUrl('index.php?erro=campos_obrigatorios&nome=' . rawurlencode($nome) . '&email=' . rawurlencode($email) . '#cadastro'));
    exit;
}
 
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header('Location: ' . baseUrl('index.php?erro=campos_obrigatorios&nome=' . rawurlencode($nome) . '&email=' . rawurlencode($email) . '#cadastro'));
    exit;
}
 
if ($senha !== $senhaConfirma) {
    header('Location: ' . baseUrl('index.php?erro=senhas_diferentes&nome=' . rawurlencode($nome) . '&email=' . rawurlencode($email) . '#cadastro'));
    exit;
}
 
if (strlen($senha) < 8) {
    header('Location: ' . baseUrl('index.php?erro=campos_obrigatorios&nome=' . rawurlencode($nome) . '&email=' . rawurlencode($email) . '#cadastro'));
    exit;
}
 
// ── Conexão ───────────────────────────────────────────────────────────────
try {
    $pdo = conectarBanco();
} catch (Throwable $e) {
    header('Location: ' . baseUrl('index.php?erro=conexao#cadastro'));
    exit;
}
 
// ── Verifica se e-mail já existe ──────────────────────────────────────────
$stmt = $pdo->prepare('SELECT id FROM administradores WHERE email = ?');
$stmt->execute([$email]);
if ($stmt->fetch()) {
    header('Location: ' . baseUrl('index.php?erro=email_existente&nome=' . rawurlencode($nome) . '&email=' . rawurlencode($email) . '#cadastro'));
    exit;
}
 
// ── Insere novo administrador ─────────────────────────────────────────────
$senhaHash = password_hash($senha, PASSWORD_BCRYPT);

$pdo->prepare('INSERT INTO administradores (nome, email, senha, ativo) VALUES (?, ?, ?, 1)')
    ->execute([$nome, $email, $senhaHash]);

$adminId = (int) $pdo->lastInsertId();

// ── Login automático ──────────────────────────────────────────────────────
$_SESSION['admin_id'] = $adminId;
$_SESSION['admin_nome'] = $nome;

// ── Sucesso: redireciona para criar condomínio ────────────────────────────
header('Location: ' . baseUrl('pages/condominios.php?acao=novo'));
exit;