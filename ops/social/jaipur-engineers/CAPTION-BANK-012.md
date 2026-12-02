# Disha Computer Classes — Caption Bank 012

Queue: JE-SOC-095–102
Guardrails: educational-first; no placement/salary/rating/review/recruiter/outcome claims; use dummy data; never show secrets or private identifiers.

## JE-SOC-095 — API request tracing with correlation IDs
**LinkedIn:** When an API request crosses several services, “something failed” is not enough to debug it. A correlation/request ID can travel with the request so related logs can be searched together. Keep the ID non-sensitive, log it consistently, and remember: tracing context improves observability; it does not replace useful error handling or metrics. Save this as a backend debugging checklist. #APIs #BackendDevelopment #Debugging #dishacomputerclasses

**Facebook / Instagram:** One request. Many services. Many logs. 🔎 A correlation ID helps connect the trail. Keep it non-sensitive, propagate it consistently, and pair it with useful logs + error handling. Swipe/save this debugging pattern. #Backend #API #Coding #Jaipur

## JE-SOC-096 — Spreadsheet date/time QA
**LinkedIn:** Dates that look identical can behave differently when one cell is a real date-time value and another is text. Before building a report: verify data type, locale assumptions, timezone/source semantics, blanks and boundary dates. Format changes appearance; it does not necessarily repair the underlying value. #Excel #DataAnalytics #DataQuality #dishacomputerclasses

**Facebook / Instagram:** “01/02/2026” — 1 Feb or 2 Jan? 📅 Spreadsheet date bugs often begin with assumptions. Check type, locale, timezone/source meaning and blanks before reporting. Formatting alone may not fix the data. #ExcelTips #DataAnalytics #Jaipur

## JE-SOC-097 — Java records and value modeling
**LinkedIn:** Java records are useful for concise data carriers when record semantics fit the model. They generate common members around the declared components, but they do not make every object deeply immutable: referenced mutable objects can still change. Choose records for the model, not just to save typing. #Java #SoftwareDesign #Programming #dishacomputerclasses

**Facebook / Instagram:** Java record ≠ magic deep immutability. ☕ Records can make value-like data models concise, but mutable objects referenced by components can still mutate. Model first; syntax second. #JavaTips #Coding #Jaipur

## JE-SOC-098 — CSS container queries
**LinkedIn:** Media queries react to the viewport. Container queries can let a component react to the size of an eligible containing context. That can make reusable cards/widgets adapt where they are placed—not only to the screen width. Define the container intentionally and test real embedding contexts. #CSS #FrontendDevelopment #ResponsiveDesign #dishacomputerclasses

**Facebook / Instagram:** Responsive component, not just responsive page. 📱💻 Container queries can adapt a component to its container size. Great idea for reusable cards—provided the container is configured and tested properly. #CSS #Frontend #WebDevelopment

## JE-SOC-099 — SQL constraints as data-integrity rules
**LinkedIn:** Validation in the UI is helpful, but important data rules often deserve enforcement closer to the data too. PRIMARY KEY, FOREIGN KEY, UNIQUE, NOT NULL and CHECK constraints express different integrity rules. Exact support and behavior vary by database, so design from the business rule and verify your DB engine. #SQL #DatabaseDesign #DataIntegrity #dishacomputerclasses

**Facebook / Instagram:** Don’t make the form your only data-quality guard. 🗄️ SQL constraints can enforce key integrity rules at the database layer too. Start with the rule, then choose the right constraint and verify your DB’s behavior. #SQL #Database #Coding

## JE-SOC-100 — Git cherry-pick trade-offs
**LinkedIn:** `git cherry-pick` can apply selected commit changes onto the current branch, which is useful for targeted fixes. It also creates new commit history and can require conflict resolution, so it is not a universal substitute for merge/rebase workflows. Verify the selected commit, resulting diff and tests before sharing the branch. #Git #DeveloperWorkflow #SoftwareEngineering #dishacomputerclasses

**Facebook / Instagram:** Need one specific commit on another branch? `git cherry-pick` may help—but check the commit, resolve conflicts carefully, inspect the resulting diff and run tests. Targeted tool, not a default workflow for everything. #GitTips #Developers #Jaipur

## JE-SOC-101 — Dashboard drill-through and navigation
**LinkedIn:** A dashboard should help a reader move from “what changed?” to “where should I inspect?” Drill-through/navigation can connect summary views to detail, but only when labels, filter context and a clear way back are understandable. Navigation is part of analytical UX—not decoration. #PowerBI #DashboardDesign #DataAnalytics #dishacomputerclasses

**Facebook / Instagram:** A dashboard click should answer “where am I going?” 📊 For drill-through: clear labels, visible filter context, meaningful detail and an obvious way back. Good analytics also needs good navigation. #PowerBI #Dashboard #DataAnalytics

## JE-SOC-102 — Portfolio accessibility evidence
**LinkedIn:** “Accessible” is stronger when a portfolio shows evidence. Document semantic structure, keyboard checks, labels/error messaging, focus behavior, contrast decisions and the tools/manual checks you actually performed. Do not claim compliance you did not verify; show what you tested and what remains. #Accessibility #Portfolio #WebDevelopment #dishacomputerclasses

**Facebook / Instagram:** Don’t just write “accessible project.” Show the checks. ♿ Keyboard use, semantic HTML, labels/errors, focus, contrast + what you actually tested. Evidence makes a portfolio case study more useful—and more honest. #A11y #Portfolio #WebDevelopment
