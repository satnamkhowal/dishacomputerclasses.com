# Blog canonical alignment — 2026-10-18
Base main: 2c65754f18bbed222e9e9b6bff1054feed2cd607.
Scope: one canonical assignment in blogs/post.php, static regression test and this evidence.
No redirect rule, article slug, publication date, analytics code, form or content changes.

## Observed live evidence
Read-only requests on 2026-10-18:
- HEAD https://dishacomputerclasses.com/blogs/post.php?slug=java-nullpointerexception-debugging-guide returned HTTP/2 301 with Location https://dishacomputerclasses.com/blogs/post?slug=java-nullpointerexception-debugging-guide.
- GET clean destination returned HTML containing canonical href, BlogPosting mainEntityOfPage and og:url all pointing back to the .php URL.
This is conflicting URL signaling, not evidence of a measured ranking loss.

## Implementation
Change canonical source to https://dishacomputerclasses.com/blogs/post?slug= plus the existing rawurlencode slug. BlogPosting and shared-head og:url reuse this variable, so they stay aligned.
Preserve the query-based article identity and ../ base href. Do not remove .php files or redirects.
Repository shared head was inspected to confirm og:url uses canonical when present.

## Validation
python3 tests/blog-canonical-contract.py:
- Before patch: exit 1, incorrect canonical assertion.
- After patch: exit 0, clean expression/schema reuse/escaping plus six URL-resolution cases pass.
Download, enquiry and Core Java links resolve to site-root paths from both .php and clean routes under the existing base href.
Static tests do not execute PHP and do not establish that the unmerged Java download is deployed.
PHP CLI remains unavailable; post-change rendered/HTTP verification is pending.

## Integration
PR #2 also changes blogs/post.php but different lines; retain its dateModified and enquiry additions when integrating. PR #10 fixes the Java lab on top of #2. Do not replace their full template with an older snapshot.
PR #3 changes canonical redirects; #6 changes recovery redirects. This patch does not alter .htaccess or their ownership.
Before merge: PHP lint and render the custom Java guide, a generated guide and unknown slug. Confirm one canonical on successful pages, matching schema and og:url, preserved 404/noindex behavior, and working links/mobile code scrolling.
After approved deployment: verify canonical points to a direct 200 URL, legacy .php redirects to it, and query slug is preserved. Audit remaining blog links and sitemap consistency separately; do not claim sitewide completion.

## Source
Checked 2026-10-18: https://developers.google.com/search/docs/crawling-indexing/consolidate-duplicate-urls
Google recommends consistent canonical signals and self-referential canonical links. No promise of rankings or indexing.

## Follow-up: editorial hubs and navigation
Read-only live GET checks on 2026-10-18 returned 200 for /career-guides, /free-tutorials and /interview-questions. Each HTML canonical still ended in .php, while existing sitemap.xml uses the corresponding extensionless URL.
Aligned these three canonical constants in blogs/index.php with the existing sitemap. Replaced three blog-card href templates and one sidebar href template with blogs/post?slug=..., preserving existing escaping and article slugs.
No sitemap changes: do not overwrite concurrent recovery PR #6's sitemap work. No article additions, removals or content-registry changes. Filter noindex behavior, root proxy handling and lead-submit POST form remain unchanged.

Extended static regression test failed against original hub values, then passed after changes. Coverage: three hub canonical/sitemap matches, four clean href templates, both nested-blog and root-hub base contexts, existing form/filter guards; original post canonical/schema/link checks still pass.
Fetched both modified PHP templates back from GitHub and confirmed exact match with tested source.
Code commits: 9da4d2fa77e1362a5f1be8a6993bf6db52f74cfe and 82ae0ca971f57d7f1dedf4986af533f9e17dbcd2. Extended test commit: 0505f0b82a3b87225364d74efd073e0aa924180a.
Still pending: PHP lint/render and post-deployment HTTP checks; no merge/deploy or ranking claim. The two-template link audit is not a claim that all site links are clean.

## Executed PHP/Apache validation — 2026-10-18
Supersedes the earlier PHP-runtime blocker for PR #11 only.
Reused the isolated Docker PHP 8.3/Apache pattern inspected in PR #6, in a separate blog-specific workflow with read-only checkout, read-only source mount and loopback-only server. No production requests or enquiry submissions.

Tested implementation head: 84de3cb3095292e0c1a9e77201a2287df7439eb1.
Run: https://github.com/satnamkhowal/je2/actions/runs/39139124852
Job 117709704129 completed SUCCESS; fetched logs confirm:
- PHP lint passed for blog-data.php, custom-posts.php, index.php, post.php, sidebar.php, Java article and shared head.php.
- Existing static contract tests passed.
- Seven rendered HTTP cases passed: custom Java article, generated Java Full Stack article, three editorial hubs, filtered blog index and unknown article.
- Expected statuses 200/404, one H1, clean canonical, matching og:url and BlogPosting URL, parsed JSON-LD, filtered/404 noindex and absence of common PHP runtime errors checked.

New files: tests/blog-render-http.py and .github/workflows/blog-php.yml.
This validates PR #11's branch; it does NOT validate the unmerged PR #2/#10 additions. No browser/mobile visual tests in this run, no merge or deployment. Next: responsive browser QA and careful integration with #2/#10, followed by production checks only after approved deployment.

## Computed responsive browser validation — 2026-10-19 (Asia/Kolkata)
Tested code/workflow SHA: 63289ae3e059e38c00233b2a914b83aeaa918d4d.
Run https://github.com/satnamkhowal/je2/actions/runs/39161844459, job 117776594468: SUCCESS; fetched logs confirm all 15 browser cases passed, plus the existing PHP lint/static/seven HTTP contracts.

Added tests/blog-browser.py and extended the existing isolated workflow. Chromium checks custom Java NPE article, generated Java roadmap and three editorial hubs at 360/768/1280px. Checks cover document horizontal overflow (1px tolerance), visible unique H1, local stylesheet presence, rendered article-link origin/path/query resolution, code-container horizontal scrolling where required and loaded NPE hero image. Test file fetched back matches locally syntax-checked source.
External requests and non-GET/HEAD browser requests are blocked; no production contact or form submissions. Playwright pinned to 1.56.0. This is computed layout evidence, NOT screenshot/manual visual approval, physical-device QA, all-image validation or every destination-link HTTP verification.

No production content/template changed in this batch. PR #11 remains draft, unmerged and undeployed. PR #2/#10 additions are not in this branch and still require separate PHP/render/mobile/download checks. Next substantive task: validate the combined #2/#10 learning lab in isolation, preserving its existing ownership; then review integration and visual appearance before merge. No ranking/traffic improvement claimed.

## Combined integration rehearsal — 2026-10-20
Executed selected-file integration in disposable CI, not a PR merge:
- PR #11 workflow/code SHA: 7f15537a6e118b688633e07a1ddbc7333a27a091.
- Pinned PR #10 (including #2) source: 4a3f0cded921453f4ac7cb1bd2641b532a99ca55.
- Shared post.php base: main 2c65754f18bbed222e9e9b6bff1054feed2cd607.
- Workflow: .github/workflows/blog-integration.yml.
- Verified SUCCESS: https://github.com/satnamkhowal/je2/actions/runs/39384705851 ; job 118501671165; fetched logs.

git merge-file combined post.php without conflict, retaining clean canonical plus dateModified/display/enquiry changes. Only custom-posts.php, the NPE article, downloadable Java source and its test were copied from the pinned lab snapshot; shared head remains on current main/PR11 lineage. No wholesale replacement of main or source branch.
Combined PHP lint, static contracts, seven rendered HTTP cases, 15 blog viewport cases, six lab viewport cases, four course/enquiry GETs and default/Turkish downloaded Java execution all passed together. Code overflow, canonical/social/schema agreement, date fallback, download exact-byte identity and 404/filter noindex preserved.

This is a selected runtime-file integration rehearsal, NOT full Git-history merge validation. Registry/audit files were not overlaid; preserve their reviewed changes during eventual integration. #3/#6 redirects, #12 batch work and social tasks untouched. No production template changes committed in this batch, no merge/deploy, no manual screenshot/physical-device approval, no ranking claim.
Before integration: update stale NPE modification date truthfully (the Oct05 value is tested as existing data, not current editorial approval), reconcile registry clean URLs, perform visual review, rerun if any pinned source changes. Remove/retire this pinned rehearsal after actual integration rather than overlaying old content indefinitely.
Next bounded task: complete editorial date/registry consistency and screenshot review, then hand off reviewed integration; avoid more standalone re-testing of unchanged files.

## Editorial metadata correction and screenshot attempt — 2026-10-21
Current main remains 2c65754f18bbed222e9e9b6bff1054feed2cd607. Re-read open PRs, full checkpoint and image workflow; preserved active #6 recovery (now beyond the older checkpoint), #12 batches, #3 redirects and social work.

Corrected the stacked #2/#10 source rather than inventing a fresh article:
- blogs/custom-posts.php dateModified now 18 October 2026, the date of the substantive Locale.ROOT article/lab change. Publication date remains 24 September 2026.
- seo-controller/CONTENT-REGISTRY.csv slug and published_url now use the clean /blogs/post?slug= canonical already tested in #11.
- tests/npe-lab-browser.py asserts the truthful modified date.
Commits: 46035b70a5112f8b71e92841158170c2c721488b, ec5162f269ecb74be513f1f78632813f34d5c3cc, 04a8a69ec18f639f17f55051750c267860850781.

Updated combined rehearsal pin and reran: https://github.com/satnamkhowal/je2/actions/runs/39536937446 SUCCESS (job 119015637858). Clean canonical/schema/static/seven rendered routes, 15 general viewport cases, six NPE viewport cases, exact downloaded Java bytes, default/tr_TR Java execution and four local course/enquiry GETs passed. Screenshot code captured four bounded images (360/1280 top and lab section).

Manual pixel review remains blocked: actions/upload-artifact could not store the four images because the repository artifact-storage quota is full; logs report recalculation in 6–12 hours. The upload step is non-blocking so verified code tests remain accurately green, but no artifact is claimed available and no visual approval is claimed. Retry artifact retrieval after quota becomes available; do not regenerate page content meanwhile.
No merge, deployment, live change, physical-device approval, indexing or ranking claim.
