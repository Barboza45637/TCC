<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

iniciarSessao();
requireLogin();

$condominioId = isset($_GET['condominio_id']) ? (int) $_GET['condominio_id'] : (isset($_POST['condominio_id']) ? (int) $_POST['condominio_id'] : 0);
$apartamentoId = isset($_GET['apartamento_id']) ? (int) $_GET['apartamento_id'] : (isset($_POST['apartamento_id']) ? (int) $_POST['apartamento_id'] : 0);

if (!$condominioId || !$apartamentoId) {
    header('Location: config_agua.php');
    exit;
}

$pdo = conectarBanco();

$stmt = $pdo->prepare('SELECT id, nome FROM condominios WHERE id = ?');
$stmt->execute([$condominioId]);
$condominio = $stmt->fetch();
if (!$condominio) {
    header('Location: config_agua.php');
    exit;
}

$stmt = $pdo->prepare('SELECT id, identificacao FROM apartamentos WHERE id = ? AND condominio_id = ?');
$stmt->execute([$apartamentoId, $condominioId]);
$apartamento = $stmt->fetch();
if (!$apartamento) {
    header('Location: config_agua.php?condominio_id=' . $condominioId);
    exit;
}

$stmt = $pdo->prepare('SELECT m.id, m.identificacao FROM medidores_agua m WHERE m.apartamento_id = ? AND m.ativo = 1');
$stmt->execute([$apartamentoId]);
$medidor = $stmt->fetch();

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['acao'])) {
    if ($_POST['acao'] === 'salvar_medidor') {
        $novaIdentificacao = trim($_POST['identificacao'] ?? '');
        if ($novaIdentificacao !== '') {
            try {
                $pdo->beginTransaction();

                if ($medidor) {
                    $pdo->prepare('UPDATE medidores_agua SET identificacao = ? WHERE apartamento_id = ? AND ativo = 1')
                        ->execute([$novaIdentificacao, $apartamentoId]);
                } else {
                    $pdo->prepare('INSERT INTO medidores_agua (apartamento_id, identificacao) VALUES (?, ?)')
                        ->execute([$apartamentoId, $novaIdentificacao]);
                }

                $pdo->commit();
                header('Location: config_agua.php?condominio_id=' . $condominioId . '&ok=1');
                exit;
            } catch (PDOException $e) {
                $pdo->rollBack();
                $erro = 'Não foi possível salvar a alteração. Tente novamente.';
            }
        } else {
            $erro = 'Preencha a identificação do medidor.';
        }
    }

    if ($_POST['acao'] === 'excluir_medidor') {
        try {
            $pdo->beginTransaction();
            $pdo->prepare('UPDATE medidores_agua SET ativo = 0 WHERE apartamento_id = ?')->execute([$apartamentoId]);
            $pdo->commit();
            header('Location: config_agua.php?condominio_id=' . $condominioId . '&ok=1');
            exit;
        } catch (PDOException $e) {
            $pdo->rollBack();
            $erro = 'Não foi possível excluir o medidor. Tente novamente.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar medidor de água - Rateia+</title>
    <link rel="stylesheet" href="../assets/css/app.css">
    <style>
        .app-nav { background: rgba(0,0,0,0.4); padding: 16px 32px; display: flex; gap: 20px; align-items: center; }
        .app-nav a { color: #dcefff; text-decoration: none; }
        .page { max-width: 700px; margin: 40px auto; padding: 0 20px; }
        .card { background: rgba(255,255,255,0.08); border-radius: 16px; padding: 24px; margin-bottom: 24px; color: #fff; }
        .card h2 { margin-top: 0; }
        .btn { display: inline-block; padding: 8px 14px; border-radius: 8px; text-decoration: none; font-weight: 600; color: #fff; background: linear-gradient(90deg, #007bff, #00c3ff); border: none; cursor: pointer; transition: 0.3s ease; }
        .btn:hover { opacity: 0.9; transform: translateY(-2px); box-shadow: 0 4px 12px rgba(0, 195, 255, 0.3); }
        .btn-secondary { background: linear-gradient(90deg, #6c757d, #495057); }
        .form-group { margin-bottom: 18px; }
        .form-group label { display: block; margin-bottom: 6px; color: #dcefff; }
        .form-group select, .form-group input { width: 100%; padding: 10px; border-radius: 8px; border: 1px solid rgba(255,255,255,0.2); background: rgba(255,255,255,0.08); color: #fff; }
        .form-group select option { background: #000; color: #fff; }
        .message { margin-bottom: 16px; padding: 14px 16px; border-radius: 12px; }
        .message.error { background: rgba(255, 99, 132, 0.16); color: #ffb3bc; }
    </style>
</head>
<body>
    <nav class="app-nav">
        <a href="config_agua.php?condominio_id=<?= $condominioId ?>">← Voltar</a>
        <a href="logout.php">Sair</a>
    </nav>
    <div class="page">
        <div class="card">
            <h2>Editar medidor de água - <?= htmlspecialchars($apartamento['identificacao']) ?></h2>
            <?php if ($erro): ?>
                <div class="message error"><?= htmlspecialchars($erro) ?></div>
            <?php endif; ?>
            <p style="color:#aaa; font-size:14px;">Aqui você pode alterar o fornecimento associado ao medidor ou excluir o medidor atual.</p>
            <div class="form-group">
                <label>Medidor atual</label>
                <div style="color:#fff; font-weight:600; padding: 10px 12px; background: rgba(255,255,255,0.05); border-radius:8px;">
                    <?= $medidor ? htmlspecialchars($medidor['identificacao']) : '<span style="color:#ffd43b;">Sem medidor cadastrado</span>' ?>
                </div>
            </div>
            <form method="post">
                <input type="hidden" name="condominio_id" value="<?= $condominioId ?>">
                <input type="hidden" name="apartamento_id" value="<?= $apartamentoId ?>">
                <input type="hidden" name="acao" value="salvar_medidor">
                <div class="form-group">
                    <label for="identificacao">Identificação do medidor</label>
                    <input type="text" id="identificacao" name="identificacao" value="<?= htmlspecialchars($medidor['identificacao'] ?? '') ?>" required>
                </div>
                <button type="submit" class="btn">Salvar alterações</button>
            </form>
            <?php if ($medidor): ?>
                <form method="post" style="margin-top: 16px;">
                    <input type="hidden" name="condominio_id" value="<?= $condominioId ?>">
                    <input type="hidden" name="apartamento_id" value="<?= $apartamentoId ?>">
                    <input type="hidden" name="acao" value="excluir_medidor">
                    <button type="submit" class="btn btn-secondary">Excluir medidor</button>
                </form>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>