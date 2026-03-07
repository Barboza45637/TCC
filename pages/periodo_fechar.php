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
    $stmt = $pdo->prepare('
        SELECT a.id AS apartamento_id,
               (SELECT SUM(l.consumo_calculado) FROM leituras_agua_apto l JOIN medidores_agua m ON m.id = l.medidor_id WHERE m.apartamento_id = a.id AND l.periodo_id = ?) AS consumo_agua_m3,
               (SELECT SUM(l.custo_rateado) FROM leituras_agua_apto l JOIN medidores_agua m ON m.id = l.medidor_id WHERE m.apartamento_id = a.id AND l.periodo_id = ?) AS custo_agua,
               (SELECT SUM(l.consumo_calculado) FROM leituras_energia_apto l JOIN medidores_energia m ON m.id = l.medidor_id WHERE m.apartamento_id = a.id AND l.periodo_id = ?) AS consumo_energia_kwh,
               (SELECT SUM(l.custo_rateado) FROM leituras_energia_apto l JOIN medidores_energia m ON m.id = l.medidor_id WHERE m.apartamento_id = a.id AND l.periodo_id = ?) AS custo_energia
        FROM periodos p
        JOIN apartamentos a ON a.condominio_id = p.condominio_id AND a.ativo = 1
        WHERE p.id = ?
    ');
    $stmt->execute([$periodoId, $periodoId, $periodoId, $periodoId, $periodoId]);
    $aptos = $stmt->fetchAll();
    $ins = $pdo->prepare('
        INSERT INTO relatorios_apto (periodo_id, apartamento_id, consumo_agua_m3, custo_agua, consumo_energia_kwh, custo_energia, custo_total)
        VALUES (?, ?, ?, ?, ?, ?, ?)
        ON DUPLICATE KEY UPDATE consumo_agua_m3=VALUES(consumo_agua_m3), custo_agua=VALUES(custo_agua), consumo_energia_kwh=VALUES(consumo_energia_kwh), custo_energia=VALUES(custo_energia), custo_total=VALUES(custo_total), gerado_em=NOW()
    ');
    foreach ($aptos as $row) {
        $custoAgua = $row['custo_agua'] !== null ? (float) $row['custo_agua'] : 0;
        $custoEnergia = $row['custo_energia'] !== null ? (float) $row['custo_energia'] : 0;
        $total = $custoAgua + $custoEnergia;
        $ins->execute([$periodoId, $row['apartamento_id'], $row['consumo_agua_m3'], $row['custo_agua'], $row['consumo_energia_kwh'], $row['custo_energia'], $total]);
    }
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
    <link rel="stylesheet" href="../assets/css/app.css">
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
