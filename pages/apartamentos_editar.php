<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

iniciarSessao();
requireLogin();

$pdo = conectarBanco();
$condominioId = (int)($_GET['condominio_id'] ?? 0);
$aptId = (int)($_GET['id'] ?? 0);

// 1. Lógica de Exclusão
if (isset($_POST['excluir'])) {
    $stmt = $pdo->prepare('DELETE FROM apartamentos WHERE id = ? AND condominio_id = ?');
    $stmt->execute([$aptId, $condominioId]);
    header("Location: apartamentos.php?condominio_id=$condominioId");
    exit;
}

// 2. Lógica de Edição (Update)
if (isset($_POST['salvar'])) {
    $identificacao = $_POST['identificacao'] ?? '';
    if (!empty($identificacao)) {
        $stmt = $pdo->prepare('UPDATE apartamentos SET identificacao = ? WHERE id = ? AND condominio_id = ?');
        $stmt->execute([$identificacao, $aptId, $condominioId]);
        header("Location: apartamentos.php?condominio_id=$condominioId");
        exit;
    }
}

// Buscar dados do apartamento para o formulário
$stmt = $pdo->prepare('SELECT * FROM apartamentos WHERE id = ? AND condominio_id = ?');
$stmt->execute([$aptId, $condominioId]);
$apartamento = $stmt->fetch();

if (!$apartamento) {
    die("Apartamento não encontrado.");
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Editar Apartamento - Rateia+</title>
    <link rel="stylesheet" href="../assets/css/app.css">
    <style>
        .app-nav { background: rgba(0,0,0,0.4); padding: 16px 32px; display: flex; gap: 20px; align-items: center; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .app-nav a { color: #dcefff; text-decoration: none; }
        .page { max-width: 500px; margin: 60px auto; padding: 0 20px; }
        .card { background: rgba(255,255,255,0.08); border-radius: 16px; border: 1px solid rgba(255,255,255,0.2); padding: 30px; color: #fff; }
        
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; color: #00c3ff; font-weight: bold; }
        input[type="text"] { width: 100%; padding: 12px; border-radius: 8px; border: 1px solid rgba(255,255,255,0.2); background: rgba(0,0,0,0.2); color: #fff; box-sizing: border-box; }
        
        .btn-save { width: 100%; background: linear-gradient(90deg, #007bff, #00c3ff); color: white; padding: 12px; border: none; border-radius: 8px; font-weight: bold; cursor: pointer; margin-bottom: 10px; }
        .btn-delete { width: 100%; background: transparent; color: #ff6b6b; padding: 10px; border: 1px solid #ff6b6b; border-radius: 8px; font-weight: bold; cursor: pointer; }
        .btn-delete:hover { background: #ff6b6b; color: white; }
        .back-link { display: block; text-align: center; margin-top: 20px; color: #888; text-decoration: none; font-size: 14px; }
    </style>
</head>
<body>

    <nav class="app-nav">
        <a href="dashboard.php">Rateia+</a>
        <a href="apartamentos.php?condominio_id=<?= $condominioId ?>">← Voltar</a>
    </nav>

    <div class="page">
        <div class="card">
            <h2>Gerenciar Apartamento</h2>
            <p style="color: #888; font-size: 14px; margin-bottom: 25px;">Edite o nome ou remova o apartamento do sistema.</p>

            <form method="POST">
                <div class="form-group">
                    <label>Identificação do Apartamento</label>
                    <input type="text" name="identificacao" value="<?= htmlspecialchars($apartamento['identificacao']) ?>" required>
                </div>

                <button type="submit" name="salvar" class="btn-save">Salvar Alterações</button>
                <button type="submit" name="excluir" class="btn-delete" onclick="return confirm('ATENÇÃO: Isso excluirá todos os dados deste apartamento. Confirmar?')">Excluir Apartamento</button>
            </form>
            
            <a href="apartamentos.php?condominio_id=<?= $condominioId ?>" class="back-link">Cancelar e Voltar</a>
        </div>
    </div>

</body>
</html>