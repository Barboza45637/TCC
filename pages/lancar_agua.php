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

$stmt = $pdo->prepare('
    SELECT p.id, p.mes, p.ano, p.status, p.condominio_id, c.nome AS condominio_nome
    FROM periodos p
    JOIN condominios c ON c.id = p.condominio_id
    WHERE p.id = ?
');
$stmt->execute([$periodoId]);

$periodo = $stmt->fetch();

if (!$periodo || $periodo['status'] !== 'aberto') {
    header('Location: periodo.php?id=' . $periodoId);
    exit;
}

$condominioId = (int) $periodo['condominio_id'];

$stmt = $pdo->prepare('
    SELECT id, identificacao
    FROM fornecimentos_agua
    WHERE condominio_id = ? AND ativo = 1
    ORDER BY id
');
$stmt->execute([$condominioId]);
$fornecimentos = $stmt->fetchAll();

$stmt = $pdo->prepare('
    SELECT
        m.id AS medidor_id,
        m.identificacao AS medidor_ident,
        a.id AS apartamento_id,
        a.identificacao AS apto_ident
    FROM apartamentos a
    JOIN medidores_agua m
        ON m.apartamento_id = a.id
        AND m.ativo = 1
    WHERE a.condominio_id = ?
        AND a.ativo = 1
    ORDER BY a.identificacao
');
$stmt->execute([$condominioId]);
$medidoresApto = $stmt->fetchAll();

$periodoAnterior = null;

$stmt = $pdo->prepare('
    SELECT id
    FROM periodos
    WHERE condominio_id = ?
        AND status = ?
        AND (
            ano < ?
            OR (ano = ? AND mes < ?)
        )
    ORDER BY ano DESC, mes DESC
    LIMIT 1
');

$stmt->execute([
    $condominioId,
    'fechado',
    $periodo['ano'],
    $periodo['ano'],
    $periodo['mes']
]);

$row = $stmt->fetch();

if ($row) {
    $periodoAnterior = (int) $row['id'];
}

/*
|--------------------------------------------------------------------------
| LEITURAS DOS FORNECIMENTOS
|--------------------------------------------------------------------------
*/

$leiturasFornecimento = [];

foreach ($fornecimentos as $f) {

    $stmt = $pdo->prepare('
        SELECT valor_fatura
        FROM leituras_fornecimento_agua
        WHERE periodo_id = ?
            AND fornecimento_id = ?
    ');

    $stmt->execute([$periodoId, $f['id']]);

    $dados = $stmt->fetch();

    $leiturasFornecimento[$f['id']] = [
        'valor_fatura' => $dados['valor_fatura'] ?? null
    ];
}

/*
|--------------------------------------------------------------------------
| LEITURAS DOS APARTAMENTOS
|--------------------------------------------------------------------------
*/

$leiturasApto = [];

foreach ($medidoresApto as $m) {

    $stmt = $pdo->prepare('
        SELECT
            leitura_anterior,
            leitura_atual,
            consumo_calculado,
            custo_rateado
        FROM leituras_agua_apto
        WHERE periodo_id = ?
            AND medidor_id = ?
    ');

    $stmt->execute([$periodoId, $m['medidor_id']]);

    $dados = $stmt->fetch();

    if (!$dados && $periodoAnterior) {

        $stmt = $pdo->prepare('
            SELECT leitura_atual AS leitura_anterior
            FROM leituras_agua_apto
            WHERE periodo_id = ?
                AND medidor_id = ?
        ');

        $stmt->execute([$periodoAnterior, $m['medidor_id']]);

        $anterior = $stmt->fetch();

        $dados = [
            'leitura_anterior' => $anterior['leitura_anterior'] ?? null,
            'leitura_atual' => null,
            'consumo_calculado' => null,
            'custo_rateado' => null
        ];
    }

    if (!$dados) {
        $dados = [
            'leitura_anterior' => null,
            'leitura_atual' => null,
            'consumo_calculado' => null,
            'custo_rateado' => null
        ];
    }

    $leiturasApto[$m['medidor_id']] = $dados;
}

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $leiturasF = [];
    $leiturasA = [];

    /*
    |--------------------------------------------------------------------------
    | RECEBE FORNECIMENTOS
    |--------------------------------------------------------------------------
    */

    foreach ($fornecimentos as $f) {

        $fatura = isset($_POST['fornecimento'][$f['id']]['valor_fatura'])
            ? str_replace(',', '.', trim($_POST['fornecimento'][$f['id']]['valor_fatura']))
            : null;

        $leiturasF[$f['id']] = [
            'valor_fatura' => $fatura === '' ? null : (float) $fatura
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | RECEBE APARTAMENTOS
    |--------------------------------------------------------------------------
    */

    foreach ($medidoresApto as $m) {

        $ant = isset($_POST['apto'][$m['medidor_id']]['leitura_anterior'])
            ? trim($_POST['apto'][$m['medidor_id']]['leitura_anterior'])
            : null;

        $atual = isset($_POST['apto'][$m['medidor_id']]['leitura_atual'])
            ? trim($_POST['apto'][$m['medidor_id']]['leitura_atual'])
            : null;

        $leiturasA[$m['medidor_id']] = [
            'leitura_anterior' => $ant === '' ? null : (float) $ant,
            'leitura_atual' => $atual === '' ? null : (float) $atual
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | VALIDAÇÕES
    |--------------------------------------------------------------------------
    */

    $valid = true;

    foreach ($leiturasA as $mid => $l) {

        if (
            $l['leitura_atual'] !== null
            && $l['leitura_anterior'] !== null
            && $l['leitura_atual'] < $l['leitura_anterior']
        ) {
            $erro = 'Leitura atual não pode ser menor que a anterior (apartamentos).';
            $valid = false;
            break;
        }
    }

    /*
    |--------------------------------------------------------------------------
    | SALVA E CALCULA RATEIO
    |--------------------------------------------------------------------------
    */

    if ($valid && $erro === '') {

        $consumoTotalAptos = 0;
        $custoTotalAgua = 0;
        $consumosApto = [];

        foreach ($medidoresApto as $m) {

            $l = $leiturasA[$m['medidor_id']];

            $consumoApto = (
                $l['leitura_atual'] !== null
                && $l['leitura_anterior'] !== null
            )
                ? ($l['leitura_atual'] - $l['leitura_anterior']) / 1000
                : null;

            $consumosApto[$m['medidor_id']] = $consumoApto;

            if ($consumoApto !== null) {
                $consumoTotalAptos += $consumoApto;
            }
        }

        /*
        |--------------------------------------------------------------------------
        | SALVA FATURAS DOS FORNECIMENTOS (soma = custo total a ratear)
        |--------------------------------------------------------------------------
        */

        foreach ($fornecimentos as $f) {

            $l = $leiturasF[$f['id']];

            if ($l['valor_fatura'] !== null) {
                $custoTotalAgua += $l['valor_fatura'];
            }

            $stmt = $pdo->prepare('
                INSERT INTO leituras_fornecimento_agua
                (
                    periodo_id,
                    fornecimento_id,
                    leitura_anterior,
                    leitura_atual,
                    consumo_calculado,
                    valor_fatura
                )
                VALUES (?,?,?,?,?,?)
                ON DUPLICATE KEY UPDATE
                    leitura_anterior = NULL,
                    leitura_atual = NULL,
                    consumo_calculado = NULL,
                    valor_fatura = VALUES(valor_fatura)
            ');

            $stmt->execute([
                $periodoId,
                $f['id'],
                null,
                null,
                null,
                $l['valor_fatura']
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | RATEIO: (consumo apto / consumo total aptos) × soma das faturas
        |--------------------------------------------------------------------------
        */

        foreach ($medidoresApto as $m) {

            $l = $leiturasA[$m['medidor_id']];
            $consumoApto = $consumosApto[$m['medidor_id']];

            $custoRateado = null;

            if (
                $consumoApto !== null
                && $consumoTotalAptos > 0
                && $custoTotalAgua > 0
            ) {

                $custoRateado = round(
                    ($consumoApto / $consumoTotalAptos) * $custoTotalAgua,
                    2
                );
            }

            $stmt = $pdo->prepare('
                INSERT INTO leituras_agua_apto
                (
                    periodo_id,
                    medidor_id,
                    leitura_anterior,
                    leitura_atual,
                    consumo_calculado,
                    custo_rateado
                )
                VALUES (?,?,?,?,?,?)
                ON DUPLICATE KEY UPDATE
                    leitura_anterior = VALUES(leitura_anterior),
                    leitura_atual = VALUES(leitura_atual),
                    consumo_calculado = VALUES(consumo_calculado),
                    custo_rateado = VALUES(custo_rateado)
            ');

            $stmt->execute([
                $periodoId,
                $m['medidor_id'],
                $l['leitura_anterior'],
                $l['leitura_atual'],
                $consumoApto,
                $custoRateado
            ]);
        }

        $stmt = $pdo->prepare('
            INSERT INTO relatorios_apto (periodo_id, apartamento_id, consumo_agua_m3, custo_agua, custo_total)
            SELECT
                ? AS periodo_id,
                sub.apartamento_id,
                sub.consumo_agua_m3,
                sub.custo_agua,
                IF(
                    sub.custo_agua IS NULL AND r.custo_energia IS NULL,
                    NULL,
                    COALESCE(sub.custo_agua, 0) + COALESCE(r.custo_energia, 0)
                )
            FROM (
                SELECT
                    m.apartamento_id,
                    SUM(l.consumo_calculado) AS consumo_agua_m3,
                    SUM(l.custo_rateado) AS custo_agua
                FROM leituras_agua_apto l
                INNER JOIN medidores_agua m ON m.id = l.medidor_id
                WHERE l.periodo_id = ?
                GROUP BY m.apartamento_id
            ) sub
            LEFT JOIN relatorios_apto r
                ON r.periodo_id = ?
                AND r.apartamento_id = sub.apartamento_id
            ON DUPLICATE KEY UPDATE
                consumo_agua_m3 = VALUES(consumo_agua_m3),
                custo_agua = VALUES(custo_agua),
                custo_total = VALUES(custo_total),
                gerado_em = NOW()
        ');
        $stmt->execute([$periodoId, $periodoId, $periodoId]);

        header('Location: lancar_agua.php?periodo_id=' . $periodoId . '&ok=1');
        exit;
    }
}

$meses = [
    '',
    'Jan',
    'Fev',
    'Mar',
    'Abr',
    'Mai',
    'Jun',
    'Jul',
    'Ago',
    'Set',
    'Out',
    'Nov',
    'Dez'
];

$mesNome = $meses[(int) $periodo['mes']] ?? $periodo['mes'];

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lançar água - Rateia+</title>

    <link rel="stylesheet" href="../assets/css/app.css">

    <style>
        .app-nav {
            background: rgba(0,0,0,0.4);
            padding: 16px 32px;
        }

        .app-nav a {
            color: #dcefff;
            text-decoration: none;
            margin-right: 20px;
        }

        .page {
            max-width: 900px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .card {
            background: rgba(255,255,255,0.08);
            border-radius: 16px;
            padding: 24px;
            margin-bottom: 24px;
            color: #fff;
        }

        .card h2 {
            margin-top: 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            color: #dcefff;
        }

        th,
        td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        th {
            color: #00c3ff;
        }

        input[type="number"],
        input[type="text"] {
            padding: 8px;
            border-radius: 6px;
            border: 1px solid rgba(255,255,255,0.2);
            background: rgba(255,255,255,0.1);
            color: #fff;
            width: 120px;
        }

        .btn {
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            background: linear-gradient(90deg, #007bff, #00c3ff);
            color: #fff;
        }

        .erro {
            color: #ff6b6b;
            margin-bottom: 12px;
        }

        .ok {
            color: #51cf66;
            margin-bottom: 12px;
        }
    </style>
</head>

<body>

<nav class="app-nav">
    <a href="periodo.php?id=<?= $periodoId ?>">
        ← Período <?= $mesNome ?>/<?= $periodo['ano'] ?>
    </a>

    <a href="logout.php">Sair</a>
</nav>

<div class="page">

    <?php if (!empty($_GET['ok'])): ?>
        <p class="ok">Leituras salvas e rateio calculado.</p>
    <?php endif; ?>

    <?php if ($erro): ?>
        <p class="erro"><?= htmlspecialchars($erro) ?></p>
    <?php endif; ?>

    <div class="card">

        <h2>
            Lançamento de água —
            <?= htmlspecialchars($periodo['condominio_nome']) ?>
            (<?= $mesNome ?>/<?= $periodo['ano'] ?>)
        </h2>

        <form method="post">

            <h3 style="color: #00c3ff; margin-top: 0;">
                Faturas dos fornecimentos
            </h3>

            <p style="color: #888; margin-top: 0; font-size: 0.95em;">
                Informe o valor de cada fatura. O total será rateado entre os apartamentos
                conforme o consumo de cada um.
            </p>

            <table>

                <thead>
                    <tr>
                        <th>Fornecimento</th>
                        <th>Valor fatura (R$)</th>
                    </tr>
                </thead>

                <tbody>

                <?php foreach ($fornecimentos as $f):

                    $lf = $leiturasFornecimento[$f['id']];

                ?>

                    <tr>

                        <td><?= htmlspecialchars($f['identificacao']) ?></td>

                        <td>
                            <input
                                type="text"
                                inputmode="decimal"
                                name="fornecimento[<?= $f['id'] ?>][valor_fatura]"
                                value="<?= $lf['valor_fatura'] !== null ? number_format($lf['valor_fatura'], 2, ',', '') : '' ?>"
                                placeholder="0,00"
                            >
                        </td>

                    </tr>

                <?php endforeach; ?>

                </tbody>

            </table>

            <?php if (empty($fornecimentos)): ?>
                <p style="color: #888;">
                    Configure os fornecimentos de água no condomínio.
                </p>
            <?php endif; ?>

            <h3 style="color: #00c3ff; margin-top: 24px;">
                Apartamentos
            </h3>

            <table>

                <thead>
                    <tr>
                        <th>Apartamento</th>
                        <th>Medidor</th>
                        <th>Leitura anterior (m³)</th>
                        <th>Leitura atual (m³)</th>
                        <th>Consumo</th>
                        <th>Custo rateado (R$)</th>
                    </tr>
                </thead>

                <tbody>

                <?php foreach ($medidoresApto as $m):

                    $la = $leiturasApto[$m['medidor_id']];

                    $consumo = (
                        $la['leitura_atual'] !== null
                        && $la['leitura_anterior'] !== null
                    )
                        ? ($la['leitura_atual'] - $la['leitura_anterior']) / 1000
                        : null;

                ?>

                    <tr>

                        <td><?= htmlspecialchars($m['apto_ident']) ?></td>

                        <td>
                            <?= htmlspecialchars($m['medidor_ident'] ?: '—') ?>
                        </td>

                        <td>
                            <input
                                type="number"
                                step="0.001"
                                name="apto[<?= $m['medidor_id'] ?>][leitura_anterior]"
                                value="<?= $la['leitura_anterior'] !== null ? $la['leitura_anterior'] : '' ?>"
                                placeholder="Anterior"
                            >
                        </td>

                        <td>
                            <input
                                type="number"
                                step="0.001"
                                name="apto[<?= $m['medidor_id'] ?>][leitura_atual]"
                                value="<?= $la['leitura_atual'] !== null ? $la['leitura_atual'] : '' ?>"
                                placeholder="Atual"
                            >
                        </td>

                        <td>
                            <?= $consumo !== null
                                ? number_format($consumo, 3, ',', '.')
                                : '—'
                            ?>
                        </td>

                        <td>
                            <?= $la['custo_rateado'] !== null
                                ? 'R$ ' . number_format($la['custo_rateado'], 2, ',', '.')
                                : '—'
                            ?>
                        </td>

                    </tr>

                <?php endforeach; ?>

                </tbody>

            </table>

            <?php if (empty($medidoresApto)): ?>
                <p style="color: #888;">
                    Cadastre apartamentos e medidores de água.
                </p>
            <?php endif; ?>

            <?php if (!empty($fornecimentos) || !empty($medidoresApto)): ?>

                <p style="margin-top: 20px;">
                    <button type="submit" class="btn">
                        Salvar e calcular rateio
                    </button>
                </p>

            <?php endif; ?>

        </form>

    </div>

</div>

</body>
</html>