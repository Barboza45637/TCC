<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

iniciarSessao();
requireLogin();

$periodoId = isset($_GET['periodo_id']) ? (int) $_GET['periodo_id'] : 0;
if (!$periodoId) {
    header('Location: dashboard.php');
    exit;
}

$pdo = conectarBanco();
$stmt = $pdo->prepare('SELECT p.id, p.mes, p.ano, p.status, p.condominio_id, c.nome AS condominio_nome FROM periodos p JOIN condominios c ON c.id = p.condominio_id WHERE p.id = ?');
$stmt->execute([$periodoId]);
$periodo = $stmt->fetch();
if (!$periodo) {
    header('Location: dashboard.php');
    exit;
}

$stmt = $pdo->prepare('
    SELECT a.id AS apartamento_id, a.identificacao,
           r.consumo_agua_m3, r.custo_agua, r.consumo_energia_kwh, r.custo_energia, r.custo_total
    FROM apartamentos a
    LEFT JOIN relatorios_apto r ON r.apartamento_id = a.id AND r.periodo_id = ?
    WHERE a.condominio_id = ? AND a.ativo = 1
    ORDER BY a.identificacao
');
$stmt->execute([$periodoId, $periodo['condominio_id']]);
$resumos = $stmt->fetchAll();

foreach ($resumos as &$r) {
    if ($r['custo_total'] === null) {
        $stmt = $pdo->prepare('
            SELECT (SELECT SUM(l.custo_rateado) FROM leituras_agua_apto l JOIN medidores_agua m ON m.id = l.medidor_id WHERE m.apartamento_id = a.id AND l.periodo_id = ?) AS custo_agua,
                   (SELECT SUM(l.custo_rateado) FROM leituras_energia_apto l JOIN medidores_energia m ON m.id = l.medidor_id WHERE m.apartamento_id = a.id AND l.periodo_id = ?) AS custo_energia
            FROM apartamentos a WHERE a.id = ?
        ');
        $stmt->execute([$periodoId, $periodoId, $r['apartamento_id']]);
        $row = $stmt->fetch();
        $cA = $row['custo_agua'] ?? 0;
        $cE = $row['custo_energia'] ?? 0;
        $r['custo_agua'] = $cA;
        $r['custo_energia'] = $cE;
        $r['custo_total'] = $cA + $cE;
    }
}
unset($r);

$meses = ['', 'Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun', 'Jul', 'Ago', 'Set', 'Out', 'Nov', 'Dez'];
$mesNome = $meses[(int)$periodo['mes']] ?? $periodo['mes'];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resumo do período - Rateia+</title>
    <link rel="stylesheet" href="../assets/css/app.css">
    <style>
    /* ... seus estilos anteriores ... */
    .app-nav { background: rgba(0,0,0,0.4); padding: 16px 32px; }
    .app-nav a { color: #dcefff; text-decoration: none; margin-right: 20px; }
    .page { max-width: 800px; margin: 40px auto; padding: 0 20px; }
    .card { background: rgba(255,255,255,0.08); border-radius: 16px; padding: 24px; color: #fff; }
    table { width: 100%; border-collapse: collapse; color: #dcefff; }
    th, td { padding: 10px; text-align: left; border-bottom: 1px solid rgba(255,255,255,0.1); }
    th { color: #00c3ff; }
    .btn { display: inline-block; padding: 10px 18px; border-radius: 8px; text-decoration: none; color: #00c3ff; font-weight: 600; margin-top: 16px; }

    /* --- NOVOS ESTILOS PARA OS LINKS DA TABELA --- */
    
    /* Cor padrão do link (Azul bem claro/Ciano) */
    table td a {
        color: #80e2ff; 
        text-decoration: none;
        font-weight: 500;
        transition: color 0.2s;
    }

    /* Cor após ser clicado (Visitado) - Substitui o Roxo por um azul suave */
    table td a:visited {
        color: #b0f0ff;
    }

    /* Efeito ao passar o mouse */
    table td a:hover {
        color: #fff;
        text-decoration: underline;
    }
</style>
</head>
<body>
    <nav class="app-nav">
        <a href="periodo.php?id=<?= $periodoId ?>">← Período <?= $mesNome ?>/<?= $periodo['ano'] ?></a>
        <a href="logout.php">Sair</a>
    </nav>
    <div class="page">
        <div class="card">
            <h2>Resumo e rateio — <?= htmlspecialchars($periodo['condominio_nome']) ?> (<?= $mesNome ?>/<?= $periodo['ano'] ?>)</h2>
            <table>
                <thead>
                    <tr>
                        <th>Apartamento</th>
                        <th>Água (m³)</th>
                        <th>Custo água</th>
                        <th>Energia (kWh)</th>
                        <th>Custo energia</th>
                        <th>Total</th>
                        <th>Relatório</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($resumos as $row): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($row['identificacao']) ?></strong></td>
                            <td><?= $row['consumo_agua_m3'] !== null ? number_format($row['consumo_agua_m3'], 3, ',', '.') : '—' ?></td>
                            <td>R$ <?= $row['custo_agua'] !== null ? number_format($row['custo_agua'], 2, ',', '.') : '0,00' ?></td>
                            <td><?= $row['consumo_energia_kwh'] !== null ? number_format($row['consumo_energia_kwh'], 3, ',', '.') : '—' ?></td>
                            <td>R$ <?= $row['custo_energia'] !== null ? number_format($row['custo_energia'], 2, ',', '.') : '0,00' ?></td>
                            <td><strong>R$ <?= $row['custo_total'] !== null ? number_format($row['custo_total'], 2, ',', '.') : '0,00' ?></strong></td>
                            <td><a href="relatorio_inquilino.php?periodo_id=<?= $periodoId ?>&apartamento_id=<?= (int)$row['apartamento_id'] ?>" target="_blank">Ver / Imprimir</a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php if (empty($resumos)): ?>
                <p style="color: #888;">Nenhum apartamento com dados neste período.</p>
            <?php endif; ?>
            <p><a href="periodo.php?id=<?= $periodoId ?>" class="btn">Voltar ao período</a></p>
        </div>
    </div>
</body>
</html>
