<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
 
iniciarSessao();
if (estaLogado()) {
    header('Location: ' . baseUrl('pages/dashboard.php'));
    exit;
}
 
$erro  = $_GET['erro']  ?? '';
$sucesso = $_GET['sucesso'] ?? '';
$basePrefix = getBasePath() === '' ? '' : rtrim(getBasePath(), '/') . '/';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro — Rateia+</title>
    <base href="<?= htmlspecialchars($basePrefix ?: '/') ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
 
        :root {
            --verde:     #00C896;
            --verde-esc: #009e77;
            --azul:      #0A1628;
            --azul-mid:  #112240;
            --cinza:     #8892a4;
            --branco:    #f0f4f8;
            --erro:      #ff6b6b;
            --ok:        #52d68a;
        }
 
        html, body {
            min-height: 100%;
            font-family: 'DM Sans', sans-serif;
            background: var(--azul);
            color: var(--branco);
        }
 
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background-image: radial-gradient(circle, rgba(0,200,150,.13) 1px, transparent 1px);
            background-size: 36px 36px;
            animation: mover 20s linear infinite;
            pointer-events: none;
        }
        @keyframes mover {
            0%   { background-position: 0 0; }
            100% { background-position: 36px 36px; }
        }
 
        .blob { position: fixed; border-radius: 50%; filter: blur(90px); opacity: .3; pointer-events: none; }
        .blob-1 { width: 500px; height: 500px; background: var(--verde); top: -150px; right: -100px; }
        .blob-2 { width: 350px; height: 350px; background: #1a6fff;     bottom: -100px; left: -80px; }
 
        /* ── nav ── */
        nav {
            position: relative;
            z-index: 10;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 20px 48px;
            border-bottom: 1px solid rgba(255,255,255,.06);
        }
        .logo {
            font-family: 'Syne', sans-serif;
            font-size: 1.5rem;
            font-weight: 800;
            color: var(--verde);
            text-decoration: none;
        }
        nav a.voltar {
            font-size: .875rem;
            color: var(--cinza);
            text-decoration: none;
            transition: color .2s;
        }
        nav a.voltar:hover { color: var(--verde); }
 
        /* ── container central ── */
        .container {
            position: relative;
            z-index: 1;
            display: flex;
            justify-content: center;
            padding: 48px 24px 80px;
        }
        .form-box {
            width: 100%;
            max-width: 480px;
        }
        .form-box .cabecalho {
            margin-bottom: 36px;
        }
        .form-box h1 {
            font-family: 'Syne', sans-serif;
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 8px;
        }
        .form-box h1 span { color: var(--verde); }
        .form-box .subtitulo {
            font-size: .95rem;
            color: var(--cinza);
            line-height: 1.6;
        }
 
        /* alertas */
        .alerta {
            border-radius: 10px;
            padding: 13px 16px;
            font-size: .875rem;
            margin-bottom: 22px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .alerta-erro  { background: rgba(255,107,107,.12); border: 1px solid rgba(255,107,107,.35); color: var(--erro); }
        .alerta-ok    { background: rgba(82,214,138,.12);  border: 1px solid rgba(82,214,138,.35);  color: var(--ok);   }
 
        /* campos */
        .campo {
            margin-bottom: 18px;
        }
        .campo label {
            display: block;
            font-size: .78rem;
            font-weight: 500;
            color: var(--cinza);
            margin-bottom: 7px;
            letter-spacing: .5px;
            text-transform: uppercase;
        }
        .campo input {
            width: 100%;
            background: rgba(255,255,255,.06);
            border: 1.5px solid rgba(255,255,255,.1);
            border-radius: 10px;
            padding: 13px 16px;
            font-family: 'DM Sans', sans-serif;
            font-size: .95rem;
            color: var(--branco);
            outline: none;
            transition: border-color .2s, background .2s;
        }
        .campo input::placeholder { color: rgba(255,255,255,.25); }
        .campo input:focus {
            border-color: var(--verde);
            background: rgba(0,200,150,.06);
        }
 
        /* dica de senha */
        .dica-senha {
            font-size: .78rem;
            color: var(--cinza);
            margin-top: 6px;
        }
 
        /* força da senha */
        .forca-barra {
            display: flex;
            gap: 4px;
            margin-top: 8px;
        }
        .forca-seg {
            flex: 1; height: 4px; border-radius: 2px;
            background: rgba(255,255,255,.12);
            transition: background .3s;
        }
        .forca-seg.ativa-fraca  { background: #ff6b6b; }
        .forca-seg.ativa-media  { background: #ffc107; }
        .forca-seg.ativa-forte  { background: var(--verde); }
 
        /* divider */
        .divisor {
            border: none;
            border-top: 1px solid rgba(255,255,255,.07);
            margin: 24px 0;
        }
 
        /* botão principal */
        .btn-cadastrar {
            width: 100%;
            background: var(--verde);
            color: var(--azul);
            border: none;
            border-radius: 10px;
            padding: 14px;
            font-family: 'Syne', sans-serif;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            transition: background .2s, transform .15s;
            letter-spacing: .3px;
        }
        .btn-cadastrar:hover { background: var(--verde-esc); transform: translateY(-1px); }
        .btn-cadastrar:active { transform: translateY(0); }
 
        .link-login {
            text-align: center;
            margin-top: 24px;
            font-size: .875rem;
            color: var(--cinza);
        }
        .link-login a { color: var(--verde); text-decoration: none; font-weight: 500; }
        .link-login a:hover { text-decoration: underline; }
 
        /* termos */
        .termos {
            font-size: .8rem;
            color: var(--cinza);
            text-align: center;
            margin-top: 16px;
            line-height: 1.5;
        }
    </style>
</head>
<body>
 
<div class="blob blob-1"></div>
<div class="blob blob-2"></div>
 
<!-- ── Navegação ── -->
<nav>
    <a href="<?= $basePrefix ?>index.php" class="logo">Rateia+</a>
    <a href="<?= $basePrefix ?>login.php" class="voltar">← Voltar para o login</a>
</nav>
 
<!-- ── Formulário ── -->
<div class="container">
    <div class="form-box">
 
        <div class="cabecalho">
            <h1>Criar <span>conta</span></h1>
            <p class="subtitulo">Cadastre suas credenciais para acessar o painel de gestão do condomínio.</p>
        </div>
 
        <?php if ($erro === 'email_existente'): ?>
            <div class="alerta alerta-erro">⚠ Este e-mail já está cadastrado. Tente fazer login.</div>
        <?php elseif ($erro === 'senhas_diferentes'): ?>
            <div class="alerta alerta-erro">⚠ As senhas não coincidem. Verifique e tente novamente.</div>
        <?php elseif ($erro === 'campos_obrigatorios'): ?>
            <div class="alerta alerta-erro">⚠ Preencha todos os campos obrigatórios.</div>
        <?php elseif ($erro === 'conexao'): ?>
            <div class="alerta alerta-erro">⚠ Falha na conexão com o banco. Verifique config/database.php.</div>
        <?php elseif ($sucesso === '1'): ?>
            <div class="alerta alerta-ok">✓ Conta criada com sucesso! Faça seu login abaixo.</div>
        <?php endif; ?>
 
        <form method="post" action="<?= $basePrefix ?>pages/cadastro_action.php" id="formCadastro">
 
            <div class="campo">
                <label for="nome">Nome completo</label>
                <input
                    type="text"
                    id="nome"
                    name="nome"
                    placeholder="Seu nome"
                    required
                    autofocus
                    value="<?= htmlspecialchars($_GET['nome'] ?? '') ?>"
                >
            </div>
 
            <div class="campo">
                <label for="email">E-mail</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="seu@email.com"
                    required
                    value="<?= htmlspecialchars($_GET['email'] ?? '') ?>"
                >
            </div>
 
            <hr class="divisor">
 
            <div class="campo">
                <label for="senha">Senha</label>
                <input
                    type="password"
                    id="senha"
                    name="senha"
                    placeholder="Mínimo 8 caracteres"
                    required
                    minlength="8"
                    oninput="avaliarSenha(this.value)"
                >
                <div class="forca-barra">
                    <div class="forca-seg" id="seg1"></div>
                    <div class="forca-seg" id="seg2"></div>
                    <div class="forca-seg" id="seg3"></div>
                    <div class="forca-seg" id="seg4"></div>
                </div>
                <p class="dica-senha" id="dicaSenha">Use letras, números e símbolos para uma senha forte.</p>
            </div>
 
            <div class="campo">
                <label for="senha_confirma">Confirmar senha</label>
                <input
                    type="password"
                    id="senha_confirma"
                    name="senha_confirma"
                    placeholder="Repita a senha"
                    required
                >
            </div>
 
            <button type="submit" class="btn-cadastrar">Criar minha conta →</button>
 
        </form>
 
        <div class="link-login">
            Já tem uma conta? <a href="<?= $basePrefix ?>login.php">Fazer login</a>
        </div>
        <p class="termos">Ao se cadastrar, você concorda com os termos de uso do sistema Rateia+.</p>
 
    </div>
</div>
 
<script>
function avaliarSenha(senha) {
    const segs = [
        document.getElementById('seg1'),
        document.getElementById('seg2'),
        document.getElementById('seg3'),
        document.getElementById('seg4'),
    ];
    const dica = document.getElementById('dicaSenha');
 
    // Limpa classes
    segs.forEach(s => s.className = 'forca-seg');
 
    if (!senha) return;
 
    let pontos = 0;
    if (senha.length >= 8)  pontos++;
    if (senha.length >= 12) pontos++;
    if (/[A-Z]/.test(senha) && /[a-z]/.test(senha)) pontos++;
    if (/[0-9]/.test(senha)) pontos++;
    if (/[^A-Za-z0-9]/.test(senha)) pontos++;
 
    let nivel, cls, texto;
    if (pontos <= 1) { nivel = 1; cls = 'ativa-fraca'; texto = 'Senha fraca — adicione mais caracteres.'; }
    else if (pontos <= 3) { nivel = 2; cls = 'ativa-media'; texto = 'Senha razoável — pode melhorar.'; }
    else { nivel = 4; cls = 'ativa-forte'; texto = 'Senha forte! ✓'; }
 
    for (let i = 0; i < nivel; i++) segs[i].classList.add(cls);
    dica.textContent = texto;
    dica.style.color = nivel === 1 ? '#ff6b6b' : nivel === 2 ? '#ffc107' : '#52d68a';
}
 
// Validação antes do envio
document.getElementById('formCadastro').addEventListener('submit', function(e) {
    const s1 = document.getElementById('senha').value;
    const s2 = document.getElementById('senha_confirma').value;
    if (s1 !== s2) {
        e.preventDefault();
        alert('As senhas não coincidem. Verifique e tente novamente.');
    }
});
</script>
 
</body>
</html>