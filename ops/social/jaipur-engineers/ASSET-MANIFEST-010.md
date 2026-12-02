# Disha Computer Classes — Asset Manifest 010

Prepared: 2026-10-19
Default feed export: 1080×1350. Diagram/code/table/UI-first, mobile-legible, text-light. Use verified Disha Computer Classes brand assets only; dummy data in examples.

| ID | Topic | Format | Creative direction | File stem |
|---|---|---|---|---|
| JE-SOC-079 | REST idempotency | 5-slide carousel | Request timeline showing first request, lost response and retry; compare safe intended effect vs duplicate-risk flow; final retry-design checklist | `JE_2026-10-19_REST-Idempotency_Carousel_01` |
| JE-SOC-080 | Power Query transformations | 6-slide carousel | Messy fictional spreadsheet → ordered transformation steps → refresh → validation sample; clearly separate automation from QA | `JE_2026-10-19_PowerQuery-Workflow_Carousel_01` |
| JE-SOC-081 | Java equals/hashCode | 5-slide code/diagram carousel | Two value objects → logical equality → same hash bucket concept → HashSet test; avoid implying equal hash means equal object | `JE_2026-10-19_Java-Equals-HashCode_Carousel_01` |
| JE-SOC-082 | CSS specificity | 5-slide DevTools-style carousel | Competing selectors → crossed-out overridden declaration → specificity/source-order inspection → minimal fix; no `!important` shortcut | `JE_2026-10-19_CSS-Specificity_Carousel_01` |
| JE-SOC-083 | SQL query plans | 5-slide database carousel | Query → generic plan nodes → scan/join/index evidence → hypothesis → measure again; no fake benchmark numbers | `JE_2026-10-19_SQL-Query-Plan_Carousel_01` |
| JE-SOC-084 | Git reflog recovery | 5-slide terminal/graph carousel | Commit graph before reset → local reflog entries → identify prior commit → safe recovery practice; prominent “not a backup” note | `JE_2026-10-19_Git-Reflog_Carousel_01` |
| JE-SOC-085 | Dashboard annotations | 5-slide chart carousel | Generic time series → factual dated annotation → good vs misleading causal annotation → annotation checklist | `JE_2026-10-19_Dashboard-Annotations_Carousel_01` |
| JE-SOC-086 | Portfolio demo storytelling | 6-slide storyboard | Problem → user flow → technical choice → edge case → next improvement → privacy/demo QA | `JE_2026-10-19_Portfolio-Demo_Carousel_01` |

## Production QA
- One teaching point per slide; body copy readable on a phone.
- No synthetic student/faculty/recruiter represented as real; no employer logos without factual need.
- No fake terminal benchmarks, analytics metrics, GitHub stars, salaries, placement badges or ratings.
- Code/commands are illustrative; manually validate before export.
- JE-SOC-079 must not imply POST is universally idempotent.
- JE-SOC-081 must show only the required direction: equal objects → same hash code, not the converse.
- JE-SOC-083 must remain database-neutral unless a specific engine is named and verified.
- JE-SOC-084 must state reflog is local/expiring and not a backup.
- JE-SOC-085 may annotate only verified events and must avoid causal wording without evidence.
- JE-SOC-086 must use dummy/consented data and obscure any credentials or private information.
