# Disha Computer Classes — Asset Manifest 026

Prepared: 2026-10-23
Format default: 1080×1350 portrait; text-light educational diagrams; Disha Computer Classes brand system; no synthetic testimonials/students; no fabricated metrics.

| ID | Asset filename | Creative brief | QA |
|---|---|---|---|
| JE-SOC-207 | `je-soc-207-api-rate-limit-client-1080x1350.png` | Sequence diagram: request burst → 429 → documented retry guidance → bounded backoff/queue decision → later attempt/stop. Headline: “429? Don’t Retry Faster”. | No universal headers, quotas or backoff formula; API-specific behavior. |
| JE-SOC-208 | `je-soc-208-spreadsheet-override-audit-1080x1350.png` | Before/after spreadsheet: silent overwritten cell vs source value + adjustment + reason + effective period + owner/reviewer side panel. Headline: “Keep the Reason With the Number”. | Fictional data only; do not imply enterprise controls are mandatory for every workbook. |
| JE-SOC-209 | `je-soc-209-java-time-zone-model-1080x1350.png` | Three-card model: Instant / LocalDateTime / ZonedDateTime with a neutral scheduling example and arrows showing conversion for display. Headline: “What Does This Time Mean?”. | Validate Java type names; no claim that one type fits every use case. |
| JE-SOC-210 | `je-soc-210-keyboard-focus-visible-1080x1350.png` | UI strip of link, button, input and custom control in normal vs keyboard-focused states; visible focus ring emphasized. Headline: “Can You See Keyboard Focus?”. | Do not prescribe one visual style or claim compliance from mockup alone. |
| JE-SOC-211 | `je-soc-211-sql-upsert-concurrency-1080x1350.png` | Two concurrent request lanes both checking existence, contrasted with a database-side atomic conflict-handling path. Headline: “Concurrency Changes the Answer”. | No engine-neutral UPSERT/MERGE syntax; avoid universal locking/atomicity claims. |
| JE-SOC-212 | `je-soc-212-git-release-identity-1080x1350.png` | Traceability chain: release name → tag/reference → commit → separate build/test/deploy evidence boxes. Headline: “What Source Is This Release?”. | Tag/signature is provenance/identity evidence, not proof of deployment success. |
| JE-SOC-213 | `je-soc-213-dashboard-data-freshness-1080x1350.png` | Dashboard header with last refresh, expected cadence, timezone and explicit stale/error badge; compare clear vs hidden freshness. Headline: “Is the Dashboard Fresh?”. | Sample timestamps only, labelled illustrative; no fabricated JE SLA/metrics. |
| JE-SOC-214 | `je-soc-214-portfolio-alert-action-1080x1350.png` | Demo observability flow: failure → measurable signal → justified test threshold → local alert → response → verification, plus “tested scope” note. | No production SRE/SLA/reliability claim; thresholds must be presented as demo examples. |

## Production priority
1. JE-SOC-210 — immediately useful frontend QA visual with strong save/share potential.
2. JE-SOC-213 — clear analytics trust visual that complements prior dashboard topics without repeating them.
3. JE-SOC-207 — strong backend sequence diagram and practical client behavior lesson.
4. JE-SOC-211 — concurrency visual makes the SQL concept easier to understand.
5. JE-SOC-212, 209, 214, 208.

## Brand/production rules
- Keep one primary idea per creative; mobile-readable headline and sparse supporting copy.
- Prefer diagrams, code/UI fragments, timelines and tables over stock imagery or synthetic people.
- Use only verified Disha Computer Classes brand assets; do not invent awards, ratings, affiliations, student identities or outcomes.
- Keep technical examples fictional and secret-safe; no credentials, personal records or client data.
- Captions carry caveats and nuance; artwork should not overstate implementation-specific behavior.
