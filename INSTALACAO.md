# 🚀 Guia de Instalação Completo - Sistema de Leitura de Relógios

## 📋 Pré-requisitos

Antes de começar, você precisa ter instalado no seu computador:

- **Windows 10/11** (ou versão compatível)
- **XAMPP** (inclui Apache, MySQL e PHP)
- **Navegador web moderno** (Chrome, Firefox, Edge)

## 🔧 Passo 1: Instalar o XAMPP

### 1.1 Baixar o XAMPP
1. Acesse: https://www.apachefriends.org/
2. Clique em "Download" para baixar a versão para Windows
3. Escolha a versão com PHP 8.0 ou superior

### 1.2 Instalar o XAMPP
1. Execute o arquivo baixado (ex: `xampp-windows-x64-8.2.4-0-VS16-installer.exe`)
2. Clique "Next" em todas as telas (mantenha as opções padrão)
3. Escolha o diretório de instalação (recomendo: `C:\xampp`)
4. Aguarde a instalação completar
5. Clique "Finish"

### 1.3 Iniciar o XAMPP
1. Abra o "XAMPP Control Panel" (pode estar no menu iniciar)
2. Clique em "Start" para o Apache
3. Clique em "Start" para o MySQL
4. Verifique se ambos ficaram verdes ✅

## 📁 Passo 2: Configurar o Projeto

### 2.1 Copiar arquivos
1. Navegue até a pasta: `C:\xampp\htdocs\`
2. Crie uma nova pasta chamada: `sistema-relogios`
3. Copie TODOS os arquivos do projeto para esta pasta
4. A estrutura deve ficar assim:
```
C:\xampp\htdocs\sistema-relogios\
├── config\
├── database\
├── includes\
├── pages\
├── tela1\          (CSS, vídeos e telas estáticas)
├── docs\            (SPEC e documentação)
├── index.php
├── README.md
└── INSTALACAO.md
```

### 2.2 Verificar permissões
- Certifique-se de que todos os arquivos foram copiados corretamente
- Não é necessário alterar permissões no Windows

## 🗄️ Passo 3: Configurar o Banco de Dados

### 3.1 Acessar o phpMyAdmin
1. Abra seu navegador
2. Digite: `http://localhost/phpmyadmin`
3. Clique em "Continuar" (usuário: `root`, senha: vazia)

### 3.2 Criar o banco de dados
1. No painel esquerdo, clique em "Novo"
2. Nome do banco: `sistema_relogios`
3. Collation: `utf8mb4_unicode_ci`
4. Clique em "Criar"

### 3.3 Importar o esquema
1. Clique no banco `sistema_relogios` (painel esquerdo)
2. Clique na aba "Importar"
3. Clique em "Escolher arquivo"
4. Selecione: `database/schema.sql`
5. Clique em "Executar"

### 3.4 Verificar as tabelas
Após a importação, você deve ver estas tabelas (esquema Rateia+ / SPEC-001):
- ✅ `administradores` (login)
- ✅ `condominios`
- ✅ `apartamentos`, `inquilinos`
- ✅ `fornecimentos_agua`, `medidores_agua`
- ✅ `relogios_externos_energia`, `relogios_apartamentos`, `medidores_energia`
- ✅ `periodos`
- ✅ `leituras_fornecimento_agua`, `leituras_agua_apto`
- ✅ `leituras_relogio_externo`, `leituras_energia_apto`
- ✅ `relatorios_apto`

## ⚙️ Passo 4: Configurar a Conexão

### 4.1 Verificar configurações
1. Abra o arquivo: `config/database.php`
2. Verifique se as configurações estão corretas:
```php
define('DB_HOST', 'localhost');        // Deve ser localhost
define('DB_NAME', 'sistema_relogios'); // Nome do banco criado
define('DB_USER', 'root');             // Usuário padrão do XAMPP
define('DB_PASS', '');                 // Senha vazia (padrão)
```

### 4.2 Testar conexão
1. Acesse a página inicial: `http://localhost/sistema-relogios`
2. Você deve ver a landing **Rateia+** (vídeo de fundo e texto sobre rateio)
3. Clique em **Login** e entre na área do administrador

## 🌐 Passo 5: Acessar o Sistema

### 5.1 Login do administrador
1. No navegador, digite: `http://localhost/sistema-relogios`
2. Clique em **Login** no menu
3. Use as credenciais padrão (após importar o schema):
   - **E-mail:** `admin@rateia.com`
   - **Senha:** `password`
4. Após entrar, você verá o **Dashboard** com a lista de condomínios

### 5.2 Navegar pelo sistema
1. Cadastre um **condomínio** (Dashboard → Novo condomínio)
2. Abra o condomínio e cadastre **apartamentos**
3. Abra um **período** (mês/ano) para depois lançar leituras de água e energia

## 📚 Passo 6: Primeiros Passos

### 6.1 Cadastrar condomínio
1. Após o login, no Dashboard clique em **Novo condomínio**
2. Preencha nome, endereço (opcional) e cidade (opcional)
3. Clique em **Salvar**

### 6.2 Cadastrar apartamentos
1. Abra o condomínio criado
2. Em **Resumo**, clique em **Apartamentos**
3. Clique em **Novo apartamento** e informe a identificação (ex: `101`, `Apto B`)
4. Repita para cada unidade

### 6.3 Abrir período e lançamentos
1. No detalhe do condomínio, em **Períodos recentes** clique em **Novo período**
2. Escolha mês e ano e **Abrir período**
3. No período aberto, as opções **Lançar água** e **Lançar energia** estarão disponíveis (implementação completa nas próximas etapas conforme SPEC)

## 🔍 Passo 7: Verificar Funcionamento

### 7.1 Testar funcionalidades básicas
- ✅ Cadastrar apartamento
- ✅ Cadastrar medidor
- ✅ Fazer leitura
- ✅ Visualizar estatísticas

### 7.2 Testar sistema de rateio
1. Vá em "Contas" → "Lançar Conta"
2. Digite o valor da concessionária
3. O sistema faz o rateio automático
4. Verifique se as correções de divergência funcionam

## ❌ Solução de Problemas

### Problema: "Erro na conexão com o banco"
**Solução:**
1. Verifique se o MySQL está rodando no XAMPP
2. Confirme se o banco `sistema_relogios` foi criado
3. Verifique as credenciais em `config/database.php`

### Problema: "Página não encontrada"
**Solução:**
1. Verifique se o Apache está rodando no XAMPP
2. Confirme se os arquivos estão em `htdocs/sistema-relogios`
3. Verifique se digitou a URL corretamente

### Problema: "Erro ao cadastrar apartamento"
**Solução:**
1. Verifique se o banco de dados foi criado corretamente
2. Confirme se as tabelas foram importadas
3. Verifique os logs de erro do PHP

### Problema: "Permissão negada"
**Solução:**
1. No Windows, execute o XAMPP como administrador
2. Verifique se não há antivírus bloqueando
3. Confirme se a pasta tem permissões de escrita

## 📖 Próximos Passos

### 7.1 Aprender o sistema
1. **Leia o código**: Todos os arquivos estão comentados em português
2. **Teste todas as funcionalidades**: Use o sistema com dados reais
3. **Personalize**: Adapte para suas necessidades específicas

### 7.2 Entender a arquitetura
- **`config/`**: Configurações do banco
- **`includes/`**: Classes PHP principais
- **`pages/`**: Páginas do sistema
- **`assets/`**: CSS, JavaScript e imagens
- **`database/`**: Scripts SQL

### 7.3 Modificar o sistema
1. **Alterar cores**: Edite `assets/css/style.css`
2. **Adicionar campos**: Modifique as classes PHP
3. **Criar novas funcionalidades**: Use as classes existentes como base

## 🎯 Funcionalidades Principais

### Sistema de Rateio Automático
- ✅ Calcula consumo individual por apartamento
- ✅ Distribui valor da concessionária proporcionalmente
- ✅ Corrige divergências de calibração automaticamente
- ✅ Garante que o total cobrado seja exato

### Gestão Completa
- ✅ Apartamentos e moradores
- ✅ Hidrômetros e relógios de energia
- ✅ Leituras mensais
- ✅ Contas das concessionárias
- ✅ Relatórios detalhados

## 🆘 Suporte

### Documentação
- **README.md**: Visão geral do sistema
- **INSTALACAO.md**: Este guia de instalação
- **Código comentado**: Todos os arquivos explicam o funcionamento

### Recursos de Aprendizado
- **PHP**: https://www.php.net/manual/pt_BR/
- **MySQL**: https://dev.mysql.com/doc/
- **Bootstrap**: https://getbootstrap.com/docs/
- **PDO**: https://www.php.net/manual/pt_BR/book.pdo.php

### Comunidade
- **Stack Overflow**: Para dúvidas técnicas
- **GitHub**: Para reportar bugs ou sugerir melhorias
- **Fóruns PHP**: Para discussões sobre desenvolvimento

## 🎉 Parabéns!

Você conseguiu instalar e configurar um sistema completo de gestão condominial! 

**O que você aprendeu:**
- ✅ Instalar e configurar ambiente de desenvolvimento
- ✅ Trabalhar com banco de dados MySQL
- ✅ Entender arquitetura MVC em PHP
- ✅ Usar classes e orientação a objetos
- ✅ Implementar sistema de rateio complexo
- ✅ Criar interface web responsiva

**Próximos desafios:**
- 🔧 Adicionar autenticação de usuários
- 📊 Criar gráficos de consumo
- 📱 Desenvolver aplicativo mobile
- 🔌 Integrar com sistemas externos
- 📧 Implementar notificações por email

**Lembre-se:** A programação é uma jornada de aprendizado contínuo. Use este projeto como base para explorar novas tecnologias e funcionalidades!

---

**Desenvolvido com ❤️ para facilitar a gestão condominial e o aprendizado de programação.**
