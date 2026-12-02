# Disha Computer Classes Social Caption Bank — Cycle 042

Queue: JE-SOC-335 to JE-SOC-342

## JE-SOC-335 — API request correlation and trace-context boundaries
**LinkedIn**
When one user action crosses several services, a single error log rarely tells the whole story. A useful API lab is to generate a request/correlation ID at the boundary, propagate it through downstream calls, and log it consistently. Keep correlation separate from identity or authorization: a trace identifier helps connect events; it should not become a secret or proof of who made the request. Build a two-service demo, trigger one failure, then reconstruct the path from evidence. #API #Observability #BackendEngineering #dishacomputerclasses

**Facebook / Instagram**
Debugging across services gets easier when related events share a correlation ID. Try a two-service demo: create an ID at the request boundary, pass it downstream, log it, then trigger a failure and trace the path. Don’t treat a trace ID as authentication or sensitive identity data. #API #Observability #dishacomputerclasses #Jaipur

## JE-SOC-336 — Spreadsheet unit and scale validation
**LinkedIn**
A spreadsheet can be numerically valid and still be wrong because units differ. Revenue in rupees vs thousands of rupees, percentages stored as 0.18 vs 18, or weights mixed between kg and grams can distort an analysis without producing an obvious formula error. Add explicit unit metadata, validate expected ranges, and normalize only with a documented rule. #Excel #DataAnalytics #DataQuality #dishacomputerclasses

**Facebook / Instagram**
Before trusting a spreadsheet column, ask: what is the unit and scale? ₹ vs ₹000, 18% vs 0.18, kg vs grams can silently change the result. Label units, check ranges, and document conversions. #Excel #DataQuality #dishacomputerclasses

## JE-SOC-337 — Java concurrent-collection iteration semantics
**LinkedIn**
Concurrent collections solve specific coordination problems, but they do not make every multi-step operation automatically atomic. A useful Java exercise is to iterate a concurrent collection while another thread updates it, observe the documented iteration behavior, then compare that with a compound read-modify-write operation that needs stronger coordination. Learn the contract of the collection instead of assuming “thread-safe” means “every workflow is atomic.” #Java #Concurrency #Programming #dishacomputerclasses

**Facebook / Instagram**
“Thread-safe collection” does not mean every sequence of operations is atomic. In a small Java lab, update a concurrent collection while iterating it, then test a compound read-modify-write flow. Read the collection contract and record what behavior is actually guaranteed. #Java #Concurrency #dishacomputerclasses

## JE-SOC-338 — Accessible modal/dialog focus management
**LinkedIn**
A modal is not accessible just because it appears in the center of the screen. When a dialog opens, keyboard focus should move to a sensible place inside it; interaction should stay within the active dialog where appropriate; Escape/close behavior should be clear; and focus should return logically when it closes. Test the full flow using only a keyboard rather than relying on visual inspection. #Accessibility #Frontend #WebDevelopment #dishacomputerclasses

**Facebook / Instagram**
Modal accessibility test: open it using only a keyboard, check where focus lands, move through its controls, close it, and verify where focus returns. A polished animation cannot replace a usable focus flow. #Accessibility #Frontend #dishacomputerclasses

## JE-SOC-339 — SQL query parameterization evidence
**LinkedIn**
SQL parameters are not just a style preference. Separate query structure from untrusted values instead of building statements by concatenating input. For a learning demo, compare an unsafe string-built query with a parameterized version, test representative input, and inspect the application/database call rather than claiming protection from a screenshot alone. Parameterization is one important control, not a complete security guarantee. #SQL #BackendEngineering #SecureCoding #dishacomputerclasses

**Facebook / Instagram**
SQL lab: compare a query built by concatenating input with the same operation using parameters. Inspect the actual database call and explain what changed. Parameterization is an important practice—but don’t turn one control into a “100% secure” claim. #SQL #SecureCoding #dishacomputerclasses

## JE-SOC-340 — Git merge-base and history interpretation
**LinkedIn**
Two Git branches can look confusing until you identify the commit where their histories diverged. `git merge-base` gives a useful reference point for comparing branch work, reviewing changes, or reasoning about a merge. Practice with a small repository: branch, make independent commits, find the merge base, and compare each side from that point. History is easier to understand when you reason from ancestry rather than commit timestamps alone. #Git #DevOps #SoftwareEngineering #dishacomputerclasses

**Facebook / Instagram**
Git exercise: create two branches with independent commits, find their merge base, then compare each branch from that common ancestor. It’s a practical way to understand what each side actually introduced. #Git #DevOps #dishacomputerclasses

## JE-SOC-341 — Dashboard uncertainty and confidence disclosure
**LinkedIn**
Not every dashboard value has the same certainty. Sampled surveys, forecasts and model estimates should not be presented like exact transaction counts. When uncertainty is measurable, show the relevant interval or range and explain the method/context in plain language. When it is not quantified, disclose the limitation rather than inventing precision. Good visualization communicates what the data can—and cannot—support. #DataAnalytics #Dashboard #DataVisualization #dishacomputerclasses

**Facebook / Instagram**
A forecast or sample estimate should not look like an exact count. Where the method supports it, show a range/interval and explain what it means. If uncertainty is not quantified, state the limitation instead of adding fake precision. #DataAnalytics #Dashboard #dishacomputerclasses

## JE-SOC-342 — Portfolio incident/postmortem evidence
**LinkedIn**
A strong portfolio can show how you learn from failure, not pretend failures never happen. Create a small demo incident: define the symptom, timeline, evidence, contributing factors, fix and follow-up checks. Separate observed facts from hypotheses, avoid blaming individuals, and state clearly that the exercise is a demo if it is not a real production incident. The value is the reasoning trail. #Portfolio #SoftwareEngineering #DevOps #dishacomputerclasses

**Facebook / Instagram**
Portfolio idea: document a small demo incident from symptom → evidence → cause/contributing factors → fix → verification. Label simulations honestly and separate facts from guesses. Showing your debugging process can be more useful than a perfect-looking final screenshot. #Portfolio #DevOps #dishacomputerclasses
