<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

iniciarSessao();
requireLogin();

$condominioId = isset($_GET['condominio_id']) ? (int) $_GET['condominio_id'] : 0;
if (!$condominioId) {
    header('Location: dashboard.php');
    exit;
}

$pdo = conectarBanco();
$stmt = $pdo->prepare('SELECT id, nome FROM condominios WHERE id = ?');
$stmt->execute([$condominioId]);
$condominio = $stmt->fetch();
if (!$condominio) {
    header('Location: dashboard.php');
    exit;
}

$stmt = $pdo->prepare('SELECT id, mes, ano, status FROM periodos WHERE condominio_id = ? ORDER BY ano DESC, mes DESC');
$stmt->execute([$condominioId]);
$periodos = $stmt->fetchAll();

$meses = ['', 'Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun', 'Jul', 'Ago', 'Set', 'Out', 'Nov', 'Dez'];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Histórico de períodos - Rateia+</title>
    <link rel="stylesheet" href="../assets/css/app.css">
    <style>
        .app-nav { background: rgba(0,0,0,0.4); padding: 16px 32px; display: flex; gap: 20px; align-items: center; }
        .app-nav a { color: #dcefff; text-decoration: none; }
        .page { max-width: 600px; margin: 40px auto; padding: 0 20px; }
        .card { background: rgba(255,255,255,0.08); border-radius: 16px; padding: 24px; color: #fff; }
        table { width: 100%; border-collapse: collapse; color: #dcefff; }
        th, td { padding: 10px; text-align: left; border-bottom: 1px solid rgba(255,255,255,0.1); }
        th { color: #00c3ff; }
        .badge { font-size: 12px; padding: 4px 8px; border-radius: 12px; }
        .badge-aberto { background: rgba(0,195,255,0.3); }
        .badge-fechado { background: rgba(255,255,255,0.15); color: #999; }
    </style>
</head>
<body>
    <nav class="app-nav">
        <a href="condominio.php?id=<?= $condominioId ?>">← <?= htmlspecialchars($condominio['nome']) ?></a>
        <a href="logout.php">Sair</a>
    </nav>
    <div class="page">
        <div class="card">
            <h2>Histórico de períodos</h2>
            <p style="color: #aaa;">Consultar qualquer período (fechados são somente leitura).</p>
            <table>
                <thead>
                    <tr><th>Mês/Ano</th><th>Status</th><th>Ações</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($periodos as $p): ?>
                        <tr>
                            <td><?= $meses[(int)$p['mes']] ?? $p['mes'] ?>/<?= $p['ano'] ?></td>
                            <td>
                                <span class="badge <?= $p['status'] === 'aberto' ? 'badge-aberto' : 'badge-fechado' ?>">
                                    <?= $p['status'] === 'aberto' ? 'Aberto' : 'Fechado' ?>
                                </span>
                            </td>
                            <td>
                                <a href="periodo.php?id=<?= (int)$p['id'] ?>">Abrir</a>
                                <a href="periodo_resumo.php?periodo_id=<?= (int)$p['id'] ?>" style="margin-left: 12px;">Resumo</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php if (empty($periodos)): ?>
                <p style="color: #888;">Nenhum período cadastrado.</p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
