# Disha Computer Classes — Caption Bank 010

Prepared: 2026-10-19
IDs: JE-SOC-079–086

Educational content only. No placement, salary, rating, hiring-partner, testimonial or guaranteed-outcome claims.

## JE-SOC-079 — REST idempotency
**LinkedIn:** Retrying an API request sounds simple until the same action can happen twice. Idempotency is the idea that repeating an operation has the same intended effect as doing it once. GET, PUT and DELETE are defined as idempotent by HTTP semantics; POST is not inherently idempotent, although an API can add mechanisms such as idempotency keys for suitable operations. When designing retries, ask what happens if the client never receives the first response but the server already completed the work. #APIDesign #BackendDevelopment #WebDevelopment #dishacomputerclasses

**Facebook / Instagram:** API retry करने से पहले एक question पूछें: अगर वही request दोबारा चली तो क्या duplicate action होगा? Idempotency इसी risk को reason करने में मदद करती है. GET/PUT/DELETE semantics और POST retry strategy को अलग-अलग समझें. #APITips #Backend #dishacomputerclasses

## JE-SOC-080 — Excel Power Query: repeatable transformations
**LinkedIn:** If you clean the same type of spreadsheet every week, manual edits are difficult to reproduce. Power Query can turn steps such as selecting columns, changing types, splitting text, filtering rows and combining files into a repeatable transformation sequence. The useful habit is to inspect each step and validate the refreshed output instead of treating automation as automatic correctness. #Excel #PowerQuery #DataAnalytics #dishacomputerclasses

**Facebook / Instagram:** हर week वही Excel cleaning repeat कर रहे हैं? Power Query में transformation steps बनाइए: types → columns → split/clean → filter → combine → validate. Refreshable workflow useful है, लेकिन refreshed result का QA फिर भी जरूरी है. #ExcelTips #PowerQuery #dishacomputerclasses

## JE-SOC-081 — Java equals() and hashCode()
**LinkedIn:** In Java, logical equality and hash-based collections are connected. If two objects are equal according to `equals()`, they must produce the same `hashCode()`. Breaking that contract can create surprising behavior in structures such as HashSet and HashMap. A good practice exercise is to define a small value object, decide what makes two instances logically equal, then test it inside a Set. #Java #Programming #SoftwareDesign #dishacomputerclasses

**Facebook / Instagram:** Java revision: `equals()` और `hashCode()` को अलग topics की तरह मत सीखें. अगर two objects logically equal हैं, उनका hash code consistent होना चाहिए. छोटा value-object बनाकर HashSet में behaviour test करें. #JavaTips #Programming #dishacomputerclasses

## JE-SOC-082 — CSS specificity debugging
**LinkedIn:** When a CSS rule “does nothing,” adding `!important` is usually a poor first debugging step. Inspect which declaration wins, selector specificity, source order, inheritance and whether the property applies to that element. DevTools can show the overridden rule directly. Fix the cascade deliberately instead of escalating selector strength until the stylesheet becomes hard to reason about. #CSS #FrontendDevelopment #WebDevelopment #dishacomputerclasses

**Facebook / Instagram:** CSS style apply नहीं हो रही? `!important` लगाने से पहले DevTools में देखें: कौन-सी rule जीत रही है, specificity क्या है, source order क्या है, inheritance relevant है या नहीं. Cascade को debug करें, fight नहीं. #CSSTips #Frontend #dishacomputerclasses

## JE-SOC-083 — SQL query plans: evidence before tuning
**LinkedIn:** A slow SQL query should be investigated with evidence. Query-plan tools can help show how the database intends to access tables, join data and use indexes. The exact output differs by database, so avoid memorising one universal “good plan.” Start with the slow query, inspect the plan, compare row estimates/operations where available, then measure the effect of any change. #SQL #DatabasePerformance #BackendDevelopment #dishacomputerclasses

**Facebook / Instagram:** SQL slow है? Random index add करने से पहले query plan inspect करें. Database rows कैसे access/join कर रहा है, कौन-सा index use हो रहा है और change के बाद result क्या है—evidence से tune करें. #SQLTips #Database #dishacomputerclasses

## JE-SOC-084 — Git recovery with reflog
**LinkedIn:** Git history mistakes are less scary when you know how to inspect where HEAD has been. `git reflog` records local reference movements and can help you locate a commit after actions such as reset or rebase. It is a recovery aid, not a backup strategy, and reflog data is local and eventually expires. Practice recovery in a disposable repository before you need it under pressure. #Git #GitHub #DeveloperWorkflow #dishacomputerclasses

**Facebook / Instagram:** Git में commit “गायब” लग रहा है? `git reflog` local HEAD/reference movements देखने में मदद कर सकता है. इसे backup मत समझें—practice repo में reset/recovery exercise करके concept सीखें. #GitTips #DeveloperTools #dishacomputerclasses

## JE-SOC-085 — Dashboard annotations: explain the important change
**LinkedIn:** Sometimes a chart needs context, not another chart. A concise annotation can mark a release, policy change, campaign, outage or other verified event that helps the viewer interpret a visible change. Keep annotations factual, dated and visually secondary to the data. Do not invent a cause merely because two events happen near each other. #DataVisualization #PowerBI #DataAnalytics #dishacomputerclasses

**Facebook / Instagram:** Dashboard में हर question का answer नया chart नहीं होता. Important verified event को short annotation से mark करें—but correlation को cause मत बनाइए. Date + factual context + clear chart. #DashboardDesign #PowerBI #dishacomputerclasses

## JE-SOC-086 — Portfolio demo storytelling
**LinkedIn:** A useful project demo is a short proof of the workflow, not a tour of every button. Structure it as: problem → core user flow → one technical decision → one failure/edge case → what you would improve next. Use dummy or consented data, hide credentials, and keep the demo aligned with what the project actually does. #Portfolio #SoftwareProjects #CareerLearning #dishacomputerclasses

**Facebook / Instagram:** Portfolio demo बनाते समय हर feature दिखाना जरूरी नहीं. Show: problem → core flow → one technical choice → one edge case → next improvement. Dummy data use करें और credentials/private info कभी screen पर न रखें. #PortfolioTips #CodingProjects #dishacomputerclasses

## Claim and technical QA
- No invented student, recruiter, placement, salary, rating, testimonial or partnership claims.
- REST wording distinguishes protocol semantics from API-specific behavior.
- Power Query automation still requires output validation.
- `equals()`/`hashCode()` wording follows the Java contract without promising converse equality.
- Reflog is described as local recovery evidence, not permanent backup.
- Dashboard annotations must not turn temporal correlation into a causal claim.
