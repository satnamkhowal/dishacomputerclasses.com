# Disha Computer Classes Search Console recovery — 2026-10-17

Property: https://dishacomputerclasses.com/ (signed-in Disha Computer Classes account).
Starting main: 2c65754f18bbed222e9e9b6bff1054feed2cd607.

## Report evidence
- Performance filter: Last 16 months, Web, no extra filters.
- Actual available chart period: 2026-02-16 to 2026-10-14.
- Clicks: 504; impressions: 76,049; CTR: 0.7%; average position: 18.1.
- Indexing last-update label: 2026-10-12.
- 1,003 indexed; 6,415 not indexed across 13 reasons.
- 404: 2,881 affected; UI provides only 1,000 examples. Captured both 500-row pages.
- 5xx: 38 affected; all 38 captured.
- Other visible issues: alternate canonical 640, noindex 114, redirect 97, robots blocked 57, duplicate without canonical 48, other 4xx 1, redirect error 1, forbidden 1.
- Performance table first 500 page examples captured. This is not a complete Search Analytics export.

## Implementation
- 12 substantive learning resources plus their guide hub.
- 59 exact redirects: 40 legacy course routes, equivalent root aliases, legacy index aliases and reported malformed navigation routes.
- Educational resources use LearningResource schema, not invented course availability, reviews, ratings, placement or faculty claims.
- Existing course content, tracking and enquiry handlers retained.
- Catalog links to the guide hub; new self-canonical pages added to sitemap.
- GET/HEAD redirect guards preserve POST bodies. Query strings, including campaign attribution, are retained on mapped aliases.
- No broad city, tag, lesson or unknown-path redirects.

## Unfinished scope
This is a first recovery batch, NOT all 2,881 missing pages. The URL inventory labels unhandled URLs pending_review. Excluded pages are not automatically missing pages.
The other 1,881 404 URLs are not exposed by this example list. Additional submitted/unsubmitted/sitemap views, retained exports, historical crawl logs or URL discovery will be needed; do not invent URLs.
Lessons need actual lesson content before recovery. Do not point lessons to a generic course page.
Old tags, copied city routes, template headers/footers and old pagination require individual review. Do not fabricate institutes, batches, locations or articles to turn them into 200s.
Remaining 5xx causes need server logs and live checks; exact malformed navigation aliases handle only a subset.
Maximum-duration performance data is separate from the current indexing report; indexing has no equivalent 16-month missing-URL export.

## Validation and deployment
All 34 existing redirect targets returned HTTP 200 before changes. Static checks cover target existence, one H1 per template, unique guide titles, sitemap inclusion and guarded exact redirects.
PHP CLI and Apache unavailable here. PHP lint, Apache redirect integration, rendered mobile/desktop and actual form delivery remain required.
Sampled live before changes: /machine-learning-course-jaipur 200; /courses/machine-learning-course-in-jaipur/ 404; /web-development-trends-that-will-dominate-2027/ 404.
No merge, deployment, indexing validation or indexing request performed. Reconcile open canonical PR #3 before merging .htaccess.

## Continuation — 2026-10-17 evening
Added a pull-request validation workflow using isolated official PHP 8.3/Apache and a localhost-only Python HTTP contract test. It checks all 59 redirects with and without trailing slash, GET/HEAD, query attribution, preservation of POST methods, 13 rendered resources, one H1, canonical URLs, runtime warnings, unknown/lesson/tag 404s and catalog/sitemap/robots responses. No production lead is submitted. Python syntax check passed locally. Hosted workflow status must be checked against the new commit; adding CI is not evidence it passed. Physical-device visual and real lead delivery checks remain outstanding.

## 2026-10-18 validation follow-up
Recorded main 2c65754f18bbed222e9e9b6bff1054feed2cd607 and PR head 471871e96cc3f4ea3a6a3353fbb049e791188cbe. No repository AGENTS.md or .agent instructions found in the complete tree; canonical PR #3 remains open and untouched.
Hosted run 39050639290 passed PHP lint, all 59 alias/query/method checks, 13 rendered resource checks and unknown-route checks, then failed because /courses returned 301 rather than 200. The catalog collides with a real courses directory. Add RewriteOptions AllowNoSlash so its existing explicit file-route rewrite can run before mod_dir's slash redirect; retain normal slash behavior for other directories. Improve failed-response diagnostics. New exact-head hosted run required before declaring this fixed. Reference: https://httpd.apache.org/docs/2.4/mod/mod_rewrite.html#rewriteoptions

### Verified catalog correction and remaining work
First follow-up run 39071899856 confirmed AllowNoSlash alone was insufficient: Apache returned Location /courses/. Added DirectorySlash Off only when REQUEST_URI equals /courses, with Options -Indexes; other directories retain default behavior. Run 39071979994 passed on head 1672529746651295a692fea3beb92db5d4ef3dc6: PHP lint, 59 redirect/query/method contracts, all 13 rendered resources, negative routes and catalog/sitemap/robots. Added explicit /courses/ -> /courses GET/HEAD canonical normalization and regression checks for filtered catalog and /assets directory slash behavior; the final commit needs its own hosted result.
Inventory remains 1,367 unique URLs: 1,306 pending review, including 29 of 38 recorded 5xx examples. These counts are saved report classifications, not fresh GSC or production-fix claims. Next: verify final CI result, continue traffic-bearing lesson/article recovery, and perform responsive visual checks. PR remains draft; no merge, hosting deployment, fresh GSC pull or real enquiry submission.

## 2026-10-18 lesson recovery batch
Verified main remains 2c65754f18bbed222e9e9b6bff1054feed2cd607, PR #6 head b3a3e51d3386c8086b84e5452eaa87961f5f63cc, canonical PR #3 open and untouched, and no AGENTS.md/.agent instructions in the complete head tree. Hosted run 39072050066 passed on that head, including the final catalog and asset-directory regression checks.
Added two exact traffic-bearing lesson recoveries: C function parameters/arguments and CSS box model. They are original self-study lessons with exercises, code, expected results and primary documentation links. Source URLs were pending_review rows with saved performance evidence; mark only these two rows redirect. No generic course redirect is used for lessons.
C example compiled locally with gcc -std=c11 -Wall -Wextra -Werror and produced the four documented lines. CSS example expects border-box widths 230px/200px with margins excluded. Added isolated Chromium computed-layout checks at 360/768/1280px and a CI C compilation step; final hosted result still required. This is computed responsive verification, not physical-device visual approval.
Learning template now escapes optional code examples, provides keyboard-focusable horizontal code scrolling, and passes its existing title/description to shared social metadata. Existing 12 resources retain their content. Hub discovers both additions automatically; sitemap and exact slash redirects updated. Totals: 14 learning resources + hub, 61 aliases; 1,304 inventory rows pending. No fresh GSC pull, merge, deployment or real lead submission.
Primary references checked 2026-10-18: GNU C Function Parameter Variables / Function Call Semantics search excerpts (direct fetch timed out), and MDN box-sizing. Future lesson batches: React API data, C file handling, data-analyst GitHub/portfolio. Inspect exact-head CI before continuing.

## 2026-10-18 file-I/O lesson batch
Verified current main 2c65754f18bbed222e9e9b6bff1054feed2cd607, PR #6 head a5c7a99f0f7a1364c464dbecbbee8180f591dae3, canonical PR #3 open and untouched, no AGENTS.md/.agent files in the complete head tree. Prior exact-head run 39091026644 succeeded.
Recovered the saved traffic-bearing C reading/writing lesson with an original temporary-stream program, explained return values, bounded reads, repositioning, cleanup, empty-stream exercise and named-file mode precautions. Only its exact legacy URL and optional slash are redirected; no lesson wildcard. Inventory row changes from pending_review to redirect. Totals become 15 learning resources + hub, 62 aliases, 1,303 pending-review inventory rows.
Locally compiled using gcc -std=c11 -Wall -Wextra -Werror; normal output and empty argument passed. CI additionally asserts invalid-argument exit 2 and checks this lesson at 360/768/1280px alongside the prior two lessons. Final hosted result must be checked against this commit. Existing template, course pages and lead handlers unchanged.
Primary source search checked 2026-10-18: GNU C Library stream/temporary-file docs and Open Group fgets contract. GNU direct page fetch timed out; search excerpts supported stream facts. No fresh GSC pull, merge, deployment or production enquiry. Remaining concrete lesson candidates: React API data and data-analyst portfolio/GitHub.

## 2026-10-18 analytics GitHub lesson batch
Verified main 2c65754f18bbed222e9e9b6bff1054feed2cd607, recovery head 8f1a2a7586d7eee85b19ae4a0f492ca92784890b and prior exact-head success 39108980319. No AGENTS.md/.agent files found in the complete current tree. Canonical PR #3 remains open and untouched.
Added an original GitHub-for-data-analytics lesson matching one saved performance URL, a clearly labelled README starting template, data-permission/reproducibility exercises and primary Git/GitHub references checked 2026-10-18. No template placeholders are presented as a completed project. Exact legacy route and canonical slash handling added; only the matching pending inventory row changes. Hub discovers the page and sitemap includes it.
Totals: 16 learning resources plus hub, 63 aliases, 1,302 pending-review rows. Extend isolated Chromium checks to the fourth lesson at 360/768/1280px; PHP/HTTP regressions remain enabled. Final hosted result is required against the new head. No fresh GSC pull, merge, deployment, production enquiry or GitHub project publishing by a learner was performed.
Next content candidates remain React API data and data-analyst portfolio. Continue from actual PR state; README's earlier validation wording records checkpoints, not current status.

## 2026-10-18 portfolio lesson batch
Verified current main 2c65754f18bbed222e9e9b6bff1054feed2cd607, recovery head b73d69d88821d4878ce9afca4b502ec3c98ed852, prior passing run 39128538316, no AGENTS.md/.agent files in the complete head tree, and canonical PR #3 still open and untouched.
Added original data-analyst portfolio website lesson matching a saved traffic-bearing 404 URL. The complete local HTML example uses three explicitly synthetic records, visible input/method/result tables, semantic headings/captions and a 200 INR total (Notebook 150, Pen 50). No real client or outcome is claimed. It addresses presentation/evidence rather than duplicating the GitHub repository-workflow lesson.
Only this exact legacy URL is mapped. Sitemap and one pending inventory row updated; hub discovers the new resource. Totals: 17 resources + hub, 64 aliases, 1,301 pending-review rows. Extend isolated browser checks to five lessons at 360/768/1280px and verify sample record count/total. Final hosted result required against the new head.
W3C WAI complex-image guidance and GitHub Pages primary documentation searched 2026-10-18. No fresh GSC pull, merge, hosting publication or production enquiry. Next content candidate: React handling API data, with actual loading/error/empty-state examples and tests.

### 2026-10-19 resumed checkpoint
Current main and PR #6 remain at the preceding checkpoint; the portfolio batch tree was prepared but not committed before interruption. Recovered and reviewed that exact tree against current head, preserving all existing branch files. Strengthened browser checks to recalculate product totals from the HTML input table and check the standalone example at three viewport widths. Final exact-head CI result will be recorded in PR #6; no merge or deployment performed.

## 2026-10-19 React API-data lesson
Verified main 2c65754f18bbed222e9e9b6bff1054feed2cd607, PR #6 head d42af9e1b35906119bd3431c152b6cf28bfdbad2, no AGENTS.md/.agent files in the complete tree and canonical PR #3 still open and untouched.
Add one original lesson for the saved traffic-bearing handling-api-data-in-react URL. Component checks response.ok, JSON shape/unique IDs, loading/error/empty/success states and cleanup using abort plus an inactive-result guard. Companion synthetic demo deliberately lets a slow response ignore abort to test stale-result prevention. No production API or auth integration is created.
Only exact legacy route and slash canonicalization added; one pending row updated, sitemap/hub include resource. Totals: 18 resources + hub, 65 aliases, 1,300 pending-review rows.
CI builds React 19/esbuild demo in isolated job and tests success, empty, HTTP failure, malformed data, abort and ignored-abort stale completion. Extend six lesson layouts across 360/768/1280px. Build output react-demo.js is CI-only and must NOT be deployed as a half-built demo: the lesson links to JSX source only, with existing-project integration instructions. No public live demo link is advertised. Final exact-head result required.
Primary React/MDN documentation searched 2026-10-19. No fresh GSC pull, merge, deployment or real enquiry. After this batch, prioritize remaining actual pending URLs by saved performance and useful intent; do not manufacture extra lessons absent inventory evidence.

## 2026-10-20 live 5xx triage
Verified main remains 2c65754f18bbed222e9e9b6bff1054feed2cd607, PR #6 head 6491458f817b454e9d1252ee9413917da75175ec, canonical PR #3 open at 5b3a09ee1ffbbb686d4dc765859456f6d72b9bb6 and untouched. Complete main/head trees have no AGENTS.md/.agent instructions. Prior exact-head CI 39225538887 succeeded.
Fresh read-only GET checks of all 29 saved pending 5xx examples: 26 still return 500; course-tag/java-coding-classes, wp-content/plugins/popup-maker and unions-in-c-programming lesson return 404. Raw URL/status/timing evidence is in live-5xx-audit-20261020.json. A known course returned 200 and a new unknown root URL returned 404. /blog/page/18/ also repeated as HEAD and GET with 500; response was a generic server error without diagnostic detail.
The 26 current 500s comprise 18 old blog pagination URLs, six header template URLs and two footer template URLs. None exist as files/directories in this checkout; there is no corresponding legacy pagination implementation. Root .htaccess contains no legacy blog pagination/header/footer handler. This narrows investigation but does NOT prove the hosting cause: deployed files, ancestor/vhost rewrite or ErrorDocument configuration, legacy WordPress remnants, PHP/server logs and hosting edge behavior remain uninspected. Do not claim repository changes fix production 500s.
Added GET/HEAD negative-route regression coverage for all 29 paths in isolated Apache. They should remain real 404s until actual matching content is recovered; no blanket redirect, fabricated archive or generic 200. Inventory remains unchanged at 1,300 pending-review rows (29 saved 5xx); a changed live status is not a recovery decision. Content totals remain 18 resources + hub / 65 aliases.
Next: inspect exact-head CI, obtain hosting error logs for one reproducible 500 and compare deployed rewrite/files against Git; independently recover useful saved performance-backed lessons. No fresh GSC pull, merge, deployment, server mutation or real enquiry. Final CI result recorded in PR #6.

### Reproduced rewrite recursion and correction
New audit regression run 39403322766 reproduced /blog/page/18/ as 500 in the isolated checkout, with Apache AH00124 (10 internal redirects). Thus the failure is not limited to uninspected hosting. REQUEST_FILENAME can describe only a leading file component when PATH_INFO is present; the generic extensionless check must test the complete matched route instead. Change the existence check to DOCUMENT_ROOT/$1.php (root-deployed site), retaining the same rewrite and all exact aliases. Primary reference: https://httpd.apache.org/docs/2.4/mod/mod_rewrite.html (REQUEST_FILENAME and RewriteRule backreferences), checked 2026-10-20. The prior hosting-only hypothesis above is superseded for this reproduced defect; production parity still needs deployment/log confirmation. Final follow-up CI must validate every historical path and normal routes before merge.

## 2026-10-20 evening: existing-page triage and rewrite regression
Verified main 2c65754f18bbed222e9e9b6bff1054feed2cd607, recovery head 680f4ef3b6909de99bb47aae724e0b83d4c82813, successful exact-head run 39403499005, complete tree without AGENTS.md/.agent instructions, and canonical PR #3 still open at 5b3a09ee1ffbbb686d4dc765859456f6d72b9bb6. No changes to main or PR #3.
Reviewed all 32 pending saved performance-only extensionless root URLs whose matching PHP file exists in this tree. Fresh GET checks returned 200 at the same URL, one H1, self-canonical, and no PHP warning/fatal/parse markers. Evidence in existing-page-audit-20261020.json. These rows were never captured as 404/5xx examples; performance inclusion alone does not mean a page is missing. Classify only these 32 rows existing_live with their own path as target (a record of availability, NOT a redirect instruction). Preserve all saved flags and other rows.
Inventory remains 1,367 unique URLs; pending_review falls from 1,300 to 1,268 through correct triage, NOT new fixes or deployments. 29 saved 5xx examples remain pending; original 2,881 404 / 38 5xx GSC counts are unchanged historical evidence. Content stays 18 resources + hub / 65 redirects. Live page availability is not course-offer verification or broader SEO/content approval.
Add isolated regression coverage for these 32 existing pages, /blog, /blogs/, a real nested extensionless blog article, and five deeper unknown routes. This protects working nested routing after the prior PATH_INFO recursion fix; no production code changed in this checkpoint. Final exact-head CI result must be recorded in PR #6.
No fresh GSC access, merge, deployment or real enquiry. Next content candidate: saved traffic-bearing /dsa-for-full-stack-developers-is-it-necessary/ (verify live status and existing content before writing), followed by other actual useful lesson URLs. Hosting parity/deployment of the already-tested loop fix and physical-device visual review remain pending.

## 2026-10-21 applied DSA article recovery
Verified main 2c65754f18bbed222e9e9b6bff1054feed2cd607, PR #6 head 6e4d58c810a37dda7b34d565b98c1ea69d4c9d06, complete main/head trees without AGENTS.md/.agent instructions, and canonical PR #3 open at 5b3a09ee1ffbbb686d4dc765859456f6d72b9bb6 and untouched. Prior validation 39442707963 succeeded. Read recovery README and inventory before edits.
The saved 404 + performance URL /dsa-for-full-stack-developers-is-it-necessary/ still returned 404 via fresh public fetch on 2026-10-21. No fresh GSC report pulled. Existing dsa-course-jaipur guide is a study syllabus; custom blog registry has only the Java debugging article. Add an original applied decision guide at the exact root slug, not another course syllabus or a generic course redirect. It answers how much DSA to prioritize alongside full-stack delivery and explains when a lookup index is useful or unnecessary. No employer requirement, course availability, salary or job guarantee is invented.
Provide synthetic cart/catalog JavaScript scan and Map examples plus strict assertion tests. Preserve repeated cart lines/order, explicit missing IDs and inputs; reject duplicate catalog IDs in indexed version. Explain normalized-input preconditions, validation needed before real use, index construction/memory, invalidation and database responsibility. Tests compare 10000 scan comparisons vs 100 indexed lookup calls (plus 100 indexed products), NOT a timing/speed claim. Test displayed-code/source consistency. Primary MDN Map and Node assert documentation read 2026-10-21.
Only one saved row becomes restore_learning_page; original flags retained. Canonical slash redirect, sitemap, automatic hub discovery and seventh-resource 360/768/1280px computed-layout coverage added. Totals: 19 learning resources + hub, 65 legacy aliases unchanged, 1,267 inventory rows pending, 32 existing_live. Production schema/template, analytics, forms and backend untouched. Keep PR draft; no merge, deployment, physical-device approval or real enquiry.
Final exact-head CI required and recorded in PR #6. Next: continue useful saved performance-backed lessons/articles (for example debugging techniques or data-analyst resume intent) after live/duplicate checks; do not recreate copied city/tag/template URLs indiscriminately. Production application of prior rewrite fix still pending separate review/deployment.

## 2026-10-21 debugging article recovery
Verified main 2c65754f18bbed222e9e9b6bff1054feed2cd607, PR #6 head a7cc32ca6516b068ad1293e2a543096333557cd6, complete head tree without AGENTS.md/.agent instructions, and canonical PR #3 open at 5b3a09ee1ffbbb686d4dc765859456f6d72b9bb6 and untouched. Prior exact-head CI 39486010947 succeeded. Read current recovery README and inventory before editing.
Fresh direct GET on 2026-10-21 returned 404 for saved 404+performance URL /debugging-techniques-fixing-code-errors/. A search cache exposed the former generic article; current repository contains a separate Java NullPointerException guide only. Restore exact root intent as an original language-neutral debugging workflow, not a course redirect and not a duplicate Java article. No fresh GSC pull.
Content covers reproducible reports, reduction, stack/state inspection, invariants, regression tests, minimal fixes, cleanup, sanitized production evidence and escalation limits. Add a corrected first-at-least binary search example with explicit half-open-range invariant and companion strict assertions. Tests cover empty/single/duplicate/before/after inputs, insertion boundary, unsorted and non-array failures, input immutability and displayed-code/source consistency. It is a deterministic correctness exercise, not a performance claim. Primary MDN debugger and Node assert/test-runner documentation checked 2026-10-21.
Only one saved inventory row changes to restore_learning_page; historical evidence flags remain. Add exact slash normalization, sitemap, hub discovery, CI Node test and eighth-resource layout checks at 360/768/1280px. Totals: 20 learning resources + hub, 65 legacy aliases unchanged, 1,266 pending-review rows and 32 existing_live. Shared template/schema, analytics, forms and backend unchanged.
Keep PR draft. No merge, deployment, physical-device approval or real enquiry. Final exact-head CI result must be recorded in PR #6. Next useful candidate should be selected only after live/duplicate review; do not mass-create tag/city/template URLs.

## 2026-10-21 logical-thinking lesson recovery
Verified main 2c65754f18bbed222e9e9b6bff1054feed2cd607, PR #6 head c662908903907432ae4538d53aa6fc2045b51525, complete head tree without AGENTS.md/.agent instructions, and canonical PR #3 open at 5b3a09ee1ffbbb686d4dc765859456f6d72b9bb6 and untouched. Prior exact-head CI 39523618215 succeeded. Read current recovery README and inventory before editing.
Fresh direct GET returned 404 for saved 404+performance URL /how-students-build-logical-thinking-for-coding/ on 2026-10-21; public fetch also timed out and is not treated as contrary evidence. No repository page matches this exact intent. Restore an original applied reasoning lesson at the exact root slug, not a generic redirect or motivational article. No fresh GSC pull.
Lesson converts a clearly labelled synthetic library-borrowing policy into inputs, ordered rules, boundaries, a decision table and tested JavaScript. It explicitly excludes real policy, authorization and transactional completeness. Tests exhaust 12 Boolean/boundary combinations for a three-item limit, check below/equal/above boundaries, reason priority, invalid types/counts/limit, input immutability and displayed-code/source consistency. Primary MDN logical-AND and Node assert documentation checked 2026-10-21.
Only the matching inventory row becomes restore_learning_page; saved flags remain. Add slash normalization, sitemap, hub discovery, Node CI and ninth-resource layouts at 360/768/1280px. Totals: 21 learning resources + hub, 65 legacy aliases unchanged, 1,265 pending-review rows and 32 existing_live. Shared template/schema, analytics, forms and backend unchanged.
Keep PR draft. No merge, deployment, physical-device approval or real enquiry. Record final exact-head CI in PR #6. Continue only with useful saved traffic-backed intent after live and duplicate checks; do not manufacture tag/city/template content.

## 2026-10-21 data-analyst resume lesson recovery
Verified current main 01ca16bdfe017f86d4fecee8c39ee9d775d4a3d3, PR #6 head c422764ab0295f09d55d6657eb6c9d7e739477ce and canonical PR #3 still open at 5b3a09ee1ffbbb686d4dc765859456f6d72b9bb6 and untouched. Main advanced through unrelated merged work; this recovery commit remains on its isolated branch and does not overwrite main. Read current recovery README and inventory before editing.
Fresh direct GET on 2026-10-21 returned 404 for saved 404+performance lesson /courses/data-analyst-course/lessons/resume-building-for-data-analyst/. No fresh GSC report was pulled. Restore the exact intent as an original data-analyst resume evidence guide at /data-analyst-resume-building-guide, with only the matching legacy lesson redirect. Do not redirect unrelated resume/tag/course URLs.
The lesson distinguishes projects from employment, requires truthful labels for synthetic/classroom work, explains traceable bullets, metrics, privacy and artifact links, and prohibits invented employers, clients, dates, certificates, outcomes or placement claims. A deterministic JavaScript example builds a bullet only from complete evidence; strict tests cover exact output, missing/invalid fields, positive-integer record counts, input immutability and displayed/source consistency.
Historical GSC flags remain unchanged; only the matching row becomes an exact redirect. Add slash normalization, sitemap, automatic hub discovery, CI Node test and tenth-resource computed layouts at 360/768/1280px. Totals after this commit: 22 learning resources + hub, 66 legacy aliases, 1,264 pending-review rows and 32 existing_live.
Keep PR draft. No merge, deployment, physical-device approval or real enquiry. Production application of the earlier tested rewrite-loop fix, branch/main integration review and a fresh authenticated GSC validation remain pending.

## 2026-10-22 Postman API-testing tutorial recovery
Verified current main 01ca16bdfe017f86d4fecee8c39ee9d775d4a3d3, PR #6 head 81025ca5b8bedcc535d41fe78183a3fbb1b50694, complete branch tree without AGENTS.md/.agent instructions, and canonical PR #3 open at 5b3a09ee1ffbbb686d4dc765859456f6d72b9bb6 and untouched. Read current recovery README and inventory first.
Fresh direct GET returned 404 for saved 404+performance URL /postman-tutorial-api-testing-tools/; existing /api-testing-course-jaipur returned 200. Restore the exact root tutorial intent without duplicating or redirecting to the broader course. No fresh GSC report was pulled.
The original tutorial covers request contracts, variables, headers, Post-response assertions, failure diagnosis, collection export and authorization limits. The importable Collection v2.1 example defaults only to 127.0.0.1, uses GET/noauth, contains no token and tests status, JSON Content-Type, id and name shape. It explicitly forbids probing unrelated hosts or destructive/high-volume/security testing without separate authorization.
Only the matching inventory row becomes restore_learning_page; historical flags remain. Add slash normalization, sitemap, automatic hub discovery, CI collection validation and eleventh-resource computed layouts at 360/768/1280px. Totals: 23 learning resources + hub, 66 exact legacy aliases unchanged, 1,263 pending-review rows and 32 existing_live.
Keep PR draft. No merge, deployment, physical-device approval, production request or real enquiry. Current main remains independently ahead; integration review and fresh authenticated GSC validation remain pending.

## 2026-10-22 local-development environment recovery
Verified current main 01ca16bdfe017f86d4fecee8c39ee9d775d4a3d3, PR #6 head 84e64226d9be03d6281fd50a41c7a0d129953422 and canonical PR #3 open at its current head 3fdd3a435b9ad313e68ee464d6c6727d27dada74 and untouched. Complete recovery tree has no AGENTS.md/.agent instructions. Read current recovery README and inventory first.
Fresh direct GET returned 404 for saved 404+performance URL /local-development-setup-developer-environment/; no matching branch file or repository search result was found. Restore an original exact-root guide rather than a generic course redirect. No fresh GSC report was pulled.
Guide covers clean checkout, declared runtime/package manager, lockfile installs, secret-free configuration examples, explicit local services, synthetic/sanitized fixtures, baseline tests and clean-environment verification. Runnable Node checker verifies package.json/test script, .env exclusion and .env.example key format. Tests cover complete, wholly missing, invalid JSON/ignore/key and missing-test cases plus displayed/source consistency. It is a small convention check, not a security scanner or substitute for project tests.
Only the matching row becomes restore_learning_page; saved evidence flags remain. Add slash normalization, sitemap, automatic hub discovery, Node CI and twelfth-resource computed layouts at 360/768/1280px. Totals: 24 learning resources + hub, 66 exact aliases unchanged, 1,262 pending-review rows and 32 existing_live.
Keep PR draft. No merge, deployment, physical-device approval, production request or real enquiry. Current main is independently ahead; integration review and fresh authenticated GSC validation remain pending.

## 2026-10-22 practical developer-habits recovery
Verified current main 01ca16bdfe017f86d4fecee8c39ee9d775d4a3d3, PR #6 head 4643612af1d5ffd742e3562973ddf77d4765ddbd and canonical PR #3 open at its current head 40032338311c34bce6eb610eaf18e1e336137cba and untouched. Complete recovery tree has no AGENTS.md/.agent instructions. Read current recovery README and inventory first.
Fresh direct GET returned 404 for saved 404+performance URL /habits-of-successful-software-developers/; no matching branch path or repository search result was found. Restore an original exact-root guide rather than a generic course redirect. No fresh GSC report was pulled.
The guide avoids universal success/productivity claims and teaches observable task outcomes, small reversible diffs, reproduction, boundary-appropriate tests, code reading, contextual review, a private practice log and one-gap retrospectives. Synthetic JavaScript summarizes planned/tested/reviewed actions only; it explicitly does not score ability or predict outcomes. Tests cover expected summary, empty input, invalid and duplicate dates, Boolean validation, input immutability and displayed/source consistency.
Only the matching row becomes restore_learning_page; historical evidence flags remain. Add slash normalization, sitemap, automatic hub discovery, Node CI and thirteenth-resource computed layouts at 360/768/1280px. Totals: 25 learning resources + hub, 66 exact aliases unchanged, 1,261 pending-review rows and 32 existing_live.
Keep PR draft. No merge, deployment, physical-device approval, production request or real enquiry. Current main and PR #3 continue independently; integration review and fresh authenticated GSC validation remain pending.

## 2026-10-22 AWS-versus-Azure comparison recovery
Verified current main 01ca16bdfe017f86d4fecee8c39ee9d775d4a3d3, PR #6 head 80bd3731b9d8c7820e0fae6051e188dda8f77102 and canonical PR #3 open at its current head b155ea186b929c9c7445bd55ae1a8dc75585afae and untouched. Complete recovery tree has no AGENTS.md/.agent instructions. Read current recovery README and inventory first.
Fresh direct GET returned 404 for saved 404+performance URL /which-cloud-service-is-the-best-aws-or-microsoft-azure/index.html; the directory form also returned 404 and repository duplicate checks found none. Restore an original workload-based comparison at /aws-vs-azure-cloud-comparison and redirect only the saved exact legacy index URL. No fresh GSC report was pulled.
Official AWS and Microsoft Well-Architected framework pages plus official pricing calculators were checked on 2026-10-22. Guide avoids a universal winner, service-feature inventory and hard-coded prices. It requires workload constraints, current regional documentation, comparable dated estimates, operational fit, an authorized non-production pilot and review triggers. Synthetic weighted-matrix code organizes already-reviewed evidence; scores are explicitly judgments, not provider facts. Tests cover ranking, deterministic ties, invalid weights/names/scores, immutability and displayed/source consistency.
Only the matching inventory row becomes redirect; historical flags remain. Add one exact alias, canonical slash normalization, sitemap, hub discovery, Node CI and fourteenth-resource computed layouts at 360/768/1280px. Totals: 26 learning resources + hub, 67 exact aliases, 1,260 pending-review rows and 32 existing_live.
Keep PR draft. No merge, deployment, physical-device approval, cloud account action, production request or real enquiry. Current main and PR #3 continue independently; integration review and fresh authenticated GSC validation remain pending.

## 2026-10-22 canonical homepage filename recovery
Verified current main 01ca16bdfe017f86d4fecee8c39ee9d775d4a3d3, PR #6 head ae0897862596f5750529a84ff0d9a4023fe9bb58 and canonical PR #3 open at its independently advanced head 7a71711043fbc73e0a935c2218e732844708c895 and untouched. Read current recovery README and inventory first; complete branch tree still has no AGENTS.md/.agent instructions.
Fresh direct GET checks on 2026-10-22: canonical homepage / returns 200, while saved 404+performance URL /index.html and the same URL with a test query return 404. Add one exact GET/HEAD 301 alias from /index.html to /, preserving the query string through normal mod_rewrite behaviour. Do not create duplicate homepage content, redirect POST, or match unrelated nested index.html routes. No fresh GSC report was pulled.
Only the matching inventory row becomes redirect and its historical flags remain. Existing generic query/method/alias tests cover destination, query preservation, HEAD parity and POST non-redirect behavior. Totals: 26 learning resources + hub, 68 exact aliases, 1,259 pending-review rows and 32 existing_live.
Keep PR draft. No merge, deployment, physical-device approval, production mutation or real enquiry. Current main and PR #3 continue independently; integration review and fresh authenticated GSC validation remain pending.

## 2026-10-23 exact data-analytics course alias
First verified prior head 8bed3cb417408d780bc5a9d86da83863791fbcab with successful exact-head CI 39815624483. Then verified current main 01ca16bdfe017f86d4fecee8c39ee9d775d4a3d3 and canonical PR #3 at its independently advanced head d455e16736cf0d0b916a6a24f0a96f17efd9abe5 and left both untouched. Read current recovery README and inventory first.
Fresh direct GET: saved 404 URL /data-analytics-course-in-jaipur/ returns 404, while matching canonical /data-analytics-course-jaipur returns 200 with title “Data Analytics Course in Jaipur | Disha Computer Classes”. Add one exact GET/HEAD alias to the same course intent; do not create a duplicate Jaipur doorway page. Query preservation, HEAD parity and POST non-redirect behavior use the existing alias regression suite. No fresh GSC pull.
Only the matching inventory row becomes redirect; historical flags remain. Totals: 26 learning resources + hub, 69 exact aliases, 1,258 pending-review rows and 32 existing_live.
Keep PR draft. No merge, deployment, production mutation or real enquiry. Current main and PR #3 continue independently; integration review and fresh authenticated GSC validation remain pending.

## 2026-10-23 exact Python course alias
Verified current main db81f21b66202bb233f4b269c0c06b987f274104, PR #6 head f3dfa4f18c26ea2541d6bcee19af2abf1229dc52 and canonical PR #3 open at its independently advanced head c281d842ba49174d844f8af5a325ad16ae989033 and untouched. Read current recovery README and inventory first; complete branch tree has no AGENTS.md/.agent instructions.
Fresh direct GET: saved performance URL /python-programming-course-in-jaipur/ returns 404, while matching canonical /python-programming-course-jaipur returns 200 with title “Python Programming Course in Jaipur | Disha Computer Classes”. Add one exact GET/HEAD same-course alias; do not create another Jaipur doorway page. Historical inventory flags remain false/false/true because this URL was traffic evidence, not an original saved GSC 404 example. Query preservation, HEAD parity and POST non-redirect behavior use the existing alias suite. No fresh GSC pull.
Only the matching inventory row becomes redirect. Totals: 26 learning resources + hub, 70 exact aliases, 1,257 pending-review rows and 32 existing_live.
Keep PR draft. No merge, deployment, production mutation or real enquiry. Current main and PR #3 continue independently; integration review and fresh authenticated GSC validation remain pending.


## 2026-10-23 technical-interview guide checkpoint

Fresh direct GET check returned 404 for the saved GSC 404/performance URL `/technical-interview-preparation-guide-freshers/` with title “This Page Does Not Exist”. Repository duplicate search found no matching guide. Restore the exact root intent with an original fresher-focused preparation guide rather than a generic course redirect.

The guide covers role-specific planning, truthful project evidence, problem clarification, boundary tests, documentation-based review, code-review/debugging drills, factual behavioral examples and a one-gap mock-interview loop. It makes no hiring, salary, placement or outcome guarantee. The companion JavaScript example keeps failed test names visible and rejects empty input, duplicate names and non-Boolean results.

Inventory flags remain true/false/true; one row changes from pending_review to restore_learning_page. Totals after this checkpoint: 27 learning resources + hub, 70 exact aliases, 1,256 pending-review rows and 32 existing_live.

Branch started this checkpoint at e74208edb46aa899c4e028fdcfc60b81347308f2. Main had independently advanced to a692856dd40a29c240872cdec32b0d7e55af9202 and PR #3 to a058909d38f0c8710c581f10b308c0b8c0641ec0; both are untouched. GitHub reports PR #6 conflicting with current main, so integration review is required. No fresh GSC pull, merge, deployment, production mutation or real enquiry.


## 2026-10-23 technical-interview validation result

Head e1a0dd8ed235b25ce4f94812b4569e438bdce35e passed [GSC recovery run 39919637360](https://github.com/satnamkhowal/je2/actions/runs/39919637360) and [communication/browser QA 39919637407](https://github.com/satnamkhowal/je2/actions/runs/39919637407). The initial run correctly caught the missing trailing-slash canonical response; the exact GET/HEAD 301 correction passed Apache/PHP routing, rendered-page checks, JavaScript example tests and responsive layouts at 360/768/1280px. This validates the review branch only; production is unchanged.

## 2026-10-23 exact data-analytics index alias checkpoint

Fresh direct GET returned 404 for saved GSC 404/performance URL `/data-analytics-course-in-jaipur/index.html`; matching canonical `/data-analytics-course-jaipur` returned 200. Add one exact GET/HEAD redirect to the same course. Do not create duplicate content or a city doorway. Query preservation, HEAD parity and POST non-redirect behavior remain covered by the generic alias suite.

Only this inventory row becomes redirect; historical flags remain true/false/true. Totals: 27 learning resources + hub, 71 exact aliases, 1,255 pending-review rows and 32 existing_live. Current main a692856dd40a29c240872cdec32b0d7e55af9202 and PR #3 a058909d38f0c8710c581f10b308c0b8c0641ec0 remain untouched. No fresh GSC pull, merge, deployment, production mutation or real enquiry.


## 2026-10-23 CI mirror-timeout follow-up

Data-analytics index alias [run 39956017812](https://github.com/satnamkhowal/je2/actions/runs/39956017812) was cancelled by the 15-minute job limit while `playwright install --with-deps chromium` was still downloading font packages from a slow Ubuntu mirror. Apache/PHP routing, the 71-alias contract, rendered HTML and all lesson example tests had already passed; communication/browser QA 39956017857 also passed. This was not treated as a successful full run.

Increase only the GSC job timeout to 30 minutes and rerun the same coverage; do not skip responsive checks. The recovery content, redirects and inventory counts are unchanged. No production or GSC mutation.


## 2026-10-24 exact Java programming course alias checkpoint

Fresh direct GET returned 404 for performance-evidence URL `/java-programming-course-in-jaipur/`; matching canonical `/java-programming-course-jaipur` returned 200 and has a repository PHP page. Add one exact GET/HEAD same-course redirect. Do not create a duplicate Jaipur doorway page. Historical inventory flags remain false/false/true because this was not one of the saved GSC 404 examples.

Query preservation, HEAD parity and POST non-redirect behavior remain covered by the generic alias suite. Only this inventory row becomes redirect. Totals: 27 learning resources + hub, 72 exact aliases, 1,254 pending-review rows and 32 existing_live.

Branch started this checkpoint at cd63d7e5b44f1b73924eeee31fb063576925c3f9. Main a692856dd40a29c240872cdec32b0d7e55af9202 and PR #3 2eba956de5e512314460b48aebacd42c2cf2cae1 remain untouched. Previous exact-head CI could not obtain a GitHub runner; validate this new head before further edits. No fresh GSC pull, merge, deployment, production mutation or real enquiry.
