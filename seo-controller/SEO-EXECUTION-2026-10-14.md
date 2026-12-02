# Disha Computer Classes — SEO execution checkpoint
Date: 2026-10-14
Canonical repository: `satnamkhowal/je2`
Canonical domain: `https://dishacomputerclasses.com/`
Status: code changes proposed for review; no Google ranking, Search Console, GBP, or production deployment has been verified.

## Goal and priority
Build qualified organic leads for **Java course in Jaipur**, **Core Java course in Jaipur**, **Spring Boot course in Jaipur**, **Java Full Stack course in Jaipur** and related backend development intent. Keep full stack, Python, analytics and other current catalog pages useful, but respect the existing `seo-controller/BRAND-AUTHORITY.md` instruction to keep the main authority cluster Java rather than producing overlapping generic keyword pages across brands.

No guarantee of #1 rankings: measure improvements against fixed keyword sets, target pages, organic clicks, conversion rate and Google Business Profile interactions.

## Evidence reviewed on 2026-10-14
- Search results show clean URLs as well as historical `.php` and `/index` URLs. The repository already has a `.php` 301 rule; whether all indexed legacy variants have been re-crawled remains to be verified using Search Console and HTTP headers.
- Existing `.htaccess` did not explicitly redirect `www.dishacomputerclasses.com` to the non-www canonical used by `head.php`, the public business configuration and sitemap.
- The legacy `.php` search result showed an obsolete phone and contact email, whereas `config/business.php` defines +91 70146 92039 and listings@dishacomputerclasses.com; assess whether older files are still deployed, indexed, cached or otherwise reachable.
- Sitemap, robots.txt, LocalBusiness/EducationalOrganization, Course, BreadcrumbList and WebSite schema already exist. Validate actual production responses before changing these further.
- Some extra course pages rely on generic repeated content such as "guided mini project" and non-specific career roles. Replace only when a trainer can supply accurate modules, projects and outcomes.
- Site search visibility does not establish rank, Search Console ownership, local 3-pack placement, actual indexing coverage or Core Web Vitals.

- A public local-business result titled **Disha Computer Classes** surfaced at **16-7, Manav Ashram Colony, Tonk Phatak, Jaipur 302018**, with 24-hour hours, while the website and a recent third-party listing cite **122/228, Indra Path, Mansarovar 302020**. This could be a separate business, an old branch or a stale listing: investigate in GBP before requesting a merge, removal or address edit. Do **not** overwrite an unrelated verified profile.
- A 2026-10-09 FreeListingIndia entry matches the Mansarovar website NAP (+91 70146 92039), offering one discoverable citation to validate against business records.

## Phase 1 — Technical and Local SEO (P0)
1. **[Code prepared]** Consolidate GET/HEAD `www` traffic to `https://dishacomputerclasses.com` and `/index` to `/`. Keep form POST requests untouched.
2. **[Existing]** Retain extensionless canonical URL rules, clean canonical tags and clean-URL sitemap; verify old `.php` URL 301 behavior after deployment.
3. **[Deploy verification]** Test 301 redirect chains, 200 canonical pages, response canonical tags, robots.txt, sitemap 200/XML validity and absence of server errors. Use `tests/seo-canonical-smoke.sh`.
4. **[Access required]** Verify Search Console domain property; submit `https://dishacomputerclasses.com/sitemap.xml`; inspect canonical selected by Google and important Page Indexing failures; capture 28-day baseline data.
5. **[Business confirmation required]** Confirm exact public address, phone, hours and business history against real documents and GBP. Do not change the 1996 claim, hours or reviews without proof. Align all live page versions and directories.
6. **[Access required]** Audit GBP category, services, photos, offers, Q&A, genuine reviews and Maps landing URL; do not create fake reviews or keyword-stuffed business names.
7. **[Measurement]** Check Lighthouse/PageSpeed field data for mobile LCP, INP, CLS, image sizes, caching, CSS/JS and form flow.

## Phase 2 — On-page authority (P1)
- Map each **one intent → one canonical landing URL** in `KEYWORD-TARGETS-2026-10.csv`.
- Upgrade Java landing pages with unique real syllabus, duration and fees **only if verified**, batch modalities, practical exercises, realistic roles, trainer credentials and real project evidence.
- Make the Java hub link contextually to Core Java → Advanced Java → JDBC → Spring Boot → Hibernate/JPA → APIs → Java Full Stack and back. Add meaningful natural anchors, not sitewide repeated exact-match anchors.
- Review templates for precise page titles/descriptions, true H1, accessible navigation and descriptive image alt text without stuffing. Preserve existing Course/Breadcrumb schema; verify JSON-LD with Google's Rich Results Test. Avoid unsupported review aggregate/rating schema.

## Phase 3 — Content & digital PR (P1/P2)
Editorial order, avoiding any duplicated content/intent already in CONTENT-REGISTRY and the other brand's network registry:
1. A practical "Core Java learning roadmap for beginners in Jaipur" linked to the Core Java money page.
2. "Core Java vs Advanced Java vs Spring Boot" with a verifiable technology distinction and simple code examples.
3. "Spring Boot REST API sample project: dependencies, architecture and interview questions" using an original runnable example.
4. "Java Full Stack project ideas with database schema and deployment checklist" supported by code and screenshots.
5. A local student FAQ and training-location article featuring only genuine classroom details.

For each piece: check existing content; add original code and screenshots; record author/reviewer and date; 2–4 relevant internal links; one original WebP illustration with useful alt text; one GBP/social adaptation; add sitemap/canonical entry when published.

Earn relevant links through local colleges, technical workshops, community projects and genuinely useful guest resources. No paid spam link schemes, private blog networks or fabricated directory citations.

## 30-day milestones and KPI baseline
- Days 1–3: redirect + identity + crawl validation; GSC and GBP access; page index coverage baseline.
- Days 4–10: Java hub and highest-value course pages improved using actual course details, verify mobile CWV.
- Days 11–20: publish 3 original Java technical resources and supporting media after editorial checks; GBP photo/service update.
- Days 21–30: publish 2 more resources, expand verified local citations, review GSC queries, title CTR, lead conversions and internal-link crawl.
- KPI columns: date; query; target URL; search impressions; clicks; CTR; average position; leads; conversion rate; GBP calls/directions; indexing/redirect errors.
- Source of truth for search positions is Search Console query/page reports. Search rankings vary by device, location and intent.

## Sources
- Google canonicalization: https://developers.google.com/search/docs/crawling-indexing/consolidate-duplicate-urls
- Google LocalBusiness data: https://developers.google.com/search/docs/appearance/structured-data/local-business
- GBP local ranking: https://support.google.com/business/answer/7091
- Helpful content: https://developers.google.com/search/docs/fundamentals/creating-helpful-content
- Image SEO: https://developers.google.com/search/docs/appearance/google-images
