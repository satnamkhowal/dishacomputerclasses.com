# Caption Bank 007 — JE-SOC-055 to JE-SOC-062

## JE-SOC-055 — API errors: status + body + next action
**LinkedIn:** When an API call fails, “request failed” is rarely enough to debug it. Start with three questions: What HTTP status came back? What does the response body say? What should the client do next—retry, fix input, authenticate, or stop? Treat error handling as part of the interface, not an afterthought. #API #WebDevelopment #Debugging

**Facebook / Instagram:** API debugging checklist: 1) status code, 2) response body, 3) next action. Don’t turn every failure into the same generic alert. A 400, 401 and 500 usually need different investigation. Save this for your next project. #APITips #CodingTips #dishacomputerclasses

## JE-SOC-056 — Spreadsheet QA: totals are not enough
**LinkedIn:** A spreadsheet can have a correct grand total and still contain bad data. Before trusting a report, check duplicate keys, unexpected blanks, date ranges, category values and a few source-to-output samples. Validation is stronger when it tests structure as well as arithmetic. #Excel #DataAnalytics #DataQuality

**Facebook / Instagram:** Excel/Data QA habit: don’t only check the final total. Check duplicates, blanks, dates, categories and a few rows against the source. A believable number is not automatically a verified number. #ExcelTips #DataQuality #dishacomputerclasses

## JE-SOC-057 — Java collections: choose by behavior
**LinkedIn:** Choosing a Java collection starts with behavior, not memorizing class names. Do you need ordered elements? Fast key-based lookup? Unique values? Frequent insertion or iteration? Describe the operations first, then compare the collection types that fit. #Java #Programming #DataStructures

**Facebook / Instagram:** Java revision: choose a collection by what the program needs to do. Ordered items? Unique values? Key → value lookup? Start from behavior, then choose the structure. #JavaTips #Programming #dishacomputerclasses

## JE-SOC-058 — Accessible forms: labels, errors, focus
**LinkedIn:** A usable form needs more than placeholders. Give controls meaningful labels, connect error messages to the relevant field, preserve a sensible focus order, and make validation understandable without relying only on color. Accessibility often improves the form for everyone. #Accessibility #FrontendDevelopment #UX

**Facebook / Instagram:** Form QA: Can users identify every field without the placeholder? Can they understand an error without only seeing red? Can they move through the form with a keyboard? Labels + clear errors + sensible focus are a strong start. #WebAccessibility #Frontend #dishacomputerclasses

## JE-SOC-059 — SQL transactions: all-or-nothing thinking
**LinkedIn:** Some database operations belong together. If one step succeeds and the next fails, partial data can be worse than no change. Transactions help group related operations so they can commit together or roll back when needed. The exact boundaries should follow the business operation. #SQL #Database #BackendDevelopment

**Facebook / Instagram:** Database concept: if several related changes must succeed together, think about a transaction. Commit the complete operation—or roll it back when a required step fails. #SQLTips #Backend #dishacomputerclasses

## JE-SOC-060 — JavaScript event delegation
**LinkedIn:** When many similar child elements need the same interaction, you may not need a separate event listener on every item. Event delegation handles an event at a suitable ancestor and determines which child triggered it. It can simplify dynamic lists when used with clear selectors and boundaries. #JavaScript #FrontendDevelopment #WebDevelopment

**Facebook / Instagram:** JavaScript concept: event delegation lets a parent handle events from matching child elements. Useful for dynamic lists—but always check the actual event target and keep the selector scope clear. #JavaScriptTips #Frontend #dishacomputerclasses

## JE-SOC-061 — Power BI: filter context before formula tweaking
**LinkedIn:** When a Power BI measure returns a surprising number, don’t immediately rewrite the formula. First inspect the filter context: page filters, slicers, visual dimensions and relationships can all change what the measure evaluates over. Debug the context before adding complexity. #PowerBI #DAX #DataAnalytics

**Facebook / Instagram:** Power BI debugging tip: unexpected measure? Check filters, slicers, visual fields and relationships before making the DAX more complicated. The formula may be fine while the context changed. #PowerBITips #DataAnalytics #dishacomputerclasses

## JE-SOC-062 — Portfolio project README: problem → setup → evidence
**LinkedIn:** A portfolio repository is easier to review when its README answers three things quickly: What problem does this project solve? How can someone run or inspect it? What evidence shows the important behavior—screenshots, sample input/output, tests or a demo link? Documentation is part of the project experience. #GitHub #Portfolio #SoftwareDevelopment

**Facebook / Instagram:** Portfolio README checklist: Problem → Setup → Evidence. Explain what you built, how to run/view it, and show the important behavior with screenshots, sample output or tests. Make the reviewer hunt less. #GitHub #ProjectTips #dishacomputerclasses

## Guardrails
- Educational content only unless a course-specific fact is verified from an authorized source.
- No placement guarantee, salary promise, fabricated student identity, rating, testimonial, recruiter endorsement or partnership claim.
- Code and UI examples must use dummy data; never show real credentials or private user data.
- Platform captions are adapted rather than mechanically duplicated.
