# Disha Computer Classes — Asset Manifest 017

Format baseline: 1080×1350 portrait, mobile-first, Disha Computer Classes branding, high-contrast typography, text-light educational visuals. Prefer diagrams, code/UI mockups, tables and checklists over synthetic people. Never use invented student identities, logos of unverified partners, salary/placement/review claims, private data or real credentials.

| ID | Creative direction | On-image copy | Deterministic filename | QA guardrail |
|---|---|---|---|---|
| JE-SOC-135 | Webhook request flow: provider → signed payload → verification → replay/duplicate check → idempotent handler | `Verify before you process` | `je-soc-135-api-webhook-verification.png` | Do not invent universal signature headers; label provider rules as contract-specific. |
| JE-SOC-136 | Power Query lineage map from source tables/files through type cleanup, join/filter steps to output table | `Trace data from source to output` | `je-soc-136-power-query-lineage.png` | Dummy paths/data only; lineage does not prove source correctness. |
| JE-SOC-137 | Parent task with three bounded child tasks showing completion, cancellation and failure propagation | `Keep related tasks in one lifecycle` | `je-soc-137-java-structured-concurrency.png` | Mark API syntax/version as JDK-dependent; no speedup promise. |
| JE-SOC-138 | Form UI comparison: color-only error vs text-linked field error with focus/assistive-tech annotations | `Errors need more than red` | `je-soc-138-css-form-error-accessibility.png` | Do not claim compliance from a mockup; semantic HTML first. |
| JE-SOC-139 | Wait-for cycle diagram T1→resource B and T2→resource A, victim abort, safe bounded retry decision | `Deadlock: reason about the cycle` | `je-soc-139-sql-deadlock-retry.png` | Engine behavior/error codes vary; retry only safe repeatable operations. |
| JE-SOC-140 | Release evidence chain: commit SHA → tag → CI build → artifact/checksum/attestation | `Release = a chain of evidence` | `je-soc-140-git-release-provenance.png` | Do not equate tag/signature alone with complete trust. |
| JE-SOC-141 | Dashboard state matrix showing loading, no data, zero after filters, stale and error states | `Design the states between the charts` | `je-soc-141-dashboard-empty-error-loading.png` | Use fictional data; never fabricate values to populate empty states. |
| JE-SOC-142 | Observability investigation path: request ID → structured log → metric/trace → diagnosis note | `Show how you diagnose` | `je-soc-142-portfolio-observability.png` | Dummy telemetry only; redact secrets/PII; no production-scale reliability claim. |

## Production priority
1. JE-SOC-135 — webhook verification/replay safety: practical backend security visual.
2. JE-SOC-139 — deadlock reasoning: strong database misconception-correction visual.
3. JE-SOC-141 — dashboard states: broadly useful analytics/product content.
4. JE-SOC-138 — accessible form errors: practical frontend QA content.
5. JE-SOC-136, 137, 140, 142 — evergreen supporting queue.

## Asset QA before publishing
- Verify all technical labels and code fragments against the caption and relevant implementation/version documentation.
- Keep screenshots, paths, payloads, telemetry and data fictional and non-identifying.
- Maintain safe margins for Instagram/Facebook crops and readable mobile type.
- Use Disha Computer Classes logo/brand assets only from verified repository sources.
- Add concise alt text at publish time describing the educational diagram, not decorative branding.
