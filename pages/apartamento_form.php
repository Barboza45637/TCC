<?php
$acao = $_GET['acao'] ?? 'novo';
$id = isset($_GET['id']) ? (int) $_GET['id'] : null;

$apartamento = null;

if ($acao === 'editar' && $id) {
    $stmt = $pdo->prepare('SELECT * FROM apartamentos WHERE id = ? AND condominio_id = ?');
    $stmt->execute([$id, $condominioId]);
    $apartamento = $stmt->fetch();

    if (!$apartamento) {
        header('Location: apartamentos.php?condominio_id=' . $condominioId);
        exit;
    }
}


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

$erro = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identificacao = trim($_POST['identificacao'] ?? '');
    if ($identificacao === '') {
        $erro = 'Identificação é obrigatória.';
    } else {
        try {
            if ($acao === 'editar' && $id) {
                $stmt = $pdo->prepare('UPDATE apartamentos SET identificacao = ? WHERE id = ? AND condominio_id = ?');
                $stmt->execute([$identificacao, $id, $condominioId]);
            
                header('Location: apartamentos.php?condominio_id=' . $condominioId . '&atualizado=1');
            } else {
                $stmt = $pdo->prepare('INSERT INTO apartamentos (condominio_id, identificacao, ativo) VALUES (?, ?, 1)');
                $stmt->execute([$condominioId, $identificacao]);
            
                header('Location: apartamentos.php?condominio_id=' . $condominioId . '&criado=1');
            }
            exit;
            header('Location: apartamentos.php?condominio_id=' . $condominioId . '&criado=1');
            exit;
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                $erro = 'Já existe um apartamento com esta identificação neste condomínio.';
            } else {
                $erro = 'Erro ao salvar.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Novo apartamento - Rateia+</title>
    <link rel="stylesheet" href="../assets/css/app.css">
    <style>
        .app-nav { background: rgba(0,0,0,0.4); padding: 16px 32px; display: flex; gap: 20px; align-items: center; }
        .app-nav a { color: #dcefff; text-decoration: none; }
        .page { max-width: 500px; margin: 40px auto; padding: 0 20px; }
        .card { background: rgba(255,255,255,0.08); border-radius: 16px; padding: 24px; color: #fff; }
        .form-group { margin-bottom: 16px; }
        .form-group label { display: block; margin-bottom: 6px; color: #dcefff; }
        .form-group input { width: 100%; padding: 10px; border-radius: 8px; border: 1px solid rgba(255,255,255,0.2); background: #000; color: #fff; box-sizing: border-box; }
        .erro { color: #ff6b6b; margin-bottom: 12px; }
        .btn { display: inline-block; padding: 10px 18px; border-radius: 8px; text-decoration: none; font-weight: 600; border: none; cursor: pointer; }
        .btn-primary { background: linear-gradient(90deg, #007bff, #00c3ff); color: #fff; }
        .btn-secondary { background: rgba(255,255,255,0.15); color: #dcefff; margin-left: 10px; }
    </style>
</head>
<body>

    <nav class="app-nav">
        <a href="condominio.php?id=<?= $condominioId ?>">← <?= htmlspecialchars($condominio['nome']) ?></a>
    </nav>

    <div class="page">
        <div class="card">
        <h2><?= $acao === 'editar' ? 'Editar apartamento' : 'Novo apartamento' ?></h2>
            <?php if ($erro): ?><p class="erro"><?= htmlspecialchars($erro) ?></p><?php endif; ?>
            <form method="post">
                <div class="form-group">
                    <label for="identificacao">Identificação (número ou nome) *</label>
                    <input type="text" id="identificacao" name="identificacao" required 
                    placeholder="Ex: 101, Apto B"
                    value="<?= htmlspecialchars($apartamento['identificacao'] ?? '') ?>">
                </div>
                <button type="submit" class="btn btn-primary">Cadastrar</button>
                <a href="apartamentos.php?condominio_id=<?= $condominioId ?>" class="btn btn-secondary">Cancelar</a>
            </form>
        </div>
    </div>

</body>
</html>
