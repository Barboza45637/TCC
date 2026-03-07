# Starter Patterns for New Ecosystem

This file contains the minimum patterns to start an ecosystem. Copy to `rag/patterns/` of the target project and adapt as necessary.

---

## PATTERN-001: Anti-Hallucination

**Level:** Governance (mandatory)

Before any assertion, 3 questions in sequence:
1. Does the reference physically exist?
2. Is it consistent with accumulated memory?
3. What is the confidence? VERIFIED | INFERRED | UNCERTAIN

Rule: UNCERTAIN is never presented as fact. Prefer admitting ignorance to fabricating.

---

## PATTERN-002: Context Optimization

**Level:** Governance (mandatory)

Progressive loading in 4 levels:
1. **Routing** — index and classification only
2. **Specific** — relevant agent manifest
3. **Code** — directly involved files
4. **Broad** — additional context only if necessary

Never load everything. Compress between pipeline phases.

---

## PATTERN-003: Domain Separation

**Level:** Governance (mandatory)

3 domains (AGENTS / SPECS / SOLUTION) with explicit boundaries.
Golden Rule: the solution works without the other two domains.
Permission matrix verified after every meta-operation.

---

## PATTERN-004: Mandatory Pipeline

**Level:** Governance (mandatory)

Every change follows the complete pipeline. No exceptions for urgency.
Minimum pipeline: SPEC → implementation → review → validation → delivery → approval.
Every pipeline starts and ends with logging.

---

## PATTERN-005: Logging

**Level:** Governance (mandatory)

Record all interactions, decisions and results.
Append-only — never edit previous entries.
Include failures and blocks, not just successes.

---

## PATTERN-006: Session Protocol

**Level:** Governance (mandatory)

Opening: classify → declare scope → confirm if ambiguous.
Execution: check scope before each action.
Closing: complete and structured return prompt.

---

## PATTERN-007: Active Enforcement

**Level:** Governance (mandatory)

Each quality gate answers 4 questions:
1. Who verifies?
2. When do they verify?
3. How do they verify?
4. What happens on failure?

A rule without these 4 answers = suggestion, not a gate.

---

## PATTERN-008: Opportunity Flow

**Level:** Governance (mandatory)

Findings outside scope: do NOT execute → classify urgency → record → present to user.
Rejected opportunities are as valuable as approved ones (they calibrate the system).

---

## PATTERN-009: Learning with the User

**Level:** Evolution (recommended)

Record approvals, rejections, preferences and user patterns.
Explained rejections = high-priority entries.
Progressive trust: autonomy grows with proven track record.

---

## PATTERN-010: Branch Isolation

**Level:** Governance (mandatory)

Each agent operates exclusively within the branch designated by the Orchestrator.
Rules:
1. Agent only reads code, specs, logs and knowledge from the current branch
2. Agent only writes artifacts inside the `.agents/` of the current branch
3. If the agent detects cause/impact in another branch → record as finding, do NOT cross
4. Orchestrator is the only one with multi-branch vision — agents NEVER
5. Technology skills (`skills/`) from Agent Base are the only exception (universal knowledge)

Violation = immediate block + violation record.

---

## Best Practices (add when necessary)

These patterns are created in abstract form and specialized when the tech is defined:

| Area | Content | Specialize when |
|------|---------|-----------------|
| Logging | Levels, structure, what to log/never log | Language/framework defined |
| Clean Code | Naming, functions, error handling, principles | Language defined |
| Organization | Layers, dependencies, file naming | Framework defined |
| Database | Schema, queries, migrations, integrity | DBMS defined |

## Relationship with Other Patterns

These governance patterns are the highest level in the hierarchy:

| Layer | Location | Scope |
|-------|----------|-------|
| **Governance** (these) | `rag/patterns/` (copied from here) | Mandatory for the entire ecosystem |
| **Profile** | `profiles/patterns/` (Agent Base) | Behavioral per agent category |
| **Technology** | `skills/{cat}/{tech}.md` (Agent Base) | Technical patterns per technology |
| **Project** | `rag/patterns/specialized/` (in branch) | Specializations for this project |

**Mandatory operational skill:** `skills/operational/opportunity-detection.md` — every agent must know how to detect and propose opportunities.

---

<!--
INSTRUCTIONS:
1. Copy this file to rag/patterns/ of the project
2. Separate each pattern into its own file (PATTERN-001.md, etc.)
3. Adapt numbering if necessary
4. Add best practices when tech-stack is defined
5. Zero references to technologies in governance patterns
6. Profile patterns (profiles/patterns/) loaded automatically by category
7. Tech patterns live in skills/{cat}/{tech}.md in the "Technology Patterns" section
8. Opportunities skill (skills/operational/opportunity-detection.md) is mandatory
-->
