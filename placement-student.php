<?php
$studentSlug = isset($_GET['student']) && is_string($_GET['student']) ? $_GET['student'] : '';
$students = require __DIR__ . '/placement-students-data.php';
$student = null;
if (preg_match('/^[a-z0-9-]{1,100}$/', $studentSlug)) {
    foreach ($students as $candidate) {
        if (is_array($candidate) && ($candidate['approved'] ?? false) === true
            && ($candidate['slug'] ?? '') === $studentSlug
            && !empty($candidate['name']) && !empty($candidate['role'])
            && !empty($candidate['company']) && !empty($candidate['course'])
            && !empty($candidate['year'])) {
            $student = $candidate;
            break;
        }
    }
}
if (!$student) {
    http_response_code(404);
    header('X-Robots-Tag: noindex');
}
function je_ps_escape($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
$canonical = 'https://dishacomputerclasses.com/placement-student?student=' . rawurlencode($studentSlug);
$name = $student['name'] ?? '';
$course = $student['course'] ?? '';
$role = $student['role'] ?? '';
$company = $student['company'] ?? '';
$year = $student['year'] ?? '';
$mode = $student['mode'] ?? '';
$photo = $student['photo'] ?? '';
$hasPhoto = $student && is_string($photo) && strpos($photo, 'assets/images/placements/') === 0
    && !str_contains($photo, '..') && is_file(__DIR__ . '/' . $photo);
$photoUrl = $hasPhoto ? '/' . implode('/', array_map('rawurlencode', explode('/', $photo))) : '';
$linkedin = $student['linkedin'] ?? '';
$hasLinkedin = $student && is_string($linkedin) && filter_var($linkedin, FILTER_VALIDATE_URL)
    && parse_url($linkedin, PHP_URL_SCHEME) === 'https'
    && in_array(strtolower((string)parse_url($linkedin, PHP_URL_HOST)), ['linkedin.com', 'www.linkedin.com'], true);
$summary = $student ? $name . ' studied ' . $course . ' at Disha Computer Classes'
    . ($mode !== '' ? ' in ' . $mode . ' mode' : '') . ' (batch ' . $year
    . '). Disha Computer Classes lists ' . $role . ' at ' . $company . ' as the reported placement role.' : '';
$faqs = $student ? [
    ['Who is ' . $name . '?', $summary],
    ['Which course did ' . $name . ' study?', 'The submitted student record lists ' . $course . '. This profile does not imply completion of other courses.'],
    ['What was the training mode?', $mode !== '' ? 'The submitted record lists ' . $mode . ' training mode.' : 'The submitted record does not specify a training mode.'],
    ['Which role and company are listed?', 'The reported role is ' . $role . ' at ' . $company . '. Joining dates have not been provided.'],
    ['Does this placement story guarantee the same result for others?', 'No. This is one reported student outcome, not a guarantee of employment, salary, or joining timeline.']
] : [];
?>
<!doctype html>
<html lang="en-IN">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?php echo je_ps_escape($student ? $name . ' | ' . $role . ' at ' . $company . ' | Disha Computer Classes Alumni' : 'Student Profile Not Found | Disha Computer Classes'); ?></title>
<meta name="description" content="<?php echo je_ps_escape($student ? $summary : 'This student profile is unavailable.'); ?>">
<?php if ($student): ?>
<link rel="canonical" href="<?php echo je_ps_escape($canonical); ?>">
<meta property="og:type" content="profile">
<meta property="og:title" content="<?php echo je_ps_escape($name . ' | Disha Computer Classes Placement Success Series'); ?>">
<meta property="og:description" content="<?php echo je_ps_escape($summary); ?>">
<meta property="og:url" content="<?php echo je_ps_escape($canonical); ?>">
<?php if ($hasPhoto): ?><meta property="og:image" content="<?php echo je_ps_escape('https://dishacomputerclasses.com' . $photoUrl); ?>"><?php endif; ?>
<?php else: ?><meta name="robots" content="noindex,follow"><?php endif; ?>
<?php include __DIR__ . '/head.php'; ?>
<style>
.je-alumni{--je-orange:#f46b18;--je-orange-deep:#cc4b07;--je-ink:#16223b;--je-muted:#59647a;color:var(--je-ink);background:#fffaf5}
.je-alumni *, .je-alumni *::before, .je-alumni *::after{box-sizing:border-box}
.je-alumni .je-wrap{width:min(1160px,calc(100% - 36px));margin-inline:auto}
.je-alumni .je-top{padding:24px 0 12px}
.je-alumni .je-back{font-weight:700;color:#bb4d0d;text-decoration:none}
.je-alumni .je-back:hover{text-decoration:underline}
.je-alumni .je-hero{padding:36px 0 74px;background:radial-gradient(circle at 84% 20%,#ffdec5 0,transparent 38%),linear-gradient(135deg,#fffaf5,#fff 65%,#fff0e4);border-bottom:1px solid #ffe0c9}
.je-alumni .je-hero-grid{display:grid;grid-template-columns:minmax(260px,.82fr) minmax(0,1.18fr);gap:clamp(28px,5vw,68px);align-items:center}
.je-alumni .je-poster{padding:10px;background:white;border:2px solid #ffd4b7;border-radius:26px;box-shadow:0 24px 55px rgba(82,44,22,.12);overflow:hidden}
.je-alumni .je-poster img{display:block;width:100%;height:auto;border-radius:17px}
.je-alumni .je-poster-placeholder{aspect-ratio:3/4;display:grid;place-items:center;color:#a24718;background:#fff0e2;border-radius:17px}
.je-alumni .je-eyebrow{display:inline-flex;align-items:center;gap:8px;font-size:.83rem;text-transform:uppercase;letter-spacing:.09em;font-weight:800;color:#bd4b07}
.je-alumni .je-series{display:inline-block;border-radius:999px;background:#fff0e4;color:#b34a0d;font-weight:800;padding:10px 17px;margin:12px 0 18px}
.je-alumni .je-hero h1{font-size:clamp(2.2rem,5vw,4.15rem);line-height:1.08;letter-spacing:-.035em;color:#14203b;margin:8px 0 18px;overflow-wrap:anywhere}
.je-alumni .je-role{font-size:clamp(1.2rem,2.5vw,1.7rem);font-weight:800;color:#ea5b0c}
.je-alumni .je-company{margin:13px 0 22px;font-size:1.12rem;color:#3d4960}
.je-alumni .je-company strong{color:#122347}
.je-alumni .je-summary{line-height:1.85;font-size:1.02rem;color:#4b5364;margin:19px 0 24px}
.je-alumni .je-stats{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px}
.je-alumni .je-stat{padding:14px 17px;border:1px solid #ffdcc3;background:#fff;border-radius:15px;min-width:0}
.je-alumni .je-stat span{display:block;color:#73685f;text-transform:uppercase;letter-spacing:.06em;font-weight:700;font-size:.71rem;margin-bottom:6px}
.je-alumni .je-stat strong{font-weight:800;line-height:1.4;overflow-wrap:anywhere;color:#16223b}
.je-alumni .je-actions{display:flex;flex-wrap:wrap;gap:11px;margin-top:23px}
.je-alumni .je-btn{display:inline-block;padding:12px 19px;border-radius:12px;background:#f2691c;color:white;font-weight:800;text-decoration:none}
.je-alumni .je-btn:hover{background:#c84c0b;color:white}
.je-alumni .je-btn-outline{color:#bc4f0e;background:white;border:1px solid #f4b68c}
.je-alumni .je-btn-outline:hover{color:white}
.je-alumni .je-section{padding:70px 0}
.je-alumni .je-section h2{font-size:clamp(1.65rem,3vw,2.4rem);color:#16223b;margin:10px 0 24px;line-height:1.25}
.je-alumni .je-kicker{color:#bd4b07;text-transform:uppercase;letter-spacing:.09em;font-size:.8rem;font-weight:800}
.je-alumni .je-columns{display:grid;grid-template-columns:minmax(0,1.55fr) minmax(280px,.85fr);gap:25px;align-items:start}
.je-alumni .je-panel{background:#fff;border:1px solid #f5ddc9;border-radius:22px;padding:clamp(22px,3vw,34px);box-shadow:0 12px 36px rgba(63,35,20,.045)}
.je-alumni .je-timeline{display:grid;gap:20px}
.je-alumni .je-step{border-left:4px solid #f36b19;padding:6px 0 8px 21px}
.je-alumni .je-step span{font-size:.76rem;font-weight:800;color:#b94c0e;letter-spacing:.06em;text-transform:uppercase}
.je-alumni .je-step h3{color:#182642;font-size:1.24rem;margin:7px 0 10px}
.je-alumni .je-step p{color:#536079;line-height:1.8;margin:0}
.je-alumni .je-glance{display:grid;gap:0}
.je-alumni .je-glance div{padding:13px 0;border-bottom:1px solid #f4e4d7}
.je-alumni .je-glance dt{font-size:.8rem;text-transform:uppercase;font-weight:800;color:#7b6a60;margin-bottom:5px}
.je-alumni .je-glance dd{margin:0;font-weight:700;color:#16223b;overflow-wrap:anywhere}
.je-alumni .je-faq-section{background:#fff5ec;border-top:1px solid #fce0ca}
.je-alumni .je-faq-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:15px}
.je-alumni .je-faq{padding:22px;border:1px solid #f7d8c1;background:#fff;border-radius:17px}
.je-alumni .je-faq h3{font-size:1rem;margin:0 0 10px;color:#172642}
.je-alumni .je-faq p{line-height:1.75;color:#546077;margin:0}
.je-alumni .je-notice{border-left:4px solid #f2691c;background:#fff;padding:18px 21px;color:#606374;line-height:1.7;border-radius:0 12px 12px 0;margin-top:25px}
.je-alumni .je-bottom{padding:50px 0;text-align:center}
@media(max-width:820px){.je-alumni .je-hero-grid,.je-alumni .je-columns{grid-template-columns:1fr}.je-alumni .je-poster{max-width:540px;margin-inline:auto}.je-alumni .je-hero{padding:20px 0 52px}.je-alumni .je-section{padding:50px 0}}
@media(max-width:560px){.je-alumni .je-stats,.je-alumni .je-faq-grid{grid-template-columns:1fr}.je-alumni .je-wrap{width:min(100% - 26px,1160px)}.je-alumni .je-hero h1{font-size:2.35rem}}
</style>
<?php if ($student):
$schema = [
    '@context' => 'https://schema.org', '@type' => 'ProfilePage',
    'name' => $name . ' | Disha Computer Classes Alumni', 'url' => $canonical,
    'mainEntity' => ['@type' => 'Person', 'name' => $name,
        'description' => $role . ' at ' . $company],
];
if ($hasPhoto) { $schema['primaryImageOfPage'] = 'https://dishacomputerclasses.com' . $photoUrl; }
?>
<script type="application/ld+json"><?php echo json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_INVALID_UTF8_SUBSTITUTE); ?></script>
<?php endif; ?>
</head>
<body class="defult-home">
<?php include __DIR__ . '/header.php'; ?>
<main class="je-alumni">
<?php if ($student): ?>
<div class="je-top"><div class="je-wrap"><a class="je-back" href="/student-placements">← All Student Placements</a></div></div>
<section class="je-hero" aria-labelledby="je-student-name">
<div class="je-wrap je-hero-grid">
<div class="je-poster">
<?php if ($hasPhoto): ?>
<img src="<?php echo je_ps_escape($photoUrl); ?>" alt="<?php echo je_ps_escape($name . ' Disha Computer Classes placement success poster'); ?>" width="720" loading="eager" decoding="async">
<?php else: ?><div class="je-poster-placeholder">Disha Computer Classes Alumni</div><?php endif; ?>
</div>
<div class="je-hero-copy">
<span class="je-eyebrow">Disha Computer Classes · Alumni Story</span>
<div><span class="je-series">★ Placement Success Series</span></div>
<p class="je-eyebrow">SKILLS / TRAINING / CAREERS</p>
<h1 id="je-student-name"><?php echo je_ps_escape($name); ?></h1>
<div class="je-role"><?php echo je_ps_escape($role); ?></div>
<p class="je-company">Reported placement at <strong><?php echo je_ps_escape($company); ?></strong></p>
<div class="je-stats">
<div class="je-stat"><span>Learning Area</span><strong><?php echo je_ps_escape($course); ?></strong></div>
<div class="je-stat"><span>Batch</span><strong><?php echo je_ps_escape($year); ?></strong></div>
<div class="je-stat"><span>Training Mode</span><strong><?php echo je_ps_escape($mode !== '' ? $mode : 'Not specified'); ?></strong></div>
<div class="je-stat"><span>Career Role</span><strong><?php echo je_ps_escape($role); ?></strong></div>
</div>
<p class="je-summary"><?php echo je_ps_escape($summary); ?></p>
<div class="je-actions">
<a class="je-btn" href="/student-placements">Explore More Success Stories</a>
<?php if ($hasLinkedin): ?><a class="je-btn je-btn-outline" href="<?php echo je_ps_escape($linkedin); ?>" target="_blank" rel="noopener noreferrer">View LinkedIn Profile ↗</a><?php endif; ?>
</div>
</div></div>
</section>
<section class="je-section"><div class="je-wrap">
<span class="je-kicker">A learner's journey</span>
<h2>Training and a reported career milestone</h2>
<div class="je-columns">
<div class="je-panel je-timeline">
<div class="je-step"><span>Disha Computer Classes · <?php echo je_ps_escape($year); ?></span>
<h3><?php echo je_ps_escape($course . ($mode !== '' ? ' · ' . $mode : '')); ?></h3>
<p><?php echo je_ps_escape($name . ' studied ' . $course . ' at Disha Computer Classes in the ' . $year . ' batch' . ($mode !== '' ? ' (' . $mode . ' mode)' : '') . '.'); ?></p>
<p style="margin-top:13px"><a class="je-back" href="/courses">Explore Disha Computer Classes courses ↗</a></p></div>
<div class="je-step"><span>Career milestone · institute-reported</span>
<h3><?php echo je_ps_escape($role . ' · ' . $company); ?></h3>
<p><?php echo je_ps_escape('Disha Computer Classes lists ' . $role . ' at ' . $company . ' as the career outcome for ' . $name . '. Employment start dates and compensation have not been supplied.'); ?></p>
</div>
<?php if (!empty($student['project'])): ?><div class="je-step"><span>Learning and projects</span><h3>Project experience</h3><p><?php echo je_ps_escape($student['project']); ?></p></div><?php endif; ?>
<?php if (!empty($student['quote'])): ?><div class="je-step"><span>Student experience</span><h3>Alumni reflection</h3><blockquote><?php echo je_ps_escape($student['quote']); ?></blockquote></div><?php endif; ?>
</div>
<aside class="je-panel"><h2>At a glance</h2>
<dl class="je-glance">
<div><dt>Student</dt><dd><?php echo je_ps_escape($name); ?></dd></div>
<div><dt>Learning area</dt><dd><?php echo je_ps_escape($course); ?></dd></div>
<div><dt>Training mode</dt><dd><?php echo je_ps_escape($mode !== '' ? $mode : 'Not specified'); ?></dd></div>
<div><dt>Batch</dt><dd><?php echo je_ps_escape($year); ?></dd></div>
<div><dt>Reported role</dt><dd><?php echo je_ps_escape($role); ?></dd></div>
<div><dt>Employer</dt><dd><?php echo je_ps_escape($company); ?></dd></div>
</dl>
<?php if ($hasPhoto): ?><p style="margin-top:20px"><a class="je-back" href="<?php echo je_ps_escape($photoUrl); ?>" target="_blank" rel="noopener noreferrer">View original placement poster ↗</a></p><?php endif; ?>
</aside></div>
<p class="je-notice">This profile uses student information submitted for publication. It describes an individual reported placement, not a guarantee of employment, compensation or joining timelines for future learners.</p>
</div></section>
<section class="je-section je-faq-section"><div class="je-wrap">
<span class="je-kicker">Questions about this story</span>
<h2>Frequently asked questions about <?php echo je_ps_escape($name); ?></h2>
<div class="je-faq-grid">
<?php foreach ($faqs as $faq): ?>
<article class="je-faq"><h3><?php echo je_ps_escape($faq[0]); ?></h3><p><?php echo je_ps_escape($faq[1]); ?></p></article>
<?php endforeach; ?>
</div></div></section>
<div class="je-bottom"><div class="je-wrap"><a class="je-btn" href="/student-placements">← Back to All Student Placements</a> <a class="je-btn je-btn-outline" href="/enquiry">Ask About Training</a></div></div>
<?php else: ?>
<section class="je-section"><div class="je-wrap"><h1>Student Profile Not Found</h1><p>This placement profile is unavailable.</p><p><a class="je-btn" href="/student-placements">Browse Student Placements</a></p></div></section>
<?php endif; ?>
</main>
<?php include __DIR__ . '/footer.php'; ?>
</body>
</html>
