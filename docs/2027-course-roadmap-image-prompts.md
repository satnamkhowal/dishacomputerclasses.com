# 2027 Course Roadmap Image Generation & Placement

Status: **PROMPTS ONLY — no roadmap image is produced, integrated or deployed by this document.**

This is a planning library, not a bulk-production queue. Do not generate one graphic per course automatically. First verify the destination page, its current image, the actual integration slot and a page-specific need under `docs/IMAGE-PRODUCTION-WORKFLOW.md`. Reuse a suitable existing asset and record `SKIP-DUPLICATE` when appropriate.

The current `career-roadmaps-2027.php` hub renders accessible HTML roadmap cards and does not contain a course-roadmap image slot. Do not create course-by-course assets for that hub until an integration owner defines and tests a real placement.

When one audited row is approved, keep the full-resolution original and export responsive WebP without degrading the master.

## Brand
Disha Computer Classes

## Visual direction
White, dark navy, and the EXACT EXISTING Disha Computer Classes orange CSS color, technical engineering grid, crisp diagrams, no AI-generated characters.

## Universal image-generation prompt

> Create an original premium 2027 technology-course learning-roadmap illustration for Disha Computer Classes. Subject: {COURSE_NAME}. Use a beautiful light/white premium education-site background. Six clear, connected visual milestones: foundations, core concepts, toolchain, real practice project, quality and portfolio, career readiness. Make the graphics subject-specific using these motifs: {TOPIC_MOTIFS}. White, dark navy, and the EXACT EXISTING Disha Computer Classes orange CSS color, technical engineering grid, crisp diagrams, no AI-generated characters.. Modern vector-like illustration, subtle soft shadows, aligned minimal cards, wide whitespace for a separate HTML heading and CTA. Absolutely NO text, letters, numbers, labels, imaginary certificates, brand logos, people, faces, watermarks or employer endorsements in the generated image. Landscape 16:9, high resolution, polished edges and attractive composition.

## One filled example

Course: Data Analytics

Motifs: Excel spreadsheet, SQL query editor, Power BI dashboard, Python notebook, insight chart

Add each motif naturally to the six connected milestones rather than making six identical generic icons.

## Topic-specific motifs to substitute

| Course | Graphic motifs |
|---|---|
| Python / Java / C / C++ / DSA | code editor, data structure, debugger, Git, unit test |
| MERN / MEAN / Full Stack / React / Node | frontend components, REST API, database, testing, deployment |
| AI / Machine Learning / Generative AI | dataset, notebook, model evaluation, responsible AI app, demo |
| Data Analytics / Excel / SQL / Power BI | source table, query, data cleaning, KPI dashboard, report |
| Cloud / AWS / Azure / DevOps | cloud network, container, CI/CD pipeline, observability |
| Cybersecurity / SOC / Ethical Hacking | authorized lab, network logs, defense, mitigation report |
| Software Testing / Selenium / Playwright | test cases, automated suite, CI, defect triage |
| Digital Marketing / SEO / Google Ads | audience, content, channel visuals, conversion analytics |
| UI/UX / Figma / Graphic Design | user research, wireframe, components, prototype |
| Android / Flutter / iOS | app screen flow, API, testing, device preview |
| CCNA / CCNP / Networking | routing topology, switching, diagnostics |
| Spoken English / Personality Development | conversation icons, waveforms, presentation, feedback |

## Production gate

Before generating any asset:

1. Confirm the destination page exists, is canonical/current and is an approved course page.
2. Audit its existing image and search the repository for a reusable asset.
3. Add a complete queue row with page, section, current image, exact filename, ALT, prompt and status.
4. Select one highest-priority actionable row; do not pre-generate an inventory for every course.
5. Keep the row at `PLANNED` until generation begins, `QA` until rendered desktop/mobile review passes, and `DONE` only after the real asset and page integration are verified.
6. Do not call this prompt library, a prompt row or a commit an image or deployment.

## Suggested placement — requires page audit

Course details may use a roadmap visual between `#overview` and `#curriculum` only after the shared-template impact is reviewed. A catalogue placement requires its own layout/performance audit. Keep the hero uncluttered.

## Production checklist

- Hero: 1200 x 675 px minimum (16:9); preserve 2400 x 1350 px master where available.
- Hub thumbnail: 640 x 360 px from the same approved master. Social square: separately composed 1080 x 1080 px.
- Store website images as assets/images/roadmaps-2027/{course-slug}-roadmap-2027.webp; keep original source assets separately.
- Preserve ORIGINAL logo from existing site assets; composite afterwards only when needed. Never redraw or recolor logo.
- Write 2027 into the visible HTML H1/H2, alt text, filename and accurate SEO description, not text baked into images.
- Use real accessible HTML for the six learning steps; alt text should describe the specific graphic.
- Do not invent learning durations, batches, ratings, faculty, guaranteed jobs, placements or certification claims.
- Do not mark generated prompts as already-generated images. Generate, optimize, publish and verify actual images separately.
- Inspect responsiveness, image dimensions, loading speed, 404s and visual consistency before claiming live completion.

## SEO image metadata example

Alt: {COURSE_NAME} learning roadmap for 2027 showing foundations, tools, project and career preparation at Disha Computer Classes.
Filename: {course-slug}-roadmap-2027.webp.