# Disha Computer Classes Content Radar

Content Radar is a source-driven discovery and interview-question workflow for Disha Computer Classes' Java/backend authority area.

## Safety defaults

- Auto Fetch: ON for configured active sources.
- Auto Draft: ON in configuration, but generated items remain reviewable data/drafts.
- Auto Publish: OFF.
- Source URLs are retained for verification.
- Source text is not copied into public content.
- Existing ranking URLs must be preferred for updates when intent overlaps.

## Admin

Open `/admin/content-radar.php`. It displays source configuration, dashboard counters, the content queue, filters/search, and the reusable Question Bank. Queue states are: Discovered, Reviewed, Approved for Draft, Draft Generated, SEO Review, Ready to Publish, Published, Update Existing, Rejected.

## CLI discovery

Run:

```bash
php scripts/content-radar.php
```

The fetcher uses configured source home pages, applies include/exclude keywords and minimum relevance scores, normalizes candidate titles, and prevents exact/high-overlap queue duplicates. It never publishes content.

A production cron can run the CLI script. Frequency remains a source-level setting; a scheduler should invoke the script often enough to satisfy the shortest configured interval and can later add per-source due-time enforcement.

## Data

- `data/content-radar/sources.json` — source settings.
- `data/content-radar/queue.json` — discovery/content opportunity queue.
- `data/content-radar/questions.json` — reusable Question Bank.
- `data/content-radar/events.log` — runtime log, created when the fetcher runs.

## Initial discovery run

The initial curated run was performed 2026-09-29 against current public search results for InterviewBit, Baeldung and GeeksforGeeks. It seeded high-value Java/backend interview opportunities and an original reusable question bank. The queue intentionally remains review-first rather than auto-publishing.

## Scoring

Queue items retain relevance, freshness, authority-match and content-opportunity scores. Curated first-run opportunities use editorial scores; automated discovery uses keyword relevance plus conservative freshness/authority defaults and should be reviewed before drafting.

## Next production hardening

If the site has an authenticated admin framework not present in this repository, protect `/admin/content-radar.php` with that framework before exposing it publicly. For multi-editor/high-volume operation, migrate JSON storage to the site's database with transactions and indexes. Add sitemap/content publishing only after the approval workflow is connected to the site's canonical page generator.
