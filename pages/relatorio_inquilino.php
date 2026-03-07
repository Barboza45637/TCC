<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/db.php';

$periodoId = isset($_GET['periodo_id']) ? (int) $_GET['periodo_id'] : 0;
$apartamentoId = isset($_GET['apartamento_id']) ? (int) $_GET['apartamento_id'] : 0;
if (!$periodoId || !$apartamentoId) {
    header('Content-Type: text/html; charset=utf-8');
    echo '<p>Parâmetros período_id e apartamento_id são obrigatórios.</p>';
    exit;
}

$pdo = conectarBanco();
$stmt = $pdo->prepare('
    SELECT p.mes, p.ano, p.status, c.nome AS condominio_nome
    FROM periodos p
    JOIN condominios c ON c.id = p.condominio_id
    WHERE p.id = ?
');
$stmt->execute([$periodoId]);
$periodo = $stmt->fetch();
if (!$periodo) {
    echo '<p>Período não encontrado.</p>';
    exit;
}

$stmt = $pdo->prepare('SELECT identificacao FROM apartamentos WHERE id = ?');
$stmt->execute([$apartamentoId]);
$apartamento = $stmt->fetch();
if (!$apartamento) {
    echo '<p>Apartamento não encontrado.</p>';
    exit;
}

$stmt = $pdo->prepare('SELECT nome FROM inquilinos WHERE apartamento_id = ? AND ativo = 1 ORDER BY id DESC LIMIT 1');
$stmt->execute([$apartamentoId]);
$inquilino = $stmt->fetch();

$stmt = $pdo->prepare('
    SELECT consumo_agua_m3, custo_agua, consumo_energia_kwh, custo_energia, custo_total
    FROM relatorios_apto
    WHERE periodo_id = ? AND apartamento_id = ?
');
$stmt->execute([$periodoId, $apartamentoId]);
$relatorio = $stmt->fetch();
if (!$relatorio) {
    $stmt = $pdo->prepare('
        SELECT
            (SELECT SUM(l.consumo_calculado) FROM leituras_agua_apto l JOIN medidores_agua m ON m.id = l.medidor_id WHERE m.apartamento_id = ? AND l.periodo_id = ?) AS consumo_agua_m3,
            (SELECT SUM(l.custo_rateado) FROM leituras_agua_apto l JOIN medidores_agua m ON m.id = l.medidor_id WHERE m.apartamento_id = ? AND l.periodo_id = ?) AS custo_agua,
            (SELECT SUM(l.consumo_calculado) FROM leituras_energia_apto l JOIN medidores_energia m ON m.id = l.medidor_id WHERE m.apartamento_id = ? AND l.periodo_id = ?) AS consumo_energia_kwh,
            (SELECT SUM(l.custo_rateado) FROM leituras_energia_apto l JOIN medidores_energia m ON m.id = l.medidor_id WHERE m.apartamento_id = ? AND l.periodo_id = ?) AS custo_energia
    ');
    $stmt->execute([$apartamentoId, $periodoId, $apartamentoId, $periodoId, $apartamentoId, $periodoId, $apartamentoId, $periodoId]);
    $relatorio = $stmt->fetch();
    if ($relatorio && ($relatorio['custo_agua'] !== null || $relatorio['custo_energia'] !== null)) {
        $relatorio['custo_total'] = (float)($relatorio['custo_agua'] ?? 0) + (float)($relatorio['custo_energia'] ?? 0);
    }
}

$totaisPredioAgua = null;
$totaisPredioEnergia = [];
$stmt = $pdo->prepare('SELECT SUM(consumo_calculado) AS total, SUM(valor_fatura) AS custo FROM leituras_fornecimento_agua WHERE periodo_id = ?');
$stmt->execute([$periodoId]);
$row = $stmt->fetch();
if ($row && $row['total'] !== null) {
    $totaisPredioAgua = ['consumo' => (float)$row['total'], 'custo' => (float)($row['custo'] ?? 0)];
}

$stmt = $pdo->prepare('
    SELECT re.identificacao, l.consumo_calculado, l.valor_fatura
    FROM leituras_relogio_externo l
    JOIN relogios_externos_energia re ON re.id = l.relogio_externo_id
    WHERE l.periodo_id = ?
');
$stmt->execute([$periodoId]);
while ($row = $stmt->fetch()) {
    $totaisPredioEnergia[] = ['nome' => $row['identificacao'], 'consumo' => (float)$row['consumo_calculado'], 'custo' => (float)($row['valor_fatura'] ?? 0)];
}

$meses = ['', 'Janeiro', 'Fevereiro', 'Março', 'Abril', 'Maio', 'Junho', 'Julho', 'Agosto', 'Setembro', 'Outubro', 'Novembro', 'Dezembro'];
$mesNome = $meses[(int)$periodo['mes']] ?? $periodo['mes'];
$aberto = $periodo['status'] === 'aberto';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Relatório — Apto <?= htmlspecialchars($apartamento['identificacao']) ?> — <?= $mesNome ?>/<?= $periodo['ano'] ?></title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: 'Segoe UI', Arial, sans-serif; max-width: 600px; margin: 24px auto; padding: 0 16px; color: #333; }
        h1 { font-size: 1.25rem; }
        h2 { font-size: 1rem; color: #0a6ebd; margin-top: 24px; }
        table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        th, td { padding: 8px; text-align: left; border-bottom: 1px solid #ddd; }
        .total { font-weight: 700; font-size: 1.1rem; margin-top: 16px; }
        .provisorio { background: #fff3cd; padding: 8px; border-radius: 6px; margin-bottom: 16px; font-size: 14px; }
        @media print { body { max-width: 100%; } .no-print { display: none; } }
    </style>
</head>
<body>
    <div class="no-print" style="margin-bottom: 16px;">
        <button onclick="window.print()">Imprimir</button>
    </div>
    <h1>Rateia+ — Relatório do consumidor</h1>
    <p><strong><?= htmlspecialchars($periodo['condominio_nome']) ?></strong> — Apartamento <?= htmlspecialchars($apartamento['identificacao']) ?></p>
    <p>Período: <strong><?= $mesNome ?>/<?= $periodo['ano'] ?></strong></p>
    <?php if ($inquilino): ?>
        <p>Inquilino: <?= htmlspecialchars($inquilino['nome']) ?></p>
    <?php endif; ?>
    <?php if ($aberto): ?>
        <div class="provisorio">Valores provisórios (período ainda em aberto).</div>
    <?php endif; ?>

    <?php if ($relatorio): ?>
        <h2>Água</h2>
        <?php if ($totaisPredioAgua): ?>
            <p>Consumo total do prédio: <?= number_format($totaisPredioAgua['consumo'], 3, ',', '.') ?> m³ — Custo total: R$ <?= number_format($totaisPredioAgua['custo'], 2, ',', '.') ?></p>
        <?php endif; ?>
        <p>Seu consumo: <?= $relatorio['consumo_agua_m3'] !== null ? number_format($relatorio['consumo_agua_m3'], 3, ',', '.') : '—' ?> m³</p>
        <p><strong>Custo rateado (água): R$ <?= $relatorio['custo_agua'] !== null ? number_format($relatorio['custo_agua'], 2, ',', '.') : '0,00' ?></strong></p>

        <h2>Energia</h2>
        <?php foreach ($totaisPredioEnergia as $te): ?>
            <p>Relógio <?= htmlspecialchars($te['nome']) ?>: consumo <?= number_format($te['consumo'], 3, ',', '.') ?> kWh — fatura R$ <?= number_format($te['custo'], 2, ',', '.') ?></p>
        <?php endforeach; ?>
        <p>Seu consumo: <?= $relatorio['consumo_energia_kwh'] !== null ? number_format($relatorio['consumo_energia_kwh'], 3, ',', '.') : '—' ?> kWh</p>
        <p><strong>Custo rateado (energia): R$ <?= $relatorio['custo_energia'] !== null ? number_format($relatorio['custo_energia'], 2, ',', '.') : '0,00' ?></strong></p>

        <p class="total">Total a pagar: R$ <?= $relatorio['custo_total'] !== null ? number_format($relatorio['custo_total'], 2, ',', '.') : '0,00' ?></p>
    <?php else: ?>
        <p>Nenhum dado de rateio disponível para este período/apartamento.</p>
    <?php endif; ?>
</body>
</html>
