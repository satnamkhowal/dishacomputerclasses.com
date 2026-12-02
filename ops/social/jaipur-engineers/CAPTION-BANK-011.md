# Disha Computer Classes — Caption Bank 011

Prepared: 2026-10-20
IDs: JE-SOC-087–094

Educational content only. No placement, salary, rating, hiring-partner, testimonial or guaranteed-outcome claims.

## JE-SOC-087 — API rate limits and retry backoff
**LinkedIn:** When an API says “too many requests,” retrying immediately in a tight loop can make the problem worse. A resilient client should respect the API’s documented rate-limit signals, use bounded retry/backoff where appropriate, and avoid assuming every failed request is safe to repeat. Add jitter when many clients may retry together, and log enough context to understand repeated failures. #APIDesign #BackendDevelopment #WebDevelopment #dishacomputerclasses

**Facebook / Instagram:** API पर rate limit hit हो गई? तुरंत loop में retry करना solution नहीं है. Documented limit signals पढ़ें, bounded backoff रखें, retry-safe operation verify करें और repeated retries को log करें. #APITips #Backend #dishacomputerclasses

## JE-SOC-088 — Excel data-model relationships
**LinkedIn:** A dashboard becomes easier to reason about when tables have clear roles and relationships. Instead of forcing every field into one giant sheet, separate entities such as Date, Product and Sales, identify the intended grain, then validate relationship direction and key uniqueness. The model should reflect the questions you need to answer—not just how the source files arrived. #Excel #DataModel #DataAnalytics #dishacomputerclasses

**Facebook / Instagram:** Excel/Data Model tip: हर field को एक giant table में डालना जरूरी नहीं. पहले grain समझें, फिर Date/Product/Sales जैसी table roles और keys define करें, relationship validate करें. #ExcelTips #DataAnalytics #dishacomputerclasses

## JE-SOC-089 — Java Optional: useful boundary, poor decoration
**LinkedIn:** Java `Optional` is useful when an API intentionally represents “a value may be absent,” but wrapping every field, parameter or collection in Optional does not automatically improve design. Prefer clear method contracts, avoid calling `get()` without establishing presence, and choose operations such as `map`, `orElseGet` or `ifPresent` when they express the intent cleanly. #Java #Programming #SoftwareDesign #dishacomputerclasses

**Facebook / Instagram:** Java `Optional` का मतलब “हर variable को Optional बना दो” नहीं है. इसे absence को clearly model करने के लिए use करें, blind `get()` से बचें और method contract साफ रखें. #JavaTips #Programming #dishacomputerclasses

## JE-SOC-090 — CSS stacking contexts and z-index
**LinkedIn:** A huge `z-index` does not guarantee an element will appear above everything. Stacking contexts create local layering groups, so a child can be trapped below another context even with a large z-index. When overlays behave strangely, inspect which ancestors create stacking contexts, then simplify the layer structure before escalating numbers. #CSS #FrontendDevelopment #WebDevelopment #dishacomputerclasses

**Facebook / Instagram:** `z-index: 999999` फिर भी modal पीछे है? Problem number नहीं, stacking context हो सकती है. Parent layers inspect करें और layer structure simplify करें. #CSSTips #Frontend #dishacomputerclasses

## JE-SOC-091 — SQL transaction isolation: reason about concurrency
**LinkedIn:** Transactions are not only about COMMIT and ROLLBACK; concurrent transactions can observe data differently depending on the database and isolation level. Learn the concepts through scenarios: one transaction reads while another updates, two writers compete, or a range changes during a workflow. Then check your specific database documentation instead of assuming one universal behavior. #SQL #Databases #BackendDevelopment #dishacomputerclasses

**Facebook / Instagram:** SQL transactions सीखते समय सिर्फ COMMIT/ROLLBACK पर मत रुकें. दो concurrent transactions एक ही data को कैसे read/update करते हैं—scenario बनाकर isolation concept समझें. Exact behavior database-specific हो सकता है. #SQLTips #Database #dishacomputerclasses

## JE-SOC-092 — Git bisect: narrow down a regression
**LinkedIn:** If a bug exists now but an older commit was known-good, `git bisect` can help narrow the search using a binary-search-style process. Mark a good and bad revision, test the midpoint, and repeat until Git identifies the first suspect commit. The result still needs human verification—bisect finds the boundary based on the test you provide. #Git #Debugging #DeveloperWorkflow #dishacomputerclasses

**Facebook / Instagram:** Bug किस commit से आया? अगर एक known-good और एक known-bad revision है, `git bisect` search range को जल्दी narrow कर सकता है. लेकिन final suspect commit को verify जरूर करें. #GitTips #Debugging #dishacomputerclasses

## JE-SOC-093 — Dashboard definitions and uncertainty
**LinkedIn:** A KPI without a definition invites different interpretations. Alongside an important metric, document its formula, time window, filters and data freshness. If the data is incomplete or provisional, say so visibly rather than presenting false precision. Good dashboards help users understand what a number means before they act on it. #PowerBI #DataVisualization #DataAnalytics #dishacomputerclasses

**Facebook / Instagram:** Dashboard में सिर्फ बड़ा KPI number काफी नहीं. Formula, date window, filters और data freshness clear रखें. Data incomplete/provisional है तो उसे visibly label करें—false precision से बचें. #PowerBI #DashboardDesign #dishacomputerclasses

## JE-SOC-094 — Portfolio projects: show test evidence
**LinkedIn:** “It works on my machine” is weak portfolio evidence. A stronger project story shows what you tested: core happy path, one or two edge cases, validation behavior, and—where appropriate—automated tests or a reproducible manual test checklist. Do not invent coverage percentages; show the evidence you actually have. #Portfolio #SoftwareTesting #CodingProjects #dishacomputerclasses

**Facebook / Instagram:** Portfolio project में सिर्फ final screen मत दिखाइए. बताइए आपने क्या test किया: happy path, edge case, validation और available test evidence. Fake coverage percentage या fake QA badge की जरूरत नहीं. #PortfolioTips #SoftwareTesting #dishacomputerclasses

## Claim and technical QA
- No invented student, recruiter, placement, salary, rating, testimonial or partnership claims.
- Rate-limit advice is conditional on API documentation and retry safety; no universal retry rule.
- Data-model examples are conceptual and must use fictional/dummy data.
- Optional guidance avoids claiming it should or should not be used universally.
- Stacking-context advice does not reduce all layering bugs to z-index.
- Isolation behavior is explicitly database-specific.
- Git bisect identifies a boundary according to the supplied test; it does not prove causality by itself.
- Dashboard uncertainty must be based on actual data limitations, never fabricated.
- Portfolio testing claims must match demonstrable evidence.
