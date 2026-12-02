<?php
// One scoped component; the adapter reads the site's authoritative catalogue.
if (defined('BC_CALENDAR_RENDERED')) { return; }
$bcConfig = require __DIR__ . '/catalog.php';
$bcFull = !empty($batchCalendarFull);
$bcBase = rtrim((string) $bcConfig['base'], '/');
$bcPath = (string) (parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');
$bcRoot = (string) (parse_url($bcBase . '/', PHP_URL_PATH) ?: '/');
$bcRelative = '/' . ltrim(substr($bcPath, strlen(rtrim($bcRoot, '/'))), '/');
$bcNormal = static function (string $path): string { return trim((string) preg_replace('/\.(?:php|html)$/', '', $path), '/'); };
$bcCurrent = '';
foreach ($bcConfig['courses'] as $bcCourse) {
    $bcCoursePath = (string) (parse_url($bcCourse['url'], PHP_URL_PATH) ?: '');
    if ($bcNormal($bcPath) === $bcNormal($bcCoursePath) || (!empty($_GET['slug']) && $_GET['slug'] === $bcCourse['id'])) {
        $bcCurrent = $bcCourse['id']; break;
    }
    foreach (($bcCourse['aliases'] ?? []) as $bcAlias) {
        if ($bcNormal($bcRelative) === $bcNormal($bcAlias)) { $bcCurrent = $bcCourse['id']; break 2; }
    }
}
if (!$bcFull && $bcCurrent === '' && !in_array($bcRelative, ['/', '/index.php', '/index.html'], true)) { return; }
define('BC_CALENDAR_RENDERED', true);
$bcConfig['full'] = $bcFull;
$bcConfig['currentCourse'] = $bcCurrent;
$bcConfig['calendarUrl'] = $bcBase . '/batch-calendar/';
$bcOngoing = json_decode((string) file_get_contents(__DIR__ . '/ongoing.json'), true);
$bcConfig['ongoing'] = is_array($bcOngoing) ? $bcOngoing : [];
$bcEscape = static function (string $value): string { return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); };
?>
<link rel="stylesheet" href="<?= $bcEscape($bcBase) ?>/batch-calendar/calendar.css?v=20261019">
<section id="batch-calendar" aria-labelledby="bc-heading">
  <span class="bc-kicker"><?= $bcEscape($bcConfig['brand']) ?> · Daily course batches</span>
  <h2 id="bc-heading">Find your next batch.</h2>
  <p>Online and offline starts for every course, from 19 October 2026 to 18 April 2027. All times are Indian Standard Time (IST).</p>
  <details class="bc-slots"><summary>Daily timings: 4 offline and 8 online batches per course</summary>
    <p><strong>Offline:</strong> 8–10 AM · 11 AM–1 PM · 2–4 PM · 6–8 PM</p>
    <p><strong>Online:</strong> 5–7 AM · 7–9 AM · 9–11 AM · 11 AM–1 PM · 2–4 PM · 5–7 PM · 8–10 PM · 10–11:59 PM</p>
  </details>
  <div class="bc-toolbar" data-bc-controls hidden>
    <label>Course<select data-bc-course></select></label>
    <label>Starts from<input data-bc-date type="date" min="2026-10-19" max="2027-04-18"></label>
    <label>Learning mode<select data-bc-mode><option value="">Online + Offline</option><option value="offline">Offline</option><option value="online">Online</option></select></label>
  </div>
  <h3>Upcoming batches</h3>
  <p class="bc-summary" data-bc-summary role="status" aria-live="polite"></p>
  <div class="bc-grid" data-bc-upcoming></div>
  <div class="bc-pagination"><button type="button" data-bc-prev disabled>Previous</button><button type="button" data-bc-next disabled>Next batches</button></div>
  <h3>Ongoing batches</h3>
  <div class="bc-grid" data-bc-ongoing><p class="bc-empty">For currently running batches and joining options, please contact the course team.</p></div>
  <p class="bc-note">Choose your preferred start and enquire about joining. Course duration, fees and classroom location are provided by the course team.</p>
  <a class="bc-all" data-bc-all href="<?= $bcEscape($bcBase) ?>/batch-calendar/">View the six-month batch calendar →</a>
  <noscript><p>Daily timings are listed above. <a href="<?= $bcEscape($bcConfig['enquiryUrl']) ?>">Contact the team</a> for a course-specific date and classroom location.</p></noscript>
</section>
<script id="bc-config" type="application/json"><?= json_encode($bcConfig, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?></script>
<script src="<?= $bcEscape($bcBase) ?>/batch-calendar/schedule.js?v=20261019" defer></script>
<script src="<?= $bcEscape($bcBase) ?>/batch-calendar/calendar.js?v=20261019" defer></script>
