<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';
iniciarSessao();
if (estaLogado()) {
    header('Location: pages/dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rateia+</title>
    <link rel="stylesheet" href="tela1/telainicial.css">
</head>
<body>

    <video autoplay loop muted playsinline class="video-bg">
        <source src="tela1/sal.mp4" type="video/mp4">
    </video>

    <nav class="navbar">
        <div class="logo">Rateia+</div>
        <ul class="menu">
            <li><a href="index.php">Home</a></li>
            <li><a href="#servicos">Serviços</a></li>
            <li><a href="tela1/consulta.html">Consultar</a></li>
            <li><a href="pages/login.php">Login</a></li>
        </ul>
    </nav>

    <div class="container">
        <h1>O futuro sustentável <br> começa no seu prédio</h1>
        <p>
            O sistema de rateio de água e energia garante uma divisão justa dos custos entre os condomínios,
            com base no consumo real de cada unidade. Cada morador paga pelo que consumiu, contribuindo
            para a redução de desperdícios e promovendo uma gestão mais sustentável dos recursos naturais.
        </p>
        <br><br>
        <p>Juntos, criamos um ambiente mais justo e sustentável para todos.</p>
    </div>

    <div class="barra-contato">
        <span>📱 (18) 99824-2891</span>
        <span>✉️ joaquimdesouzalencionedoiche@gmail.com</span>
    </div>

</body>
</html>
