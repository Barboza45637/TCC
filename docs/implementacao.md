# Status da implementação — Rateia+

Com base no **SPEC-001** (docs/SPEC-001-condogest.md).

## Concluído

| Item | Descrição |
|------|------------|
| **Estrutura** | config/, database/schema.sql, includes/ (db, auth), pages/ |
| **Landing** | index.php com layout tela1 (Rateia+), vídeo e navegação |
| **F14 — Login** | pages/login.php + auth.php, sessão, redirect para dashboard |
| **F13 — Dashboard** | Lista de condomínios, status do período atual |
| **F01 — Condomínios** | Listagem, novo, editar (nome, endereço, cidade, ativo) |
| **F02 — Apartamentos** | Listagem por condomínio, formulário novo (identificação) |
| **F06 — Período** | Abertura de período (mês/ano), detalhe do período |
| **F10 — Fechar período** | Confirmação e alteração de status para fechado |
| **Telas stub** | Lançar água, Lançar energia, Resumo do período (placeholders) |

## A fazer (próximas etapas)

| Func. | Descrição |
|-------|-----------|
| **F04** | Configuração de medidores de água: 2 fornecimentos externos + 1 medidor por apartamento |
| **F05** | Configuração de energia: relógios externos, vínculo apto↔relógio, medidores internos |
| **F07** | Lançamento de leituras de água (fornecimentos + apartamentos) e cálculo de rateio |
| **F08** | Lançamento de leituras de energia (relógios externos + apartamentos), perda técnica, rateio |
| **F09** | Correção de leituras (enquanto período aberto) |
| **F11** | Relatório do inquilino (página com cálculos detalhados, imprimível) |
| **F12** | Histórico: consulta a períodos anteriores |

## Tecnologias

- **Back-end:** PHP (puro)
- **Banco:** MySQL (schema em database/schema.sql)
- **Front-end:** HTML, CSS (tela1/telainicial.css, tela1/consulta.css), JavaScript (mínimo)
- **Autenticação:** sessão PHP, senha com `password_verify` (bcrypt)

## Credenciais padrão

Após importar o schema: **admin@rateia.com** / **password**. Alterar em produção.
