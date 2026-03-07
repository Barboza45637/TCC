# {OPP-ID}: {Title}

**Status:** proposed
**Urgency:** {high | medium | low}
**Proposed by:** {agent_id}
**Date:** {YYYY-MM-DD}
**Session:** {session_id}
**Running task:** {task_ref}

---

## Detection Context

{Where and when the agent identified this opportunity.
What task it was executing when it found this.}

## Description

{What was found outside the scope of the current task.
Why it is relevant. What impact it may have if ignored.}

## Urgency Justification

| Criterion | Assessment |
|-----------|-----------|
| Impact if ignored | {low \| medium \| high} |
| Estimated effort | {low \| medium \| high} |
| Dependency on other tasks | {yes \| no} |
| Risk of degradation | {yes \| no} |

## Suggested Action

{What the agent recommends doing with this opportunity.
Suggested type: feature | bug | refactor | investigation.}

---

## User Decision

<!-- Filled by user or committee — DO NOT fill in the proposal -->

**Decision date:** {YYYY-MM-DD}
**Decision:** approved | rejected | deferred
**Rationale:** {reason for the decision}
**New task:** {task_id if approved, "—" if rejected}
**Review date:** {if deferred, when to revisit}

---

<!--
LIFECYCLE:
1. Agent finds something outside scope during execution
2. Does NOT execute — records in pending/opportunities/
3. Orchestrator presents to user at task close
4. User decides:
   → approved: becomes new task (cycle restarts)
   → rejected: archived with justification
   → deferred: stays in pending with review date
5. Rejected opportunities are as valuable as approved ones (they calibrate the system)
-->
