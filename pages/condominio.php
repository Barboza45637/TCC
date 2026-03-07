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
$stmt = $pdo->prepare('SELECT id, nome, endereco, cidade, ativo FROM condominios WHERE id = ?');
$stmt->execute([$id]);
$condominio = $stmt->fetch();
if (!$condominio) {
    header('Location: dashboard.php');
    exit;
}

$stmt = $pdo->prepare('SELECT COUNT(*) FROM apartamentos WHERE condominio_id = ? AND ativo = 1');
$stmt->execute([$id]);
$totalApartamentos = (int) $stmt->fetchColumn();

$stmt = $pdo->prepare('SELECT COUNT(*) FROM fornecimentos_agua WHERE condominio_id = ? AND ativo = 1');
$stmt->execute([$id]);
$totalFornecimentosAgua = (int) $stmt->fetchColumn();

$stmt = $pdo->prepare('SELECT COUNT(*) FROM relogios_externos_energia WHERE condominio_id = ? AND ativo = 1');
$stmt->execute([$id]);
$totalRelogiosEnergia = (int) $stmt->fetchColumn();

$stmt = $pdo->prepare('SELECT id, mes, ano, status FROM periodos WHERE condominio_id = ? ORDER BY ano DESC, mes DESC LIMIT 10');
$stmt->execute([$id]);
$periodos = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($condominio['nome']) ?> - Rateia+</title>
    <link rel="stylesheet" href="../assets/css/app.css">
    <style>
        .app-nav { background: rgba(0,0,0,0.4); backdrop-filter: blur(10px); padding: 16px 32px; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .app-nav a { color: #dcefff; text-decoration: none; margin-left: 20px; }
        .app-nav a:hover { color: #00c3ff; }
        .page { max-width: 800px; margin: 40px auto; padding: 0 20px; }
        .card { background: rgba(255,255,255,0.08); backdrop-filter: blur(20px); border-radius: 16px; border: 1px solid rgba(255,255,255,0.2); padding: 24px; margin-bottom: 24px; color: #fff; }
        .card h2 { margin-top: 0; font-size: 1.25rem; }
        .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); gap: 16px; margin-bottom: 24px; }
        .tile { background: rgba(255,255,255,0.06); border-radius: 12px; padding: 20px; text-align: center; }
        .tile a { color: #00c3ff; text-decoration: none; font-weight: 600; }
        .tile a:hover { text-decoration: underline; }
        .tile .num { font-size: 28px; font-weight: 700; color: #00c3ff; }
        table { width: 100%; border-collapse: collapse; color: #dcefff; }
        th, td { padding: 10px; text-align: left; border-bottom: 1px solid rgba(255,255,255,0.1); }
        th { color: #00c3ff; }
        .badge { font-size: 12px; padding: 4px 8px; border-radius: 12px; }
        .badge-aberto { background: rgba(0,195,255,0.3); }
        .badge-fechado { background: rgba(255,255,255,0.15); color: #999; }
        .btn { display: inline-block; padding: 10px 18px; border-radius: 8px; text-decoration: none; font-weight: 600; color: #fff; background: linear-gradient(90deg, #007bff, #00c3ff); margin-top: 8px; }
        .btn:hover { box-shadow: 0 0 20px rgba(0,195,255,0.5); }
    </style>
</head>
<body>

    <nav class="app-nav">
        <div>
            <a href="dashboard.php" style="font-weight: 600;">Rateia+</a>
            <a href="dashboard.php">Dashboard</a>
            <a href="condominios.php">Condomínios</a>
        </div>
        <a href="logout.php">Sair</a>
    </nav>

    <div class="page">
        <div class="card">
            <h2><?= htmlspecialchars($condominio['nome']) ?></h2>
            <?php if ($condominio['cidade']): ?>
                <p style="color: #aaa;"><?= htmlspecialchars($condominio['cidade']) ?></p>
            <?php endif; ?>
            <p style="margin-top: 16px;">
                <a href="condominios.php?acao=editar&id=<?= $id ?>" class="btn">Editar condomínio</a>
            </p>
        </div>

        <div class="card">
            <h2>Resumo</h2>
            <div class="grid">
                <div class="tile">
                    <div class="num"><?= $totalApartamentos ?></div>
                    <a href="apartamentos.php?condominio_id=<?= $id ?>">Apartamentos</a>
                </div>
                <div class="tile">
                    <div class="num"><?= $totalFornecimentosAgua ?></div>
                    <a href="config_agua.php?condominio_id=<?= $id ?>">Config. Água</a>
                </div>
                <div class="tile">
                    <div class="num"><?= $totalRelogiosEnergia ?></div>
                    <a href="config_energia.php?condominio_id=<?= $id ?>">Config. Energia</a>
                </div>
            </div>
        </div>

        <div class="card">
            <h2>Períodos recentes</h2>
            <?php if (count($periodos) === 0): ?>
                <p style="color: #888;">Nenhum período cadastrado. Abra um período para começar a lançar leituras.</p>
                <a href="periodo_abrir.php?condominio_id=<?= $id ?>" class="btn">Abrir período</a>
            <?php else: ?>
                <table>
                    <thead>
                        <tr><th>Mês/Ano</th><th>Status</th><th>Ações</th></tr>
                    </thead>
                    <tbody>
                        <?php
                        $meses = ['', 'Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun', 'Jul', 'Ago', 'Set', 'Out', 'Nov', 'Dez'];
                        foreach ($periodos as $p):
                            $mesNome = $meses[(int)$p['mes']] ?? $p['mes'];
                        ?>
                            <tr>
                                <td><?= $mesNome ?>/<?= $p['ano'] ?></td>
                                <td>
                                    <span class="badge <?= $p['status'] === 'aberto' ? 'badge-aberto' : 'badge-fechado' ?>">
                                        <?= $p['status'] === 'aberto' ? 'Aberto' : 'Fechado' ?>
                                    </span>
                                </td>
                                <td><a href="periodo.php?id=<?= (int) $p['id'] ?>">Abrir</a></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <a href="periodo_abrir.php?condominio_id=<?= $id ?>" class="btn">+ Novo período</a>
                <a href="historico_periodos.php?condominio_id=<?= $id ?>" style="margin-left: 12px; color: #00c3ff;">Ver todo o histórico</a>
            <?php endif; ?>
        </div>
    </div>

</body>
</html>
