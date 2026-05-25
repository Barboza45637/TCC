<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

iniciarSessao();
requireLogin();

$condominioId = isset($_GET['condominio_id']) ? (int) $_GET['condominio_id'] : (isset($_POST['condominio_id']) ? (int) $_POST['condominio_id'] : 0);
$apartamentoId = isset($_GET['apartamento_id']) ? (int) $_GET['apartamento_id'] : (isset($_POST['apartamento_id']) ? (int) $_POST['apartamento_id'] : 0);

if (!$condominioId || !$apartamentoId) {
    header('Location: config_energia.php');
    exit;
}

$pdo = conectarBanco();

$stmt = $pdo->prepare('SELECT id, nome FROM condominios WHERE id = ?');
$stmt->execute([$condominioId]);
$condominio = $stmt->fetch();
if (!$condominio) {
    header('Location: config_energia.php');
    exit;
}

$stmt = $pdo->prepare('SELECT id, identificacao FROM apartamentos WHERE id = ? AND condominio_id = ?');
$stmt->execute([$apartamentoId, $condominioId]);
$apartamento = $stmt->fetch();
if (!$apartamento) {
    header('Location: config_energia.php?condominio_id=' . $condominioId);
    exit;
}

$stmt = $pdo->prepare('SELECT ra.id, ra.relogio_externo_id, re.identificacao FROM relogios_apartamentos ra JOIN relogios_externos_energia re ON re.id = ra.relogio_externo_id WHERE ra.apartamento_id = ?');
$stmt->execute([$apartamentoId]);
$relAtual = $stmt->fetch();

$stmt = $pdo->prepare('SELECT id, identificacao FROM relogios_externos_energia WHERE condominio_id = ? AND ativo = 1 ORDER BY identificacao');
$stmt->execute([$condominioId]);
$relogios = $stmt->fetchAll();

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['acao'])) {
    if ($_POST['acao'] === 'salvar_vinculo') {
        $novoRelogioId = (int)($_POST['relogio_id'] ?? 0);
        if ($novoRelogioId > 0) {
            try {
                $pdo->beginTransaction();

                if ($relAtual) {
                    $pdo->prepare('UPDATE relogios_apartamentos SET relogio_externo_id = ? WHERE apartamento_id = ?')
                        ->execute([$novoRelogioId, $apartamentoId]);
                } else {
                    $pdo->prepare('INSERT INTO relogios_apartamentos (relogio_externo_id, apartamento_id) VALUES (?, ?)')
                        ->execute([$novoRelogioId, $apartamentoId]);
                }

                $stmt = $pdo->prepare('SELECT id FROM medidores_energia WHERE apartamento_id = ? AND ativo = 1');
                $stmt->execute([$apartamentoId]);
                $medidorAtivo = $stmt->fetch();

                if ($medidorAtivo) {
                    $pdo->prepare('UPDATE medidores_energia SET relogio_externo_id = ? WHERE apartamento_id = ? AND ativo = 1')
                        ->execute([$novoRelogioId, $apartamentoId]);
                } else {
                    $pdo->prepare('INSERT INTO medidores_energia (apartamento_id, relogio_externo_id, identificacao) VALUES (?, ?, ?)')
                        ->execute([$apartamentoId, $novoRelogioId, 'Medidor ' . $apartamentoId]);
                }

                $pdo->commit();
                header('Location: config_energia.php?condominio_id=' . $condominioId . '&ok=1');
                exit;
            } catch (PDOException $e) {
                $pdo->rollBack();
                $erro = 'Não foi possível salvar a alteração. Tente novamente.';
            }
        } else {
            $erro = 'Selecione um relógio válido para o apartamento.';
        }
    }

    if ($_POST['acao'] === 'desvincular') {
        try {
            $pdo->beginTransaction();
            $pdo->prepare('DELETE FROM relogios_apartamentos WHERE apartamento_id = ?')->execute([$apartamentoId]);
            $pdo->prepare('UPDATE medidores_energia SET ativo = 0 WHERE apartamento_id = ?')->execute([$apartamentoId]);
            $pdo->commit();
            header('Location: config_energia.php?condominio_id=' . $condominioId . '&ok=1');
            exit;
        } catch (PDOException $e) {
            $pdo->rollBack();
            $erro = 'Não foi possível remover o vínculo. Tente novamente.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar vínculo de energia - Rateia+</title>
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
        .form-group select { width: 100%; padding: 10px; border-radius: 8px; border: 1px solid rgba(255,255,255,0.2); background: #000; color: #fff; }
        .form-group select option { background: #000; color: #fff; }
        .message { margin-bottom: 16px; padding: 14px 16px; border-radius: 12px; }
        .message.error { background: rgba(255, 99, 132, 0.16); color: #ffb3bc; }
    </style>
</head>
<body>
    <nav class="app-nav">
        <a href="config_energia.php?condominio_id=<?= $condominioId ?>">← Voltar</a>
        <a href="logout.php">Sair</a>
    </nav>
    <div class="page">
        <div class="card">
            <h2>Editar apartamento <?= htmlspecialchars($apartamento['identificacao']) ?></h2>
            <?php if ($erro): ?>
                <div class="message error"><?= htmlspecialchars($erro) ?></div>
            <?php endif; ?>
            <p style="color:#aaa; font-size:14px;">Aqui você pode alterar o apartamento para outro relógio externo de energia ou remover o vínculo atual.</p>
            <div class="form-group">
                <label>Relógio atual</label>
                <div style="color:#fff; font-weight:600; padding: 10px 12px; background: rgba(255,255,255,0.05); border-radius:8px;">
                    <?= $relAtual ? htmlspecialchars($relAtual['identificacao']) : '<span style="color:#ffd43b;">Sem relógio vinculado</span>' ?>
                </div>
            </div>
            <form method="post">
                <input type="hidden" name="condominio_id" value="<?= $condominioId ?>">
                <input type="hidden" name="apartamento_id" value="<?= $apartamentoId ?>">
                <input type="hidden" name="acao" value="salvar_vinculo">
                <div class="form-group">
                    <label for="relogio_id">Novo relógio</label>
                    <select id="relogio_id" name="relogio_id" required>
                        <option value="">— Selecione um relógio —</option>
                        <?php foreach ($relogios as $relogio): ?>
                            <option value="<?= (int)$relogio['id'] ?>" <?= $relAtual && $relAtual['relogio_externo_id'] == $relogio['id'] ? 'selected' : '' ?>><?= htmlspecialchars($relogio['identificacao']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button type="submit" class="btn">Salvar alteração</button>
            </form>
            <?php if ($relAtual): ?>
                <form method="post" style="margin-top: 16px;">
                    <input type="hidden" name="condominio_id" value="<?= $condominioId ?>">
                    <input type="hidden" name="apartamento_id" value="<?= $apartamentoId ?>">
                    <input type="hidden" name="acao" value="desvincular">
                    <button type="submit" class="btn btn-secondary">Remover vínculo</button>
                </form>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
