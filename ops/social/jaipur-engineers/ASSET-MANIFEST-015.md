# Disha Computer Classes — Asset Manifest 015

Production baseline: 1080×1350 portrait, Disha Computer Classes brand system, mobile-legible type, generous whitespace, diagram/code/table/UI-first composition, no synthetic testimonial/student identity, no unverifiable numeric outcomes. Keep logo treatment consistent with previously approved brand assets.

| ID | Filename | Creative brief | On-art copy | QA guardrail |
|---|---|---|---|---|
| JE-SOC-119 | `je-soc-119-api-idempotency-key-1080x1350.png` | Sequence diagram: client POST → timeout → retry with same idempotency key → server recognizes repeat. Add small “contract matters” panel for scope/expiry/request match. | `Retry ≠ repeat the side effect` | Do not imply all POSTs or all idempotency implementations behave identically. |
| JE-SOC-120 | `je-soc-120-spreadsheet-validation-1080x1350.png` | Clean spreadsheet mockup with Status dropdown, date boundary, numeric range and a paste/import QA callout. Use dummy rows only. | `Validate input before formulas` | Validation reduces input errors; never claim it verifies source truth. |
| JE-SOC-121 | `je-soc-121-java-completablefuture-1080x1350.png` | Flow diagram contrasting transform (`thenApply`), async chain (`thenCompose`) and independent combination. Tiny error/timeout branch. | `Compose async work deliberately` | No claim that async is automatically faster; executor/context matters. |
| JE-SOC-122 | `je-soc-122-css-reduced-motion-1080x1350.png` | Two UI-state cards: standard motion vs reduced-motion preference. Include short CSS snippet using `@media (prefers-reduced-motion: reduce)`. | `Respect reduced-motion preferences` | Do not label a single implementation “WCAG compliant” or universally accessible. |
| JE-SOC-123 | `je-soc-123-sql-parameterization-1080x1350.png` | Split panel: unsafe concatenated SQL vs parameterized value placeholder; include authorization/least-privilege shield icons as separate controls. | `Query structure ≠ user data` | Parameters do not generally substitute dynamic identifiers; avoid absolute security claims. |
| JE-SOC-124 | `je-soc-124-git-conflict-verification-1080x1350.png` | Four-step checklist graphic: resolve markers → inspect diff → test/build → verify intended behavior. | `Conflict markers gone? Verify.` | Never suggest successful merge syntax proves semantic correctness. |
| JE-SOC-125 | `je-soc-125-dashboard-metric-definitions-1080x1350.png` | KPI card with accessible info panel showing formula, unit, date basis, filters, exclusions; use obviously fictional neutral demo values. | `Define the KPI before decorating it` | No fabricated Disha Computer Classes/student/business performance data. |
| JE-SOC-126 | `je-soc-126-portfolio-readme-reproducibility-1080x1350.png` | README anatomy wireframe: prerequisites, setup, `.env.example`, tests, demo data, limitations. Add “no real secrets” badge. | `Can another developer run it?` | Never expose tokens/credentials or invent production adoption/scale. |

## Production order
1. JE-SOC-124 — fastest checklist visual; broad developer relevance.
2. JE-SOC-123 — high-value security education with a simple comparison visual.
3. JE-SOC-119 — backend/API sequence diagram.
4. JE-SOC-125 — strong analytics education and saveable reference.
5. JE-SOC-122 — accessibility/front-end relevance.
6. JE-SOC-126 — portfolio/career-learning utility without outcome claims.
7. JE-SOC-120 — spreadsheet/data QA.
8. JE-SOC-121 — more technical Java composition diagram.

## Export QA
Check 1080×1350 dimensions, mobile legibility, logo safe area, no clipped code, no real personal/customer data, no fake ratings/reviews/salary/placement language, no invented engagement numbers, and filenames exactly matching this manifest.
