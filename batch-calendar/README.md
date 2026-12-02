# Daily online + offline course batches

Owner instruction, 19 October 2026: schedule every course every day; four offline starts inside 08:00–20:00 IST and eight online starts inside 05:00–23:59 IST. The owner confirms facilities/backups and delegates timetable planning. This supersedes the earlier eight-total-per-branch interpretation and M/W/F-only draft. Monday and Tuesday were examples; implementation uses all seven days. Intake start dates are not a claim that an entire course lasts one session.

Fixed six-month horizon: 19 October 2026 through 18 April 2027, inclusive (182 days). Each canonical course has 728 offline and 1,456 online scheduled starts, 2,184 total before elapsed-time or explicit closure exclusions. Offline timings apply to the brand's operational classroom centres; no new addresses or branch count are invented. Course duration, capacity, fees and trainer assignments are not inferred from session length.

Offline sessions: 08:00–10:00, 11:00–13:00, 14:00–16:00, 18:00–20:00.
Online sessions: 05:00–07:00, 07:00–09:00, 09:00–11:00, 11:00–13:00, 14:00–16:00, 17:00–19:00, 20:00–22:00, 22:00–23:59.

## Integration

`catalog.php` reads the existing authoritative course registry on every render. It does not create a second course catalogue. The narrow footer mount renders this component only on the homepage and recognized course URLs; `/batch-calendar/` provides the full calendar. Existing themes, lead processors, indexed URLs, canonicals, course schema and global CSS stay intact. CSS is scoped to `#batch-calendar`.

The date and mode filters, paging and selected course context limit rendered cards to six on a homepage/course page and 24 on the full calendar. Records are generated for the selected course, rather than injecting hundreds of thousands of DOM nodes. All displayed dates use Asia/Kolkata, including the end of the late-night session. Elapsed starts disappear; the fixed horizon does not silently extend. No generic generated Event schema, fictitious enrolment, seat scarcity or ratings are added.

## Ongoing cohorts

`ongoing.json` intentionally starts empty: the owner supplied future intake rules, not current cohort IDs or completion dates. An elapsed intake is not automatically proof of an active cohort. To list an actual running batch, enter an operator-confirmed record with `id`, canonical `courseId`, `mode` (online/offline), `status` (active), `startsAt` and `endsAt` (timestamps including offsets). Optional `start` and `end` fields hold daily session times (HH:mm). Only active records with start <= now < end are displayed. Do not add student names or lead data. Cancelled, completed, future or invalid records are excluded. The public empty state directs visitors to the course team.

Use the adapter's `excludedDates` array for confirmed closure dates. It starts empty; no holiday closure was assumed.

## Checks and release state

Run `node --test batch-calendar/tests/schedule.test.cjs`, `node --check batch-calendar/calendar.js`, PHP lint on this directory, and `php batch-calendar/tests/runtime.php home`, `course`, and `standalone` in separate processes. The workflow repeats these checks against the real registry. Tests are CLI-only and the tests directory denies web access.

Current task owns new `batch-calendar/**`, the dedicated CI workflow, a dated handoff and a narrow shared footer include for the expressly requested homepage/course cards. No other workstream is resumed or overwritten. Source branch: `feature/daily-batches-six-months-20261019`. Keep existing main/integration ownership. Source implementation and checks do not establish merge, deployment or live verification. Host publishing access must be used to deploy a coherent snapshot, then verify the homepage, a course page and `/batch-calendar/` on each actual custom domain. No background worker or automatic publishing service is implied by the client-side clock refresh.
