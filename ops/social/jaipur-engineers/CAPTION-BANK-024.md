# Disha Computer Classes — Caption Bank 024

Prepared: 2026-10-22
Queue: JE-SOC-191–198

## JE-SOC-191 — API retry budgets and deadlines
**LinkedIn**
Retries can improve resilience, but uncontrolled retries can multiply load during an incident. A stronger design starts with an end-to-end deadline, retries only operations that are safe to repeat, uses bounded attempts/backoff, and preserves enough time for the caller to handle failure. The exact policy depends on the operation and system.

Practice prompt: draw a 2-second request budget. How much time can each attempt consume before another retry becomes harmful?

#APIs #BackendDevelopment #Reliability #dishacomputerclasses

**Facebook / Instagram**
Retry ≠ “keep trying until it works.”

Think: deadline → retry-safe operation → bounded attempts → backoff → useful failure.

Retries consume time and capacity, so design them as part of the request budget.

#APIs #BackendDevelopment #dishacomputerclasses #Jaipur

## JE-SOC-192 — Spreadsheet duplicate/entity matching
**LinkedIn**
Removing duplicate rows is not the same as identifying duplicate entities. Names can differ in spelling, phone numbers can be formatted differently, and legitimate people or businesses can share similar attributes. Normalize fields deliberately, define matching rules, keep confidence/exception cases visible, and preserve the original values for audit.

#DataAnalytics #Excel #DataQuality #dishacomputerclasses

**Facebook / Instagram**
Duplicate rows are easy. Duplicate entities are harder.

Normalize carefully → match on justified fields → flag ambiguous cases → review exceptions → preserve source values.

Do not merge records just because two names look similar.

#Excel #DataAnalytics #DataQuality #dishacomputerclasses

## JE-SOC-193 — Java serialization boundaries
**LinkedIn**
Serialization is a boundary between an in-memory object and a stored or transmitted representation. Treat that boundary as a contract: choose the fields intentionally, consider version changes, validate untrusted input, and avoid assuming a Java object model should be exposed directly forever. Format and compatibility choices depend on where the data travels and how long it must live.

#Java #SoftwareEngineering #BackendDevelopment #dishacomputerclasses

**Facebook / Instagram**
Java object → serialized data is a contract boundary.

Ask: Which fields belong there? What changes in v2? Who can send this data? How is it validated?

Serialization is more than “convert object to bytes/JSON.”

#Java #CodingTips #dishacomputerclasses

## JE-SOC-194 — CSS reflow and meaningful content order
**LinkedIn**
A responsive layout can look correct while its reading and focus order becomes confusing. Prefer a meaningful source order, then use CSS for presentation without creating a visual sequence that contradicts how keyboard or assistive-technology users encounter the content. Test narrow widths and zoom/reflow instead of checking only one mobile screenshot.

#CSS #FrontendDevelopment #Accessibility #dishacomputerclasses

**Facebook / Instagram**
Responsive design check: does the content still make sense when the layout collapses?

Test source order + visual order + keyboard order at narrow widths and zoom. A pretty mobile layout should not create a confusing reading sequence.

#CSS #Frontend #WebAccessibility #dishacomputerclasses

## JE-SOC-195 — SQL constraint validation during migrations
**LinkedIn**
Adding a database constraint is both a schema change and a data-quality event. Before enforcing it, inspect existing data, understand how your database validates the constraint, plan for violations, and verify application behavior after the change. Locking and online-validation options vary by engine and version, so use the documentation for your actual database.

#SQL #Databases #DataQuality #dishacomputerclasses

**Facebook / Instagram**
Before adding a new SQL constraint:
1. Profile existing data
2. Find violations
3. Decide how to remediate them
4. Understand your engine’s validation/locking behavior
5. Verify the application afterward

#SQL #Database #dishacomputerclasses

## JE-SOC-196 — Git cherry-pick provenance
**LinkedIn**
Cherry-picking copies a change onto another history; it does not preserve commit identity. When a fix moves between branches, record enough provenance to answer where it came from and why it was copied. For team workflows, `git cherry-pick -x` can append the source commit reference when appropriate, but the surrounding release/process policy still matters.

#Git #SoftwareEngineering #DeveloperWorkflow #dishacomputerclasses

**Facebook / Instagram**
Cherry-picked a fix between branches? Keep the trail understandable.

Record the source + reason + target, review the resulting diff, and test it in the destination context. Same change idea does not mean identical commit history.

#Git #DeveloperTips #dishacomputerclasses

## JE-SOC-197 — Dashboard metric-change communication
**LinkedIn**
When a KPI definition changes, silently updating the dashboard can make old and new values look comparable when they are not. Record the effective date, old/new definition, whether history was recomputed, and any break in comparability. A small annotation or data dictionary entry can prevent a large analytical misunderstanding.

#DataAnalytics #DashboardDesign #DataGovernance #dishacomputerclasses

**Facebook / Instagram**
Changed a dashboard metric definition? Tell the reader.

Show: what changed → effective date → whether history changed → whether before/after values are comparable.

A chart should not hide a definition break.

#DataAnalytics #Dashboard #dishacomputerclasses

## JE-SOC-198 — Portfolio configuration and secrets hygiene
**LinkedIn**
A portfolio repository can demonstrate engineering judgment through configuration hygiene. Keep secrets out of source control, provide safe example configuration, document required environment variables, and explain how local/deployment configuration is supplied. Secret scanning is useful evidence, but passing a scanner does not prove that no secret or security issue exists.

#Portfolio #SoftwareEngineering #DevSecOps #dishacomputerclasses

**Facebook / Instagram**
Portfolio repo checklist:
• no real secrets in committed config
• `.env.example` or equivalent with placeholders
• required variables documented
• deployment config separated appropriately
• scanning used as a check, not a security certificate

#PortfolioTips #DevSecOps #dishacomputerclasses

## Claim QA
- No placement, salary, rating, review, recruiter, partnership or guaranteed-outcome claims.
- Retry guidance is contextual; retries are not presented as universally safe or availability guarantees.
- Entity matching must preserve ambiguous cases; similarity is not identity proof.
- Serialization advice does not claim one format or compatibility policy fits every Java system.
- Reflow/source-order examples do not constitute accessibility certification.
- Constraint validation/locking behavior is explicitly database-engine/version dependent.
- Cherry-pick provenance does not imply copied commits retain identity.
- Dashboard examples use no fabricated Disha Computer Classes metrics.
- Secret scanning is not presented as proof of security or absence of secrets.
