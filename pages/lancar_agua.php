<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
iniciarSessao();
requireLogin();
$periodoId = isset($_GET['periodo_id']) ? (int) $_GET['periodo_id'] : 0;
if (!$periodoId) { header('Location: dashboard.php'); exit; }
$pdo = conectarBanco();
$stmt = $pdo->prepare('SELECT p.id, p.mes, p.ano, p.status, p.condominio_id, c.nome AS condominio_nome FROM periodos p JOIN condominios c ON c.id = p.condominio_id WHERE p.id = ?');
$stmt->execute([$periodoId]);
$periodo = $stmt->fetch();
if (!$periodo || $periodo['status'] !== 'aberto') { header('Location: periodo.php?id=' . $periodoId); exit; }
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lançar água - Rateia+</title>
    <link rel="stylesheet" href="../tela1/consulta.css">
    <style>
        .app-nav { background: rgba(0,0,0,0.4); padding: 16px 32px; }
        .app-nav a { color: #dcefff; text-decoration: none; margin-right: 20px; }
        .page { max-width: 700px; margin: 40px auto; padding: 0 20px; }
        .card { background: rgba(255,255,255,0.08); border-radius: 16px; padding: 24px; color: #fff; }
        .card p { color: #aaa; }
        .btn { display: inline-block; padding: 10px 18px; border-radius: 8px; text-decoration: none; color: #00c3ff; font-weight: 600; margin-top: 16px; }
    </style>
</head>
<body>
    <video autoplay muted loop class="video-bg"><source src="../tela1/luz.mp4" type="video/mp4"></video>
    <nav class="app-nav">
        <a href="periodo.php?id=<?= $periodoId ?>">← Período</a>
    </nav>
    <div class="page">
        <div class="card">
            <h2>Lançamento de leituras de água</h2>
            <p>Período: <?= (int)$periodo['mes'] ?>/<?= $periodo['ano'] ?> — <?= htmlspecialchars($periodo['condominio_nome']) ?></p>
            <p>Esta tela será implementada na próxima etapa (F07): fornecimentos externos + medidores por apartamento + cálculo de rateio.</p>
            <a href="periodo.php?id=<?= $periodoId ?>" class="btn">Voltar ao período</a>
        </div>
    </div>
</body>
</html>
