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

$stmt = $pdo->prepare('SELECT id FROM periodos WHERE condominio_id = ? AND status = ?');
$stmt->execute([$condominioId, 'aberto']);
if ($stmt->fetch()) {
    header('Location: condominio.php?id=' . $condominioId . '&erro=ja_aberto');
    exit;
}

$erro = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mes = (int) ($_POST['mes'] ?? 0);
    $ano = (int) ($_POST['ano'] ?? 0);
    if ($mes < 1 || $mes > 12 || $ano < 2000 || $ano > 2100) {
        $erro = 'Mês e ano inválidos.';
    } else {
        try {
            $stmt = $pdo->prepare('INSERT INTO periodos (condominio_id, mes, ano, status) VALUES (?, ?, ?, ?)');
            $stmt->execute([$condominioId, $mes, $ano, 'aberto']);
            $periodoId = (int) $pdo->lastInsertId();
            header('Location: periodo.php?id=' . $periodoId);
            exit;
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                $erro = 'Já existe um período para este mês/ano neste condomínio.';
            } else {
                $erro = 'Erro ao criar período.';
            }
        }
    }
}

$mesAtual = (int) date('n');
$anoAtual = (int) date('Y');
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Abrir período - Rateia+</title>
    <link rel="stylesheet" href="../tela1/consulta.css">
    <style>
        .app-nav { background: rgba(0,0,0,0.4); padding: 16px 32px; display: flex; gap: 20px; align-items: center; }
        .app-nav a { color: #dcefff; text-decoration: none; }
        .page { max-width: 500px; margin: 40px auto; padding: 0 20px; }
        .card { background: rgba(255,255,255,0.08); border-radius: 16px; padding: 24px; color: #fff; }
        .form-group { margin-bottom: 16px; }
        .form-group label { display: block; margin-bottom: 6px; color: #dcefff; }
        .form-group select { width: 100%; padding: 10px; border-radius: 8px; border: 1px solid rgba(255,255,255,0.2); background: rgba(255,255,255,0.1); color: #fff; }
        .erro { color: #ff6b6b; margin-bottom: 12px; }
        .btn { display: inline-block; padding: 10px 18px; border-radius: 8px; text-decoration: none; font-weight: 600; border: none; cursor: pointer; }
        .btn-primary { background: linear-gradient(90deg, #007bff, #00c3ff); color: #fff; }
        .btn-secondary { background: rgba(255,255,255,0.15); color: #dcefff; margin-left: 10px; }
    </style>
</head>
<body>

    <video autoplay muted loop class="video-bg">
        <source src="../tela1/luz.mp4" type="video/mp4">
    </video>

    <nav class="app-nav">
        <a href="condominio.php?id=<?= $condominioId ?>">← <?= htmlspecialchars($condominio['nome']) ?></a>
    </nav>

    <div class="page">
        <div class="card">
            <h2>Abrir novo período</h2>
            <?php if ($erro): ?><p class="erro"><?= htmlspecialchars($erro) ?></p><?php endif; ?>
            <form method="post">
                <div class="form-group">
                    <label for="mes">Mês</label>
                    <select id="mes" name="mes" required>
                        <?php for ($m = 1; $m <= 12; $m++): ?>
                            <option value="<?= $m ?>" <?= $m === $mesAtual ? 'selected' : '' ?>><?= str_pad((string)$m, 2, '0', STR_PAD_LEFT) ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="ano">Ano</label>
                    <select id="ano" name="ano" required>
                        <?php for ($a = $anoAtual; $a >= $anoAtual - 2; $a--): ?>
                            <option value="<?= $a ?>" <?= $a === $anoAtual ? 'selected' : '' ?>><?= $a ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Abrir período</button>
                <a href="condominio.php?id=<?= $condominioId ?>" class="btn btn-secondary">Cancelar</a>
            </form>
        </div>
    </div>

</body>
</html>
