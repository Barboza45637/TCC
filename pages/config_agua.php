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

$stmt = $pdo->prepare('SELECT id, identificacao, ativo FROM fornecimentos_agua WHERE condominio_id = ? ORDER BY id');
$stmt->execute([$condominioId]);
$fornecimentos = $stmt->fetchAll();
$totalFornecimentosAtivos = count(array_filter($fornecimentos, fn($f) => (int)$f['ativo'] === 1));

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['acao'])) {
    if ($_POST['acao'] === 'novo_fornecimento' && $totalFornecimentosAtivos < 2) {
        $ident = trim($_POST['identificacao'] ?? '');
        if ($ident !== '') {
            $pdo->prepare('INSERT INTO fornecimentos_agua (condominio_id, identificacao) VALUES (?, ?)')->execute([$condominioId, $ident]);
            header('Location: config_agua.php?condominio_id=' . $condominioId . '&ok=1');
            exit;
        }
    }
}

$stmt = $pdo->prepare('
    SELECT a.id, a.identificacao AS apto_ident,
           m.id AS medidor_id, m.identificacao AS medidor_ident
    FROM apartamentos a
    LEFT JOIN medidores_agua m ON m.apartamento_id = a.id AND m.ativo = 1
    WHERE a.condominio_id = ? AND a.ativo = 1
    ORDER BY a.identificacao
');
$stmt->execute([$condominioId]);
$apartamentos = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Config. Água - Rateia+</title>
    <link rel="stylesheet" href="../assets/css/app.css">
    <style>
        .app-nav { background: rgba(0,0,0,0.4); padding: 16px 32px; display: flex; gap: 20px; align-items: center; }
        .app-nav a { color: #dcefff; text-decoration: none; }
        .page { max-width: 700px; margin: 40px auto; padding: 0 20px; }
        .card { background: rgba(255,255,255,0.08); border-radius: 16px; padding: 24px; margin-bottom: 24px; color: #fff; }
        .card h2 { margin-top: 0; }
        table { width: 100%; border-collapse: collapse; color: #dcefff; }
        th, td { padding: 10px; text-align: left; border-bottom: 1px solid rgba(255,255,255,0.1); }
        th { color: #00c3ff; }
        .btn { display: inline-block; padding: 8px 14px; border-radius: 8px; text-decoration: none; font-weight: 600; color: #fff; background: linear-gradient(90deg, #007bff, #00c3ff); border: none; cursor: pointer; transition: 0.3s ease; }
        .btn:hover { opacity: 0.9; transform: translateY(-2px); box-shadow: 0 4px 12px rgba(0, 195, 255, 0.3); }
        .form-inline { display: flex; gap: 10px; align-items: center; margin-top: 12px; }
        .form-inline input { padding: 8px; border-radius: 6px; border: 1px solid rgba(255,255,255,0.2); background: #000; color: #fff; width: 200px; }
        .ok { color: #51cf66; margin-bottom: 12px; }
    </style>
</head>
<body>
    <nav class="app-nav">
        <a href="condominio.php?id=<?= $condominioId ?>">← <?= htmlspecialchars($condominio['nome']) ?></a>
        <a href="logout.php">Sair</a>
    </nav>
    <div class="page">
        <?php if (!empty($_GET['ok'])): ?><p class="ok">Salvo.</p><?php endif; ?>
        <div class="card">
            <h2>Fornecimentos externos de água (máx. 2)</h2>
            <table>
                <thead><tr><th>Identificação</th><th>Status</th></tr></thead>
                <tbody>
                    <?php foreach ($fornecimentos as $f): ?>
                        <tr>
                            <td><?= htmlspecialchars($f['identificacao']) ?></td>
                            <td><?= $f['ativo'] ? 'Ativo' : 'Inativo' ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php if ($totalFornecimentosAtivos < 2): ?>
                <form method="post" class="form-inline">
                    <input type="hidden" name="acao" value="novo_fornecimento">
                    <input type="text" name="identificacao" placeholder="Ex: Fornecimento A" required>
                    <button type="submit" class="btn">Adicionar</button>
                </form>
            <?php else: ?>
                <p style="color: #888; margin-top: 10px;">Máximo de 2 fornecimentos atingido.</p>
            <?php endif; ?>
        </div>
        <div class="card">
            <h2>Medidores de água por apartamento</h2>
            <p style="color: #aaa; font-size: 14px;">Cada apartamento deve ter 1 medidor de água. Cadastre abaixo se ainda não tiver.</p>
            <table>
                <thead><tr><th>Apartamento</th><th>Medidor</th><th>Ação</th></tr></thead>
                <tbody>
                    <?php foreach ($apartamentos as $a): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($a['apto_ident']) ?></strong></td>
                            <td><?= $a['medidor_id'] ? htmlspecialchars($a['medidor_ident'] ?: '—') : '—' ?></td>
                            <td>
                                <?php if ($a['medidor_id']): ?>
                                    <a href="config_agua_edit.php?condominio_id=<?= $condominioId ?>&apartamento_id=<?= (int)$a['id'] ?>" class="btn">Editar</a>
                                <?php else: ?>
                                    <a href="medidor_agua_form.php?condominio_id=<?= $condominioId ?>&apartamento_id=<?= (int)$a['id'] ?>">Cadastrar medidor</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php if (empty($apartamentos)): ?>
                <p style="color: #888;">Cadastre apartamentos primeiro.</p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
