<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

iniciarSessao();
requireLogin();

$condominioId = (int) ($_GET['condominio_id'] ?? 0);
$apartamentoId = (int) ($_GET['apartamento_id'] ?? 0);
if (!$condominioId || !$apartamentoId) {
    header('Location: dashboard.php');
    exit;
}

$pdo = conectarBanco();
$stmt = $pdo->prepare('SELECT id, identificacao FROM apartamentos WHERE id = ? AND condominio_id = ?');
$stmt->execute([$apartamentoId, $condominioId]);
$apartamento = $stmt->fetch();
if (!$apartamento) {
    header('Location: config_agua.php?condominio_id=' . $condominioId);
    exit;
}

$erro = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ident = trim($_POST['identificacao'] ?? '');
    if ($ident === '') {
        $erro = 'Informe a identificação do medidor.';
    } else {
        $pdo->prepare('INSERT INTO medidores_agua (apartamento_id, identificacao) VALUES (?, ?)')->execute([$apartamentoId, $ident]);
        header('Location: config_agua.php?condominio_id=' . $condominioId . '&ok=1');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Medidor de água - Rateia+</title>
    <link rel="stylesheet" href="../assets/css/app.css">
    <style>
        .app-nav { background: rgba(0,0,0,0.4); padding: 16px 32px; }
        .app-nav a { color: #dcefff; text-decoration: none; }
        .page { max-width: 500px; margin: 40px auto; padding: 0 20px; }
        .card { background: rgba(255,255,255,0.08); border-radius: 16px; padding: 24px; color: #fff; }
        .form-group { margin-bottom: 16px; }
        .form-group label { display: block; margin-bottom: 6px; color: #dcefff; }
        .form-group input { width: 100%; padding: 10px; border-radius: 8px; border: 1px solid rgba(255,255,255,0.2); background: rgba(255,255,255,0.1); color: #fff; box-sizing: border-box; }
        .erro { color: #ff6b6b; margin-bottom: 12px; }
        .btn { display: inline-block; padding: 10px 18px; border-radius: 8px; text-decoration: none; font-weight: 600; border: none; cursor: pointer; }
        .btn-primary { background: linear-gradient(90deg, #007bff, #00c3ff); color: #fff; }
        .btn-secondary { background: rgba(255,255,255,0.15); color: #dcefff; margin-left: 10px; }
    </style>
</head>
<body>
    <nav class="app-nav">
        <a href="config_agua.php?condominio_id=<?= $condominioId ?>">← Config. Água</a>
    </nav>
    <div class="page">
        <div class="card">
            <h2>Medidor de água — Apto <?= htmlspecialchars($apartamento['identificacao']) ?></h2>
            <?php if ($erro): ?><p class="erro"><?= htmlspecialchars($erro) ?></p><?php endif; ?>
            <form method="post">
                <div class="form-group">
                    <label for="identificacao">Identificação / código do medidor</label>
                    <input type="text" id="identificacao" name="identificacao" placeholder="Ex: Hidrômetro 101" value="<?= htmlspecialchars($_POST['identificacao'] ?? '') ?>">
                </div>
                <button type="submit" class="btn btn-primary">Salvar</button>
                <a href="config_agua.php?condominio_id=<?= $condominioId ?>" class="btn btn-secondary">Cancelar</a>
            </form>
        </div>
    </div>
</body>
</html>
