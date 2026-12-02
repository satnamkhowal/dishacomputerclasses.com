# Disha Computer Classes — Caption Bank 030

Queue: JE-SOC-239 through JE-SOC-246

## JE-SOC-239 — API timeout-budget propagation
**LinkedIn**
A timeout at one service boundary does not create more time downstream. In a multi-service request, think in terms of an end-to-end time budget: account for work already spent, leave room for the caller to handle failure, and avoid letting every dependency independently consume the full original timeout. Exact mechanisms depend on the stack and protocol, so measure the path you actually run. #API #BackendDevelopment #ReliabilityEngineering #dishacomputerclasses

**Facebook / Instagram**
Backend exercise: draw one request across 3 services and track the remaining time budget at each hop. ⏱️ A downstream timeout should fit inside the caller’s remaining budget—not blindly restart the clock. Implementation details vary, so test your real stack. #Backend #API #dishacomputerclasses #Jaipur

## JE-SOC-240 — Spreadsheet date and calendar semantics
**LinkedIn**
A date column can look simple while hiding business rules. Is `2026-10-24` a calendar date, a timestamp rendered in a timezone, a month-end label, or a business-day key? Before calculating age, SLA or period totals, document the date meaning, timezone where relevant, calendar rules and boundary behavior. #DataAnalytics #Excel #DataQuality #dishacomputerclasses

**Facebook / Instagram**
Spreadsheet QA question: what does this date actually mean? 📅 Calendar date, timestamp, month-end, or business day can produce different logic. Define the meaning before building formulas around it. #ExcelTips #DataAnalytics #dishacomputerclasses

## JE-SOC-241 — Java structured concurrency concepts
**LinkedIn**
Structured concurrency is a useful way to reason about related concurrent tasks: their lifetime, cancellation and failure handling stay tied to a lexical scope instead of becoming detached background work. In Java, APIs and availability are version-specific, so check the JDK you target before adopting an example. Focus first on the design question: which tasks belong to one operation, and how should their outcomes be combined? #Java #Concurrency #SoftwareEngineering #dishacomputerclasses

**Facebook / Instagram**
Java concurrency concept ☕: related tasks are easier to reason about when their lifetime and failure policy belong to the same operation. Structured-concurrency APIs are JDK/version specific—verify your target version rather than copying syntax blindly. #JavaLearning #Concurrency #dishacomputerclasses

## JE-SOC-242 — Accessible modal/dialog focus behavior
**LinkedIn**
A modal is more than a box centered on the screen. Keyboard users need a predictable focus story: focus moves into the dialog when appropriate, interaction behind a true modal is constrained, Escape/close behavior is intentional, and focus returns to a sensible place afterward. Exact implementation depends on the component and platform; test with keyboard and assistive technology rather than assuming ARIA attributes are enough. #Accessibility #FrontendDevelopment #WebDevelopment #dishacomputerclasses

**Facebook / Instagram**
Modal QA checklist ♿: where does focus go when it opens, what can Tab reach, how does it close, and where does focus return? A good-looking dialog is not automatically an accessible dialog. Test the real interaction. #A11y #Frontend #dishacomputerclasses

## JE-SOC-243 — SQL online schema-change planning
**LinkedIn**
Changing a large production table is not just a DDL syntax question. Before a schema change, examine database engine/version behavior, table size and traffic, lock implications, migration duration, application compatibility, rollback/recovery options and observability. “Online” capabilities differ by engine and operation, so validate the exact change in a representative environment. #SQL #Databases #DatabaseEngineering #dishacomputerclasses

**Facebook / Instagram**
SQL migration lesson 🗄️: `ALTER TABLE` is the beginning of the question, not the end. Check engine/version, locks, traffic, compatibility, recovery and monitoring before a large change. “Online” behavior is operation-specific. #SQLTips #Database #dishacomputerclasses

## JE-SOC-244 — Git artifact and checksum verification
**LinkedIn**
A Git commit identifies source history; a release artifact is a separate object. If you need stronger release traceability, record which source revision produced an artifact and verify the artifact with an appropriate digest/signature workflow. A checksum can detect byte changes relative to an expected value, but by itself it does not establish who produced the file or whether the software is safe. #Git #DevOps #SoftwareSupplyChain #dishacomputerclasses

**Facebook / Instagram**
Release verification concept 🔎: commit → build → artifact → expected digest/signature evidence. A checksum helps answer “are these bytes the expected bytes?” It does not automatically answer “who made this?” or “is it secure?” #GitTips #DevOps #dishacomputerclasses

## JE-SOC-245 — Dashboard drill-down and context preservation
**LinkedIn**
A drill-down is useful only if the user can understand how they arrived there. When moving from summary to detail, preserve or clearly display context such as date range, filters, cohort, metric definition and parent selection. Otherwise the detailed chart may be accurate yet easy to misinterpret. #DataAnalytics #DashboardDesign #DataVisualization #dishacomputerclasses

**Facebook / Instagram**
Dashboard UX tip 📊: when users drill from summary → detail, keep the context visible. Date range, filters, selected group and metric definition should not silently disappear. #Dashboard #DataAnalytics #dishacomputerclasses

## JE-SOC-246 — Portfolio incident-retrospective evidence
**LinkedIn**
A strong engineering portfolio can show learning after failure, not pretend failure never happens. For a demo project, write a small incident retrospective: what happened, impact in the demonstrated environment, timeline, contributing factors, recovery steps, evidence, and one or two follow-up actions. Separate observed facts from hypotheses. A demo retrospective demonstrates reasoning—not production incident experience. #Portfolio #SoftwareEngineering #SRE #dishacomputerclasses

**Facebook / Instagram**
Portfolio idea: add a mini incident retrospective to a demo project. 🧭 Facts → timeline → contributing factors → recovery → follow-up actions. Label hypotheses clearly and keep claims scoped to the environment you actually tested. #TechPortfolio #Engineering #dishacomputerclasses #Jaipur

## Claim QA
- No placement, salary, rating, review, recruiter, partnership, student identity or guaranteed-outcome claims.
- Timeout guidance is architecture/stack dependent; no universal timeout values are prescribed.
- Spreadsheet date semantics explicitly distinguish dates, timestamps and business calendars.
- Java structured-concurrency APIs are described as JDK/version specific.
- Modal guidance does not claim accessibility certification or compliance from attributes alone.
- SQL online schema-change behavior is explicitly engine/version/operation dependent.
- Checksums are not presented as authorship, authenticity or security proof by themselves.
- Portfolio retrospective claims are scoped to demonstrated environments, not production experience.