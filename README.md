# Sistema de Leitura de Relógios - TCC

## Descrição
Sistema para gerenciar leituras individuais de hidrômetros e relógios de energia em prédios, com cálculo automático de rateio e correção de divergências entre concessionárias e medições internas.

## Funcionalidades
- Cadastro de apartamentos e medidores
- Leitura individual de hidrômetros e relógios de energia
- Cálculo automático de consumo por apartamento
- Rateio automático de contas das concessionárias
- Correção de divergências de calibração
- Relatórios de consumo e cobrança

## Requisitos do Sistema
- PHP 7.4 ou superior
- MySQL 5.7 ou superior
- Servidor web (Apache/Nginx) ou XAMPP
- Navegador web moderno

## Instalação

### 1. Instalar XAMPP
1. Baixe o XAMPP em: https://www.apachefriends.org/
2. Instale seguindo as instruções padrão
3. Inicie o Apache e MySQL no painel de controle

### 2. Configurar o Projeto
1. Copie todos os arquivos para a pasta `htdocs` do XAMPP
2. Crie um banco de dados chamado `sistema_relogios`
3. Importe o arquivo `database/schema.sql`

### 3. Configurar Conexão
1. Edite o arquivo `config/database.php`
2. Ajuste as credenciais do banco de dados se necessário

### 4. Acessar o Sistema
1. Abra o navegador
2. Acesse: `http://localhost/sistema-relogios`

## Estrutura do Projeto
```
sistema-relogios/
├── config/          # Configurações do banco
├── database/        # Scripts SQL
├── includes/        # Classes e funções PHP
├── assets/          # CSS, JS e imagens
├── pages/           # Páginas do sistema
└── index.php        # Página principal
```

## Como Usar

### 1. Cadastrar Apartamentos
- Acesse "Gerenciar Apartamentos"
- Adicione cada apartamento com seus medidores

### 2. Fazer Leituras
- Acesse "Nova Leitura"
- Selecione o apartamento e tipo de medidor
- Digite a leitura atual
- O sistema calcula automaticamente o consumo

### 3. Lançar Contas
- Acesse "Lançar Conta"
- Digite o valor da concessionária
- O sistema faz o rateio automático

### 4. Visualizar Relatórios
- Acesse "Relatórios"
- Veja consumo por apartamento e período

## Suporte
Para dúvidas sobre o código, todos os arquivos estão comentados em português para facilitar o entendimento.
