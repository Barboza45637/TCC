# SPEC-001 — CondoGest: Sistema de Rateio de Água e Energia para Condomínios

**Versão:** 1.0
**Data:** 07/03/2026
**Status:** Rascunho — Aguardando aprovação
**Autor:** Specifier (SPC)

---

## 1. Visão Geral

### 1.1 Objetivo

O **CondoGest** é um sistema web para gestão e rateio automático dos custos de água e energia elétrica em condomínios residenciais. Ele permite que o administrador/proprietário registre mensalmente as leituras dos medidores e obtenha, automaticamente, o valor individual de cada apartamento, com relatório detalhado e transparente para o inquilino.

### 1.2 Contexto

Condomínios com medição individualizada precisam calcular o rateio proporcional de custos com base no consumo real de cada unidade. Hoje esse processo é feito manualmente (planilhas), sujeito a erro e sem histórico organizado. O CondoGest automatiza esse fluxo.

### 1.3 Benefícios Esperados

- Eliminação de cálculos manuais e erros de rateio
- Transparência total para os inquilinos (relatório detalhado por unidade)
- Histórico completo e consultável mês a mês
- Suporte a múltiplos condomínios por instalação
- Identificação de perdas técnicas de energia (divergência entre medidores internos e externos)

### 1.4 Restrições Técnicas

| Item | Decisão |
|---|---|
| Back-end | PHP puro (sem framework pesado) |
| Banco de dados | MySQL |
| Front-end | HTML + CSS + JavaScript puro |
| Tipo de sistema | Web, multi-condomínio |
| Acesso de inquilinos | Não há login — recebem página/relatório gerado |

---

## 2. Entidades do Sistema

### 2.1 Condomínio (`condominios`)

| Atributo | Tipo | Descrição |
|---|---|---|
| id | INT PK | Identificador único |
| nome | VARCHAR | Nome do condomínio |
| endereco | VARCHAR | Endereço completo |
| cidade | VARCHAR | Cidade |
| ativo | BOOLEAN | Se o condomínio está ativo |
| criado_em | DATETIME | Data de cadastro |

### 2.2 Apartamento (`apartamentos`)

| Atributo | Tipo | Descrição |
|---|---|---|
| id | INT PK | Identificador único |
| condominio_id | INT FK | Condomínio ao qual pertence |
| identificacao | VARCHAR | Nome/número do apartamento (ex: "101", "Apto B") |
| ativo | BOOLEAN | Se o apartamento está ativo |

### 2.3 Inquilino (`inquilinos`)

| Atributo | Tipo | Descrição |
|---|---|---|
| id | INT PK | Identificador único |
| apartamento_id | INT FK | Apartamento ocupado |
| nome | VARCHAR | Nome completo |
| email | VARCHAR | E-mail para envio de relatório (opcional) |
| telefone | VARCHAR | Telefone de contato (opcional) |
| data_entrada | DATE | Data de início da ocupação |
| data_saida | DATE | Data de saída (NULL se ainda ocupa) |
| ativo | BOOLEAN | Ocupante atual |

### 2.4 Fornecimento de Água (`fornecimentos_agua`)

| Atributo | Tipo | Descrição |
|---|---|---|
| id | INT PK | Identificador único |
| condominio_id | INT FK | Condomínio ao qual pertence |
| identificacao | VARCHAR | Nome do fornecimento (ex: "Fornecimento A", "Fornecimento B") |
| ativo | BOOLEAN | Se está ativo |

### 2.5 Medidor Interno de Água (`medidores_agua`)

| Atributo | Tipo | Descrição |
|---|---|---|
| id | INT PK | Identificador único |
| apartamento_id | INT FK | Apartamento ao qual pertence |
| identificacao | VARCHAR | Código/descrição do medidor |
| ativo | BOOLEAN | Se está ativo |

### 2.6 Relógio Externo de Energia (`relogios_externos_energia`)

| Atributo | Tipo | Descrição |
|---|---|---|
| id | INT PK | Identificador único |
| condominio_id | INT FK | Condomínio ao qual pertence |
| identificacao | VARCHAR | Nome/código do relógio (ex: "Relógio 01") |
| ativo | BOOLEAN | Se está ativo |

### 2.7 Vínculo Relógio Externo ↔ Apartamento (`relogios_apartamentos`)

| Atributo | Tipo | Descrição |
|---|---|---|
| id | INT PK | Identificador único |
| relogio_externo_id | INT FK | Relógio externo de energia |
| apartamento_id | INT FK | Apartamento vinculado |

> **Regra:** Um apartamento pode estar vinculado a apenas 1 relógio externo por vez.

### 2.8 Medidor Interno de Energia (`medidores_energia`)

| Atributo | Tipo | Descrição |
|---|---|---|
| id | INT PK | Identificador único |
| apartamento_id | INT FK | Apartamento ao qual pertence |
| relogio_externo_id | INT FK | Relógio externo ao qual está vinculado |
| identificacao | VARCHAR | Código/descrição do medidor |
| ativo | BOOLEAN | Se está ativo |

### 2.9 Período (`periodos`)

| Atributo | Tipo | Descrição |
|---|---|---|
| id | INT PK | Identificador único |
| condominio_id | INT FK | Condomínio |
| mes | TINYINT | Mês de referência (1–12) |
| ano | SMALLINT | Ano de referência |
| status | ENUM | `aberto`, `fechado` |
| fechado_em | DATETIME | Data/hora do fechamento (NULL se aberto) |

### 2.10 Leitura de Fornecimento de Água (`leituras_fornecimento_agua`)

| Atributo | Tipo | Descrição |
|---|---|---|
| id | INT PK | |
| periodo_id | INT FK | Período de apuração |
| fornecimento_id | INT FK | Fornecimento de água |
| leitura_anterior | DECIMAL(10,3) | Leitura do mês anterior (m³) |
| leitura_atual | DECIMAL(10,3) | Leitura do mês atual (m³) |
| consumo_calculado | DECIMAL(10,3) | leitura_atual − leitura_anterior (m³) |
| valor_fatura | DECIMAL(10,2) | Valor da fatura em R$ |

### 2.11 Leitura de Medidor de Água por Apartamento (`leituras_agua_apto`)

| Atributo | Tipo | Descrição |
|---|---|---|
| id | INT PK | |
| periodo_id | INT FK | Período de apuração |
| medidor_id | INT FK | Medidor interno do apartamento |
| leitura_anterior | DECIMAL(10,3) | Leitura anterior (m³) |
| leitura_atual | DECIMAL(10,3) | Leitura atual (m³) |
| consumo_calculado | DECIMAL(10,3) | leitura_atual − leitura_anterior (m³) |
| custo_rateado | DECIMAL(10,2) | Custo calculado por rateio (R$) |

### 2.12 Leitura de Relógio Externo de Energia (`leituras_relogio_externo`)

| Atributo | Tipo | Descrição |
|---|---|---|
| id | INT PK | |
| periodo_id | INT FK | Período de apuração |
| relogio_externo_id | INT FK | Relógio externo |
| leitura_anterior | DECIMAL(10,3) | Leitura anterior (kWh) |
| leitura_atual | DECIMAL(10,3) | Leitura atual (kWh) |
| consumo_calculado | DECIMAL(10,3) | leitura_atual − leitura_anterior (kWh) |
| valor_fatura | DECIMAL(10,2) | Valor da fatura em R$ |
| consumo_soma_internos | DECIMAL(10,3) | Soma dos consumos dos relógios internos vinculados (kWh) |
| perda_tecnica_kwh | DECIMAL(10,3) | consumo_calculado − consumo_soma_internos |
| perda_tecnica_pct | DECIMAL(5,2) | Percentual de perda técnica |

### 2.13 Leitura de Medidor de Energia por Apartamento (`leituras_energia_apto`)

| Atributo | Tipo | Descrição |
|---|---|---|
| id | INT PK | |
| periodo_id | INT FK | Período de apuração |
| medidor_id | INT FK | Medidor interno do apartamento |
| leitura_anterior | DECIMAL(10,3) | Leitura anterior (kWh) |
| leitura_atual | DECIMAL(10,3) | Leitura atual (kWh) |
| consumo_calculado | DECIMAL(10,3) | leitura_atual − leitura_anterior (kWh) |
| custo_rateado | DECIMAL(10,2) | Custo calculado por rateio (R$) |

### 2.14 Relatório por Apartamento / Período (`relatorios_apto`)

| Atributo | Tipo | Descrição |
|---|---|---|
| id | INT PK | |
| periodo_id | INT FK | Período de apuração |
| apartamento_id | INT FK | Apartamento |
| consumo_agua_m3 | DECIMAL(10,3) | Consumo de água do apartamento |
| custo_agua | DECIMAL(10,2) | Custo de água rateado |
| consumo_energia_kwh | DECIMAL(10,3) | Consumo de energia do apartamento |
| custo_energia | DECIMAL(10,2) | Custo de energia rateado |
| custo_total | DECIMAL(10,2) | custo_agua + custo_energia |
| gerado_em | DATETIME | Quando o relatório foi gerado/recalculado |

---

## 3. Funcionalidades

### F01 — Cadastro de Condomínio

**Descrição:** Permite ao administrador cadastrar, editar e desativar condomínios.

**Fluxo principal:**
1. Administrador acessa "Condomínios" → "Novo"
2. Preenche nome, endereço, cidade
3. Salva — sistema valida campos obrigatórios
4. Condomínio criado aparece na listagem

**Regras de negócio:** RN01

**Critérios de aceite:**
- AC01: Condomínio salvo aparece na listagem imediatamente
- AC02: Campos obrigatórios (nome) bloqueiam o salvamento se vazios
- AC03: Desativar um condomínio não exclui dados históricos
- AC04: Não é possível cadastrar dois condomínios com exatamente o mesmo nome

---

### F02 — Cadastro de Apartamentos

**Descrição:** Permite ao administrador cadastrar, editar e desativar apartamentos de um condomínio.

**Fluxo principal:**
1. Administrador acessa condomínio → "Apartamentos" → "Novo"
2. Informa identificação do apartamento
3. Salva — sistema associa ao condomínio ativo

**Regras de negócio:** RN01, RN02

**Critérios de aceite:**
- AC01: Apartamento aparece na lista do condomínio
- AC02: Identificação é única dentro do mesmo condomínio
- AC03: Desativar não exclui histórico de leituras

---

### F03 — Cadastro de Inquilinos

**Descrição:** Permite associar um inquilino a um apartamento com data de entrada.

**Fluxo principal:**
1. Administrador acessa apartamento → "Inquilino" → "Novo"
2. Preenche nome, e-mail (opcional), telefone (opcional), data de entrada
3. Salva

**Regras de negócio:** RN03

**Critérios de aceite:**
- AC01: Apenas 1 inquilino ativo por apartamento em qualquer momento
- AC02: Cadastrar novo inquilino em apartamento com inquilino ativo solicita confirmação e registra data de saída do anterior
- AC03: Histórico de inquilinos anteriores é mantido

---

### F04 — Configuração de Medidores de Água

**Descrição:** Permite cadastrar os fornecimentos externos (A e B) e os medidores internos de cada apartamento.

**Fluxo principal — Fornecimentos externos:**
1. Administrador acessa condomínio → "Configuração de Água" → "Fornecimentos"
2. Cadastra até 2 fornecimentos com identificação (ex: "Fornecimento A")

**Fluxo principal — Medidores de apartamento:**
1. Acessa apartamento → "Medidor de Água"
2. Cadastra o medidor com identificação/código

**Regras de negócio:** RN04, RN05

**Critérios de aceite:**
- AC01: Sistema impede cadastro de mais de 2 fornecimentos ativos por condomínio
- AC02: Cada apartamento tem exatamente 1 medidor de água ativo
- AC03: Desativar medidor não apaga leituras históricas

---

### F05 — Configuração de Medidores de Energia

**Descrição:** Permite cadastrar os relógios externos da concessionária, vincular apartamentos a eles e cadastrar os medidores internos de cada apartamento.

**Fluxo principal — Relógio externo:**
1. Administrador acessa condomínio → "Configuração de Energia" → "Relógios Externos"
2. Cadastra relógio com identificação
3. Vincula apartamentos ao relógio

**Fluxo principal — Medidor interno:**
1. Acessa apartamento → "Medidor de Energia"
2. Medidor é automaticamente associado ao relógio externo do apartamento

**Regras de negócio:** RN06, RN07, RN08

**Critérios de aceite:**
- AC01: Um apartamento pode estar vinculado a no máximo 1 relógio externo
- AC02: Sistema exibe alerta se apartamento não estiver vinculado a nenhum relógio externo
- AC03: Relógio externo sem apartamentos vinculados exibe aviso

---

### F06 — Abertura de Período Mensal

**Descrição:** Inicia o ciclo de lançamento para um mês/ano específico de um condomínio.

**Fluxo principal:**
1. Administrador acessa condomínio → "Períodos" → "Novo Período"
2. Seleciona mês e ano
3. Sistema cria o período com status `aberto`
4. Sistema pré-preenche leituras anteriores com base no último período fechado

**Regras de negócio:** RN09, RN10

**Critérios de aceite:**
- AC01: Não é possível abrir dois períodos com mesmo mês/ano para o mesmo condomínio
- AC02: Leituras anteriores são automaticamente carregadas do período anterior
- AC03: Se não há período anterior, campo leitura anterior fica em branco para preenchimento manual

---

### F07 — Lançamento de Leituras de Água

**Descrição:** Permite ao administrador registrar as leituras mensais de todos os medidores de água.

**Fluxo principal:**
1. Administrador acessa período aberto → "Lançar Água"
2. Sistema exibe tabela com: fornecimento | leitura anterior (pré-preenchida) | campo leitura atual | campo valor da fatura
3. Administrador preenche leitura atual de cada fornecimento externo e valor das faturas
4. Sistema exibe tabela de apartamentos: medidor | leitura anterior (pré-preenchida) | campo leitura atual
5. Administrador preenche leitura atual de cada apartamento
6. Administrador clica em "Salvar Rascunho" ou "Calcular Rateio"
7. Sistema calcula consumo e rateio automaticamente (RN12, RN13, RN14)
8. Sistema exibe resumo do rateio para conferência

**Regras de negócio:** RN11, RN12, RN13, RN14, RN15

**Critérios de aceite:**
- AC01: Leitura atual não pode ser menor que leitura anterior (sistema exibe alerta)
- AC02: Rateio é recalculado toda vez que uma leitura é alterada (antes do fechamento)
- AC03: Campos de leitura anterior são somente leitura
- AC04: Sistema exibe consumo calculado (m³) em tempo real ao preencher leitura atual
- AC05: Valor da fatura aceita decimais (centavos)

---

### F08 — Lançamento de Leituras de Energia

**Descrição:** Permite ao administrador registrar as leituras mensais de todos os medidores de energia.

**Fluxo principal:**
1. Administrador acessa período aberto → "Lançar Energia"
2. Para cada relógio externo: sistema exibe leitura anterior (pré-preenchida), campo leitura atual e campo valor da fatura
3. Para cada apartamento do relógio: sistema exibe medidor interno, leitura anterior e campo leitura atual
4. Administrador preenche todos os campos
5. Sistema calcula consumo individual e perda técnica (RN17, RN18, RN19, RN20)
6. Sistema exibe painel de perda técnica por relógio externo
7. Administrador salva rascunho ou solicita cálculo de rateio

**Regras de negócio:** RN16, RN17, RN18, RN19, RN20, RN21

**Critérios de aceite:**
- AC01: Perda técnica é sempre exibida (em kWh e %) após cálculo
- AC02: Perda técnica negativa (soma interna maior que externo) exibe alerta em destaque
- AC03: Leitura atual não pode ser menor que leitura anterior
- AC04: Rateio é baseado no consumo do relógio externo, não na soma dos internos (RN19)

---

### F09 — Correção de Leituras

**Descrição:** Permite ao administrador corrigir qualquer leitura enquanto o período estiver aberto.

**Fluxo principal:**
1. Administrador acessa período aberto → lançamento correspondente
2. Altera o valor de qualquer leitura atual
3. Sistema recalcula automaticamente rateio e perda técnica

**Regras de negócio:** RN22

**Critérios de aceite:**
- AC01: Somente períodos com status `aberto` permitem correção
- AC02: Após correção, sistema recalcula e exibe novo rateio imediatamente
- AC03: Não há controle de versão de leituras (sobrescreve o valor anterior)

---

### F10 — Fechamento de Período

**Descrição:** Congela os dados de um período, impedindo novas alterações e gerando os relatórios.

**Fluxo principal:**
1. Administrador, após conferir todos os lançamentos, clica em "Fechar Período"
2. Sistema valida que todas as leituras obrigatórias foram preenchidas
3. Sistema exibe resumo final para confirmação
4. Administrador confirma
5. Sistema muda status do período para `fechado`, registra timestamp
6. Sistema gera/atualiza `relatorios_apto` para todos os apartamentos

**Regras de negócio:** RN22, RN23

**Critérios de aceite:**
- AC01: Período com leituras faltantes não pode ser fechado (sistema lista pendências)
- AC02: Após fechamento, nenhum campo de leitura é editável
- AC03: Fechamento é irreversível via interface normal
- AC04: Relatórios são gerados automaticamente no fechamento

---

### F11 — Relatório do Inquilino

**Descrição:** Gera uma página detalhada de fácil leitura para o inquilino entender seu consumo e o valor a pagar.

**Fluxo principal:**
1. Administrador acessa período → apartamento → "Relatório do Inquilino"
2. Sistema gera página com layout limpo contendo:
   - Cabeçalho: condomínio, apartamento, inquilino, período
   - Seção Água: consumo total do prédio, consumo do apartamento, fórmula de rateio, valor a pagar
   - Seção Energia: consumo do relógio externo, consumo do apartamento, fórmula de rateio, valor a pagar
   - Resumo: total a pagar (água + energia)
3. Página é acessível via URL direta (sem autenticação) ou impressão

**Regras de negócio:** RN24, RN25

**Critérios de aceite:**
- AC01: Relatório exibe a fórmula de cálculo de forma legível
- AC02: Relatório é acessível via link direto sem necessidade de login
- AC03: Relatório indica claramente se o período está "em aberto" (valores provisórios)
- AC04: Relatório é imprimível com layout adequado (CSS print)
- AC05: Perda técnica de energia é exibida de forma informativa (sem cobrança)

---

### F12 — Histórico e Consulta de Períodos

**Descrição:** Permite ao administrador consultar qualquer período anterior.

**Fluxo principal:**
1. Administrador acessa condomínio → "Histórico"
2. Vê lista de todos os períodos (abertos e fechados) com mês/ano e status
3. Clica em qualquer período para visualizar leituras e rateios
4. Pode acessar relatório de qualquer apartamento naquele período

**Regras de negócio:** RN26

**Critérios de aceite:**
- AC01: Histórico exibe todos os períodos em ordem cronológica decrescente
- AC02: Períodos fechados exibem dados somente leitura
- AC03: É possível gerar relatório do inquilino de qualquer período histórico

---

### F13 — Dashboard / Painel Principal

**Descrição:** Tela inicial após login exibindo resumo geral dos condomínios gerenciados.

**Critérios de aceite:**
- AC01: Condomínios com período aberto exibem destaque visual
- AC02: Condomínios sem período iniciado para o mês corrente exibem alerta

---

### F14 — Autenticação do Administrador

**Descrição:** Login e controle de sessão do administrador.

**Regras de negócio:** RN27

**Critérios de aceite:**
- AC01: Senha armazenada com hash (bcrypt ou equivalente)
- AC02: Sessão expira após inatividade configurável
- AC03: Tentativas de login incorretas limitadas (5 tentativas → bloqueio temporário)
- AC04: Acesso a qualquer rota sem sessão redireciona para login

---

## 4. Regras de Negócio

| Código | Descrição |
|---|---|
| **RN01** | Cada condomínio é uma entidade independente. Dados de um condomínio nunca afetam outro. |
| **RN02** | A identificação de um apartamento deve ser única dentro do mesmo condomínio. |
| **RN03** | Somente 1 inquilino pode estar ativo por apartamento em qualquer momento. |
| **RN04** | Cada condomínio pode ter no máximo **2 fornecimentos externos de água** ativos simultaneamente. |
| **RN05** | Cada apartamento deve ter exatamente **1 medidor interno de água** ativo. |
| **RN06** | Um condomínio pode ter **1 ou mais relógios externos de energia**. |
| **RN07** | Um apartamento pode estar vinculado a **no máximo 1 relógio externo de energia**. |
| **RN08** | Cada apartamento deve ter exatamente **1 medidor interno de energia** ativo, vinculado ao mesmo relógio externo do apartamento. |
| **RN09** | Cada condomínio pode ter no máximo **1 período aberto por vez**. |
| **RN10** | Ao abrir um novo período, o sistema pré-preenche automaticamente as leituras anteriores com os valores das leituras atuais do período anterior fechado. |
| **RN11** | A leitura atual de qualquer medidor não pode ser numericamente inferior à leitura anterior. |
| **RN12** | **Consumo de fornecimento de água** = `leitura_atual − leitura_anterior` (m³) |
| **RN13** | **Consumo total de água do prédio** = `consumo_fornecimento_A + consumo_fornecimento_B` (m³). Se apenas 1 fornecimento ativo: consumo total = consumo desse fornecimento. |
| **RN14** | **Custo total de água** = `valor_fatura_A + valor_fatura_B` (R$). |
| **RN15** | **Custo de água do apartamento** = `(consumo_apto_m3 / consumo_total_predio_m3) × custo_total_agua` |
| **RN16** | **Consumo de relógio externo de energia** = `leitura_atual_externo − leitura_anterior_externo` (kWh) |
| **RN17** | **Consumo de energia do apartamento** = `leitura_atual_apto − leitura_anterior_apto` (kWh) |
| **RN18** | **Perda técnica** = `consumo_relogio_externo − soma(consumo_aptos_vinculados)`. Pode ser positivo (perdas normais) ou negativo (anomalia). |
| **RN19** | **Custo de energia do apartamento** = `(consumo_apto_kWh / consumo_relogio_externo_kWh) × custo_total_relogio`. O denominador é sempre o relógio externo, não a soma dos internos. |
| **RN20** | A perda técnica é **registrada e exibida** mas **não é cobrada diretamente** de nenhum apartamento. |
| **RN21** | Cada relógio externo tem sua própria fatura independente. |
| **RN22** | Leituras e cálculos só podem ser editados enquanto o período estiver com status `aberto`. |
| **RN23** | O fechamento do período é definitivo e gera os relatórios consolidados por apartamento. |
| **RN24** | O relatório do inquilino deve exibir: consumo total do prédio, consumo do apartamento, proporção (%) e valor final. |
| **RN25** | O relatório de período `aberto` deve indicar claramente que os valores são **provisórios**. |
| **RN26** | O sistema deve manter histórico completo e imutável de todos os períodos fechados. |
| **RN27** | O sistema é restrito a administradores autenticados, exceto a página de relatório do inquilino (acesso via link público ou token). |
| **RN28** | Se um condomínio tiver apenas 1 fornecimento de água ativo, o consumo total é o desse único fornecimento. |

---

## 5. Fórmulas de Cálculo

### 5.1 Água

```
consumo_fornecimento     = leitura_atual − leitura_anterior                    [m³]
consumo_total_predio     = Σ consumo_fornecimento_i   (i ∈ {A, B})             [m³]
custo_total_agua         = Σ valor_fatura_i            (i ∈ {A, B})             [R$]
proporcao_apto           = consumo_apto_m3 / consumo_total_predio_m3            [0–1]
custo_agua_apto          = proporcao_apto × custo_total_agua                    [R$]
```

**Exemplo:**
- Fornecimento A: 20 m³, fatura R$ 200,00
- Fornecimento B: 30 m³, fatura R$ 300,00
- Total prédio: 50 m³ | R$ 500,00
- Apto 1 consumiu 5 m³ → 5/50 = 10% → **paga R$ 50,00**

---

### 5.2 Energia

```
consumo_externo          = leitura_atual_externo − leitura_anterior_externo     [kWh]
consumo_apto             = leitura_atual_apto − leitura_anterior_apto           [kWh]
proporcao_apto           = consumo_apto_kWh / consumo_externo_kWh               [0–1]
custo_energia_apto       = proporcao_apto × custo_total_relogio                 [R$]
perda_kwh                = consumo_externo − Σ consumo_apto_i                   [kWh]
perda_pct                = (perda_kwh / consumo_externo) × 100                  [%]
custo_total_apto         = custo_agua_apto + custo_energia_apto                 [R$]
```

---

### 5.3 Casos Especiais

| Caso | Tratamento |
|---|---|
| `consumo_total_predio = 0` (água) | Impede fechamento: "Consumo total de água é zero — verifique as leituras." |
| `consumo_externo = 0` (energia) | Impede fechamento: "Consumo do relógio externo é zero — verifique as leituras." |
| `consumo_apto = 0` | Válido — custo = R$ 0,00 |
| Perda técnica negativa | Registrada com alerta, não bloqueia fechamento |
| Arredondamento | ROUND_HALF_UP, 2 casas decimais |

---

## 6. Estrutura de Dados Sugerida

### Diagrama Lógico

```
condominios
    │
    ├─── fornecimentos_agua (1..2)
    │         └─── leituras_fornecimento_agua ──── periodos
    │
    ├─── relogios_externos_energia (1..N)
    │         └─── leituras_relogio_externo ──────  periodos
    │
    ├─── periodos (1..N)
    │
    └─── apartamentos (1..N)
              │
              ├─── inquilinos (histórico)
              │
              ├─── medidores_agua (1)
              │         └─── leituras_agua_apto ──── periodos
              │
              ├─── medidores_energia (1)
              │         └─── leituras_energia_apto ── periodos
              │
              ├─── relogios_apartamentos ──────────── relogios_externos_energia
              │
              └─── relatorios_apto ─────────────────── periodos
```

### Índices Recomendados

| Tabela | Índice | Justificativa |
|---|---|---|
| `periodos` | `(condominio_id, mes, ano)` UNIQUE | Unicidade de período por condomínio |
| `leituras_agua_apto` | `(periodo_id, medidor_id)` UNIQUE | Uma leitura por medidor por período |
| `leituras_energia_apto` | `(periodo_id, medidor_id)` UNIQUE | Mesma razão |
| `leituras_relogio_externo` | `(periodo_id, relogio_externo_id)` UNIQUE | Uma leitura por relógio por período |
| `relogios_apartamentos` | `(apartamento_id)` UNIQUE | Um relógio externo por apartamento |
| `relatorios_apto` | `(periodo_id, apartamento_id)` UNIQUE | Um relatório por apartamento por período |

---

## 7. Telas / Páginas do Sistema

| ID | Tela | Descrição |
|---|---|---|
| T01 | Login | Autenticação do administrador |
| T02 | Dashboard | Painel com lista de condomínios e status dos períodos |
| T03 | Condomínios — Lista | Listagem de todos os condomínios com ações |
| T04 | Condomínios — Formulário | Cadastro e edição de condomínio |
| T05 | Condomínio — Detalhe | Painel do condomínio com acesso a todas as sub-seções |
| T06 | Apartamentos — Lista | Listagem dos apartamentos do condomínio |
| T07 | Apartamentos — Formulário | Cadastro e edição de apartamento |
| T08 | Apartamento — Detalhe | Dados do apartamento, inquilino atual, medidores vinculados |
| T09 | Inquilinos — Formulário | Cadastro e edição de inquilino |
| T10 | Config. Água | Gerenciar fornecimentos externos e medidores de água |
| T11 | Config. Energia | Gerenciar relógios externos, vínculos e medidores de energia |
| T12 | Períodos — Lista | Histórico de períodos do condomínio |
| T13 | Período — Abertura | Formulário para abrir novo período (mês/ano) |
| T14 | Lançamento de Água | Formulário de leitura de todos os medidores de água do período |
| T15 | Lançamento de Energia | Formulário de leitura de todos os medidores de energia (por relógio externo) |
| T16 | Resumo de Rateio | Exibição dos cálculos após lançamento, antes do fechamento |
| T17 | Fechamento de Período | Confirmação final e resumo antes do fechamento |
| T18 | Relatório do Inquilino | Página pública com layout de fatura detalhado |
| T19 | Histórico — Período | Visualização somente leitura de período fechado |

### Detalhamento das Telas Críticas

**T14 — Lançamento de Água:**
- Seção 1 — Fornecimentos externos: Fornecimento | Leitura Anterior | Leitura Atual | Consumo (auto) | Valor Fatura
- Seção 2 — Apartamentos: Apto | Medidor | Leitura Anterior | Leitura Atual | Consumo (auto) | Custo Rateado (auto)
- Rodapé: Total prédio (m³) | Custo total (R$) | Soma consumos aptos | Diferença

**T15 — Lançamento de Energia:**
- Agrupado por relógio externo
- Cabeçalho de cada relógio: leitura externo + fatura
- Tabela dos apartamentos vinculados com medidores internos
- Painel de perda técnica visível por relógio

**T18 — Relatório do Inquilino:**
- Layout limpo, sem menus de navegação
- Seção água: consumo prédio / consumo apto / % / valor
- Seção energia: idem + perda técnica informativa
- Destaque do valor total
- Nota de rodapé se período aberto ("valores provisórios")
- Botão "Imprimir"

---

## 8. Pontos em Aberto

| Código | Questão | Impacto | Prioridade |
|---|---|---|---|
| **PA01** | É necessária a funcionalidade de **reabrir um período fechado**? | Impacta F10 e segurança de dados | Média |
| **PA02** | O relatório do inquilino é acessado via **link público com token** ou apenas o admin imprime? | Impacta F11 e arquitetura de URLs | **Alta** |
| **PA03** | Há necessidade de **notificação por e-mail** ao inquilino com o relatório? | Nova funcionalidade | Baixa |
| **PA04** | Deve haver **mais de um usuário administrador** por sistema? | Impacta F14 e modelagem de acesso | **Alta** |
| **PA05** | Como tratar apartamentos que **trocam de relógio externo** ao longo do tempo? | Impacta modelagem de `relogios_apartamentos` | Média |
| **PA06** | Apartamentos **desocupados** (sem inquilino) participam do rateio? | Impacta RN03 e cálculo | **Alta** |
| **PA07** | Existe necessidade de **exportação de relatórios** (PDF, Excel)? | Nova funcionalidade | Baixa |
| **PA08** | Como lidar com **substituição física de medidor** (troca que zera a leitura)? | Impacta RN11 | Média |
| **PA09** | O **arredondamento do centavo residual** deve seguir alguma regra específica? | Impacta precisão financeira | Média |
| **PA10** | Alertas automáticos de **consumo anormal** (acima da média histórica)? | Nova funcionalidade analítica | Baixa |

---

*Documento gerado por Specifier (SPC) — CondoGest v1.0 — 07/03/2026*
*Status: Rascunho. Requer validação e aprovação antes de prosseguir para implementação.*
