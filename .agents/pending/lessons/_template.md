# {LESSON-ID}: {Title}

**Status:** proposed
**Category:** {error-avoided | pattern-to-replicate | gap-corrected | user-preference}
**Proposed by:** {agent_id}
**Date:** {YYYY-MM-DD}
**Session:** {session_id}
**Task:** {task_ref or "—"}

---

## What Happened

{Factual description. What the agent observed during execution.}

## Proposed Lesson

{What the agent believes the ecosystem should learn from this.}

## Evidence

- {reference to log, file, error, or output that supports the proposal}

## Estimated Impact

| Area | Expected Impact |
|------|----------------|
| Process | {how it would affect the pipeline} |
| Code | {how it would affect implementation} |
| Knowledge | {which pattern would be reinforced or created} |

## Proposed Action

{What should change in the ecosystem if approved.}

---

## Committee Review

<!-- Filled during review — DO NOT fill in the proposal -->

**Review date:** {YYYY-MM-DD}
**Reviewer(s):** {user + agents}
**Decision:** approved | rejected | revision
**Rationale:** {why it was approved/rejected/returned}
**Comments:** {additional feedback}

---

<!--
LIFECYCLE:
1. Agent proposes during execution → file created in pending/lessons/
2. Orchestrator notifies user at task close
3. User convenes committee (can be asynchronous)
4. Committee reviews:
   → approved: moves to rag/lessons/ (status changes to active)
   → rejected: archived with justification (status changes to rejected)
   → revision: returned with comments (status changes to revision)
5. Lesson is NEVER active knowledge without committee approval
-->
