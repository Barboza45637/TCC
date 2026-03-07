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
if (!$periodo || $periodo['status'] !== 'aberto') {
    header('Location: periodo.php?id=' . $periodoId);
    exit;
}

$condominioId = (int) $periodo['condominio_id'];

$stmt = $pdo->prepare('SELECT id, identificacao FROM relogios_externos_energia WHERE condominio_id = ? AND ativo = 1 ORDER BY id');
$stmt->execute([$condominioId]);
$relogios = $stmt->fetchAll();

$periodoAnterior = null;
$stmt = $pdo->prepare('SELECT id FROM periodos WHERE condominio_id = ? AND status = ? AND (ano < ? OR (ano = ? AND mes < ?)) ORDER BY ano DESC, mes DESC LIMIT 1');
$stmt->execute([$condominioId, 'fechado', $periodo['ano'], $periodo['ano'], $periodo['mes']]);
$row = $stmt->fetch();
if ($row) {
    $periodoAnterior = (int) $row['id'];
}

$porRelogio = [];
foreach ($relogios as $r) {
    $stmt = $pdo->prepare('
        SELECT m.id AS medidor_id, m.identificacao AS medidor_ident, a.id AS apartamento_id, a.identificacao AS apto_ident
        FROM relogios_apartamentos ra
        JOIN apartamentos a ON a.id = ra.apartamento_id
        JOIN medidores_energia m ON m.apartamento_id = a.id AND m.ativo = 1
        WHERE ra.relogio_externo_id = ?
        ORDER BY a.identificacao
    ');
    $stmt->execute([$r['id']]);
    $porRelogio[$r['id']] = ['relogio' => $r, 'medidores' => $stmt->fetchAll()];
}

$leiturasRelogio = [];
$leiturasApto = [];
foreach ($relogios as $r) {
    $stmt = $pdo->prepare('SELECT leitura_anterior, leitura_atual, consumo_calculado, valor_fatura, consumo_soma_internos, perda_tecnica_kwh, perda_tecnica_pct FROM leituras_relogio_externo WHERE periodo_id = ? AND relogio_externo_id = ?');
    $stmt->execute([$periodoId, $r['id']]);
    $leiturasRelogio[$r['id']] = $stmt->fetch();
    if (!$leiturasRelogio[$r['id']] && $periodoAnterior) {
        $stmt = $pdo->prepare('SELECT leitura_atual AS leitura_anterior FROM leituras_relogio_externo WHERE periodo_id = ? AND relogio_externo_id = ?');
        $stmt->execute([$periodoAnterior, $r['id']]);
        $ant = $stmt->fetch();
        $leiturasRelogio[$r['id']] = ['leitura_anterior' => $ant['leitura_anterior'] ?? null, 'leitura_atual' => null, 'consumo_calculado' => null, 'valor_fatura' => null, 'consumo_soma_internos' => null, 'perda_tecnica_kwh' => null, 'perda_tecnica_pct' => null];
    }
    if (!$leiturasRelogio[$r['id']]) {
        $leiturasRelogio[$r['id']] = ['leitura_anterior' => null, 'leitura_atual' => null, 'consumo_calculado' => null, 'valor_fatura' => null, 'consumo_soma_internos' => null, 'perda_tecnica_kwh' => null, 'perda_tecnica_pct' => null];
    }
    foreach ($porRelogio[$r['id']]['medidores'] as $m) {
        $stmt = $pdo->prepare('SELECT leitura_anterior, leitura_atual, consumo_calculado, custo_rateado FROM leituras_energia_apto WHERE periodo_id = ? AND medidor_id = ?');
        $stmt->execute([$periodoId, $m['medidor_id']]);
        $leiturasApto[$m['medidor_id']] = $stmt->fetch();
        if (!$leiturasApto[$m['medidor_id']] && $periodoAnterior) {
            $stmt = $pdo->prepare('SELECT leitura_atual AS leitura_anterior FROM leituras_energia_apto WHERE periodo_id = ? AND medidor_id = ?');
            $stmt->execute([$periodoAnterior, $m['medidor_id']]);
            $ant = $stmt->fetch();
            $leiturasApto[$m['medidor_id']] = ['leitura_anterior' => $ant['leitura_anterior'] ?? null, 'leitura_atual' => null, 'consumo_calculado' => null, 'custo_rateado' => null];
        }
        if (!$leiturasApto[$m['medidor_id']]) {
            $leiturasApto[$m['medidor_id']] = ['leitura_anterior' => null, 'leitura_atual' => null, 'consumo_calculado' => null, 'custo_rateado' => null];
        }
    }
}

$erro = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $valid = true;
    foreach ($relogios as $r) {
        $lr = $leiturasRelogio[$r['id']];
        $atual = isset($_POST['relogio'][$r['id']]['leitura_atual']) ? trim($_POST['relogio'][$r['id']]['leitura_atual']) : null;
        if ($atual !== '' && $atual !== null && $lr['leitura_anterior'] !== null && (float)$atual < (float)$lr['leitura_anterior']) {
            $erro = 'Leitura atual do relógio não pode ser menor que a anterior.';
            $valid = false;
            break;
        }
        foreach ($porRelogio[$r['id']]['medidores'] as $m) {
            $la = $leiturasApto[$m['medidor_id']];
            $atualA = isset($_POST['apto'][$m['medidor_id']]) ? trim($_POST['apto'][$m['medidor_id']]) : null;
            if ($atualA !== '' && $atualA !== null && $la['leitura_anterior'] !== null && (float)$atualA < (float)$la['leitura_anterior']) {
                $erro = 'Leitura atual de apartamento não pode ser menor que a anterior.';
                $valid = false;
                break 2;
            }
        }
    }

    if ($valid && $erro === '') {
        foreach ($relogios as $r) {
            $lr = $leiturasRelogio[$r['id']];
            $atual = isset($_POST['relogio'][$r['id']]['leitura_atual']) ? trim($_POST['relogio'][$r['id']]['leitura_atual']) : null;
            $fatura = isset($_POST['relogio'][$r['id']]['valor_fatura']) ? str_replace(',', '.', trim($_POST['relogio'][$r['id']]['valor_fatura'])) : null;
            $leituraAnterior = $lr['leitura_anterior'];
            $leituraAtual = $atual === '' ? null : (float) $atual;
            $valorFatura = $fatura === '' ? null : (float) $fatura;
            $consumoExterno = ($leituraAtual !== null && $leituraAnterior !== null) ? ($leituraAtual - $leituraAnterior) : null;

            $somaInternos = 0;
            $consumosPorMedidor = [];
            foreach ($porRelogio[$r['id']]['medidores'] as $m) {
                $la = $leiturasApto[$m['medidor_id']];
                $atualA = isset($_POST['apto'][$m['medidor_id']]) ? trim($_POST['apto'][$m['medidor_id']]) : null;
                $atualA = $atualA === '' ? null : (float) $atualA;
                $consumoApto = ($atualA !== null && $la['leitura_anterior'] !== null) ? ($atualA - $la['leitura_anterior']) : null;
                $consumosPorMedidor[$m['medidor_id']] = $consumoApto;
                if ($consumoApto !== null) {
                    $somaInternos += $consumoApto;
                }
            }

            $perdaKwh = ($consumoExterno !== null) ? ($consumoExterno - $somaInternos) : null;
            $perdaPct = ($consumoExterno !== null && $consumoExterno > 0 && $perdaKwh !== null) ? round(($perdaKwh / $consumoExterno) * 100, 2) : null;

            $stmt = $pdo->prepare('
                INSERT INTO leituras_relogio_externo (periodo_id, relogio_externo_id, leitura_anterior, leitura_atual, consumo_calculado, valor_fatura, consumo_soma_internos, perda_tecnica_kwh, perda_tecnica_pct)
                VALUES (?,?,?,?,?,?,?,?,?)
                ON DUPLICATE KEY UPDATE leitura_anterior=VALUES(leitura_anterior), leitura_atual=VALUES(leitura_atual), consumo_calculado=VALUES(consumo_calculado), valor_fatura=VALUES(valor_fatura), consumo_soma_internos=VALUES(consumo_soma_internos), perda_tecnica_kwh=VALUES(perda_tecnica_kwh), perda_tecnica_pct=VALUES(perda_tecnica_pct)
            ');
            $stmt->execute([$periodoId, $r['id'], $leituraAnterior, $leituraAtual, $consumoExterno, $valorFatura, $somaInternos ?: null, $perdaKwh, $perdaPct]);

            $custoTotalRelogio = $valorFatura !== null ? $valorFatura : 0;
            foreach ($porRelogio[$r['id']]['medidores'] as $m) {
                $consumoApto = $consumosPorMedidor[$m['medidor_id']] ?? null;
                $la = $leiturasApto[$m['medidor_id']];
                $atualA = isset($_POST['apto'][$m['medidor_id']]) ? trim($_POST['apto'][$m['medidor_id']]) : null;
                $atualA = $atualA === '' ? null : (float) $atualA;
                $custoRateado = null;
                if ($consumoApto !== null && $consumoExterno !== null && $consumoExterno > 0 && $custoTotalRelogio > 0) {
                    $custoRateado = round(($consumoApto / $consumoExterno) * $custoTotalRelogio, 2);
                }
                $stmt = $pdo->prepare('
                    INSERT INTO leituras_energia_apto (periodo_id, medidor_id, leitura_anterior, leitura_atual, consumo_calculado, custo_rateado)
                    VALUES (?,?,?,?,?,?)
                    ON DUPLICATE KEY UPDATE leitura_anterior=VALUES(leitura_anterior), leitura_atual=VALUES(leitura_atual), consumo_calculado=VALUES(consumo_calculado), custo_rateado=VALUES(custo_rateado)
                ');
                $stmt->execute([$periodoId, $m['medidor_id'], $la['leitura_anterior'], $atualA, $consumoApto, $custoRateado]);
            }
        }

        header('Location: lancar_energia.php?periodo_id=' . $periodoId . '&ok=1');
        exit;
    }
}

$meses = ['', 'Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun', 'Jul', 'Ago', 'Set', 'Out', 'Nov', 'Dez'];
$mesNome = $meses[(int)$periodo['mes']] ?? $periodo['mes'];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lançar energia - Rateia+</title>
    <link rel="stylesheet" href="../assets/css/app.css">
    <style>
        .app-nav { background: rgba(0,0,0,0.4); padding: 16px 32px; }
        .app-nav a { color: #dcefff; text-decoration: none; margin-right: 20px; }
        .page { max-width: 900px; margin: 40px auto; padding: 0 20px; }
        .card { background: rgba(255,255,255,0.08); border-radius: 16px; padding: 24px; margin-bottom: 24px; color: #fff; }
        .card h2 { margin-top: 0; }
        .bloco-relogio { margin-bottom: 28px; padding-bottom: 20px; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .bloco-relogio h3 { color: #00c3ff; }
        table { width: 100%; border-collapse: collapse; color: #dcefff; }
        th, td { padding: 10px; text-align: left; border-bottom: 1px solid rgba(255,255,255,0.1); }
        th { color: #00c3ff; }
        input[type="number"], input[type="text"] { padding: 8px; border-radius: 6px; border: 1px solid rgba(255,255,255,0.2); background: rgba(255,255,255,0.1); color: #fff; width: 120px; }
        .ro { background: rgba(0,0,0,0.2); }
        .btn { padding: 10px 20px; border-radius: 8px; font-weight: 600; border: none; cursor: pointer; background: linear-gradient(90deg, #007bff, #00c3ff); color: #fff; }
        .erro { color: #ff6b6b; margin-bottom: 12px; }
        .ok { color: #51cf66; margin-bottom: 12px; }
        .perda { margin-top: 10px; padding: 10px; border-radius: 8px; background: rgba(255,255,255,0.06); }
        .perda.negativa { background: rgba(255,100,100,0.2); color: #ff6b6b; }
    </style>
</head>
<body>
    <nav class="app-nav">
        <a href="periodo.php?id=<?= $periodoId ?>">← Período <?= $mesNome ?>/<?= $periodo['ano'] ?></a>
        <a href="logout.php">Sair</a>
    </nav>
    <div class="page">
        <?php if (!empty($_GET['ok'])): ?><p class="ok">Leituras salvas e rateio calculado.</p><?php endif; ?>
        <?php if ($erro): ?><p class="erro"><?= htmlspecialchars($erro) ?></p><?php endif; ?>
        <div class="card">
            <h2>Lançamento de energia — <?= htmlspecialchars($periodo['condominio_nome']) ?> (<?= $mesNome ?>/<?= $periodo['ano'] ?>)</h2>
            <form method="post">
                <?php foreach ($porRelogio as $rid => $bloco):
                    $r = $bloco['relogio'];
                    $lr = $leiturasRelogio[$r['id']];
                    $consumoExt = ($lr['leitura_atual'] !== null && $lr['leitura_anterior'] !== null) ? ($lr['leitura_atual'] - $lr['leitura_anterior']) : null;
                ?>
                <div class="bloco-relogio">
                    <h3><?= htmlspecialchars($r['identificacao']) ?></h3>
                    <table>
                        <tr>
                            <th>Leitura anterior (kWh)</th>
                            <th>Leitura atual (kWh)</th>
                            <th>Consumo</th>
                            <th>Valor fatura (R$)</th>
                        </tr>
                        <tr>
                            <td class="ro"><input type="number" step="0.001" value="<?= $lr['leitura_anterior'] !== null ? $lr['leitura_anterior'] : '' ?>" readonly style="width:100px"></td>
                            <td><input type="number" step="0.001" name="relogio[<?= $r['id'] ?>][leitura_atual]" value="<?= $lr['leitura_atual'] !== null ? $lr['leitura_atual'] : '' ?>" placeholder="Atual"></td>
                            <td><?= $consumoExt !== null ? number_format($consumoExt, 3, ',', '.') : '—' ?></td>
                            <td><input type="text" inputmode="decimal" name="relogio[<?= $r['id'] ?>][valor_fatura]" value="<?= $lr['valor_fatura'] !== null ? number_format($lr['valor_fatura'], 2, ',', '') : '' ?>" placeholder="0,00"></td>
                        </tr>
                    </table>
                    <?php if ($lr['perda_tecnica_kwh'] !== null): ?>
                    <div class="perda <?= $lr['perda_tecnica_kwh'] < 0 ? 'negativa' : '' ?>">
                        Perda técnica: <?= number_format($lr['perda_tecnica_kwh'], 3, ',', '.') ?> kWh
                        <?= $lr['perda_tecnica_pct'] !== null ? (' (' . number_format($lr['perda_tecnica_pct'], 1, ',', '.') . '%)') : '' ?>
                    </div>
                    <?php endif; ?>
                    <table style="margin-top: 12px;">
                        <thead><tr><th>Apartamento</th><th>Medidor</th><th>Leitura ant. (kWh)</th><th>Leitura atual (kWh)</th><th>Consumo</th><th>Custo rateado (R$)</th></tr></thead>
                        <tbody>
                            <?php foreach ($bloco['medidores'] as $m):
                                $la = $leiturasApto[$m['medidor_id']];
                                $consumo = ($la['leitura_atual'] !== null && $la['leitura_anterior'] !== null) ? ($la['leitura_atual'] - $la['leitura_anterior']) : null;
                            ?>
                                <tr>
                                    <td><?= htmlspecialchars($m['apto_ident']) ?></td>
                                    <td><?= htmlspecialchars($m['medidor_ident'] ?: '—') ?></td>
                                    <td class="ro"><input type="number" step="0.001" value="<?= $la['leitura_anterior'] !== null ? $la['leitura_anterior'] : '' ?>" readonly style="width:100px"></td>
                                    <td><input type="number" step="0.001" name="apto[<?= $m['medidor_id'] ?>]" value="<?= $la['leitura_atual'] !== null ? $la['leitura_atual'] : '' ?>" placeholder="Atual"></td>
                                    <td><?= $consumo !== null ? number_format($consumo, 3, ',', '.') : '—' ?></td>
                                    <td><?= $la['custo_rateado'] !== null ? 'R$ ' . number_format($la['custo_rateado'], 2, ',', '.') : '—' ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php endforeach; ?>

                <?php if (empty($relogios)): ?>
                    <p style="color: #888;">Configure os relógios externos e vincule apartamentos em Config. Energia.</p>
                <?php else: ?>
                <p style="margin-top: 20px;"><button type="submit" class="btn">Salvar e calcular rateio</button></p>
                <?php endif; ?>
            </form>
        </div>
    </div>
</body>
</html>
