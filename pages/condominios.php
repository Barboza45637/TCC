<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

iniciarSessao();
requireLogin();

$pdo = conectarBanco();
$adminId = $_SESSION['admin_id'];
$acao = $_GET['acao'] ?? 'listar';
$id = isset($_GET['id']) ? (int) $_GET['id'] : null;

if ($acao === 'novo' || $acao === 'editar') {
    $condominio = null;
    if ($id && $acao === 'editar') {
        $stmt = $pdo->prepare('SELECT id, nome, endereco, cidade, ativo FROM condominios WHERE id = ? AND admin_id = ?');
        $stmt->execute([$id, $adminId]);
        $condominio = $stmt->fetch();
        if (!$condominio) {
            header('Location: condominios.php');
            exit;
        }
    }

    $erro = '';
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $nome = trim($_POST['nome'] ?? '');
        $endereco = trim($_POST['endereco'] ?? '');
        $cidade = trim($_POST['cidade'] ?? '');
        $ativo = isset($_POST['ativo']) ? 1 : 0;

        if ($nome === '') {
            $erro = 'Nome é obrigatório.';
        } else {
            try {
                if ($id && $acao === 'editar') {
                    $stmt = $pdo->prepare('UPDATE condominios SET nome = ?, endereco = ?, cidade = ?, ativo = ? WHERE id = ? AND admin_id = ?');
                    $stmt->execute([$nome, $endereco ?: null, $cidade ?: null, $ativo, $id, $adminId]);
                    header('Location: condominios.php?atualizado=1');
                } else {
                    $stmt = $pdo->prepare('INSERT INTO condominios (nome, endereco, cidade, ativo, admin_id) VALUES (?, ?, ?, ?, ?)');
                    $stmt->execute([$nome, $endereco ?: null, $cidade ?: null, $ativo, $adminId]);
                    header('Location: condominios.php?criado=1');
                }
                exit;
            } catch (PDOException $e) {
                if ($e->getCode() == 23000) {
                    $erro = 'Já existe um condomínio com este nome.';
                } else {
                    $erro = 'Erro ao salvar. Tente novamente.';
                }
            }
        }
    }
}

if ($acao === 'listar') {
    $stmt = $pdo->prepare('SELECT id, nome, cidade, ativo FROM condominios WHERE admin_id = ? ORDER BY nome');
    $stmt->execute([$adminId]);
    $lista = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $acao === 'novo' ? 'Novo condomínio' : ($acao === 'editar' ? 'Editar condomínio' : 'Condomínios') ?> - Rateia+</title>
    <link rel="stylesheet" href="../assets/css/app.css">
    <style>
        .app-nav { background: rgba(0,0,0,0.4); backdrop-filter: blur(10px); padding: 16px 32px; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .app-nav a { color: #dcefff; text-decoration: none; margin-left: 20px; }
        .app-nav a:hover { color: #00c3ff; }
        .page { max-width: 700px; margin: 40px auto; padding: 0 20px; }
        .card { background: rgba(255,255,255,0.08); backdrop-filter: blur(20px); border-radius: 16px; border: 1px solid rgba(255,255,255,0.2); padding: 24px; margin-bottom: 24px; color: #fff; }
        .card h2 { margin-top: 0; }
        table { width: 100%; border-collapse: collapse; color: #dcefff; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid rgba(255,255,255,0.1); }
        th { color: #00c3ff; }
        .btn { display: inline-block; padding: 10px 18px; border-radius: 8px; text-decoration: none; font-weight: 600; transition: 0.3s; border: none; cursor: pointer; }
        .btn-primary { background: linear-gradient(90deg, #007bff, #00c3ff); color: #fff; }
        .btn-secondary { background: rgba(255,255,255,0.15); color: #dcefff; }
        .form-group { margin-bottom: 16px; }
        .form-group label { display: block; margin-bottom: 6px; color: #dcefff; }
        .form-group input[type="text"], .form-group input[type="email"], .form-group textarea { width: 100%; padding: 10px; border-radius: 8px; border: 1px solid rgba(255,255,255,0.2); background: #000; color: #fff; box-sizing: border-box; }
        .form-group input:focus, .form-group textarea:focus { outline: none; box-shadow: 0 0 10px rgba(0,195,255,0.4); }
        .form-group input[type="checkbox"] { margin-right: 8px; }
        .erro { color: #ff6b6b; margin-bottom: 12px; }
        .sucesso { color: #51cf66; margin-bottom: 12px; }
        .acoes a { margin-right: 10px; color: #00c3ff; text-decoration: none; }
    </style>
</head>
<body>

    <nav class="app-nav">
        <div>
            <a href="dashboard.php" style="font-weight: 600;">Rateia+</a>
            <a href="dashboard.php">Dashboard</a>
            <a href="condominios.php">Condomínios</a>
        </div>
        <a href="logout.php">Sair</a>
    </nav>

    <div class="page">
        <?php if ($acao === 'novo' || $acao === 'editar'): ?>
            <div class="card">
                <h2><?= $condominio ? 'Editar condomínio' : 'Novo condomínio' ?></h2>
                <?php if ($erro): ?><p class="erro"><?= htmlspecialchars($erro) ?></p><?php endif; ?>
                <form method="post" action="?acao=<?= $acao ?><?= $id ? '&id=' . $id : '' ?>">
                    <div class="form-group">
                        <label for="nome">Nome *</label>
                        <input type="text" id="nome" name="nome" required value="<?= htmlspecialchars($condominio['nome'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label for="endereco">Endereço</label>
                        <input type="text" id="endereco" name="endereco" value="<?= htmlspecialchars($condominio['endereco'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label for="cidade">Cidade</label>
                        <input type="text" id="cidade" name="cidade" value="<?= htmlspecialchars($condominio['cidade'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label><input type="checkbox" name="ativo" <?= ($condominio['ativo'] ?? 1) ? 'checked' : '' ?>> Ativo</label>
                    </div>
                    <button type="submit" class="btn btn-primary">Salvar</button>
                    <a href="condominios.php" class="btn btn-secondary">Cancelar</a>
                </form>
            </div>
        <?php else: ?>
            <?php if (!empty($_GET['criado'])): ?><p class="sucesso">Condomínio cadastrado com sucesso.</p><?php endif; ?>
            <?php if (!empty($_GET['atualizado'])): ?><p class="sucesso">Condomínio atualizado com sucesso.</p><?php endif; ?>
            <div class="card">
                <h2>Condomínios</h2>
                <?php if (count($lista) === 0): ?>
                    <p style="color: #888;">Nenhum condomínio. <a href="?acao=novo" class="btn btn-primary" style="margin-top: 10px;">Cadastrar</a></p>
                <?php else: ?>
                    <table>
                        <thead>
                            <tr><th>Nome</th><th>Cidade</th><th>Status</th><th>Ações</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($lista as $c): ?>
                                <tr>
                                    <td><strong><?= htmlspecialchars($c['nome']) ?></strong></td>
                                    <td><?= htmlspecialchars($c['cidade'] ?? '—') ?></td>
                                    <td><?= $c['ativo'] ? 'Ativo' : 'Inativo' ?></td>
                                    <td class="acoes">
                                        <a href="condominio.php?id=<?= (int) $c['id'] ?>">Abrir</a>
                                        <a href="?acao=editar&id=<?= (int) $c['id'] ?>">Editar</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <p style="margin-top: 20px;"><a href="?acao=novo" class="btn btn-primary">+ Novo condomínio</a></p>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>

</body>
</html>
