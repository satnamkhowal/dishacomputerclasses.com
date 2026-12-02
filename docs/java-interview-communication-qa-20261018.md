# Java interview communication QA — 2026-10-18

Existing implementation: PR #9, content commit a3c0e7ef8831def9107213f2070b46672ab09c1c.
QA workflow commit: bd75da75ce17843f2068b180b7d44b8a61c0b6e4.
Branch: content/java-interview-communication-20261018.

## Executed evidence

- GitHub Actions run https://github.com/satnamkhowal/je2/actions/runs/39098955544 completed successfully.
- Job php-syntax (117591090754): PHP availability and syntax checks passed for java-interview-preparation-jaipur.php, course-page-quick.php and course-page-extra-template.php.
- Local YAML configuration checks passed: pull-request-only trigger, contents read permission, immutable checkout SHA, credentials not persisted, five-minute timeout and three bounded PHP lint targets.
- No cron, deployment, secrets access, package installation or live form submission is added.

## Remaining gates

PHP lint is not page rendering or functional QA. Keep PR #9 draft until the actual branch is rendered at mobile and desktop sizes, course metadata/schema and related links are inspected, and form behavior is checked without submitting a real lead. Coordinate with Account 1 and current open work before merge. After approved deployment, verify the public page contains the new English communication copy. Existing production URLs returning 200 are not deployment evidence for this branch.

Central status: satnamkhowal/all-domains/education-seo-controller/spoken-english-registry.json.

## Actual PHP output check — 2026-10-18

Added `check-communication-render.py` and extended the same bounded workflow, tested commit `b861d19735019349ee426366254716b4d5a95de7`. GitHub Actions run https://github.com/satnamkhowal/je2/actions/runs/39139066693 completed SUCCESS, including actual PHP execution with the repository's real course templates, header, footer, public business configuration and immediate dependencies. No stubs, package installs, server, network requests or lead submissions are used by the check.

Verified: no PHP stderr diagnostics; one H1/title; exact extensionless canonical; description includes English communication; no robots noindex; JSON-LD parses; exactly one Course with matching name, URL, description and provider; all eight communication modules; four related course links; unique enquiry/curriculum anchors; POST lead-submit form markup with required name/phone and matching course/source values. Local Python compilation passed and final PR changed-file list reviewed. Shared application files were read only, not edited.

Run from repository root with PHP and Python available: `python3 check-communication-render.py`. This is a server-side HTML contract test, not browser visual QA, image/CSS loading, Apache rewrite validation, lead delivery or full schema factual validation. Sparse checkout omits image assets, so conditional image behavior is outside this test. Existing shared-template claims (including establishment year) are not independently verified by it. Keep PR draft for mobile/desktop visual review and browser form behavior, Account 1 coordination, merge checks and production verification. No new course/blog or deployment claimed.
