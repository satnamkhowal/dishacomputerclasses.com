# 2027 roadmap hub quality audit — 2026-10-29

Repository: `satnamkhowal/je2`  
Base main: `05f4e96a18e8529cd8cef35cd3930b0616333c88`  
Branch: `seo/roadmap-quality-guardrail-20261029`  
Scope: technical SEO canonical consistency and image-production governance.

## Inventory first

- The implementation creates one searchable hub URL, not separate roadmap URLs.
- Current `course-page-data.php` supplies nine verified course records to the Disha Computer Classes hub.
- Each course appears as an HTML card with a course link, six track-based milestones and a portfolio suggestion.
- No course-roadmap bitmap is integrated in the hub.
- `docs/2027-course-roadmap-image-prompts.md` is a prompt/planning document only. Before this audit, its opening bulk directive conflicted with the repository's audit-first image workflow.

This audit does not call prompts images and does not treat a commit as deployment.

## Findings

### 1. Redirecting canonical

The page set:

`$siteCanonical = $roadmapBase . '/career-roadmaps-2027.php';`

Main `.htaccess` redirects explicit `.php` public requests to extensionless URLs. A canonical should identify the preferred page directly, not a URL that redirects.

Fixed canonical:

`https://dishacomputerclasses.com/career-roadmaps-2027`

### 2. Internal redirect hops

The shared footer linked to `career-roadmaps-2027.php` in two places. Both now link directly to `career-roadmaps-2027`.

### 3. Bulk image-production instruction

The prompt document said to create a unique graphic for every verified course. The current hub has no image integration slot, and the repository workflow requires page audit, current-asset review, queue ownership, one highest-priority row and rendered QA before completion.

The document now states:

- prompts only;
- no bulk course-by-course generation;
- inspect destination/current asset and reuse good inventory;
- add a complete queue row before generation;
- do not pre-generate unused images;
- keep status progression `PLANNED` → `QA` → `DONE`;
- do not call a prompt, prompt row or commit an image or deployment.

No image was generated.

## Changes

- `career-roadmaps-2027.php`: clean extensionless canonical.
- `footer.php`: two direct extensionless internal links.
- `docs/2027-course-roadmap-image-prompts.md`: audit-first production gate.
- `tests/career-roadmap-contract.py`: canonical, link and image-governance regression contract.

The first contract draft included a broad banned-phrase check. It correctly exposed a test-design false positive because the page's claim-safe disclaimer contains “not … guaranteed job outcomes”. The brittle assertion was removed; the page disclaimer remains intact.

## Verification

Exact-head static checks require:

- one extensionless canonical assignment;
- no `.php` canonical assignment;
- no `.php` roadmap footer link;
- exactly two clean footer links;
- every prompt-only/queue guard;
- removal of the “EVERY VERIFIED course” bulk directive.

Connector-side exact-file verification passed after correcting the false-positive test. PHP rendering and the checked-in Python contract still require an executing runner.

## Policy basis checked 2026-10-29

- Google recommends self-referential canonicals and linking internally to the canonical URL:
  https://developers.google.com/search/docs/crawling-indexing/consolidate-duplicate-urls
- Google image guidance emphasizes relevant landing pages, descriptive ALT text, responsive delivery and quality:
  https://developers.google.com/search/docs/appearance/google-images
- Google warns that generating content at scale without added user value may violate scaled-content policies and requires accuracy, relevance and manual review:
  https://developers.google.com/search/docs/fundamentals/using-gen-ai-content

## Remaining gates

- Do not merge until exact-head Python/PHP checks execute and the hub renders correctly.
- Do not add the hub to `sitemap.xml` in this branch because PR #15 already owns sitemap changes; reconcile after its review.
- After deployment, verify final HTTP status, canonical response, internal links, rendered 360/768/desktop layout and GSC indexing.
- Measure actual hub queries, clicks and qualified enquiries before splitting any roadmap into a separate URL.
