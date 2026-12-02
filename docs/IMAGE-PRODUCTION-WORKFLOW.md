# Image Production Workflow

Updated: 2026-10-08
Status: ACTIVE
Repository: satnamkhowal/je2
Website: dishacomputerclasses.com
Brand: Disha Computer Classes
Authority: Java and Backend Development education

## Purpose

This is the repository-local source of truth for image auditing, image-generation prompts, placement, QA and completion status. Continue image work from this file instead of relying on chat history.

## Non-negotiable image rules

- Audit before generating. Reuse a good existing asset instead of creating duplicates.
- Never generate an image only because a prompt row exists. First verify that the destination page exists, is canonical/current, and actually needs the image.
- Default website hero/featured format: 1200x675, 16:9, high-quality WebP.
- Preserve quality. Do not downscale or over-compress a good source.
- Default to no AI-generated human faces or characters. Prefer clean editorial visuals, vectors, icons, diagrams, product/interface views, approved real photos, architecture/location imagery or subject-relevant objects.
- Keep baked-in text minimal: ideally 0-7 words. Page headings belong in HTML.
- Use the official logo only when the repository contains an approved source. Do not redraw, recolor, stretch or distort it.
- No fake rankings, guarantees, salaries, prices, placements, reviews, certifications, partnerships or unsupported claims.
- Image must match the actual page topic and container. Inspect the page before designing.
- Use SEO filename pattern: descriptive-topic-disha-computer-classes.webp.
- Use useful natural ALT text. Do not keyword-stuff.
- Do not replace a ranking/current image unless the replacement is clearly better and page-safe.

## Priority order

1. P0-BROKEN: page actively references a missing image.
2. P0-MONEY: homepage and primary commercial/authority pages missing a strong hero/feature image.
3. P1-COMMERCIAL: course/service/location/category pages.
4. P2-SUPPORT: supporting authority pages, landing pages and evergreen guides.
5. P3-BLOG: article featured images only after the article/page exists or is being published.
6. P4-SOCIAL: GBP/social images after website-critical work.

## Required queue fields

Keep each task in a repo-local Markdown table or CSV with:
ID, Priority, Page URL/Path, Page Intent, Target Section, Current Image, Required Image, Exact Filename, ALT Text, Generation Prompt, Status, Commit.

Statuses: AUDIT, PLANNED, GENERATING, READY, INTEGRATED, QA, DONE, SKIP-DUPLICATE, BLOCKED-PAGE-MISSING.

## Execution loop

1. Read this file and any existing image queue/registry in the repo.
2. Sync/inspect the current default branch without overwriting unrelated work.
3. Audit image references on high-value pages first.
4. Check whether referenced local files actually exist.
5. Check for placeholder, generic, duplicate, remote-hotlinked, low-quality or wrong-brand images.
6. Add/update queue rows before generation.
7. Select exactly one highest-priority actionable row.
8. Inspect its real page layout and existing brand assets/logo.
9. Write a subject-specific prompt that describes the visual concept, composition and restrictions; do not put unverifiable claims in the image.
10. Generate one strong final image. Avoid unnecessary variants unless the first output fails the brief.
11. Save/export as high-quality WebP using the exact queue filename in the correct existing asset directory.
12. Integrate it at the required page section. For above-the-fold hero images, use appropriate eager/high-priority loading; for below-the-fold images, lazy-load where suitable. Add width/height when practical to reduce layout shift.
13. Verify desktop and mobile crop, readability, image loading, alt text, path correctness and no CLS/regression.
14. Update the queue status to DONE and record the commit SHA/message.
15. Commit and push only the focused image work.
16. Continue with the next highest-priority actionable row.

## Prompt template

Create a high-quality 16:9 website image for Disha Computer Classes (dishacomputerclasses.com) for the page "[PAGE TITLE / INTENT]". The visual must communicate "[CORE CONCEPT]" immediately at thumbnail size and fit the actual target section "[SECTION / CONTAINER]". Use a clean professional composition aligned with the site's existing brand colors and visual language. Prefer subject-relevant objects, diagrams, interface/device elements, architecture/location imagery, icons or approved real photos. Do not use AI-generated human faces/characters by default. Keep readable text to 0-7 words maximum; do not generate fake code, fake reviews, fake certificates, fake rankings, fake partner logos, watermarks or unsupported claims. If the official logo is used, keep it unchanged. Output at least 1200x675, preserve high quality, export WebP, and use the exact filename "[SEO-FILENAME].webp".

## Autonomous continuation instruction

Continue image production without asking for approval on every image. Repository truth wins over copied prompts. If a queued page does not exist, mark BLOCKED-PAGE-MISSING and move to the next actionable item. If a suitable image already exists, mark SKIP-DUPLICATE. Never create thousands of unused images ahead of their destination pages.

## QA checklist

- Correct brand and page intent
- Destination page exists and is current/canonical
- Image path exists and loads
- 16:9 1200x675 WebP for standard hero/featured image
- High quality preserved
- No AI human/character by default
- Minimal/no baked-in text
- No fake or unsupported claims
- SEO filename and natural ALT
- Correct crop on desktop/mobile
- No broken layout or material CLS
- Queue/status updated
- Focused commit pushed
