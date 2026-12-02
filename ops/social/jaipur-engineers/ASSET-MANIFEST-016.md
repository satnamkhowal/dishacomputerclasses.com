# Disha Computer Classes — Asset Manifest 016

Format baseline: 1080×1350 portrait, mobile-first, Disha Computer Classes branding, high-contrast typography, text-light educational visuals. Prefer diagrams, code/UI mockups, tables and checklists over synthetic people. Never use invented student identities, logos of unverified partners, salary/placement/review claims, private data or real credentials.

| ID | Creative direction | On-image copy | Deterministic filename | QA guardrail |
|---|---|---|---|---|
| JE-SOC-127 | API request timeline showing stable ordered records, cursor token, insert between requests and next-page continuation | `Cursor pagination ≠ frozen data` | `je-soc-127-api-cursor-pagination.png` | Do not claim cursors guarantee snapshots; show deterministic ordering + tie-breaker concept. |
| JE-SOC-128 | Spreadsheet grid with highlighted precedents/dependents, one hard-coded constant and independent reconciliation box | `Audit the formula chain` | `je-soc-128-spreadsheet-formula-audit.png` | Use dummy values only; auditing formulas does not validate source truth. |
| JE-SOC-129 | Java task-flow diagram comparing blocking I/O tasks on virtual threads with CPU-bound work and bounded downstream resource | `Virtual threads: fit the workload` | `je-soc-129-java-virtual-threads.png` | Do not promise speedups; emphasize I/O suitability and downstream limits. |
| JE-SOC-130 | Side-by-side UI states: normal theme vs forced-colors, with visible focus/selection/borders | `High contrast must keep state visible` | `je-soc-130-css-forced-colors.png` | Do not imply accessibility certification; avoid color-only state cues. |
| JE-SOC-131 | SQL update flow: read version 7 → concurrent change to 8 → conditional update `WHERE id=? AND version=7` → conflict | `Detect stale writes` | `je-soc-131-sql-optimistic-concurrency.png` | Label syntax as conceptual; implementation differs by DB/ORM. |
| JE-SOC-132 | Git commit/tag verification card showing signature, key identity, trust/policy checks and review pipeline | `Signed ≠ automatically trusted` | `je-soc-132-git-signature-verification.png` | No universal supply-chain guarantee; distinguish signature from repository policy. |
| JE-SOC-133 | Dashboard chart paired with accessible data table, filter summary, keyboard-focus path and non-hover detail | `Charts + usable data view` | `je-soc-133-dashboard-accessible-table.png` | Use dummy metrics; do not claim compliance from mockup alone. |
| JE-SOC-134 | Dependency hygiene checklist with manifest, lockfile, version docs, update PR, tests | `Update dependencies with evidence` | `je-soc-134-portfolio-dependency-hygiene.png` | Do not label project “secure” merely because dependencies are current. |

## Production priority
1. JE-SOC-131 — optimistic concurrency: strong practical backend visual.
2. JE-SOC-129 — virtual threads: timely Java learning concept with clear misconception guardrail.
3. JE-SOC-133 — accessible dashboard table: useful cross-skill data/accessibility content.
4. JE-SOC-127 — cursor pagination: strong API design explainer.
5. JE-SOC-128, 130, 132, 134 — evergreen supporting queue.

## Asset QA before publishing
- Verify all technical labels and code fragments against the caption.
- Keep screenshots/mock data fictional and non-identifying.
- Maintain safe margins for Instagram/Facebook crops and readable mobile type.
- Use Disha Computer Classes logo/brand assets only from verified repository sources.
- Add concise alt text at publish time describing the educational diagram, not decorative branding.
