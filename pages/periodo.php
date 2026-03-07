<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

iniciarSessao();
requireLogin();

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if (!$id) {
    header('Location: dashboard.php');
    exit;
}

$pdo = conectarBanco();
$stmt = $pdo->prepare('
    SELECT p.id, p.mes, p.ano, p.status, c.id AS condominio_id, c.nome AS condominio_nome
    FROM periodos p
    JOIN condominios c ON c.id = p.condominio_id
    WHERE p.id = ?
');
$stmt->execute([$id]);
$periodo = $stmt->fetch();
if (!$periodo) {
    header('Location: dashboard.php');
    exit;
}

$meses = ['', 'Janeiro', 'Fevereiro', 'Março', 'Abril', 'Maio', 'Junho', 'Julho', 'Agosto', 'Setembro', 'Outubro', 'Novembro', 'Dezembro'];
$mesNome = $meses[(int) $periodo['mes']] ?? $periodo['mes'];
$aberto = $periodo['status'] === 'aberto';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Período <?= $mesNome ?>/<?= $periodo['ano'] ?> - Rateia+</title>
    <link rel="stylesheet" href="../tela1/consulta.css">
    <style>
        .app-nav { background: rgba(0,0,0,0.4); padding: 16px 32px; display: flex; gap: 20px; align-items: center; }
        .app-nav a { color: #dcefff; text-decoration: none; }
        .page { max-width: 700px; margin: 40px auto; padding: 0 20px; }
        .card { background: rgba(255,255,255,0.08); border-radius: 16px; border: 1px solid rgba(255,255,255,0.2); padding: 24px; margin-bottom: 24px; color: #fff; }
        .card h2 { margin-top: 0; }
        .tiles { display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 16px; }
        .tile { background: rgba(255,255,255,0.06); border-radius: 12px; padding: 20px; text-align: center; }
        .tile a { color: #00c3ff; text-decoration: none; font-weight: 600; display: block; margin-top: 8px; }
        .tile a:hover { text-decoration: underline; }
        .tile.disabled a { color: #666; pointer-events: none; }
        .btn { display: inline-block; padding: 10px 18px; border-radius: 8px; text-decoration: none; font-weight: 600; color: #fff; background: linear-gradient(90deg, #007bff, #00c3ff); margin-right: 10px; margin-top: 10px; }
        .btn-danger { background: linear-gradient(90deg, #c92a2a, #e03131); }
    </style>
</head>
<body>

    <video autoplay muted loop class="video-bg">
        <source src="../tela1/luz.mp4" type="video/mp4">
    </video>

    <nav class="app-nav">
        <a href="dashboard.php">Rateia+</a>
        <a href="condominio.php?id=<?= (int) $periodo['condominio_id'] ?>">← <?= htmlspecialchars($periodo['condominio_nome']) ?></a>
        <a href="logout.php">Sair</a>
    </nav>

    <div class="page">
        <div class="card">
            <h2>Período: <?= $mesNome ?>/<?= $periodo['ano'] ?></h2>
            <p style="color: #aaa;">
                <?= $aberto ? 'Período aberto para lançamento de leituras.' : 'Período fechado. Apenas consulta.' ?>
            </p>
        </div>

        <div class="card">
            <h2>Ações</h2>
            <div class="tiles">
                <div class="tile <?= !$aberto ? 'disabled' : '' ?>">
                    <strong>Água</strong>
                    <a href="lancar_agua.php?periodo_id=<?= $id ?>">Lançar leituras de água</a>
                </div>
                <div class="tile <?= !$aberto ? 'disabled' : '' ?>">
                    <strong>Energia</strong>
                    <a href="lancar_energia.php?periodo_id=<?= $id ?>">Lançar leituras de energia</a>
                </div>
                <div class="tile">
                    <strong>Resumo</strong>
                    <a href="periodo_resumo.php?periodo_id=<?= $id ?>">Ver resumo / rateio</a>
                </div>
            </div>
            <?php if ($aberto): ?>
                <p style="margin-top: 20px;">
                    <a href="periodo_fechar.php?periodo_id=<?= $id ?>" class="btn btn-danger">Fechar período</a>
                </p>
            <?php endif; ?>
        </div>
    </div>

</body>
</html>
