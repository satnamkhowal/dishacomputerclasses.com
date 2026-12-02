# Disha Computer Classes — Caption Bank 026

Prepared: 2026-10-23
Queue: JE-SOC-207–214

## JE-SOC-207 — API rate-limit client behavior
**LinkedIn**
A `429 Too Many Requests` response is not a signal to retry as fast as possible. A well-behaved client should understand the API's documented rate-limit contract, respect retry guidance when provided, apply bounded backoff, and decide what work can wait or be dropped. The exact headers, quotas and retry rules are API-specific.

Practice prompt: sketch a client that receives a rate-limit response during a burst. Which requests are delayed, which are safe to retry, and when does the client stop?

#APIs #BackendDevelopment #Reliability #dishacomputerclasses

**Facebook / Instagram**
Rate limited? Faster retries can make the problem worse.

Think: documented limit → retry guidance → bounded backoff → queue/drop decision → stop condition.

Rate-limit handling is part of client design.

#APIs #BackendDevelopment #dishacomputerclasses #Jaipur

## JE-SOC-208 — Spreadsheet manual overrides and audit trail
**LinkedIn**
A manual spreadsheet override can be legitimate, but an unexplained overwrite destroys context. For important models, separate source values from approved adjustments and record who/what changed, when, why, and which period the adjustment affects. The goal is traceability—not pretending every spreadsheet needs an enterprise workflow.

#Excel #DataAnalytics #DataQuality #dishacomputerclasses

**Facebook / Instagram**
Manual adjustment? Keep the reason with the number.

Source value → adjustment → reason → effective period → reviewer/owner.

Traceable overrides are easier to review than silent overwrites.

#Excel #DataAnalytics #dishacomputerclasses

## JE-SOC-209 — Java time zones and instants
**LinkedIn**
“10:00 AM” is not enough information for many distributed systems. Java's time API distinguishes concepts such as an instant on the timeline, a local date/time, and a date/time associated with a zone. Choose the type that matches the business meaning, and avoid silently assuming the machine's default zone when the zone matters.

#Java #SoftwareEngineering #BackendDevelopment #dishacomputerclasses

**Facebook / Instagram**
Time bug question: is this a moment, a local wall-clock time, or a time in a named zone?

Model the meaning first. Convert for display second.

Do not let an accidental server default decide business time.

#Java #CodingTips #dishacomputerclasses

## JE-SOC-210 — Keyboard focus visibility
**LinkedIn**
Keyboard access is hard to use when focus is technically present but visually unclear. During frontend QA, tab through the real interface and check that the focused control is identifiable across backgrounds, states and component types. Do not remove the browser outline unless an effective visible replacement is provided.

#FrontendDevelopment #Accessibility #CSS #dishacomputerclasses

**Facebook / Instagram**
Can you see where the keyboard focus is?

Tab through the page and check buttons, links, fields, menus and custom controls.

A hidden focus indicator turns keyboard navigation into guesswork.

#WebAccessibility #Frontend #dishacomputerclasses

## JE-SOC-211 — SQL upsert and concurrency assumptions
**LinkedIn**
“Check whether the row exists, then insert” can behave differently once concurrent requests arrive. If your database supports an atomic upsert/merge-style operation, study its actual semantics, constraints and conflict target rather than recreating them with an unsafe application-side check. Syntax and concurrency behavior vary by database engine and version.

#SQL #Databases #BackendDevelopment #dishacomputerclasses

**Facebook / Instagram**
Two requests can both ask “does this row exist?” before either inserts it.

For create-or-update flows, understand your database's atomic conflict-handling features and constraints.

Do not copy generic UPSERT syntax across engines.

#SQL #Database #dishacomputerclasses

## JE-SOC-212 — Git tags and release identity
**LinkedIn**
A release label is more useful when its identity is unambiguous. Git tags can point to a specific object, while annotated tags can also carry metadata; some teams additionally verify signatures as part of their release process. Whatever policy you use, document how a release name maps to source and do not treat a tag alone as proof that an artifact was built, tested or deployed.

#Git #ReleaseEngineering #SoftwareEngineering #dishacomputerclasses

**Facebook / Instagram**
What source does `vX.Y.Z` actually refer to?

Release name → tag/reference → commit → build/deploy evidence.

A tag improves traceability. It does not prove the release reached production.

#Git #DeveloperWorkflow #dishacomputerclasses

## JE-SOC-213 — Dashboard freshness and stale-data signals
**LinkedIn**
A dashboard can look healthy while its data pipeline is stale. Make data freshness visible where it matters: last successful refresh, expected cadence, relevant timezone, and a clear stale/error state. Freshness thresholds should come from the reporting context rather than a made-up universal rule.

#DataAnalytics #DashboardDesign #DataQuality #dishacomputerclasses

**Facebook / Instagram**
Before trusting the chart, ask: when was the data last refreshed?

Show refresh time + expected cadence + timezone + stale/error state.

A polished dashboard should not hide stale data.

#DataAnalytics #Dashboard #dishacomputerclasses

## JE-SOC-214 — Portfolio alert-to-action evidence
**LinkedIn**
A portfolio project can show observability thinking without pretending to run a production operations team. Pick one realistic failure in your demo, define the signal you can actually measure, set a justified test threshold, route it to a local/demo alert, and document the response. Include what you tested and what remains outside scope.

#Portfolio #SoftwareEngineering #Observability #dishacomputerclasses

**Facebook / Instagram**
Portfolio upgrade: connect one failure signal to one tested response.

Failure → measurable signal → justified demo threshold → alert → action → verification.

Show the tested scope; do not turn a demo alert into a production reliability claim.

#PortfolioTips #Observability #dishacomputerclasses

## Claim QA
- No placement, salary, rating, review, recruiter, partnership, testimonial or guaranteed-outcome claims.
- Rate-limit behavior is explicitly API-contract specific; no universal header/quota/backoff formula is claimed.
- Spreadsheet audit guidance does not imply every workbook requires enterprise controls.
- Java time guidance distinguishes business meaning from display conversion and avoids universal timezone assumptions.
- Focus-visible guidance is practical QA, not accessibility certification.
- SQL upsert/concurrency semantics are explicitly database-engine/version dependent.
- Git tags/signatures improve identity/provenance but are not presented as build, test or deployment proof.
- Dashboard examples contain no fabricated Disha Computer Classes metrics or freshness SLA.
- Portfolio alerts are scoped to demonstrated/tested behavior and are not presented as production reliability evidence.
