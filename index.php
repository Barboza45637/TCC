<?php
/**
 * Página Principal do Sistema de Leitura de Relógios
 * 
 * Esta é a página inicial que mostra o dashboard e menu de navegação
 * Ela inclui todas as classes necessárias e gerencia a sessão do usuário
 */

// Incluir arquivo de configuração do banco
require_once 'config/database.php';

// Incluir todas as classes do sistema
require_once 'includes/Apartamento.php';
require_once 'includes/Medidor.php';
require_once 'includes/Leitura.php';
require_once 'includes/Rateio.php';

// Iniciar sessão para manter dados do usuário
session_start();

// Conectar ao banco de dados
$pdo = conectarBanco();

// Criar instâncias das classes
$apartamento = new Apartamento($pdo);
$medidor = new Medidor($pdo);
$leitura = new Leitura($pdo);
$rateio = new Rateio($pdo);

// Obter estatísticas para o dashboard
$total_apartamentos = $apartamento->contarTotal();
$total_medidores = $medidor->contarTotal();
$total_leituras = $leitura->contarTotal();

// Obter mês e ano atual para o dashboard
$mes_atual = date('n'); // Mês sem zero à esquerda (1-12)
$ano_atual = date('Y');

// Obter resumo dos rateios do mês atual
$resumo_rateios = $rateio->obterResumoRateios($mes_atual, $ano_atual);

// Calcular totais do mês
$total_contas_mes = 0;
$total_rateado_mes = 0;
$total_diferenca_mes = 0;

foreach ($resumo_rateios as $resumo) {
    $total_contas_mes += $resumo['valor_total'];
    $total_rateado_mes += $resumo['valor_rateado'];
    $total_diferenca_mes += abs($resumo['diferenca']);
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Leitura de Relógios - TCC</title>
    
    <!-- Bootstrap CSS para interface moderna -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    
    <!-- CSS personalizado -->
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
    <!-- Barra de navegação -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="bi bi-speedometer2"></i>
                Sistema de Relógios
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">
                            <i class="bi bi-house"></i> Início
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="pages/apartamentos.php">
                            <i class="bi bi-building"></i> Apartamentos
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="pages/medidores.php">
                            <i class="bi bi-tools"></i> Medidores
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="pages/leituras.php">
                            <i class="bi bi-clipboard-data"></i> Leituras
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="pages/contas.php">
                            <i class="bi bi-receipt"></i> Contas
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="pages/rateios.php">
                            <i class="bi bi-calculator"></i> Rateios
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="pages/relatorios.php">
                            <i class="bi bi-graph-up"></i> Relatórios
                        </a>
                    </li>
                </ul>
                
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <span class="navbar-text">
                            <i class="bi bi-person-circle"></i> Administrador
                        </span>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Conteúdo principal -->
    <div class="container mt-4">
        <!-- Cabeçalho da página -->
        <div class="row mb-4">
            <div class="col-12">
                <h1 class="display-4 text-center text-primary">
                    <i class="bi bi-speedometer2"></i>
                    Sistema de Leitura de Relógios
                </h1>
                <p class="lead text-center text-muted">
                    Gerenciamento inteligente de hidrômetros e relógios de energia
                </p>
                <hr class="my-4">
            </div>
        </div>

        <!-- Cards de estatísticas -->
        <div class="row mb-4">
            <div class="col-md-3 mb-3">
                <div class="card text-white bg-primary h-100">
                    <div class="card-body text-center">
                        <i class="bi bi-building display-4"></i>
                        <h5 class="card-title">Apartamentos</h5>
                        <h2 class="display-6"><?php echo $total_apartamentos; ?></h2>
                        <p class="card-text">Total cadastrados</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 mb-3">
                <div class="card text-white bg-success h-100">
                    <div class="card-body text-center">
                        <i class="bi bi-tools display-4"></i>
                        <h5 class="card-title">Medidores</h5>
                        <h2 class="display-6"><?php echo $total_medidores; ?></h2>
                        <p class="card-text">Hidrômetros e relógios</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 mb-3">
                <div class="card text-white bg-info h-100">
                    <div class="card-body text-center">
                        <i class="bi bi-clipboard-data display-4"></i>
                        <h5 class="card-title">Leituras</h5>
                        <h2 class="display-6"><?php echo $total_leituras; ?></h2>
                        <p class="card-text">Total registradas</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 mb-3">
                <div class="card text-white bg-warning h-100">
                    <div class="card-body text-center">
                        <i class="bi bi-calendar-check display-4"></i>
                        <h5 class="card-title">Mês Atual</h5>
                        <h2 class="display-6"><?php echo date('M/Y'); ?></h2>
                        <p class="card-text">Período de referência</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Resumo do mês atual -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-light">
                        <h5 class="card-title mb-0">
                            <i class="bi bi-calendar-month"></i>
                            Resumo do Mês de <?php echo date('F/Y'); ?>
                        </h5>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($resumo_rateios)): ?>
                            <div class="table-responsive">
                                <table class="table table-striped table-hover">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>Fornecimento</th>
                                            <th>Tipo</th>
                                            <th>Valor Conta</th>
                                            <th>Valor Rateado</th>
                                            <th>Diferença</th>
                                            <th>Status</th>
                                            <th>Ações</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($resumo_rateios as $resumo): ?>
                                            <tr>
                                                <td>
                                                    <strong><?php echo htmlspecialchars($resumo['fornecimento_nome']); ?></strong>
                                                </td>
                                                <td>
                                                    <span class="badge bg-<?php echo $resumo['fornecimento_tipo'] == 'agua' ? 'primary' : 'warning'; ?>">
                                                        <?php echo ucfirst($resumo['fornecimento_tipo']); ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <span class="text-success fw-bold">
                                                        R$ <?php echo number_format($resumo['valor_total'], 2, ',', '.'); ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <span class="text-info fw-bold">
                                                        R$ <?php echo number_format($resumo['valor_rateado'], 2, ',', '.'); ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <?php if (abs($resumo['diferenca']) > 0.01): ?>
                                                        <span class="text-danger fw-bold">
                                                            R$ <?php echo number_format(abs($resumo['diferenca']), 2, ',', '.'); ?>
                                                        </span>
                                                    <?php else: ?>
                                                        <span class="text-success">-</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <?php
                                                    $status_class = 'bg-secondary';
                                                    $status_text = 'Pendente';
                                                    
                                                    if ($resumo['status'] == 'rateada') {
                                                        $status_class = 'bg-info';
                                                        $status_text = 'Rateada';
                                                    } elseif ($resumo['status'] == 'paga') {
                                                        $status_class = 'bg-success';
                                                        $status_text = 'Paga';
                                                    }
                                                    ?>
                                                    <span class="badge <?php echo $status_class; ?>">
                                                        <?php echo $status_text; ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <a href="pages/rateios.php?conta_id=<?php echo $resumo['conta_id']; ?>" 
                                                       class="btn btn-sm btn-outline-primary">
                                                        <i class="bi bi-eye"></i> Ver
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                    <tfoot class="table-light">
                                        <tr>
                                            <td colspan="2"><strong>Total Geral:</strong></td>
                                            <td><strong>R$ <?php echo number_format($total_contas_mes, 2, ',', '.'); ?></strong></td>
                                            <td><strong>R$ <?php echo number_format($total_rateado_mes, 2, ',', '.'); ?></strong></td>
                                            <td><strong>R$ <?php echo number_format($total_diferenca_mes, 2, ',', '.'); ?></strong></td>
                                            <td colspan="2"></td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="text-center text-muted py-4">
                                <i class="bi bi-inbox display-1"></i>
                                <p class="lead">Nenhuma conta encontrada para este mês</p>
                                <a href="pages/contas.php" class="btn btn-primary">
                                    <i class="bi bi-plus-circle"></i> Cadastrar Primeira Conta
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Ações rápidas -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-light">
                        <h5 class="card-title mb-0">
                            <i class="bi bi-lightning"></i>
                            Ações Rápidas
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3 mb-3">
                                <a href="pages/leituras.php?acao=nova" class="btn btn-success w-100 h-100 d-flex flex-column align-items-center justify-content-center">
                                    <i class="bi bi-plus-circle display-4 mb-2"></i>
                                    <span>Nova Leitura</span>
                                </a>
                            </div>
                            
                            <div class="col-md-3 mb-3">
                                <a href="pages/contas.php?acao=nova" class="btn btn-primary w-100 h-100 d-flex flex-column align-items-center justify-content-center">
                                    <i class="bi bi-receipt display-4 mb-2"></i>
                                    <span>Lançar Conta</span>
                                </a>
                            </div>
                            
                            <div class="col-md-3 mb-3">
                                <a href="pages/apartamentos.php?acao=novo" class="btn btn-info w-100 h-100 d-flex flex-column align-items-center justify-content-center">
                                    <i class="bi bi-building-add display-4 mb-2"></i>
                                    <span>Novo Apartamento</span>
                                </a>
                            </div>
                            
                            <div class="col-md-3 mb-3">
                                <a href="pages/relatorios.php" class="btn btn-warning w-100 h-100 d-flex flex-column align-items-center justify-content-center">
                                    <i class="bi bi-graph-up display-4 mb-2"></i>
                                    <span>Relatórios</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Informações do sistema -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-light">
                        <h5 class="card-title mb-0">
                            <i class="bi bi-info-circle"></i>
                            Sobre o Sistema
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h6><i class="bi bi-check-circle text-success"></i> Funcionalidades</h6>
                                <ul class="list-unstyled">
                                    <li><i class="bi bi-arrow-right"></i> Leitura individual de hidrômetros e relógios</li>
                                    <li><i class="bi bi-arrow-right"></i> Cálculo automático de consumo por apartamento</li>
                                    <li><i class="bi bi-arrow-right"></i> Rateio automático de contas das concessionárias</li>
                                    <li><i class="bi bi-arrow-right"></i> Correção automática de divergências de calibração</li>
                                    <li><i class="bi bi-arrow-right"></i> Relatórios detalhados de consumo e cobrança</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <h6><i class="bi bi-gear text-primary"></i> Tecnologias</h6>
                                <ul class="list-unstyled">
                                    <li><i class="bi bi-arrow-right"></i> Backend: PHP 7.4+ com PDO</li>
                                    <li><i class="bi bi-arrow-right"></i> Banco: MySQL 5.7+</li>
                                    <li><i class="bi bi-arrow-right"></i> Frontend: HTML5, CSS3, JavaScript</li>
                                    <li><i class="bi bi-arrow-right"></i> Framework: Bootstrap 5</li>
                                    <li><i class="bi bi-arrow-right"></i> Arquitetura: MVC simplificado</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Rodapé -->
    <footer class="bg-dark text-light text-center py-4 mt-5">
        <div class="container">
            <p class="mb-0">
                <i class="bi bi-code-slash"></i>
                Sistema de Leitura de Relógios - TCC | 
                Desenvolvido com <i class="bi bi-heart-fill text-danger"></i> para facilitar a gestão condominial
            </p>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- JavaScript personalizado -->
    <script src="assets/js/script.js"></script>
</body>
</html>
