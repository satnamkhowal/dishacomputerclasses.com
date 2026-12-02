# NPE guide image production queue — 2026-10-21

This is a page-specific audit for the `java-nullpointerexception-debugging` guide. It follows `docs/IMAGE-PRODUCTION-WORKFLOW.md` and does not mark a prompt or audit as a produced image.

## Evidence checked

- Target branch: `fix/npe-lab-locale-20261018` (stacked PR #10).
- The custom-post record currently renders `assets/images/blog/2.jpg`.
- Current file: JPEG, 315 × 216 px, 21,712 bytes, blob `c0c4361ea292139cabdb2d92e000c40a21bd31d0`.
- Visual audit: generic classroom/exam photograph with students; it does not explain Java debugging, stack traces, null contracts, breakpoints, or object flow.
- The repository does not establish the photograph's source/licence in the reviewed page record.
- The same post record already declares the intended filename `java-nullpointerexception-debugging-disha-computer-classes.webp` and a debugging-focused hero concept, but no matching asset is present in the reviewed branch.
- The current image loads, so this is not a broken-image P0. It is a relevance, provenance, resolution, and accessibility production gap for an unpublished PR page.

## Queue

| ID | Priority | Page URL/Path | Page Intent | Target Section | Current Image | Required Image | Exact Filename | ALT Text | Generation Prompt | Status | Commit |
|---|---|---|---|---|---|---|---|---|---|---|---|
| JE-IMG-NPE-001 | P3-BLOG | `/blogs/post?slug=java-nullpointerexception-debugging` | Teach a reproducible Java NullPointerException diagnosis workflow | Featured/hero image | `assets/images/blog/2.jpg` — generic classroom photo, 315 × 216 JPEG | Original 1200 × 675 WebP debugging illustration: code-editor frame, highlighted failure point, breakpoint, null-reference/object-flow nodes; no people, monuments, logos, claims, fabricated console output, or decorative text | `java-nullpointerexception-debugging-disha-computer-classes.webp` | Java debugging workflow for finding and fixing a NullPointerException | Create a clean professional 16:9 educational illustration for Disha Computer Classes' Java backend guide. Show an abstract code-editor panel, one highlighted fault line, a breakpoint marker, and a simple object-reference flow that ends at a null node. Use restrained navy, teal, amber and off-white; strong contrast; generous safe margins for mobile crops. Do not include people, faces, monuments, company logos, outcome claims, fake terminal output, illegible code, or decorative words. No text is required. | QA — asset integrated; automated checks passed; rendered-page manual pixel review pending | `6375f376b16dcd0295ea38bf1afed39415566a79` |

## Acceptance gate before changing the page reference

1. Produce the exact 1200 × 675 WebP file and retain source/licensing notes.
2. Check the asset at full size and at mobile crop; reject illegible pseudo-code, stray text, logos, faces, and misleading UI.
3. Confirm descriptive ALT text and explicit width/height in the rendered page.
4. Change the post's `image` field only in the same commit that adds the verified asset.
5. Run PHP syntax, custom-post registry, HTML/rendering, canonical, and link/image checks.
6. Capture desktop and mobile screenshots. A successful workflow alone is not visual approval if its artifact upload failed.
7. Keep status `PLANNED` until the actual asset commit exists; use `DONE` only after the page reference and visual QA pass.


## Generated asset evidence — 2026-10-21

- Built-in image generation produced one original 16:9 debugging illustration from the reviewed queue prompt.
- Final repository format: WebP, 1200 × 675 px, 20,026 bytes.
- SHA-256: `29cd89e5762a6f25854cd4705ead9ac20d562a960fe647ff49b6fe447ecce13b`.
- Visual inspection at final resolution: clear code-editor fault highlight, breakpoint and null-reference flow; no people, faces, logos, rankings, prices, outcomes, testimonials, certification claims, watermark or decorative headline.
- The small literal `null` state is technically meaningful, not a performance or outcome claim.
- Repository fetch verified the WebP blob and the page reference at implementation commit `6375f376b16dcd0295ea38bf1afed39415566a79`.
- [NPE lab validation run 39605822264](https://github.com/satnamkhowal/je2/actions/runs/39605822264), job `119241614579`, completed successfully: PHP lint, static/rendered contracts, downloaded Java in default and Turkish locales, four local course/enquiry GETs, and NPE plus unchanged-roadmap browser checks at 360/768/1280 px.
- Status remains `QA`, not `DONE`: the asset itself was inspected at final resolution, but manual pixel review of the rendered page and physical-device review remain pending.
