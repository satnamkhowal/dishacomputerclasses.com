# Disha Computer Classes — Caption Bank 008

IDs JE-SOC-063–070. Educational content only; no placement, salary, review, partnership or student-outcome claims.

## JE-SOC-063 — Authentication vs Authorization
**LinkedIn:** Logging in and being allowed to do something are different problems. Authentication answers “Who are you?” Authorization answers “What are you allowed to access?” A useful backend exercise: map login → session/token → role/permission check → protected resource. Save this distinction for your next API project. #WebDevelopment #BackendDevelopment #Jaipur

**Facebook / Instagram:** Authentication ≠ Authorization 🔐 Authentication: “Who are you?” Authorization: “What can you access?” Try drawing the flow for your next project: login → token/session → permission check → protected page/API. Save this for revision. #CodingTips #WebDevelopment #dishacomputerclasses

## JE-SOC-064 — Excel Lookup QA
**LinkedIn:** A lookup formula can return a value and still be wrong. Before trusting XLOOKUP/VLOOKUP-style work, check: key uniqueness, whitespace, text-vs-number types, missing keys and the intended fallback. Good spreadsheet work includes validation, not only formulas. #Excel #DataAnalytics #DataQuality

**Facebook / Instagram:** Excel lookup मिला? अब QA भी करें ✅ Check duplicate keys, extra spaces, text-vs-number mismatch, missing IDs and fallback values. A formula result is not automatically a correct result. #ExcelTips #DataAnalytics #Jaipur

## JE-SOC-065 — Java Streams: When to Use Them
**LinkedIn:** Java Streams are useful when the task reads naturally as a pipeline: source → filter → transform → collect/reduce. They are not a requirement for every loop. Prefer the version that makes intent easier to review and debug. Practice by solving one list-processing task both ways and comparing readability. #Java #Programming #CodeQuality

**Facebook / Instagram:** Java Stream कब use करें? जब logic naturally pipeline जैसा हो: source → filter → map → collect. हर `for` loop को Stream में बदलना जरूरी नहीं. Compare both versions and choose clarity. #JavaTips #Coding #dishacomputerclasses

## JE-SOC-066 — Responsive Images & Performance
**LinkedIn:** Responsive design is not only CSS layout. Shipping an unnecessarily large image to a small screen can waste bandwidth and delay rendering. Learn the role of dimensions, compression, modern formats, `srcset`/`sizes`, lazy loading and meaningful alt text. Performance and accessibility belong in the same frontend checklist. #Frontend #WebPerformance #Accessibility

**Facebook / Instagram:** Mobile layout responsive है, लेकिन image भी responsive है? 📱 Check dimensions, compression, `srcset`, lazy loading and alt text. A huge desktop image on a small screen can cost unnecessary bytes. #FrontendTips #WebPerformance #Jaipur

## JE-SOC-067 — API Pagination Basics
**LinkedIn:** Returning every database row in one API response does not scale well. Pagination introduces a contract: page/cursor, limit, ordering and metadata such as whether more results exist. The important detail is stable ordering—otherwise records can appear to jump between pages. #APIDesign #Backend #SoftwareDevelopment

**Facebook / Instagram:** API में 10,000 records एक साथ भेजना? Better: paginate. Define limit + page/cursor + stable ordering + “more results?” metadata. Build this into your next backend practice project. #BackendDevelopment #APITips #dishacomputerclasses

## JE-SOC-068 — SQL Window Functions Mental Model
**LinkedIn:** `GROUP BY` collapses rows; window functions can calculate across related rows while keeping row-level detail. That mental model helps with ranking, running totals and comparisons within groups. Start with `ROW_NUMBER()` and a small dummy dataset before moving to complex analytics. #SQL #DataAnalytics #Database

**Facebook / Instagram:** SQL shortcut to remember: `GROUP BY` usually collapses rows; window functions can keep rows while adding calculations like rank or running total. Start with `ROW_NUMBER()` on dummy data. #SQLTips #DataAnalytics #Jaipur

## JE-SOC-069 — JavaScript Promise.all Trade-off
**LinkedIn:** Independent async tasks can sometimes run concurrently with `Promise.all`, but understand the failure behavior before using it. If one promise rejects, the combined promise rejects. Ask first: are these tasks independent, and what should happen when one fails? #JavaScript #AsyncProgramming #WebDevelopment

**Facebook / Instagram:** Multiple independent async calls? `Promise.all` can run them together—but one rejection rejects the combined promise. First decide your failure strategy. Fast code still needs predictable error handling. #JavaScriptTips #CodingTips #dishacomputerclasses

## JE-SOC-070 — Dashboard KPI Definition Card
**LinkedIn:** Before designing a KPI card, define the metric in words. What is the numerator? Denominator? Date range? Filter scope? Unit? A polished dashboard cannot rescue an ambiguous metric definition. Write the definition first, then build the visual. #PowerBI #DataAnalytics #DashboardDesign

**Facebook / Instagram:** KPI card बनाने से पहले metric define करें: numerator, denominator, date range, filters और unit. Clear definition → trustworthy dashboard. Pretty visual ≠ clear metric. #PowerBI #DashboardTips #DataAnalytics
