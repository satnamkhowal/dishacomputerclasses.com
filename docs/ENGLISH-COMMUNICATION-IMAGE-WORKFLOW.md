# Network Image Production Workflow — English, Communication & Interview Authority

Updated: 2026-10-04
Status: ACTIVE
Owner: Central SEO / Content / Design workflow

## Purpose

This file is the single execution queue for deciding **which brand gets which page image**, what the image should communicate, how it should be named, and when it is considered complete.

Do not create duplicate pages or duplicate visuals. Before implementation, check whether an equivalent URL already exists. If it exists, improve that URL and attach the image there instead of creating a competing page.

## Authority guardrails

- **Groot Academy** = primary commercial authority for Spoken English, English Speaking, English Communication, Interview Preparation, Placement Skills, Professional Communication and Soft Skills.
- **Forsk Coding School** = communication/interview skills only when tightly connected to programmers, coding students and tech placements.
- **Disha Computer Classes** = communication/interview skills only when tightly connected to Java/backend/developer careers.
- **Clever Ape Academy** = communication/interview skills only when tightly connected to digital marketing, client communication and marketing careers.
- **Best Data Science Institute** = communication/interview skills only when tightly connected to data science, analytics, AI and project presentation.
- **Mango Engineers** = communication/interview skills only when tightly connected to engineering students, industrial/project training and placement readiness.
- **CadMate India** = communication/interview skills only when tightly connected to CAD/BIM/design engineering interviews, portfolio presentation and workplace communication.
- **College in Jaipur** = informational career-readiness guides only. Do not compete with Groot Academy commercial course pages.

## Global image rules

1. Primary website image: **1200x675, 16:9, WebP, high quality**.
2. Do not reduce source quality. Keep the master image at 1200x675 or higher.
3. Default to **no AI-generated human faces/characters**. Prefer clean vector/icon/diagram/device/interface/typographic compositions or real approved photos.
4. Keep text minimal. Target 0–7 words on the image. The page heading belongs in HTML, not baked into the graphic.
5. Use the official brand logo unchanged. Do not redraw, recolor, stretch or distort it.
6. No fake rankings, salaries, placements, certifications, partner logos, reviews, prices or guarantees.
7. Use brand-matched colors, but keep backgrounds clean and readable.
8. One strong final hero/feature image per page first. Add secondary images only when the page layout clearly needs them.
9. Every image must have a unique SEO filename, descriptive ALT text and a mapped destination URL.
10. Before generating: inspect the destination page/theme so composition fits the actual image container.

## Status values

- `PLANNED` — mapped but not generated.
- `GENERATING` — worker has claimed it.
- `READY` — final WebP exists.
- `INTEGRATED` — image is placed on the page.
- `QA` — responsive/visual/alt/filename checks underway.
- `DONE` — integrated, checked, committed and no regression found.
- `SKIP-DUPLICATE` — equivalent page/image already covers the intent.

## Priority

- **P0** = primary money/authority pages.
- **P1** = supporting commercial / placement-intent pages.
- **P2** = domain-specific support pages.
- **P3** = informational guides.

## Master image queue

| Priority | Brand | Planned / Existing URL Intent | Image to Create | Visual Direction | SEO Filename | Status |
|---|---|---|---|---|---|---|
| P0 | Groot Academy | /spoken-english-course-jaipur | Spoken English hero | speech/conversation + confidence + classroom/communication icons, no AI person | spoken-english-course-jaipur-groot-academy.webp | PLANNED |
| P0 | Groot Academy | /english-speaking-course-jaipur | English Speaking hero | speaking practice, listening, vocabulary and fluency visual system | english-speaking-course-jaipur-groot-academy.webp | PLANNED |
| P0 | Groot Academy | /english-communication-course-jaipur | English Communication hero | communication flow, listening/speaking/writing/presentation icons | english-communication-course-jaipur-groot-academy.webp | PLANNED |
| P0 | Groot Academy | /interview-preparation-course-jaipur | Interview Preparation hero | interview desk/mic/question cards/checklist without fake human faces | interview-preparation-course-jaipur-groot-academy.webp | PLANNED |
| P1 | Groot Academy | /mock-interview-training-jaipur | Mock Interview hero | mock interview stages, scorecard, feedback loop | mock-interview-training-jaipur-groot-academy.webp | PLANNED |
| P1 | Groot Academy | /hr-interview-preparation-jaipur | HR Interview Preparation hero | HR questions, STAR method, confidence, feedback icons | hr-interview-preparation-jaipur-groot-academy.webp | PLANNED |
| P1 | Groot Academy | /business-english-course-jaipur | Business English hero | meeting, email, presentation, workplace vocabulary composition | business-english-course-jaipur-groot-academy.webp | PLANNED |
| P1 | Groot Academy | /professional-communication-course-jaipur | Professional Communication hero | workplace communication channels + presentation/email/call icons | professional-communication-course-jaipur-groot-academy.webp | PLANNED |
| P1 | Groot Academy | /public-speaking-course-jaipur | Public Speaking hero | podium/mic/audience/presentation shapes, no AI speaker | public-speaking-course-jaipur-groot-academy.webp | PLANNED |
| P1 | Groot Academy | /presentation-skills-course-jaipur | Presentation Skills hero | slide deck/chart/story flow visual | presentation-skills-course-jaipur-groot-academy.webp | PLANNED |
| P1 | Groot Academy | /personality-development-course-jaipur | Personality Development hero | confidence, communication, etiquette, goal-growth icon system | personality-development-course-jaipur-groot-academy.webp | PLANNED |
| P1 | Groot Academy | /soft-skills-course-jaipur | Soft Skills hero | teamwork, time management, communication, problem solving | soft-skills-course-jaipur-groot-academy.webp | PLANNED |
| P1 | Groot Academy | /group-discussion-training-jaipur | GD hero | discussion table/speech nodes/idea exchange | group-discussion-training-jaipur-groot-academy.webp | PLANNED |
| P1 | Groot Academy | /personal-interview-preparation-jaipur | PI hero | personal interview flow, preparation checklist, feedback | personal-interview-preparation-jaipur-groot-academy.webp | PLANNED |
| P1 | Groot Academy | /resume-writing-course-jaipur | Resume/CV hero | clean resume document + ATS/checklist icons | resume-writing-course-jaipur-groot-academy.webp | PLANNED |
| P1 | Groot Academy | /professional-email-writing-course | Email Writing hero | professional inbox/email structure/tone icons | professional-email-writing-course-groot-academy.webp | PLANNED |
| P0 | Groot Academy | /placement-preparation-course-jaipur | Placement Preparation hero | resume + aptitude + GD + interview + offer journey | placement-preparation-course-jaipur-groot-academy.webp | PLANNED |
| P2 | Forsk Coding School | /english-communication-for-programmers | Programmer Communication hero | code window + speech bubbles + standup/presentation icons | english-communication-for-programmers-forsk-coding-school.webp | PLANNED |
| P2 | Forsk Coding School | /technical-interview-communication | Technical Interview Communication hero | code/editor + system design + verbal explanation flow | technical-interview-communication-forsk-coding-school.webp | PLANNED |
| P1 | Forsk Coding School | /developer-interview-preparation-jaipur | Developer Interview Preparation hero | DSA/code/system design/interview checklist | developer-interview-preparation-jaipur-forsk-coding-school.webp | PLANNED |
| P2 | Forsk Coding School | /presentation-skills-for-tech-students | Tech Presentation hero | code-to-slide storytelling visual | presentation-skills-tech-students-forsk-coding-school.webp | PLANNED |
| P1 | Forsk Coding School | /placement-preparation-for-coding-students | Coding Placement hero | resume + coding test + interview pipeline | placement-preparation-coding-students-forsk-coding-school.webp | PLANNED |
| P1 | Disha Computer Classes | /java-interview-preparation-jaipur | Java Interview hero | Java/backend stack + Q&A/checklist, no fake logos beyond standard tech marks used safely | java-interview-preparation-jaipur-disha-computer-classes.webp | PLANNED |
| P2 | Disha Computer Classes | /technical-interview-communication-for-java-developers | Java Technical Communication hero | explain code/API/microservices/system design visually | technical-interview-communication-java-disha-computer-classes.webp | PLANNED |
| P2 | Disha Computer Classes | /backend-developer-interview-preparation-jaipur | Backend Interview hero | API/database/microservices/interview stages | backend-developer-interview-preparation-disha-computer-classes.webp | PLANNED |
| P2 | Disha Computer Classes | /placement-preparation-for-java-students | Java Placement hero | Java skills + resume + coding + interview journey | placement-preparation-java-students-disha-computer-classes.webp | PLANNED |
| P2 | Clever Ape Academy | /client-communication-for-digital-marketers | Client Communication hero | campaign dashboard + meeting/email/presentation icons | client-communication-digital-marketers-clever-ape-academy.webp | PLANNED |
| P2 | Clever Ape Academy | /digital-marketing-interview-preparation-jaipur | Marketing Interview hero | SEO/ads/social/analytics + interview checklist | digital-marketing-interview-preparation-jaipur-clever-ape-academy.webp | PLANNED |
| P2 | Clever Ape Academy | /presentation-skills-for-marketing-students | Marketing Presentation hero | campaign story + charts + pitch deck | presentation-skills-marketing-students-clever-ape-academy.webp | PLANNED |
| P2 | Best Data Science Institute | /data-science-interview-preparation-jaipur | Data Science Interview hero | Python/SQL/ML/case-study/interview pipeline | data-science-interview-preparation-jaipur-best-data-science-institute.webp | PLANNED |
| P2 | Best Data Science Institute | /data-analytics-interview-preparation-jaipur | Analytics Interview hero | SQL/Excel/Power BI/case questions visual | data-analytics-interview-preparation-jaipur-best-data-science-institute.webp | PLANNED |
| P2 | Best Data Science Institute | /presentation-skills-for-data-analysts | Data Presentation hero | dashboard -> insight -> story -> presentation flow | presentation-skills-data-analysts-best-data-science-institute.webp | PLANNED |
| P2 | Mango Engineers | /interview-preparation-for-engineering-students | Engineering Interview hero | technical project + resume + interview checklist | interview-preparation-engineering-students-mango-engineers.webp | PLANNED |
| P2 | Mango Engineers | /professional-communication-for-engineers | Engineer Communication hero | project report + meeting + presentation + email icons | professional-communication-engineers-mango-engineers.webp | PLANNED |
| P2 | Mango Engineers | /project-presentation-skills-for-engineering-students | Project Presentation hero | engineering project -> report -> slides -> viva | project-presentation-skills-engineering-students-mango-engineers.webp | PLANNED |
| P2 | CadMate India | /cad-bim-interview-preparation-jaipur | CAD/BIM Interview hero | CAD drawing + BIM model + interview checklist | cad-bim-interview-preparation-jaipur-cadmate-india.webp | PLANNED |
| P2 | CadMate India | /portfolio-presentation-skills-for-cad-designers | CAD Portfolio Presentation hero | drawing sheets + 3D model + portfolio deck | portfolio-presentation-skills-cad-designers-cadmate-india.webp | PLANNED |
| P2 | CadMate India | /professional-communication-for-design-engineers | Design Engineer Communication hero | drawing markup + email + meeting + presentation | professional-communication-design-engineers-cadmate-india.webp | PLANNED |
| P3 | College in Jaipur | /interview-preparation-guide-for-college-students | Informational interview guide hero | campus-to-career interview roadmap, neutral editorial visual | interview-preparation-guide-college-students-college-in-jaipur.webp | PLANNED |
| P3 | College in Jaipur | /resume-writing-guide-for-freshers | Informational resume guide hero | resume/ATS/checklist editorial visual | resume-writing-guide-freshers-college-in-jaipur.webp | PLANNED |
| P3 | College in Jaipur | /placement-preparation-guide | Informational placement guide hero | semester-to-placement roadmap | placement-preparation-guide-college-in-jaipur.webp | PLANNED |

## Worker execution order

1. Read this file and current repo's authority rule.
2. Pull the latest `main`.
3. Filter queue to the current brand.
4. Pick the highest-priority row with status `PLANNED`.
5. Confirm whether an equivalent live/repo page already exists.
6. If duplicate exists, map to the canonical page and mark `SKIP-DUPLICATE` or update the row.
7. Inspect the real page/theme/image container before designing.
8. Generate **one final 1200x675 WebP** matching the brand and page intent.
9. Use the exact SEO filename from the queue unless the canonical page requires a better equivalent slug.
10. Integrate into the page, add useful ALT text, width/height attributes where appropriate and lazy-load below-the-fold images.
11. Test desktop + mobile; check cropping, text legibility, CLS/layout shift, file loading and broken paths.
12. Update this row status to `DONE` only after integration and QA.
13. Commit with a focused message such as:
   - `feat(images): add spoken English hero for Groot Academy`
   - `feat(images): add developer interview visual for Forsk`
14. Do not regenerate completed images unless there is a documented visual/quality/SEO problem.

## Image composition templates

### Course / commercial page
- Brand logo small and untouched.
- Main subject illustration/icon composition on the right or center.
- 0–7 words maximum.
- Strong whitespace.
- No fake human/student.
- No unverifiable numbers.

### Interview / placement page
- Resume/checklist/question-card/process-flow visual.
- Use role-specific tools/icons only when directly relevant.
- Avoid generic “success” trophies and fake job-offer claims.

### Communication / speaking page
- Speech/listening/writing/presentation icon system.
- Avoid flags as the primary concept.
- Focus on practical communication, confidence and workplace/placement context.

### Informational guide
- Editorial/diagram style.
- No hard-sell CTA baked into the image.
- One clear concept matching the search intent.

## QA checklist

- [ ] Correct brand
- [ ] Correct destination URL
- [ ] Correct 1200x675 ratio
- [ ] WebP final
- [ ] High quality source preserved
- [ ] Official logo unchanged
- [ ] No AI human/face unless explicitly approved
- [ ] Minimal/no text
- [ ] No fake claims
- [ ] SEO filename correct
- [ ] ALT text relevant and natural
- [ ] Page responsive
- [ ] No broken path
- [ ] No layout shift introduced
- [ ] Status updated
- [ ] Commit pushed

## Reusable cross-account instruction

When working from another ChatGPT/account/agent, tell it to read `docs/ENGLISH-COMMUNICATION-IMAGE-WORKFLOW.md` from the current repository first, then continue the highest-priority pending item for that brand. Repository truth overrides copied prompts if the workflow has been updated more recently.
