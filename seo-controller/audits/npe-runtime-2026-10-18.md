# NPE lab runtime validation — 2026-10-18
Base: PR #2 branch content/npe-debugging-lab-20261005 at 7379070764b8f5012e62dcdaa410667c1407ccca.
Current main observed: 2c65754f18bbed222e9e9b6bff1054feed2cd607.
Fix branch: fix/npe-lab-locale-20261018. No merge or deployment.

## Reproduced defect
OpenJDK 17.0.20 source-file launch is available even though no standalone javac command is on PATH.
Original source:
- java NullPointerDebuggingLab.java: exit 0, All null-contract checks passed.
- java -Duser.language=tr -Duser.country=TR NullPointerDebuggingLab.java: exit 1, Expected 'JAIPUR' but received 'JAİPUR'.
The default-locale uppercase conversion contradicted the lab's fixed expected output.

## Fix
Use Locale.ROOT for this deterministic learning exercise and explain the explicit locale decision in the article. This is not a universal recommendation for localized display names.
Add null-city and empty-city checks, supplementing complete data, missing address, whitespace-only city, and required-null-student exception/message.
Preserve original article intent, slug, publication metadata and all unrelated changes.

## Verification
Fixed source-file launch on OpenJDK 17.0.20:
- java NullPointerDebuggingLab.java: exit 0, All null-contract checks passed.
- java -Duser.language=tr -Duser.country=TR NullPointerDebuggingLab.java: exit 0, All null-contract checks passed.
Both executions compile/run through Java source-file launch. Separate javac invocation and JDK 26 execution were not performed.
Official reference checked 2026-10-18: https://docs.oracle.com/en/java/javase/17/docs/api/java.base/java/lang/String.html#toUpperCase(java.util.Locale)
Article snippet uses fully qualified java.util.Locale.ROOT, matching the downloadable program's imported Locale.ROOT.

## Remaining integration checks
PHP CLI unavailable: PHP lint/render and mobile QA for PR #2 remain outstanding. Verify download and enquiry/course links in the full site. Integrate this focused fix into #2 before #2 merges.
PR #3 canonical work remains separate; PR #6 recovery work has overlapping redirect concerns and must be reconciled before deployment. No claim of changed indexing or ranks.

## Executed stacked lab QA — 2026-10-19
Supersedes the PHP/render/download blocker above for PR #2 plus #10 as present on fix/npe-lab-locale-20261018, not PR #2 alone.
Tested implementation SHA: 9f0437f327b5f4c4ae3997b61ff1f3047dd02846.
Run https://github.com/satnamkhowal/je2/actions/runs/39184051064 and job 117842628806 SUCCESS; logs retrieved.

- PHP 8.3/Apache lint passed for blog templates/articles and shared head.
- Six Chromium rendered cases: custom NPE and unchanged generated Java roadmap, each at 360/768/1280px; HTTP 200, unique visible H1, no document horizontal overflow, no common PHP error text.
- Parsed BlogPosting JSON; preserved publication date 2026-09-24 and current modified-date 2026-10-05 for NPE; generated-post modified-date fallback equals publication. Visible metadata checked independently of CSS text-transform.
- At least 18 NPE code blocks present; overflowing code containers have auto/scroll overflow.
- Download link resolves to /resources/java/NullPointerDebuggingLab.java; downloaded bytes exactly match repository source. Downloaded Java source passes both default and tr_TR execution under Temurin Java 17 source-file mode.
- Core Java, Spring Boot, Java Full Stack and enquiry links resolve to isolated-server HTTP 200 following bounded same-origin redirects. No forms submitted.
- External browser requests/non-GET methods blocked; loopback server, read-only source mount, read-only checkout permissions; no live-site tests in CI.
Files: tests/npe-lab-browser.py and .github/workflows/npe-lab.yml. First two runs failed a test expectation because CSS uppercases rendered dates, not because dates were wrong; test corrected to semantic textContent. No website code/content changed in this batch.

Remaining: manual visual/physical-device review; separate javac/JDK26 coverage; reconcile #11 clean canonical changes with #2/#10 before integration, retaining latest main analytics and dateModified/enquiry additions. Existing Oct05 modified date was verified, not endorsed as current for later edits; update truthfully during editorial integration. PR #10 stays draft, unmerged and undeployed. No ranking or indexing claim.
