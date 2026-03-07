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

$stmt = $pdo->prepare('SELECT id, identificacao FROM fornecimentos_agua WHERE condominio_id = ? AND ativo = 1 ORDER BY id');
$stmt->execute([$condominioId]);
$fornecimentos = $stmt->fetchAll();

$stmt = $pdo->prepare('
    SELECT m.id AS medidor_id, m.identificacao AS medidor_ident, a.id AS apartamento_id, a.identificacao AS apto_ident
    FROM apartamentos a
    JOIN medidores_agua m ON m.apartamento_id = a.id AND m.ativo = 1
    WHERE a.condominio_id = ? AND a.ativo = 1
    ORDER BY a.identificacao
');
$stmt->execute([$condominioId]);
$medidoresApto = $stmt->fetchAll();

$periodoAnterior = null;
$stmt = $pdo->prepare('SELECT id FROM periodos WHERE condominio_id = ? AND status = ? AND (ano < ? OR (ano = ? AND mes < ?)) ORDER BY ano DESC, mes DESC LIMIT 1');
$stmt->execute([$condominioId, 'fechado', $periodo['ano'], $periodo['ano'], $periodo['mes']]);
$row = $stmt->fetch();
if ($row) {
    $periodoAnterior = (int) $row['id'];
}

$leiturasFornecimento = [];
foreach ($fornecimentos as $f) {
    $stmt = $pdo->prepare('SELECT leitura_anterior, leitura_atual, consumo_calculado, valor_fatura FROM leituras_fornecimento_agua WHERE periodo_id = ? AND fornecimento_id = ?');
    $stmt->execute([$periodoId, $f['id']]);
    $leiturasFornecimento[$f['id']] = $stmt->fetch();
    if (!$leiturasFornecimento[$f['id']] && $periodoAnterior) {
        $stmt = $pdo->prepare('SELECT leitura_atual AS leitura_anterior FROM leituras_fornecimento_agua WHERE periodo_id = ? AND fornecimento_id = ?');
        $stmt->execute([$periodoAnterior, $f['id']]);
        $ant = $stmt->fetch();
        $leiturasFornecimento[$f['id']] = ['leitura_anterior' => $ant['leitura_anterior'] ?? null, 'leitura_atual' => null, 'consumo_calculado' => null, 'valor_fatura' => null];
    }
    if (!$leiturasFornecimento[$f['id']]) {
        $leiturasFornecimento[$f['id']] = ['leitura_anterior' => null, 'leitura_atual' => null, 'consumo_calculado' => null, 'valor_fatura' => null];
    }
}

$leiturasApto = [];
foreach ($medidoresApto as $m) {
    $stmt = $pdo->prepare('SELECT leitura_anterior, leitura_atual, consumo_calculado, custo_rateado FROM leituras_agua_apto WHERE periodo_id = ? AND medidor_id = ?');
    $stmt->execute([$periodoId, $m['medidor_id']]);
    $leiturasApto[$m['medidor_id']] = $stmt->fetch();
    if (!$leiturasApto[$m['medidor_id']] && $periodoAnterior) {
        $stmt = $pdo->prepare('SELECT leitura_atual AS leitura_anterior FROM leituras_agua_apto WHERE periodo_id = ? AND medidor_id = ?');
        $stmt->execute([$periodoAnterior, $m['medidor_id']]);
        $ant = $stmt->fetch();
        $leiturasApto[$m['medidor_id']] = ['leitura_anterior' => $ant['leitura_anterior'] ?? null, 'leitura_atual' => null, 'consumo_calculado' => null, 'custo_rateado' => null];
    }
    if (!$leiturasApto[$m['medidor_id']]) {
        $leiturasApto[$m['medidor_id']] = ['leitura_anterior' => null, 'leitura_atual' => null, 'consumo_calculado' => null, 'custo_rateado' => null];
    }
}

$erro = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $leiturasF = [];
    $leiturasA = [];
    foreach ($fornecimentos as $f) {
        $ant = $leiturasFornecimento[$f['id']]['leitura_anterior'];
        $atual = isset($_POST['fornecimento'][$f['id']]['leitura_atual']) ? trim($_POST['fornecimento'][$f['id']]['leitura_atual']) : null;
        $fatura = isset($_POST['fornecimento'][$f['id']]['valor_fatura']) ? str_replace(',', '.', trim($_POST['fornecimento'][$f['id']]['valor_fatura'])) : null;
        $leiturasF[$f['id']] = ['leitura_anterior' => $ant, 'leitura_atual' => $atual === '' ? null : (float) $atual, 'valor_fatura' => $fatura === '' ? null : (float) $fatura];
    }
    foreach ($medidoresApto as $m) {
        $ant = $leiturasApto[$m['medidor_id']]['leitura_anterior'];
        $atual = isset($_POST['apto'][$m['medidor_id']]) ? trim($_POST['apto'][$m['medidor_id']]) : null;
        $leiturasA[$m['medidor_id']] = ['leitura_anterior' => $ant, 'leitura_atual' => $atual === '' ? null : (float) $atual];
    }

    $valid = true;
    foreach ($leiturasF as $fid => $l) {
        if ($l['leitura_atual'] !== null && $l['leitura_anterior'] !== null && $l['leitura_atual'] < $l['leitura_anterior']) {
            $erro = 'Leitura atual não pode ser menor que a anterior (fornecimentos).';
            $valid = false;
            break;
        }
    }
    if ($valid) {
        foreach ($leiturasA as $mid => $l) {
            if ($l['leitura_atual'] !== null && $l['leitura_anterior'] !== null && $l['leitura_atual'] < $l['leitura_anterior']) {
                $erro = 'Leitura atual não pode ser menor que a anterior (apartamentos).';
                $valid = false;
                break;
            }
        }
    }

    if ($valid && $erro === '') {
        $consumoTotalPredio = 0;
        $custoTotalAgua = 0;
        foreach ($fornecimentos as $f) {
            $l = $leiturasF[$f['id']];
            $consumo = ($l['leitura_atual'] !== null && $l['leitura_anterior'] !== null) ? ($l['leitura_atual'] - $l['leitura_anterior']) : null;
            if ($consumo !== null) {
                $consumoTotalPredio += $consumo;
            }
            if ($l['valor_fatura'] !== null) {
                $custoTotalAgua += $l['valor_fatura'];
            }
            $stmt = $pdo->prepare('INSERT INTO leituras_fornecimento_agua (periodo_id, fornecimento_id, leitura_anterior, leitura_atual, consumo_calculado, valor_fatura) VALUES (?,?,?,?,?,?) ON DUPLICATE KEY UPDATE leitura_anterior=VALUES(leitura_anterior), leitura_atual=VALUES(leitura_atual), consumo_calculado=VALUES(consumo_calculado), valor_fatura=VALUES(valor_fatura)');
            $stmt->execute([$periodoId, $f['id'], $l['leitura_anterior'], $l['leitura_atual'], $consumo, $l['valor_fatura']]);
        }

        foreach ($medidoresApto as $m) {
            $l = $leiturasA[$m['medidor_id']];
            $consumoApto = ($l['leitura_atual'] !== null && $l['leitura_anterior'] !== null) ? ($l['leitura_atual'] - $l['leitura_anterior']) : null;
            $custoRateado = null;
            if ($consumoApto !== null && $consumoTotalPredio > 0 && $custoTotalAgua > 0) {
                $custoRateado = round(($consumoApto / $consumoTotalPredio) * $custoTotalAgua, 2);
            }
            $stmt = $pdo->prepare('INSERT INTO leituras_agua_apto (periodo_id, medidor_id, leitura_anterior, leitura_atual, consumo_calculado, custo_rateado) VALUES (?,?,?,?,?,?) ON DUPLICATE KEY UPDATE leitura_anterior=VALUES(leitura_anterior), leitura_atual=VALUES(leitura_atual), consumo_calculado=VALUES(consumo_calculado), custo_rateado=VALUES(custo_rateado)');
            $stmt->execute([$periodoId, $m['medidor_id'], $l['leitura_anterior'], $l['leitura_atual'], $consumoApto, $custoRateado]);
        }

        header('Location: lancar_agua.php?periodo_id=' . $periodoId . '&ok=1');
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
    <title>Lançar água - Rateia+</title>
    <link rel="stylesheet" href="../assets/css/app.css">
    <style>
        .app-nav { background: rgba(0,0,0,0.4); padding: 16px 32px; }
        .app-nav a { color: #dcefff; text-decoration: none; margin-right: 20px; }
        .page { max-width: 900px; margin: 40px auto; padding: 0 20px; }
        .card { background: rgba(255,255,255,0.08); border-radius: 16px; padding: 24px; margin-bottom: 24px; color: #fff; }
        .card h2 { margin-top: 0; }
        table { width: 100%; border-collapse: collapse; color: #dcefff; }
        th, td { padding: 10px; text-align: left; border-bottom: 1px solid rgba(255,255,255,0.1); }
        th { color: #00c3ff; }
        input[type="number"], input[type="text"] { padding: 8px; border-radius: 6px; border: 1px solid rgba(255,255,255,0.2); background: rgba(255,255,255,0.1); color: #fff; width: 120px; }
        .ro { background: rgba(0,0,0,0.2); }
        .btn { padding: 10px 20px; border-radius: 8px; font-weight: 600; border: none; cursor: pointer; background: linear-gradient(90deg, #007bff, #00c3ff); color: #fff; }
        .erro { color: #ff6b6b; margin-bottom: 12px; }
        .ok { color: #51cf66; margin-bottom: 12px; }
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
            <h2>Lançamento de água — <?= htmlspecialchars($periodo['condominio_nome']) ?> (<?= $mesNome ?>/<?= $periodo['ano'] ?>)</h2>
            <form method="post">
                <h3 style="color: #00c3ff; margin-top: 0;">Fornecimentos externos</h3>
                <table>
                    <thead><tr><th>Fornecimento</th><th>Leitura anterior (m³)</th><th>Leitura atual (m³)</th><th>Consumo</th><th>Valor fatura (R$)</th></tr></thead>
                    <tbody>
                        <?php foreach ($fornecimentos as $f):
                            $lf = $leiturasFornecimento[$f['id']];
                            $consumo = ($lf['leitura_atual'] !== null && $lf['leitura_anterior'] !== null) ? ($lf['leitura_atual'] - $lf['leitura_anterior']) : null;
                        ?>
                            <tr>
                                <td><?= htmlspecialchars($f['identificacao']) ?></td>
                                <td class="ro"><input type="number" step="0.001" value="<?= $lf['leitura_anterior'] !== null ? $lf['leitura_anterior'] : '' ?>" readonly style="width:100px"></td>
                                <td><input type="number" step="0.001" name="fornecimento[<?= $f['id'] ?>][leitura_atual]" value="<?= $lf['leitura_atual'] !== null ? $lf['leitura_atual'] : '' ?>" placeholder="Atual"></td>
                                <td><?= $consumo !== null ? number_format($consumo, 3, ',', '.') : '—' ?></td>
                                <td><input type="text" inputmode="decimal" name="fornecimento[<?= $f['id'] ?>][valor_fatura]" value="<?= $lf['valor_fatura'] !== null ? number_format($lf['valor_fatura'], 2, ',', '') : '' ?>" placeholder="0,00"></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <?php if (empty($fornecimentos)): ?>
                    <p style="color: #888;">Configure os fornecimentos de água no condomínio.</p>
                <?php endif; ?>

                <h3 style="color: #00c3ff; margin-top: 24px;">Apartamentos</h3>
                <table>
                    <thead><tr><th>Apartamento</th><th>Medidor</th><th>Leitura anterior (m³)</th><th>Leitura atual (m³)</th><th>Consumo</th><th>Custo rateado (R$)</th></tr></thead>
                    <tbody>
                        <?php foreach ($medidoresApto as $m):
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
                <?php if (empty($medidoresApto)): ?>
                    <p style="color: #888;">Cadastre apartamentos e medidores de água.</p>
                <?php endif; ?>

                <?php if (!empty($fornecimentos) || !empty($medidoresApto)): ?>
                <p style="margin-top: 20px;"><button type="submit" class="btn">Salvar e calcular rateio</button></p>
                <?php endif; ?>
            </form>
        </div>
    </div>
</body>
</html>
