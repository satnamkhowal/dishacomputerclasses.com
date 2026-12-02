# Disha Computer Classes P0/P1 audit — 2026-10-17

Owner: ACCOUNT-1 / dishacomputerclassespvtltd@gmail.com (user-designated role; ChatGPT email not independently verified).
Connected GitHub identity: satnamkhowal; je2 reports admin/maintain/push/pull.
Baseline main: 797f72c73917130474325e892b9c1122005e9652.
Scope: complete recursive path inventory (1,386 entries; not truncated), selected shared templates/configuration, existing ownership documentation and sampled live HTTP/HTML. This is not a full code/security/mobile audit.

## Source and deployment
- Canonical repository confirmed by seo-controller/BRAND-AUTHORITY.md: satnamkhowal/je2.
- Default branch main; exact production branch and deployed SHA remain UNVERIFIED.
- README-INSTALL.md describes uploading repository to Hostinger web root and hosting-only database/mail configuration.
- No GitHub Actions workflows/deployment manifest found in recursive main path inventory. Workflow API read rejected by connector.
- Live robots and sitemap match main after ignoring final whitespace. This supports content consistency, not proof of deployed commit.
- Seven branches found. PR #2 owns NPE lab; PR #3 owns canonical redirects. Neither was changed/merged.
- seo/continuous-growth-20261016 is one documentation-only commit ahead of main; read and preserved its backlog.
- Existing network controller: satnamkhowal/all-domains/education-seo-controller. Java/backend remains Disha Computer Classes' assigned authority lane.

## Live read-only checks
GET 200: /, /robots.txt, /sitemap.xml, /enquiry, /java-courses-jaipur,
/python-programming-course-jaipur, /full-stack-development-course-jaipur,
/data-analytics-course-jaipur, /artificial-intelligence-course-jaipur,
/cloud-computing-course-jaipur, /cyber-security-course-jaipur,
/software-testing-course-jaipur.
Unknown /nonexistent-audit-20261017 correctly returns 404.
All ten sampled public HTML pages have one H1 and one matching HTTPS non-www canonical.
JSON-LD parses on each sampled public page (2–5 blocks); parsing does not establish rich-result eligibility or factual accuracy.
Live sitemap is valid XML with 130 distinct URLs. Full URL crawl/indexing validation remains pending.
Robots permits public crawling, disallows /admin/, and references canonical sitemap.
No observed X-Robots-Tag on sampled public URLs; homepage explicitly index,follow.
The HTTP 404 page has no canonical; no false 200 observed.
No real leads submitted, email sent, analytics settings changed, or account ownership inferred from public pages.

## Findings and backlog
| ID | Priority | Finding / task | Owner | Status / next action |
|---|---|---|---|---|
| JE-A1-001 | P0 | Plaintext database/SMTP/admin credentials in tracked config/app.php | ACCOUNT-1 coordinator | Blocked hosting access: rotate affected credentials, move runtime configuration outside tracked source, then validate actual lead/admin flows. Do not simply delete values and break production. Never copy values into reports. |
| JE-A1-002 | P0 | Production branch/deployment SHA not proven | ACCOUNT-1 coordinator | Verify Hostinger deployment binding and record deployed SHA before production integration. |
| JE-A1-003 | P0 | Generic enquiry course field is readonly and fixed to Course Enquiry | ACCOUNT-1 | Fix prepared in this PR: editable required course on enquiry page; retain readonly context on other general pages. |
| JE-A1-004 | P0 | www/index canonical consolidation | Existing PR #3 owner | Reserved: validate existing PR, Apache rules and redirects; do not duplicate. |
| JE-A1-005 | P1 | Search Console / GA4 / GBP access unavailable to this run | ACCOUNT-1 coordinator | Verify a connected authorized data source before metrics or external updates. |
| JE-A1-006 | P1 | Java URL overlap and local identity | ACCOUNT-1 coordinator | Continue existing network queue: compare Java hub, programming and legacy course routes; verify NAP against actual GBP. |
| JE-A1-007 | P1 | Existing NPE lab | Existing PR #2 owner | Reserved: Java/PHP runtime, unchanged-post regression and mobile validation; resolve conflict. |
| JE-A1-008 | P1 | Course facts and enquiry delivery | ACCOUNT-1 coordinator | Verify fees/duration/faculty/mode and approved test-lead delivery in hosting environment. |
| JE-A1-009 | P2 | Missing commercial pages | ACCOUNT-1 coordinator | Inventory existing pages first; sampled requested course categories already exist. Add only genuine gaps after keyword ownership check. |
| JE-A1-010 | P3 | Original Java content calendar | ACCOUNT-1 coordinator | Draft sequence below; research/runtime review before publication. |
| JE-A1-011 | P4 | GBP/citations/social | ACCOUNT-1 coordinator | Verify permissions and official NAP; prepare derivatives from approved evidence. No external posts published. |

## Original editorial queue (proposed, not published)
1. Refresh existing Java NPE lab via PR #2; do not create competing article.
2. Original JDBC transaction rollback exercise; runnable Java/SQL example and expected output.
3. Spring Boot validation and error-response lab with passing/failing request cases.
4. Java backend capstone review checklist covering persistence, tests and deployment.
Each requires existing-content and network keyword-registry checks, official technical sources, tested code, and useful links to current Java owner pages. Schedule publication only after these checks and course facts are confirmed.

## Implemented change and validation
general-page-quick.php: add exact enquiry-page flag; editable blank course field with example, required and 180-character limit only on enquiry.php. Other general pages preserve their existing title and readonly attribute.
Form action lead-submit, POST method, field name course, source/name/phone/email fields remain unchanged.
lead-submit.php inspected: course is already accepted and cleaned to 180 characters.
Static before/after checks passed. PHP CLI unavailable; PHP runtime/render/mobile and actual delivery checks remain outstanding, so PR is draft.
No merge or deployment performed. No GSC clicks/impressions/CTR/position or GA4 conversions available.
