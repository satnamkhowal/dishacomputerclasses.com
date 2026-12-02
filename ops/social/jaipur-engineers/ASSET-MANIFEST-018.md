# Disha Computer Classes — Asset Manifest 018

Format baseline: 1080×1350 portrait, mobile-first, Disha Computer Classes branding, high-contrast typography, text-light educational visuals. Prefer diagrams, code/UI mockups, tables and checklists over synthetic people. Never use invented student identities, logos of unverified partners, salary/placement/review claims, private data or real credentials.

| ID | Creative direction | On-image copy | Deterministic filename | QA guardrail |
|---|---|---|---|---|
| JE-SOC-143 | API contract evolution matrix: additive optional field vs breaking type/meaning/enum change, with old-client test lane | `Change the API without surprising clients` | `je-soc-143-api-schema-compatibility.png` | Do not label every additive change safe; compatibility depends on client contract and semantics. |
| JE-SOC-144 | Reconciliation flow: source count/control total → exclusions → transform → output → difference investigation | `Reconcile before you trust the total` | `je-soc-144-spreadsheet-reconciliation.png` | Dummy data only; reconciliation detects differences but does not prove source truth. |
| JE-SOC-145 | Java task lifecycle diagram: running → interrupt/cancel request → cleanup/propagation → stopped, with swallowed-interrupt anti-pattern | `Cancellation needs cooperation` | `je-soc-145-java-cancellation-interruption.png` | Avoid universal library behavior or forced-thread-stop advice. |
| JE-SOC-146 | Responsive page shown at normal and enlarged text/zoom with reflow arrows and clipped-fixed-width anti-pattern | `Does your layout survive zoom?` | `je-soc-146-css-reflow-zoom.png` | Do not claim accessibility compliance from one mockup/test. |
| JE-SOC-147 | SQL evidence path: contention symptom → transaction scope/query plan → candidate index/query change → measured result | `Measure contention before prescribing an index` | `je-soc-147-sql-lock-index-tradeoffs.png` | Locking differs by engine/isolation/workload; no guaranteed index benefit. |
| JE-SOC-148 | Release rollback evidence chain: deployed artifact → previous version → config/migration check → rollback workflow → health verification | `Rollback is more than git revert` | `je-soc-148-git-release-rollback.png` | Do not imply source revert alone restores databases/config/infrastructure. |
| JE-SOC-149 | Dashboard header/filter chips showing visible date, segment and geography plus reset and denominator-change note | `Make filter state impossible to miss` | `je-soc-149-dashboard-filter-state.png` | Use fictional data; avoid fabricated business performance values. |
| JE-SOC-150 | Blameless postmortem canvas: impact → timeline → evidence → contributors → fix → verification → prevention | `Show the learning loop` | `je-soc-150-portfolio-postmortem.png` | Sanitized/demo incident only; do not invent customer impact or production claims. |

## Production priority
1. JE-SOC-143 — API compatibility: broadly useful engineering decision visual.
2. JE-SOC-149 — filter-state clarity: strong dashboard UX visual with immediate practical value.
3. JE-SOC-148 — rollback evidence: useful Git/DevOps misconception correction.
4. JE-SOC-144 — reconciliation controls: practical spreadsheet/data-quality content.
5. JE-SOC-145, 146, 147, 150 — evergreen supporting queue.

## Asset QA before publishing
- Verify technical labels and code fragments against the caption and relevant implementation/version documentation.
- Keep all API payloads, spreadsheet rows, SQL plans, incident details and dashboard values fictional and non-identifying.
- Maintain safe margins for Instagram/Facebook crops and readable mobile type.
- Use Disha Computer Classes logo/brand assets only from verified repository sources.
- Add concise alt text at publish time describing the educational diagram, not decorative branding.
