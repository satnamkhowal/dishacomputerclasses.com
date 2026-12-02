# Disha Computer Classes — Asset Manifest 011

Prepared: 2026-10-20
Default feed export: 1080×1350. Diagram/code/table/UI-first, mobile-legible, text-light. Use verified Disha Computer Classes brand assets only; dummy data in examples.

| ID | Topic | Format | Creative direction | File stem |
|---|---|---|---|---|
| JE-SOC-087 | API rate limit/backoff | 5-slide timeline carousel | 429/limit signal → bad immediate retry loop → bounded backoff timeline with jitter concept → retry-safety check → checklist | `JE_2026-10-20_API-RateLimit-Backoff_Carousel_01` |
| JE-SOC-088 | Excel data-model relationships | 6-slide model diagram | Fictional flat table → identify grain → Date/Product/Sales tables → key/relationship diagram → validation checks → model checklist | `JE_2026-10-20_Excel-DataModel-Relationships_Carousel_01` |
| JE-SOC-089 | Java Optional | 5-slide code carousel | Nullable-result problem → Optional-return contract → unsafe get vs expressive alternatives → misuse examples → decision checklist | `JE_2026-10-20_Java-Optional_Carousel_01` |
| JE-SOC-090 | CSS stacking contexts | 5-slide layer diagram | Modal-behind-header bug → nested stacking-context boxes → why huge z-index fails → inspect ancestor triggers → simplified layer fix | `JE_2026-10-20_CSS-Stacking-Context_Carousel_01` |
| JE-SOC-091 | SQL isolation concepts | 6-slide transaction timeline | T1/T2 lanes with fictional rows → concurrent read/write scenarios → isolation question prompts → DB-specific documentation reminder | `JE_2026-10-20_SQL-Isolation_Carousel_01` |
| JE-SOC-092 | Git bisect | 5-slide commit graph carousel | Known good/bad endpoints → midpoint test → narrowing graph → suspect boundary → verify/reset checklist | `JE_2026-10-20_Git-Bisect_Carousel_01` |
| JE-SOC-093 | Dashboard definitions/uncertainty | 5-slide KPI card carousel | Ambiguous KPI → definition panel with formula/window/filter/freshness → provisional-data label → clear final card | `JE_2026-10-20_Dashboard-Definitions_Carousel_01` |
| JE-SOC-094 | Portfolio test evidence | 6-slide QA storyboard | Feature screen → happy-path test → edge case → validation → automated/manual evidence → honest project-summary checklist | `JE_2026-10-20_Portfolio-Test-Evidence_Carousel_01` |

## Production QA
- One teaching point per slide; body copy readable on a phone.
- No synthetic student/faculty/recruiter represented as real; no employer logos without factual need.
- No fake terminal output, analytics metrics, test coverage, GitHub stars, salaries, placement badges or ratings.
- Use dummy data, dummy URLs/tokens and fictional table values in all examples.
- JE-SOC-087: do not imply all failures should be retried or prescribe undocumented rate-limit behavior.
- JE-SOC-088: relationship diagram must show conceptual keys without presenting fictional business data as Disha Computer Classes data.
- JE-SOC-089: code examples must avoid unsafe blind `get()` as the recommended solution.
- JE-SOC-090: show nested stacking contexts visually; do not claim z-index alone defines global order.
- JE-SOC-091: label transaction behavior as conceptual/database-dependent; avoid claiming one isolation implementation is universal.
- JE-SOC-092: bisect result is a suspect boundary requiring verification; include safe `git bisect reset` end state.
- JE-SOC-093: uncertainty/provisional labels must be illustrative unless backed by a real authorized dataset.
- JE-SOC-094: test evidence shown must be fictional/example UI unless verified project evidence is available.
