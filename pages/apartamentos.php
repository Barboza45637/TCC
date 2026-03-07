<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

iniciarSessao();
requireLogin();

$condominioId = isset($_GET['condominio_id']) ? (int) $_GET['condominio_id'] : 0;
if (!$condominioId) {
    header('Location: dashboard.php');
    exit;
}

$pdo = conectarBanco();
$stmt = $pdo->prepare('SELECT id, nome FROM condominios WHERE id = ?');
$stmt->execute([$condominioId]);
$condominio = $stmt->fetch();
if (!$condominio) {
    header('Location: dashboard.php');
    exit;
}

$stmt = $pdo->prepare('SELECT id, identificacao, ativo FROM apartamentos WHERE condominio_id = ? ORDER BY identificacao');
$stmt->execute([$condominioId]);
$apartamentos = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apartamentos - <?= htmlspecialchars($condominio['nome']) ?> - Rateia+</title>
    <link rel="stylesheet" href="../tela1/consulta.css">
    <style>
        .app-nav { background: rgba(0,0,0,0.4); padding: 16px 32px; display: flex; gap: 20px; align-items: center; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .app-nav a { color: #dcefff; text-decoration: none; }
        .app-nav a:hover { color: #00c3ff; }
        .page { max-width: 700px; margin: 40px auto; padding: 0 20px; }
        .card { background: rgba(255,255,255,0.08); border-radius: 16px; border: 1px solid rgba(255,255,255,0.2); padding: 24px; color: #fff; }
        table { width: 100%; border-collapse: collapse; color: #dcefff; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid rgba(255,255,255,0.1); }
        th { color: #00c3ff; }
        .btn { display: inline-block; padding: 10px 18px; border-radius: 8px; text-decoration: none; font-weight: 600; color: #fff; background: linear-gradient(90deg, #007bff, #00c3ff); margin-top: 16px; }
    </style>
</head>
<body>

    <video autoplay muted loop class="video-bg">
        <source src="../tela1/luz.mp4" type="video/mp4">
    </video>

    <nav class="app-nav">
        <a href="dashboard.php">Rateia+</a>
        <a href="condominio.php?id=<?= $condominioId ?>">← <?= htmlspecialchars($condominio['nome']) ?></a>
        <a href="logout.php">Sair</a>
    </nav>

    <div class="page">
        <div class="card">
            <h2>Apartamentos</h2>
            <?php if (count($apartamentos) === 0): ?>
                <p style="color: #888;">Nenhum apartamento. Cadastre os apartamentos antes de configurar medidores e períodos.</p>
                <p><a href="apartamento_form.php?condominio_id=<?= $condominioId ?>" class="btn">+ Novo apartamento</a></p>
            <?php else: ?>
                <table>
                    <thead>
                        <tr><th>Identificação</th><th>Status</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($apartamentos as $a): ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($a['identificacao']) ?></strong></td>
                                <td><?= $a['ativo'] ? 'Ativo' : 'Inativo' ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <p><a href="apartamento_form.php?condominio_id=<?= $condominioId ?>" class="btn">+ Novo apartamento</a></p>
            <?php endif; ?>
        </div>
    </div>

</body>
</html>
