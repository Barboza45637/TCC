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

$stmt = $pdo->prepare('SELECT id, identificacao, ativo FROM apartamentos WHERE condominio_id = ? ORDER BY identificacao');
$stmt->execute([$condominioId]);
$apartamentos = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apartamentos - <?= htmlspecialchars($condominio['nome']) ?> - Rateia+</title>
    <link rel="stylesheet" href="../assets/css/app.css">
    <style>
        .app-nav { background: rgba(0,0,0,0.4); padding: 16px 32px; display: flex; gap: 20px; align-items: center; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .app-nav a { color: #dcefff; text-decoration: none; }
        .app-nav a:hover { color: #00c3ff; }
        .page { max-width: 800px; margin: 40px auto; padding: 0 20px; }
        .card { background: rgba(255,255,255,0.08); border-radius: 16px; border: 1px solid rgba(255,255,255,0.2); padding: 24px; color: #fff; backdrop-filter: blur(10px); }
        table { width: 100%; border-collapse: collapse; color: #dcefff; margin-top: 20px; }
        th, td { padding: 14px; text-align: left; border-bottom: 1px solid rgba(255,255,255,0.1); }
        th { color: #00c3ff; text-transform: uppercase; font-size: 12px; letter-spacing: 1px; }
        
        .btn { display: inline-block; padding: 10px 18px; border-radius: 8px; text-decoration: none; font-weight: 600; color: #fff; background: linear-gradient(90deg, #007bff, #00c3ff); transition: 0.3s; border: none; cursor: pointer; }
        .btn:hover { opacity: 0.9; transform: translateY(-2px); box-shadow: 0 4px 12px rgba(0, 195, 255, 0.3); }
        
        /* Estilo do botão Editar na tabela */
        .btn-edit-table { background: rgba(0, 195, 255, 0.15); color: #00c3ff; border: 1px solid #00c3ff; padding: 6px 12px; font-size: 13px; }
        .btn-edit-table:hover { background: #00c3ff; color: #fff; }
    </style>
</head>
<body>

    <nav class="app-nav">
        <a href="dashboard.php">Rateia+</a>
        <a href="condominio.php?id=<?= $condominioId ?>">← <?= htmlspecialchars($condominio['nome']) ?></a>
        <a href="logout.php">Sair</a>
    </nav>

    <div class="page">
        <div class="card">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <h2>Apartamentos</h2>
                <a href="apartamento_form.php?condominio_id=<?= $condominioId ?>" class="btn">+ Novo</a>
            </div>

            <?php if (count($apartamentos) === 0): ?>
                <p style="color: #888; margin-top: 20px;">Nenhum apartamento cadastrado.</p>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Identificação</th>
                            <th>Status</th>
                            <th style="text-align: right;">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($apartamentos as $a): ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($a['identificacao']) ?></strong></td>
                                <td>
                                    <span style="color: <?= $a['ativo'] ? '#00ff88' : '#ff4444' ?>;">
                                        <?= $a['ativo'] ? '● Ativo' : '○ Inativo' ?>
                                    </span>
                                </td>
                                <td style="text-align: right;">
                                    <a href="apartamentos_editar.php?condominio_id=<?= $condominioId ?>&id=<?= $a['id'] ?>" class="btn btn-edit-table">
                                        Editar / Excluir
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>

</body>
</html>