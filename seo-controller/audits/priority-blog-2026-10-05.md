# Existing Java NullPointerException guide refresh — 2026-10-05

Status: REVIEW. Not merged, deployed or production-verified.
Branch: content/npe-debugging-lab-20261005
Decision: improve the existing java-nullpointerexception-debugging-guide intent. No new article or URL.

Changes:
- Added a self-contained null-contract debugging lab and downloadable Java source.
- Preserved the existing article layout, publication date, canonical query URL and hero.
- Added optional modification-date schema/display support; older generated posts fall back to their publication date.
- Added a direct enquiry link alongside the existing Java course link.
- Updated both local content registries instead of creating a second intent record.

Checks:
- Current main 5cef6cfbd2ea451f29419d0678099a83361f69fe inspected; its latest change is a separate image-workflow document.
- No open pull requests, AGENTS.md or task-board file found in the inspected repository state.
- Existing registry collision confirmed and resolved by UPDATE, not CREATE.
- All internal targets exist in the current repository tree: Core Java, Spring Boot, Java Full Stack, enquiry and the new downloadable source path.
- Article insertion marker, metadata fields, CTA target, registry IDs and HTML heading/code-block counts checked.
- Java source has deterministic checks for complete data, missing address, blank city and a required null student.
- Java runtime/compiler is unavailable in this environment, so compilation and execution remain pending.
- PHP CLI is unavailable, so PHP lint, template rendering and mobile visual QA remain pending.

Sources verified 2026-10-05:
- https://docs.oracle.com/en/java/javase/26/docs/api/java.base/java/lang/NullPointerException.html
- https://docs.oracle.com/en/java/javase/26/docs/api/java.base/java/util/Objects.html

Before merge:
Compile and run resources/java/NullPointerDebuggingLab.java; PHP-lint custom-posts.php and post.php; render this guide plus an unchanged generated guide; verify mobile code overflow, the download, course links and enquiry destination. Keep the PR draft until these checks pass.
