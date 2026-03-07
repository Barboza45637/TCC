<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

iniciarSessao();
requireLogin();

$pdo = conectarBanco();
$stmt = $pdo->query('SELECT id, nome, cidade, ativo, criado_em FROM condominios ORDER BY nome');
$condominios = $stmt->fetchAll();

$mesAtual = (int) date('n');
$anoAtual = (int) date('Y');
$periodosAbertos = [];
foreach ($condominios as $c) {
    $st = $pdo->prepare('SELECT id FROM periodos WHERE condominio_id = ? AND status = ? AND mes = ? AND ano = ?');
    $st->execute([$c['id'], 'aberto', $mesAtual, $anoAtual]);
    $periodosAbertos[$c['id']] = $st->fetch() !== false;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Rateia+</title>
    <link rel="stylesheet" href="../tela1/consulta.css">
    <style>
        .app-nav { background: rgba(0,0,0,0.4); backdrop-filter: blur(10px); padding: 16px 32px; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .app-nav a { color: #dcefff; text-decoration: none; margin-left: 20px; }
        .app-nav a:hover { color: #00c3ff; }
        .dashboard { max-width: 900px; margin: 40px auto; padding: 0 20px; }
        .card { background: rgba(255,255,255,0.08); backdrop-filter: blur(20px); border-radius: 16px; border: 1px solid rgba(255,255,255,0.2); padding: 24px; margin-bottom: 24px; color: #fff; }
        .card h2 { margin-top: 0; font-size: 1.35rem; }
        table { width: 100%; border-collapse: collapse; color: #dcefff; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid rgba(255,255,255,0.1); }
        th { color: #00c3ff; font-weight: 600; }
        .badge { display: inline-block; padding: 4px 10px; border-radius: 20px; font-size: 12px; }
        .badge-aberto { background: rgba(0,195,255,0.3); color: #00c3ff; }
        .badge-fechado { background: rgba(255,255,255,0.15); color: #aaa; }
        .btn { display: inline-block; padding: 10px 18px; border-radius: 8px; text-decoration: none; font-weight: 600; transition: 0.3s; border: none; cursor: pointer; }
        .btn-primary { background: linear-gradient(90deg, #007bff, #00c3ff); color: #fff; }
        .btn-primary:hover { box-shadow: 0 0 20px rgba(0,195,255,0.5); }
        .btn-small { padding: 6px 12px; font-size: 13px; }
        .acoes a { margin-right: 8px; color: #00c3ff; text-decoration: none; }
        .acoes a:hover { text-decoration: underline; }
        .empty { text-align: center; padding: 40px; color: #888; }
        .user-info { color: #dcefff; font-size: 14px; }
    </style>
</head>
<body>

    <video autoplay muted loop class="video-bg">
        <source src="../tela1/luz.mp4" type="video/mp4">
    </video>

    <nav class="app-nav">
        <div>
            <a href="dashboard.php" class="logo" style="font-size: 20px; font-weight: 600;">Rateia+</a>
            <a href="dashboard.php">Dashboard</a>
            <a href="condominios.php">Condomínios</a>
        </div>
        <div class="user-info">
            <?= htmlspecialchars($_SESSION['admin_nome'] ?? 'Admin') ?>
            <a href="logout.php">Sair</a>
        </div>
    </nav>

    <div class="dashboard">
        <div class="card">
            <h2>Condomínios</h2>
            <p style="color: #aaa; margin-bottom: 20px;">Selecione um condomínio para gerenciar apartamentos, medidores e períodos de rateio.</p>
            <?php if (count($condominios) === 0): ?>
                <div class="empty">
                    <p>Nenhum condomínio cadastrado.</p>
                    <a href="condominios.php?acao=novo" class="btn btn-primary">Cadastrar primeiro condomínio</a>
                </div>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Nome</th>
                            <th>Cidade</th>
                            <th>Período <?= $mesAtual ?>/<?= $anoAtual ?></th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($condominios as $c): ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($c['nome']) ?></strong></td>
                                <td><?= htmlspecialchars($c['cidade'] ?? '—') ?></td>
                                <td>
                                    <?php if (!empty($periodosAbertos[$c['id']])): ?>
                                        <span class="badge badge-aberto">Aberto</span>
                                    <?php else: ?>
                                        <span class="badge badge-fechado">Fechado / não iniciado</span>
                                    <?php endif; ?>
                                </td>
                                <td class="acoes">
                                    <a href="condominio.php?id=<?= (int) $c['id'] ?>">Abrir</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <p style="margin-top: 20px;">
                    <a href="condominios.php?acao=novo" class="btn btn-primary btn-small">+ Novo condomínio</a>
                </p>
            <?php endif; ?>
        </div>
    </div>

</body>
</html>
