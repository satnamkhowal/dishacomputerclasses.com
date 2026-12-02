# Disha Computer Classes Social Caption Bank — Cycle 047

Queue: JE-SOC-375 to JE-SOC-382

## JE-SOC-375 — API webhook signature and replay-window verification
**LinkedIn:** A webhook should not be trusted only because it reaches the right endpoint. Practice verifying the provider-defined signature over the exact required payload, rejecting invalid signatures, and enforcing the documented timestamp/replay window where the protocol provides one. Keep verification secrets out of logs and test both tampered and replayed requests. #APISecurity #Webhooks #BackendDevelopment #dishacomputerclasses

**Facebook / Instagram:** Webhook lab: verify the signature exactly as the protocol specifies, test a tampered payload, then test an old/replayed request when timestamp protection is supported. Never print the verification secret in logs. #APIs #Backend #CodingPractice #Jaipur

## JE-SOC-376 — Spreadsheet merged-cell and structure auditability
**LinkedIn:** Merged cells can make a report look tidy while making sorting, filtering and machine-readable analysis harder. For data tables, prefer one value per cell, explicit column headers and a rectangular structure. If merged cells are needed for presentation, keep the underlying analysis table separate and auditable. #Excel #DataQuality #Analytics #dishacomputerclasses

**Facebook / Instagram:** Spreadsheet design tip: presentation and data structure are different jobs. Keep analysis tables rectangular with clear headers and one value per cell; use merged cells sparingly in presentation layers. #ExcelTips #DataQuality #Analytics

## JE-SOC-377 — Java structured concurrency and task ownership
**LinkedIn:** Concurrent work is easier to reason about when child tasks have a clear owner and lifetime. In a structured-concurrency exercise, define which scope starts the subtasks, how sibling failure or cancellation is handled, and when the parent is allowed to finish. Treat the exact API and availability as JDK-version dependent and verify against the JDK you use. #Java #Concurrency #SoftwareEngineering #dishacomputerclasses

**Facebook / Instagram:** Java concurrency exercise: make task ownership visible. Which scope starts each task? What happens when one fails? When may the parent finish? Check the exact structured-concurrency API for your JDK version. #Java #Concurrency #Coding

## JE-SOC-378 — Accessible page language and lang semantics
**LinkedIn:** Assistive technology benefits when a document declares its human language. Set the page-level `lang` value to the primary language, and mark passages whose language genuinely changes when appropriate. Use valid language tags and do not confuse language metadata with visual font or translation controls. #Accessibility #HTML #Frontend #dishacomputerclasses

**Facebook / Instagram:** Accessibility check: does the page declare its language? Use the HTML `lang` attribute for the document’s primary language and mark real language changes where needed. #WebAccessibility #HTML #Frontend

## JE-SOC-379 — SQL schema-migration lock-risk rehearsal
**LinkedIn:** A schema change that looks small in a migration file can interact with locks, table size and database-specific behavior. Rehearse important migrations against representative test data, observe lock duration and blocking, document rollback or forward-fix steps, and verify the exact behavior for your database/version before production use. #SQL #Databases #DevOps #dishacomputerclasses

**Facebook / Instagram:** Database migration practice: test the change with representative data, watch for blocking/locks, and write down recovery steps before treating the migration as routine. Exact behavior depends on the database and version. #SQL #DatabaseDesign #Engineering

## JE-SOC-380 — Git bisect as an evidence workflow
**LinkedIn:** When a regression exists somewhere in a long commit history, `git bisect` can turn guessing into a reproducible search. Choose a known-good and known-bad revision, define a reliable pass/fail test, let the search narrow the range, then verify the suspected commit before drawing a conclusion. A flaky test produces weak evidence. #Git #Debugging #DeveloperTools #dishacomputerclasses

**Facebook / Instagram:** Git debugging challenge: mark one known-good commit and one known-bad commit, then use `git bisect` with a repeatable test. Verify the final suspect instead of treating the first result as proof. #GitTips #Debugging #Coding

## JE-SOC-381 — Dashboard target and threshold provenance
**LinkedIn:** A red/amber/green threshold is a decision rule, not decoration. A useful dashboard records where a target came from, who owns the definition, the effective date and whether the threshold changed. If a value is only illustrative for training, label it clearly rather than presenting it as a business target. #DataAnalytics #Dashboards #DataGovernance #dishacomputerclasses

**Facebook / Instagram:** Dashboard question: who defined the target? Put the source/owner and effective period behind thresholds so viewers can distinguish an approved rule from an arbitrary chart setting. Label training values as illustrative. #Analytics #DashboardDesign #DataLiteracy

## JE-SOC-382 — Portfolio observability and logging evidence
**LinkedIn:** A portfolio project can show operational thinking without pretending to be a production system. Document what events are logged, how request or job identifiers help trace a flow, what health signals exist, and how sensitive data is excluded or redacted. Use sample logs with synthetic data rather than publishing credentials or personal information. #Portfolio #Observability #EngineeringPractice #dishacomputerclasses

**Facebook / Instagram:** Portfolio upgrade: show how you would observe the project. Add safe sample logs, a request/job identifier flow and basic health signals—using synthetic data and no secrets or personal information. #TechPortfolio #Observability #Projects

## Claim guardrail
All copy is educational. No placement, salary, rating, review, testimonial, partnership, certification, platform-performance, benchmark, SLA or guaranteed-outcome claims are made. Version- or vendor-dependent behavior is explicitly qualified.