# Status da implementação — Rateia+

Com base no **SPEC-001** (docs/SPEC-001-condogest.md).

## Concluído

| Item | Descrição |
|------|------------|
| **Estrutura** | config/, database/schema.sql, includes/ (db, auth), pages/ |
| **Landing** | index.php (Rateia+), login.php e auth.php na raiz |
| **F14 — Login** | Sessão, redirect com baseUrl, credenciais admin@rateia.com / password |
| **F13 — Dashboard** | Lista de condomínios, status do período atual |
| **F01 — Condomínios** | Listagem, novo, editar (nome, endereço, cidade, ativo) |
| **F02 — Apartamentos** | Listagem por condomínio, formulário novo (identificação) |
| **F04 — Config. Água** | Fornecimentos externos (máx. 2), medidor de água por apartamento |
| **F05 — Config. Energia** | Relógios externos, vínculo apartamento↔relógio, medidor interno por apto |
| **F06 — Período** | Abertura de período (mês/ano), detalhe do período |
| **F07 — Lançar água** | Leituras fornecimentos + apartamentos, cálculo de rateio (RN12–RN15) |
| **F08 — Lançar energia** | Leituras por relógio externo + apartamentos, perda técnica, rateio (RN16–RN21) |
| **F09 — Correção** | Enquanto período aberto, alterar leitura e salvar recalcula (mesma tela F07/F08) |
| **F10 — Fechar período** | Gera relatorios_apto e define status fechado |
| **F11 — Relatório inquilino** | relatorio_inquilino.php (periodo_id + apartamento_id), sem login, imprimível |
| **F12 — Histórico** | historico_periodos.php lista todos os períodos do condomínio |
| **Resumo período** | periodo_resumo.php com tabela por apartamento e link para relatório |

## Tecnologias

- **Back-end:** PHP (puro)
- **Banco:** MySQL (schema em database/schema.sql)
- **Front-end:** HTML, CSS (assets/css/app.css), JavaScript (mínimo)
- **Autenticação:** sessão PHP, senha com `password_verify` (bcrypt)

## Credenciais padrão

Após importar o schema: **admin@rateia.com** / **password**. Alterar em produção.

## Fluxo principal

1. Login → Dashboard → Condomínio → Config. Água (fornecimentos + medidores por apto) e Config. Energia (relógios + vínculos).
2. Abrir período → Lançar água → Lançar energia → Resumo (conferir) → Fechar período.
3. Relatório do inquilino: `pages/relatorio_inquilino.php?periodo_id=X&apartamento_id=Y` (acesso direto, imprimível).
