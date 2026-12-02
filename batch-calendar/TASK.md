# Batch-calendar implementation — 2026-10-19

Task owner: current batch-calendar conversation. Branch: feature/daily-batches-six-months-20261019. Scoped files: batch-calendar/**, its dedicated CI workflow, and the narrow mount in footer.php. User explicitly requested homepage and all-course batch cards. No other lane is restarted or reassigned.

User correction: daily four offline and eight online sessions per course; times delegated, facility availability affirmed. Supersedes eight-total and Monday/Wednesday/Friday-only interpretation. Period: 2026-10-19–2027-04-18 IST. New records are intakes, not proof of existing enrolled cohorts. Ongoing list remains empty pending operator-confirmed active records.

Base commit: 2c65754f18bbed222e9e9b6bff1054feed2cd607. Homepage/course registry integration implemented. JS syntax and six calendar regression checks pass locally. PHP/browser/production verification are not implied; dedicated PHP/registry workflow added. Existing host publishing path is not available in this task environment. No main merge or deployment.

Next: collect CI results, run real mobile/browser and Apache/PHP rendering, integrate through existing coordinator and deploy via authorized custom-domain host workflow; verify homepage, representative course and /batch-calendar/.
