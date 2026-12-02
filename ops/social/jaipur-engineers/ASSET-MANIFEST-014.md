# Disha Computer Classes — Asset Manifest 014

Format default: 1080×1350 portrait, mobile-first, text-light, Disha Computer Classes brand system. Prefer diagrams, code/UI mockups, tables and checklists over synthetic people. Never display real credentials, private data or invented metrics.

| ID | Filename | Creative brief |
|---|---|---|
| JE-SOC-111 | `je-social-111-http-etag-conditional-request-1080x1350.png` | Two-step HTTP sequence: first response includes a fictional ETag; later conditional GET sends validator and receives a body-less not-modified path. Label as conceptual and avoid implying validators override cache-control semantics. |
| JE-SOC-112 | `je-social-112-spreadsheet-audit-trail-1080x1350.png` | Dummy workbook flow: immutable source → transformation sheet → reviewed output, with small change-log panel for date/change/reason/reviewer. Use fictional values only. |
| JE-SOC-113 | `je-social-113-java-executor-tasks-1080x1350.png` | Java task queue feeding an executor/worker pool diagram; callouts for submit, capacity, failure handling and shutdown. No universal thread-count recommendation. |
| JE-SOC-114 | `je-social-114-css-focus-interaction-states-1080x1350.png` | One accessible button/input component shown in default, focus-visible, active, disabled and error states. Ensure focus ring is visually obvious and not color-only. |
| JE-SOC-115 | `je-social-115-sql-cardinality-selectivity-1080x1350.png` | Fictional table distribution graphic contrasting low/high distinct-value columns and broad/narrow predicates, ending in “inspect actual plan.” Avoid claiming a specific index will always be chosen. |
| JE-SOC-116 | `je-social-116-git-revert-shared-history-1080x1350.png` | Commit timeline A→B→C→R where R reverses selected changes from B while history remains visible; include “inspect diff / resolve conflicts / verify” checklist. |
| JE-SOC-117 | `je-social-117-dashboard-data-freshness-1080x1350.png` | Dashboard header mockup with “Last refreshed”, reporting period/time zone and stale-refresh warning state. All KPI values explicitly dummy/sample. |
| JE-SOC-118 | `je-social-118-portfolio-architecture-decision-1080x1350.png` | Compact architecture-decision card: Context → Options → Decision → Trade-off, beside a simple fictional system diagram. No invented scale/performance claims. |

## Production QA
- Keep primary headline readable at phone-feed size.
- Prefer one teachable idea per asset; carousel only when sequence materially improves comprehension.
- Code/protocol examples must be plausible and large enough to read.
- Charts/tables use dummy data and avoid real student/company information.
- Do not add placement, salary, rating, review, recruiter, partnership or outcome badges.
- Do not imply universal performance, cache, database, concurrency or accessibility guarantees.
- Export naming must match the manifest exactly so publishing/status logs can reference assets deterministically.
