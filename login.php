<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';

iniciarSessao();
if (estaLogado()) {
    header('Location: ' . baseUrl('pages/dashboard.php'));
    exit;
}

$erro = $_GET['erro'] ?? '';
$basePrefix = getBasePath() === '' ? '' : rtrim(getBasePath(), '/') . '/';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Rateia+</title>
    <base href="<?= htmlspecialchars($basePrefix ?: '/') ?>">
    <link rel="stylesheet" href="<?= $basePrefix ?>tela1/consulta.css">
</head>
<body>

    <video autoplay muted loop class="video-bg">
        <source src="<?= $basePrefix ?>tela1/luz.mp4" type="video/mp4">
    </video>

    <nav class="navbar">
        <div class="logo">Rateia+</div>
        <ul class="menu">
            <li><a href="<?= $basePrefix ?>index.php">Início</a></li>
            <li><a href="<?= $basePrefix ?>tela1/consulta.html">Consultar</a></li>
            <li><a href="<?= $basePrefix ?>login.php">Login</a></li>
        </ul>
    </nav>

    <div class="login-container">
        <h2>Área do administrador</h2>
        <?php if ($erro === 'credenciais'): ?>
            <p class="erro-msg">E-mail ou senha incorretos.</p>
        <?php elseif ($erro === 'conexao'): ?>
            <p class="erro-msg">Erro ao conectar ao banco. Verifique config/database.php e se o MySQL está rodando.</p>
        <?php endif; ?>
        <form method="post" action="<?= $basePrefix ?>auth.php">
            <input type="email" name="email" placeholder="E-mail" required autofocus value="<?= htmlspecialchars($_GET['email'] ?? '') ?>">
            <input type="password" name="senha" placeholder="Senha" required>
            <button type="submit">Entrar</button>
        </form>
    </div>

</body>
</html>
