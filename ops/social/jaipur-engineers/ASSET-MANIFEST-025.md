# Disha Computer Classes — Asset Manifest 025

Prepared: 2026-10-23
Format default: 1080×1350 portrait; text-light educational diagrams; Disha Computer Classes brand system; no synthetic testimonials/students; no fabricated metrics.

| ID | Asset filename | Creative brief | QA |
|---|---|---|---|
| JE-SOC-199 | `je-soc-199-api-idempotency-retry-1080x1350.png` | Sequence diagram: request A reaches server and commits, response is lost, retry A arrives, idempotency store returns prior outcome instead of duplicating the write. Headline: “Retry Without Double-Apply”. | Use fictional operation; no universal key/retention prescription. |
| JE-SOC-200 | `je-soc-200-reference-data-history-1080x1350.png` | Timeline with reference mapping v1 → v2 and two reporting paths: point-in-time history vs restated history. Headline: “Which Mapping Did History Use?”. | No invented business data; explain that reporting policy determines treatment. |
| JE-SOC-201 | `je-soc-201-java-resource-ownership-1080x1350.png` | Lifecycle diagram for a Closeable: creator/owner → use → optional transfer → close; include a small try-with-resources code fragment for scoped ownership. | Do not imply every shared resource should be closed locally. |
| JE-SOC-202 | `je-soc-202-accessible-name-label-1080x1350.png` | UI comparison with visible labels and simplified accessibility-tree callouts for text button, icon button and repeated “Edit” actions. Headline: “Visible Label ≠ Always Accessible Name”. | Native semantics first; no compliance claim from mockup. |
| JE-SOC-203 | `je-soc-203-sql-foreign-key-rollout-1080x1350.png` | Migration flow: profile orphans → remediate → constrain new writes/validate → enforce → app verification, with engine/version docs callout. | Avoid universal syntax, lock-duration or zero-downtime claims. |
| JE-SOC-204 | `je-soc-204-git-release-traceability-1080x1350.png` | Release-note card connected by arrows to issue/PR and commit/tag evidence; contrast “readable summary” with “raw commit dump”. | References show provenance, not correctness/deployment proof. |
| JE-SOC-205 | `je-soc-205-dashboard-denominator-context-1080x1350.png` | Two percentage cards with numerator/denominator exposed; comparison timeline marks a population/filter change. Headline: “Ask What Changed Under the %”. | Illustrative values only, clearly labelled sample; no JE performance numbers. |
| JE-SOC-206 | `je-soc-206-portfolio-recovery-runbook-1080x1350.png` | Compact runbook flow: failure signal → diagnose → safe demo recovery → verify → document limits. Include a small “tested scope” badge, not certification imagery. | Do not imply production reliability, SLA, disaster-recovery certification or untested capability. |

## Production priority
1. JE-SOC-199 — strong reliability sequence diagram and direct continuation of retry topic.
2. JE-SOC-202 — high-utility frontend/accessibility visual.
3. JE-SOC-205 — simple analytics visual with save/share potential.
4. JE-SOC-203 — practical database rollout checklist.
5. JE-SOC-204, 200, 206, 201.

## Brand/production rules
- Keep headline readable on mobile and artwork text sparse.
- Prefer diagrams, tables, code/UI fragments and checklists over decorative stock or synthetic people.
- Use Disha Computer Classes identity consistently with the existing approved social workflow; do not invent awards, ratings, affiliations or outcomes.
- Captions carry nuance; artwork communicates one primary idea.
- Use fictional/synthetic technical examples only; never expose credentials, personal data or client/student records.
