<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
iniciarSessao();
requireLogin();
$periodoId = isset($_GET['periodo_id']) ? (int) $_GET['periodo_id'] : 0;
if (!$periodoId) { header('Location: dashboard.php'); exit; }
$pdo = conectarBanco();
$stmt = $pdo->prepare('SELECT id, status, condominio_id FROM periodos WHERE id = ?');
$stmt->execute([$periodoId]);
$periodo = $stmt->fetch();
if (!$periodo || $periodo['status'] !== 'aberto') { header('Location: periodo.php?id=' . $periodoId); exit; }
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['confirmar'] ?? '') === '1') {
    $stmt = $pdo->prepare('UPDATE periodos SET status = ?, fechado_em = NOW() WHERE id = ?');
    $stmt->execute(['fechado', $periodoId]);
    header('Location: periodo.php?id=' . $periodoId . '&fechado=1');
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fechar período - Rateia+</title>
    <link rel="stylesheet" href="../tela1/consulta.css">
    <style>
        .app-nav { background: rgba(0,0,0,0.4); padding: 16px 32px; }
        .app-nav a { color: #dcefff; text-decoration: none; margin-right: 20px; }
        .page { max-width: 500px; margin: 40px auto; padding: 0 20px; }
        .card { background: rgba(255,255,255,0.08); border-radius: 16px; padding: 24px; color: #fff; }
        .btn { display: inline-block; padding: 10px 18px; border-radius: 8px; text-decoration: none; font-weight: 600; border: none; cursor: pointer; margin-right: 10px; margin-top: 16px; }
        .btn-danger { background: linear-gradient(90deg, #c92a2a, #e03131); color: #fff; }
        .btn-secondary { background: rgba(255,255,255,0.15); color: #dcefff; }
    </style>
</head>
<body>
    <video autoplay muted loop class="video-bg"><source src="../tela1/luz.mp4" type="video/mp4"></video>
    <nav class="app-nav">
        <a href="periodo.php?id=<?= $periodoId ?>">← Período</a>
    </nav>
    <div class="page">
        <div class="card">
            <h2>Fechar período</h2>
            <p style="color: #dcefff;">Após fechar, não será possível alterar leituras. Confirma?</p>
            <form method="post">
                <input type="hidden" name="confirmar" value="1">
                <button type="submit" class="btn btn-danger">Sim, fechar período</button>
                <a href="periodo.php?id=<?= $periodoId ?>" class="btn btn-secondary">Cancelar</a>
            </form>
        </div>
    </div>
</body>
</html>
