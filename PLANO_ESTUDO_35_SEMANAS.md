# PLANO DE ESTUDO DE 35 SEMANAS
## SISTEMA DE RATEIO DE MEDIDORES - TCC

### OBJETIVO
Este plano de estudo foi desenvolvido para que você aprenda gradualmente todos os conceitos, tecnologias e programas utilizados no sistema de rateio de medidores. Ao final das 35 semanas, você terá conhecimento completo para entender, modificar e expandir o sistema.

---

## FASE 1: FUNDAMENTOS BÁSICOS (Semanas 1-8)

### SEMANA 1: INTRODUÇÃO AO PROJETO
**Objetivos:**
- Entender o problema que o sistema resolve
- Compreender a arquitetura geral
- Familiarizar-se com a estrutura de pastas

**Atividades:**
- [ ] Ler o arquivo `explicacao.md` completo
- [ ] Estudar o `README.md` do projeto
- [ ] Explorar a estrutura de pastas do sistema
- [ ] Instalar o XAMPP seguindo `INSTALACAO.md`

**Conceitos a Aprender:**
- O que é um sistema de rateio
- Por que é necessário automatizar cálculos
- Diferenças entre medidores individuais e rateio proporcional

**Recursos:**
- Arquivos: `explicacao.md`, `README.md`, `INSTALACAO.md`
- Leitura: Documentação sobre sistemas de rateio de condomínios

---

### SEMANA 2: CONCEITOS DE BANCO DE DADOS
**Objetivos:**
- Entender o que é um banco de dados
- Compreender tabelas, colunas e registros
- Aprender sobre relacionamentos entre tabelas

**Atividades:**
- [ ] Estudar a estrutura das tabelas no `database/schema.sql`
- [ ] Criar o banco de dados seguindo a instalação
- [ ] Explorar o phpMyAdmin
- [ ] Entender as 6 tabelas principais

**Conceitos a Aprender:**
- O que é MySQL
- Estrutura de tabelas (colunas, tipos de dados)
- Chaves primárias e estrangeiras
- Relacionamentos 1:N, N:N

**Recursos:**
- Arquivo: `database/schema.sql`
- Ferramenta: phpMyAdmin
- Leitura: Conceitos básicos de banco de dados

---

### SEMANA 3: INTRODUÇÃO AO PHP
**Objetivos:**
- Entender o que é PHP
- Compreender sintaxe básica
- Aprender sobre variáveis e arrays

**Atividades:**
- [ ] Estudar o arquivo `config/database.php`
- [ ] Entender as constantes `define()`
- [ ] Compreender a função `conectarBanco()`
- [ ] Testar a conexão com o banco

**Conceitos a Aprender:**
- O que é PHP e para que serve
- Sintaxe básica (<?php, ?>)
- Constantes e variáveis
- Arrays associativos
- Funções básicas

**Recursos:**
- Arquivo: `config/database.php`
- Leitura: Tutorial básico de PHP
- Prática: Criar arquivos PHP simples

---

### SEMANA 4: CONEXÃO COM BANCO DE DADOS
**Objetivos:**
- Entender PDO (PHP Data Objects)
- Compreender conexões seguras
- Aprender sobre prepared statements

**Atividades:**
- [ ] Estudar a função `conectarBanco()`
- [ ] Entender o que é PDO
- [ ] Compreender prepared statements
- [ ] Testar a função `testarConexao()`

**Conceitos a Aprender:**
- O que é PDO
- Por que usar prepared statements
- Segurança contra SQL injection
- Tratamento de erros de conexão

**Recursos:**
- Arquivo: `config/database.php`
- Leitura: Documentação PDO
- Prática: Criar conexões simples

---

### SEMANA 5: ESTRUTURA DO BANCO - PARTE 1
**Objetivos:**
- Entender as tabelas `apartamentos` e `fornecimentos`
- Compreender os dados iniciais
- Aprender sobre tipos de dados

**Atividades:**
- [ ] Estudar a estrutura da tabela `apartamentos`
- [ ] Compreender a tabela `fornecimentos`
- [ ] Analisar os dados pré-cadastrados
- [ ] Entender os relacionamentos

**Conceitos a Aprender:**
- Tipos de dados (INT, VARCHAR, ENUM, TIMESTAMP)
- Auto-increment
- Valores padrão
- Dados iniciais (INSERT)

**Recursos:**
- Arquivo: `database/schema.sql`
- Ferramenta: phpMyAdmin para visualizar dados
- Leitura: Tipos de dados MySQL

---

### SEMANA 6: ESTRUTURA DO BANCO - PARTE 2
**Objetivos:**
- Entender as tabelas `medidores` e `leituras`
- Compreender relacionamentos complexos
- Aprender sobre chaves estrangeiras

**Atividades:**
- [ ] Estudar a estrutura da tabela `medidores`
- [ ] Compreender a tabela `leituras`
- [ ] Analisar relacionamentos entre tabelas
- [ ] Entender o conceito de consumo calculado

**Conceitos a Aprender:**
- Chaves estrangeiras
- Relacionamentos entre tabelas
- Campos calculados
- Índices para performance

**Recursos:**
- Arquivo: `database/schema.sql`
- Ferramenta: phpMyAdmin para ver relacionamentos
- Leitura: Normalização de banco de dados

---

### SEMANA 7: ESTRUTURA DO BANCO - PARTE 3
**Objetivos:**
- Entender as tabelas `contas` e `rateios`
- Compreender o fluxo de dados
- Aprender sobre status e controle

**Atividades:**
- [ ] Estudar a estrutura da tabela `contas`
- [ ] Compreender a tabela `rateios`
- [ ] Analisar o fluxo de rateio
- [ ] Entender campos de controle

**Conceitos a Aprender:**
- Campos de status (ENUM)
- Campos de controle (data_registro)
- Fluxo de dados entre tabelas
- Auditoria de operações

**Recursos:**
- Arquivo: `database/schema.sql`
- Ferramenta: phpMyAdmin para visualizar estrutura
- Leitura: Conceitos de auditoria em bancos

---

### SEMANA 8: REVISÃO E CONSOLIDAÇÃO
**Objetivos:**
- Consolidar conhecimentos da Fase 1
- Criar um banco de dados de teste
- Entender a estrutura completa

**Atividades:**
- [ ] Revisar todos os conceitos aprendidos
- [ ] Criar um banco de dados de teste
- [ ] Inserir dados de exemplo
- [ ] Fazer consultas simples no phpMyAdmin

**Conceitos a Aprender:**
- Visão geral da arquitetura
- Como as tabelas se relacionam
- Fluxo de dados no sistema
- Preparação para a próxima fase

**Recursos:**
- Todos os arquivos da Fase 1
- Ferramenta: phpMyAdmin
- Prática: Consultas SQL básicas

---

## FASE 2: PROGRAMADOR ORIENTADO A OBJETOS (Semanas 9-16)

### SEMANA 9: INTRODUÇÃO À ORIENTAÇÃO A OBJETOS
**Objetivos:**
- Entender o que é POO
- Compreender classes e objetos
- Aprender sobre encapsulamento

**Atividades:**
- [ ] Estudar a classe `Apartamento` em `includes/Apartamento.php`
- [ ] Entender a estrutura de uma classe
- [ ] Compreender métodos e propriedades
- [ ] Analisar o construtor `__construct()`

**Conceitos a Aprender:**
- O que é orientação a objetos
- Classes vs objetos
- Propriedades (atributos)
- Métodos (funções)
- Construtor

**Recursos:**
- Arquivo: `includes/Apartamento.php`
- Leitura: Conceitos básicos de POO
- Prática: Criar classes simples

---

### SEMANA 10: CLASSE APARTAMENTO - PARTE 1
**Objetivos:**
- Entender métodos de cadastro e listagem
- Compreender validações
- Aprender sobre retornos de métodos

**Atividades:**
- [ ] Estudar o método `cadastrar()`
- [ ] Compreender o método `listarTodos()`
- [ ] Analisar validações implementadas
- [ ] Entender retornos booleanos

**Conceitos a Aprender:**
- Métodos públicos e privados
- Validação de dados
- Retorno de valores
- Tratamento de erros

**Recursos:**
- Arquivo: `includes/Apartamento.php`
- Leitura: Validação de dados em PHP
- Prática: Implementar validações simples

---

### SEMANA 11: CLASSE APARTAMENTO - PARTE 2
**Objetivos:**
- Entender métodos de busca e atualização
- Compreender exclusão lógica
- Aprender sobre consultas SQL

**Atividades:**
- [ ] Estudar o método `buscarPorId()`
- [ ] Compreender o método `atualizar()`
- [ ] Analisar o método `excluir()`
- [ ] Entender exclusão lógica vs física

**Conceitos a Aprender:**
- Consultas SELECT com WHERE
- Consultas UPDATE
- Soft delete (exclusão lógica)
- Campos de controle

**Recursos:**
- Arquivo: `includes/Apartamento.php`
- Leitura: Consultas SQL básicas
- Prática: Criar consultas simples

---

### SEMANA 12: CLASSE MEDIDOR
**Objetivos:**
- Entender a classe Medidor
- Compreender relacionamentos
- Aprender sobre tipos de medidores

**Atividades:**
- [ ] Estudar a classe `Medidor` em `includes/Medidor.php`
- [ ] Compreender métodos específicos
- [ ] Analisar relacionamento com apartamentos
- [ ] Entender tipos de medidores (água/energia)

**Conceitos a Aprender:**
- Relacionamentos entre classes
- Métodos específicos de domínio
- Controle de posição atual
- Validações específicas

**Recursos:**
- Arquivo: `includes/Medidor.php`
- Leitura: Relacionamentos em POO
- Prática: Implementar relacionamentos

---

### SEMANA 13: CLASSE LEITURA
**Objetivos:**
- Entender a classe Leitura
- Compreender cálculos automáticos
- Aprender sobre transações

**Atividades:**
- [ ] Estudar a classe `Leitura` em `includes/Leitura.php`
- [ ] Compreender o método `registrar()`
- [ ] Analisar transações de banco
- [ ] Entender cálculos automáticos

**Conceitos a Aprender:**
- Transações de banco de dados
- Cálculos automáticos
- Validações de negócio
- Integridade de dados

**Recursos:**
- Arquivo: `includes/Leitura.php`
- Leitura: Transações em MySQL
- Prática: Implementar transações

---

### SEMANA 14: CLASSE RATEIO - PARTE 1
**Objetivos:**
- Entender a classe Rateio
- Compreender o algoritmo principal
- Aprender sobre lógica de negócio

**Atividades:**
- [ ] Estudar a classe `Rateio` em `includes/Rateio.php`
- [ ] Compreender o método `realizarRateio()`
- [ ] Analisar o fluxo do algoritmo
- [ ] Entender cálculos proporcionais

**Conceitos a Aprender:**
- Algoritmos complexos
- Lógica de negócio
- Cálculos matemáticos
- Estruturas de controle

**Recursos:**
- Arquivo: `includes/Rateio.php`
- Leitura: Algoritmos de rateio
- Prática: Implementar cálculos

---

### SEMANA 15: CLASSE RATEIO - PARTE 2
**Objetivos:**
- Entender correção de divergências
- Compreender distribuição proporcional
- Aprender sobre métodos privados

**Atividades:**
- [ ] Estudar o método `distribuirDiferenca()`
- [ ] Compreender correção de calibração
- [ ] Analisar métodos privados
- [ ] Entender o algoritmo completo

**Conceitos a Aprender:**
- Métodos privados vs públicos
- Correção de erros de calibração
- Distribuição proporcional
- Precisão matemática

**Recursos:**
- Arquivo: `includes/Rateio.php`
- Leitura: Matemática financeira
- Prática: Implementar correções

---

### SEMANA 16: REVISÃO E CONSOLIDAÇÃO POO
**Objetivos:**
- Consolidar conhecimentos de POO
- Entender a arquitetura das classes
- Preparar para a próxima fase

**Atividades:**
- [ ] Revisar todas as classes criadas
- [ ] Entender relacionamentos entre classes
- [ ] Analisar padrões utilizados
- [ ] Fazer modificações simples nas classes

**Conceitos a Aprender:**
- Arquitetura de classes
- Padrões de projeto
- Reutilização de código
- Manutenibilidade

**Recursos:**
- Todos os arquivos da Fase 2
- Leitura: Padrões de projeto
- Prática: Modificar classes existentes

---

## FASE 3: INTERFACE E FRONTEND (Semanas 17-24)

### SEMANA 17: INTRODUÇÃO AO HTML E CSS
**Objetivos:**
- Entender HTML básico
- Compreender CSS
- Aprender sobre Bootstrap

**Atividades:**
- [ ] Estudar o arquivo `index.php`
- [ ] Compreender estrutura HTML
- [ ] Analisar classes CSS do Bootstrap
- [ ] Entender responsividade

**Conceitos a Aprender:**
- Estrutura HTML5
- CSS básico
- Framework Bootstrap
- Design responsivo

**Recursos:**
- Arquivo: `index.php`
- Leitura: Tutorial HTML/CSS
- Prática: Criar páginas simples

---

### SEMANA 18: DASHBOARD PRINCIPAL
**Objetivos:**
- Entender a página principal
- Compreender estatísticas
- Aprender sobre cards e navegação

**Atividades:**
- [ ] Estudar o dashboard em `index.php`
- [ ] Compreender como as estatísticas são exibidas
- [ ] Analisar a navegação
- [ ] Entender a estrutura de cards

**Conceitos a Aprender:**
- Dashboard de sistema
- Estatísticas em tempo real
- Navegação entre páginas
- Layout de cards

**Recursos:**
- Arquivo: `index.php`
- Leitura: Design de dashboards
- Prática: Modificar layout

---

### SEMANA 19: PÁGINA DE APARTAMENTOS
**Objetivos:**
- Entender a interface de apartamentos
- Compreender formulários
- Aprender sobre tabelas

**Atividades:**
- [ ] Estudar `pages/apartamentos.php`
- [ ] Compreender formulários de cadastro
- [ ] Analisar tabelas de listagem
- [ ] Entender botões de ação

**Conceitos a Aprender:**
- Formulários HTML
- Tabelas de dados
- Botões de ação
- Validação de formulários

**Recursos:**
- Arquivo: `pages/apartamentos.php`
- Leitura: Formulários HTML
- Prática: Criar formulários

---

### SEMANA 20: CSS PERSONALIZADO
**Objetivos:**
- Entender o arquivo de estilos
- Compreender personalizações
- Aprender sobre variáveis CSS

**Atividades:**
- [ ] Estudar `assets/css/style.css`
- [ ] Compreender variáveis CSS
- [ ] Analisar estilos personalizados
- [ ] Entender responsividade

**Conceitos a Aprender:**
- CSS personalizado
- Variáveis CSS
- Media queries
- Animações simples

**Recursos:**
- Arquivo: `assets/css/style.css`
- Leitura: CSS avançado
- Prática: Modificar estilos

---

### SEMANA 21: JAVASCRIPT BÁSICO
**Objetivos:**
- Entender JavaScript básico
- Compreender validações
- Aprender sobre interatividade

**Atividades:**
- [ ] Estudar `assets/js/script.js`
- [ ] Compreender validações de formulário
- [ ] Analisar funções utilitárias
- [ ] Entender confirmações

**Conceitos a Aprender:**
- JavaScript básico
- Validação client-side
- Funções utilitárias
- Interatividade

**Recursos:**
- Arquivo: `assets/js/script.js`
- Leitura: Tutorial JavaScript
- Prática: Criar validações

---

### SEMANA 22: VALIDAÇÕES E INTERAÇÕES
**Objetivos:**
- Entender validações JavaScript
- Compreender confirmações
- Aprender sobre mensagens

**Atividades:**
- [ ] Estudar funções de validação
- [ ] Compreender confirmações de exclusão
- [ ] Analisar sistema de mensagens
- [ ] Entender formatação de dados

**Conceitos a Aprender:**
- Validação de dados
- Confirmações modais
- Sistema de mensagens
- Formatação de valores

**Recursos:**
- Arquivo: `assets/js/script.js`
- Leitura: Validação JavaScript
- Prática: Implementar validações

---

### SEMANA 23: RESPONSIVIDADE E UX
**Objetivos:**
- Entender design responsivo
- Compreender experiência do usuário
- Aprender sobre acessibilidade

**Atividades:**
- [ ] Testar responsividade em diferentes dispositivos
- [ ] Analisar experiência do usuário
- [ ] Compreender acessibilidade
- [ ] Otimizar interface

**Conceitos a Aprender:**
- Design responsivo
- UX (User Experience)
- Acessibilidade web
- Otimização de interface

**Recursos:**
- Todos os arquivos de interface
- Ferramentas: DevTools do navegador
- Leitura: UX e acessibilidade

---

### SEMANA 24: REVISÃO E CONSOLIDAÇÃO FRONTEND
**Objetivos:**
- Consolidar conhecimentos de frontend
- Entender a interface completa
- Preparar para a próxima fase

**Atividades:**
- [ ] Revisar todas as páginas criadas
- [ ] Testar funcionalidades da interface
- [ ] Analisar responsividade
- [ ] Fazer melhorias na interface

**Conceitos a Aprender:**
- Interface completa do sistema
- Integração frontend-backend
- Testes de usabilidade
- Melhorias de interface

**Recursos:**
- Todos os arquivos da Fase 3
- Ferramentas: Navegadores e DevTools
- Prática: Modificar interface

---

## FASE 4: INTEGRAÇÃO E TESTES (Semanas 25-31)

### SEMANA 25: INTEGRAÇÃO COMPLETA
**Objetivos:**
- Entender como tudo funciona junto
- Compreender fluxo completo
- Aprender sobre integração

**Atividades:**
- [ ] Testar fluxo completo do sistema
- [ ] Cadastrar apartamentos e medidores
- [ ] Registrar leituras
- [ ] Executar rateios

**Conceitos a Aprender:**
- Integração de componentes
- Fluxo de dados
- Testes de funcionalidade
- Debugging

**Recursos:**
- Sistema completo funcionando
- Dados de teste
- Ferramentas: Navegador e phpMyAdmin

---

### SEMANA 26: TESTES DE FUNCIONALIDADE
**Objetivos:**
- Testar todas as funcionalidades
- Identificar problemas
- Aprender sobre testes

**Atividades:**
- [ ] Testar cadastro de apartamentos
- [ ] Testar cadastro de medidores
- [ ] Testar registro de leituras
- [ ] Testar sistema de rateio

**Conceitos a Aprender:**
- Testes de funcionalidade
- Identificação de bugs
- Validação de dados
- Testes de cenários

**Recursos:**
- Sistema funcionando
- Cenários de teste
- Ferramentas: Navegador e banco

---

### SEMANA 27: TESTES DE CÁLCULOS
**Objetivos:**
- Validar cálculos do sistema
- Testar correção de divergências
- Aprender sobre precisão matemática

**Atividades:**
- [ ] Testar cálculos de consumo
- [ ] Validar rateios proporcionais
- [ ] Testar correção de divergências
- [ ] Verificar precisão dos valores

**Conceitos a Aprender:**
- Precisão matemática
- Validação de cálculos
- Testes de cenários extremos
- Verificação de resultados

**Recursos:**
- Sistema funcionando
- Calculadora para verificação
- Cenários de teste matemáticos

---

### SEMANA 28: TESTES DE VALIDAÇÃO
**Objetivos:**
- Testar validações do sistema
- Identificar vulnerabilidades
- Aprender sobre segurança

**Atividades:**
- [ ] Testar validações de entrada
- [ ] Verificar proteção SQL injection
- [ ] Testar validações de negócio
- [ ] Identificar pontos de melhoria

**Conceitos a Aprender:**
- Segurança de aplicações
- Validação de entrada
- Proteção contra ataques
- Boas práticas de segurança

**Recursos:**
- Sistema funcionando
- Ferramentas de teste
- Leitura: Segurança web

---

### SEMANA 29: TESTES DE PERFORMANCE
**Objetivos:**
- Testar performance do sistema
- Identificar gargalos
- Aprender sobre otimização

**Atividades:**
- [ ] Testar com muitos registros
- [ ] Medir tempo de resposta
- [ ] Analisar consultas ao banco
- [ ] Identificar melhorias

**Conceitos a Aprender:**
- Performance de aplicações
- Otimização de consultas
- Índices de banco
- Cache e otimizações

**Recursos:**
- Sistema funcionando
- Dados de teste em volume
- Ferramentas: Profiler e DevTools

---

### SEMANA 30: TESTES DE USABILIDADE
**Objetivos:**
- Testar usabilidade do sistema
- Identificar problemas de UX
- Aprender sobre experiência do usuário

**Atividades:**
- [ ] Testar com usuários reais
- [ ] Identificar problemas de interface
- [ ] Analisar fluxo de trabalho
- [ ] Propor melhorias

**Conceitos a Aprender:**
- Usabilidade
- Experiência do usuário
- Testes com usuários
- Melhorias de interface

**Recursos:**
- Sistema funcionando
- Usuários para teste
- Ferramentas: Gravação de tela

---

### SEMANA 31: REVISÃO E CONSOLIDAÇÃO TESTES
**Objetivos:**
- Consolidar conhecimentos de testes
- Documentar problemas encontrados
- Preparar para a próxima fase

**Atividades:**
- [ ] Revisar todos os testes realizados
- [ ] Documentar problemas encontrados
- [ ] Criar plano de melhorias
- [ ] Preparar para personalização

**Conceitos a Aprender:**
- Metodologia de testes
- Documentação de problemas
- Plano de melhorias
- Preparação para evolução

**Recursos:**
- Resultados de todos os testes
- Documentação de problemas
- Plano de melhorias

---

## FASE 5: PERSONALIZAÇÃO E EXPANSÃO (Semanas 32-35)

### SEMANA 32: PERSONALIZAÇÕES SIMPLES
**Objetivos:**
- Fazer modificações simples no sistema
- Adicionar novos campos
- Aprender sobre personalização

**Atividades:**
- [ ] Adicionar novos campos nas tabelas
- [ ] Modificar interfaces
- [ ] Implementar novas funcionalidades simples
- [ ] Testar modificações

**Conceitos a Aprender:**
- Modificação de banco de dados
- Alteração de interfaces
- Implementação de funcionalidades
- Testes de modificações

**Recursos:**
- Sistema funcionando
- Ferramentas: phpMyAdmin e editor
- Leitura: SQL ALTER TABLE

---

### SEMANA 33: NOVAS FUNCIONALIDADES
**Objetivos:**
- Implementar funcionalidades avançadas
- Criar novos relatórios
- Aprender sobre expansão

**Atividades:**
- [ ] Criar novos relatórios
- [ ] Implementar filtros avançados
- [ ] Adicionar exportação de dados
- [ ] Testar novas funcionalidades

**Conceitos a Aprender:**
- Criação de relatórios
- Filtros avançados
- Exportação de dados
- Funcionalidades complexas

**Recursos:**
- Sistema funcionando
- Ferramentas: Editor e banco
- Leitura: Relatórios em PHP

---

### SEMANA 34: OTIMIZAÇÕES E MELHORIAS
**Objetivos:**
- Otimizar performance
- Melhorar segurança
- Aprender sobre otimização

**Atividades:**
- [ ] Otimizar consultas ao banco
- [ ] Melhorar validações
- [ ] Implementar cache
- [ ] Testar melhorias

**Conceitos a Aprender:**
- Otimização de performance
- Melhorias de segurança
- Cache de dados
- Monitoramento

**Recursos:**
- Sistema funcionando
- Ferramentas: Profiler e análise
- Leitura: Otimização PHP/MySQL

---

### SEMANA 35: PROJETO FINAL E APRESENTAÇÃO
**Objetivos:**
- Finalizar projeto personalizado
- Preparar apresentação
- Consolidar todo o aprendizado

**Atividades:**
- [ ] Finalizar todas as modificações
- [ ] Preparar documentação final
- [ ] Criar apresentação do projeto
- [ ] Demonstrar funcionalidades

**Conceitos a Aprender:**
- Apresentação de projetos
- Documentação técnica
- Demonstração de funcionalidades
- Defesa de TCC

**Recursos:**
- Sistema completo e personalizado
- Documentação completa
- Apresentação em slides
- Conhecimento consolidado

---

## RECURSOS ADICIONAIS

### Livros Recomendados
1. **PHP e MySQL**: "PHP and MySQL for Dynamic Web Sites" - Larry Ullman
2. **Banco de Dados**: "Database Design for Mere Mortals" - Michael Hernandez
3. **Programação Web**: "Learning Web Design" - Jennifer Niederst Robbins
4. **UX/UI**: "Don't Make Me Think" - Steve Krug

### Sites e Tutoriais
1. **W3Schools**: HTML, CSS, JavaScript, PHP, MySQL
2. **MDN Web Docs**: Documentação oficial da web
3. **PHP.net**: Documentação oficial do PHP
4. **MySQL Documentation**: Documentação oficial do MySQL
5. **Bootstrap**: Documentação oficial do Bootstrap

### Ferramentas de Desenvolvimento
1. **XAMPP**: Servidor local
2. **Visual Studio Code**: Editor de código
3. **phpMyAdmin**: Gerenciamento de banco
4. **Git**: Controle de versão
5. **DevTools**: Ferramentas do navegador

### Projetos Práticos Sugeridos
1. **Sistema de Controle de Estoque**
2. **Sistema de Gestão de Biblioteca**
3. **Sistema de Controle de Finanças Pessoais**
4. **Sistema de Gestão de Tarefas**
5. **Sistema de Controle de Academia**

---

## AVALIAÇÃO E ACOMPANHAMENTO

### Critérios de Avaliação
- **Participação**: 20%
- **Exercícios Práticos**: 30%
- **Projetos Intermediários**: 25%
- **Projeto Final**: 25%

### Checkpoints Semanais
- [ ] Completar atividades da semana
- [ ] Fazer exercícios práticos
- [ ] Documentar aprendizado
- [ ] Preparar para próxima semana

### Acompanhamento Mensal
- [ ] Revisar progresso
- [ ] Identificar dificuldades
- [ ] Ajustar plano se necessário
- [ ] Definir objetivos para próximo mês

---

## CONCLUSÃO

Este plano de estudo de 35 semanas foi desenvolvido para que você:

1. **Aprenda gradualmente** todos os conceitos necessários
2. **Pratique constantemente** com o sistema real
3. **Desenvolva habilidades** de programação web
4. **Crie um projeto completo** para seu TCC
5. **Adquira conhecimento prático** para o mercado de trabalho

### Benefícios do Plano
- **Estruturado**: Aprendizado organizado e progressivo
- **Prático**: Foco em aplicação real dos conceitos
- **Completo**: Cobre todas as tecnologias do sistema
- **Flexível**: Pode ser adaptado ao seu ritmo
- **Profissional**: Prepara para desenvolvimento real

### Próximos Passos
1. **Comece pela Semana 1** e siga o cronograma
2. **Dedique tempo diário** para estudo e prática
3. **Documente seu progresso** e dificuldades
4. **Pratique constantemente** com o sistema
5. **Busque ajuda** quando necessário

### Sucesso Garantido
Com dedicação e seguindo este plano, você terá:
- **Conhecimento completo** do sistema desenvolvido
- **Habilidades de programação** web com PHP e MySQL
- **Projeto de TCC** funcional e profissional
- **Base sólida** para continuar aprendendo
- **Portfólio** para apresentar em entrevistas

**Boa sorte em sua jornada de aprendizado!** 🚀
