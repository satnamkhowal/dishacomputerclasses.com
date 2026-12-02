# Disha Computer Classes migration center

This directory is the central migration record for content moved from satnamkhowal/jaipur-engieneers into satnamkhowal/je2.

## Source branches checked
- main — large legacy HTML/SEO export with 1000+ root items
- content/news-factory-20261019-1410 — AWS research-credit SEO draft
- design/ui-refresh-20261014 — UI preview, SEO audit, course briefs and planning documents
- graphics/course-assets-20261014 — asset manifests only; binary ZIP was not present on GitHub

## Migrated into je2/main
- Refreshed Jaipur SEO landing pages for Data Science, AI, AWS, Java, Python, DevOps, Cyber Security, Machine Learning, Digital Marketing and Data Analytics
- Refreshed evergreen articles for AWS vs Azure, DSA, debugging, coding logic and technical interview preparation
- AWS research-credit guide, kept explicitly as a draft requiring review
- SEO planning documents, course briefs, calendar, backlog and asset inventory under docs/seo-planning/
- Sitemap entries for the migrated SEO pages

## Safety status
The source repository has NOT been deleted. The remaining legacy export is not mirrored wholesale because it contains duplicate, outdated and potentially conflicting routes. Do not delete the source until the remaining pages have been intentionally reviewed or archived elsewhere.

## Central workflow
1. Keep production application code at the repository root.
2. Keep migration records and editorial drafts under docs/seo-planning/ and this directory.
3. Add only reviewed SEO pages to the root; do not bulk-copy scraped folders or technical leftovers.
4. Verify links, canonical URLs, sitemap entries and rendering before publishing.