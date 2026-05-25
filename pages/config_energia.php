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

$stmt = $pdo->prepare('SELECT id, identificacao, ativo FROM relogios_externos_energia WHERE condominio_id = ? ORDER BY id');
$stmt->execute([$condominioId]);
$relogios = $stmt->fetchAll();

$apartamentosSemRelogio = [];
$stmt = $pdo->prepare('
    SELECT a.id, a.identificacao
    FROM apartamentos a
    LEFT JOIN relogios_apartamentos ra ON ra.apartamento_id = a.id
    WHERE a.condominio_id = ? AND a.ativo = 1 AND ra.id IS NULL
    ORDER BY a.identificacao
');
$stmt->execute([$condominioId]);
$apartamentosSemRelogio = $stmt->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['acao'])) {
    if ($_POST['acao'] === 'novo_relogio') {
        $ident = trim($_POST['identificacao'] ?? '');
        if ($ident !== '') {
            $pdo->prepare('INSERT INTO relogios_externos_energia (condominio_id, identificacao) VALUES (?, ?)')->execute([$condominioId, $ident]);
            header('Location: config_energia.php?condominio_id=' . $condominioId . '&ok=1');
            exit;
        }
    }
    if ($_POST['acao'] === 'vincular_apto') {
        $relogioId = (int) ($_POST['relogio_id'] ?? 0);
        $apartamentoId = (int) ($_POST['apartamento_id'] ?? 0);
        if ($relogioId && $apartamentoId) {
            $stmt = $pdo->prepare('SELECT id FROM apartamentos WHERE id = ? AND condominio_id = ?');
            $stmt->execute([$apartamentoId, $condominioId]);
            if ($stmt->fetch()) {
                try {
                    $pdo->prepare('INSERT INTO relogios_apartamentos (relogio_externo_id, apartamento_id) VALUES (?, ?)')->execute([$relogioId, $apartamentoId]);
                    $pdo->prepare('INSERT INTO medidores_energia (apartamento_id, relogio_externo_id, identificacao) VALUES (?, ?, ?)')
                        ->execute([$apartamentoId, $relogioId, 'Medidor ' . $apartamentoId]);
                    header('Location: config_energia.php?condominio_id=' . $condominioId . '&ok=1');
                    exit;
                } catch (PDOException $e) {
                    if ($e->getCode() != 23000) throw $e;
                }
            }
        }
    }
}

$relogiosComAptos = [];
foreach ($relogios as $r) {
    $stmt = $pdo->prepare('
        SELECT a.id, a.identificacao, m.id AS medidor_id
        FROM relogios_apartamentos ra
        JOIN apartamentos a ON a.id = ra.apartamento_id
        LEFT JOIN medidores_energia m ON m.apartamento_id = a.id AND m.ativo = 1
        WHERE ra.relogio_externo_id = ?
        ORDER BY a.identificacao
    ');
    $stmt->execute([$r['id']]);
    $relogiosComAptos[$r['id']] = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Config. Energia - Rateia+</title>
    <link rel="stylesheet" href="../assets/css/app.css">
    <style>
    .app-nav { background: rgba(0,0,0,0.4); padding: 16px 32px; display: flex; gap: 20px; align-items: center; }
    .app-nav a { color: #dcefff; text-decoration: none; }
    .page { max-width: 750px; margin: 40px auto; padding: 0 20px; }
    .card { background: rgba(255,255,255,0.08); border-radius: 16px; padding: 24px; margin-bottom: 24px; color: #fff; }
    .card h2 { margin-top: 0; }
    table { width: 100%; border-collapse: collapse; color: #dcefff; }
    th, td { padding: 10px; text-align: left; border-bottom: 1px solid rgba(255,255,255,0.1); }
    th { color: #00c3ff; }
    .btn { display: inline-block; padding: 8px 14px; border-radius: 8px; text-decoration: none; font-weight: 600; color: #fff; background: linear-gradient(90deg, #007bff, #00c3ff); border: none; cursor: pointer; transition: 0.3s ease; }
    .btn:hover { opacity: 0.9; transform: translateY(-2px); box-shadow: 0 4px 12px rgba(0, 195, 255, 0.3); }
    .form-inline { display: flex; gap: 10px; align-items: center; margin-top: 12px; flex-wrap: wrap; }
    
    .form-inline input, .form-inline select { 
        padding: 8px; 
        border-radius: 6px; 
        border: 1px solid rgba(255,255,255,0.2); 
        background: #000; 
        color: #fff; 
    }

    /* ESTA É A PARTE QUE CORRIGE O SEU PROBLEMA */
    .form-inline select option {
        background-color: #1a2634; /* Cor escura sólida */
        color: #fff;
    }

    .relogio-block { margin-bottom: 24px; }
    .relogio-block h3 { color: #00c3ff; margin-bottom: 12px; }
    .ok { color: #51cf66; margin-bottom: 12px; }
    .aviso { color: #ffd43b; font-size: 14px; margin-top: 8px; }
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
            <h2>Relógios externos de energia</h2>
            <p style="color: #aaa; font-size: 14px;">Cadastre os relógios da concessionária e vincule os apartamentos a cada um (cada apto em apenas 1 relógio).</p>
            <form method="post" class="form-inline">
                <input type="hidden" name="acao" value="novo_relogio">
                <input type="text" name="identificacao" placeholder="Ex: Relógio 01" required>
                <button type="submit" class="btn">Adicionar relógio</button>
            </form>
            <?php foreach ($relogios as $r): ?>
                <div class="relogio-block">
                    <h3><?= htmlspecialchars($r['identificacao']) ?></h3>
                    <table>
                        <thead><tr><th>Apartamento</th><th>Medidor interno</th><th>Ações</th></tr></thead>
                        <tbody>
                            <?php foreach ($relogiosComAptos[$r['id']] ?? [] as $a): ?>
                                <tr>
                                    <td><?= htmlspecialchars($a['identificacao']) ?></td>
                                    <td><?= $a['medidor_id'] ? 'Cadastrado' : '—' ?></td>
                                    <td><a class="btn" href="config_energia_edit.php?condominio_id=<?= $condominioId ?>&apartamento_id=<?= (int)$a['id'] ?>">Editar</a></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <?php if (empty($relogiosComAptos[$r['id']])): ?>
                        <p class="aviso">Nenhum apartamento vinculado.</p>
                    <?php endif; ?>
                    <?php if (count($apartamentosSemRelogio) > 0): ?>
                    <form method="post" class="form-inline">
                        <input type="hidden" name="acao" value="vincular_apto">
                        <input type="hidden" name="relogio_id" value="<?= (int)$r['id'] ?>">
                        <select name="apartamento_id" required>
                            <option value="">— Selecionar apartamento —</option>
                            <?php foreach ($apartamentosSemRelogio as $apt): ?>
                                <option value="<?= (int)$apt['id'] ?>"><?= htmlspecialchars($apt['identificacao']) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit" class="btn">Vincular apartamento</button>
                    </form>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
            <?php if (count($apartamentosSemRelogio) > 0 && count($relogios) > 0): ?>
                <p class="aviso">Apartamentos sem relógio: <?= count($apartamentosSemRelogio) ?> — vincule acima.</p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
