<?php
$profiles = array_values(array_filter(require __DIR__ . '/placement-students-data.php', static function ($student) {
    return is_array($student) && ($student['approved'] ?? false) === true
        && !empty($student['slug']) && !empty($student['name'])
        && !empty($student['company']) && !empty($student['role'])
        && !empty($student['course']) && !empty($student['year']);
}));
usort($profiles, static fn($a, $b) => strcmp((string)$b['year'], (string)$a['year']));
function je_placement_escape($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
?>
<!doctype html>
<html lang="en-IN">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Student Placement Success Stories in Jaipur | Disha Computer Classes</title>
<meta name="description" content="Explore verified Disha Computer Classes student placement stories, courses, job roles and employers. Discover career training and placement assistance in Jaipur.">
<link rel="canonical" href="https://dishacomputerclasses.com/student-placements">
<?php include __DIR__ . '/head.php'; ?>
<style>
.je-placement-hero{background:linear-gradient(125deg,#101d39,#1d4676);color:#fff;padding:92px 0 76px}
.je-placement-hero h1{color:#fff;font-size:clamp(2rem,4vw,3.35rem);line-height:1.15}
.je-placement-hero p{color:#e4edff;font-size:1.12rem;max-width:750px}
.je-placement-section{padding:75px 0;background:#f5f7fb}
.je-placement-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:24px;margin-top:36px}
.je-placement-card{background:#fff;border-radius:18px;overflow:hidden;box-shadow:0 12px 38px rgba(20,42,75,.08);height:100%;border:1px solid #e6ebf2}
.je-placement-card img{width:100%;height:240px;object-fit:cover}
.je-placement-card-content{padding:24px}
.je-placement-card h2{font-size:1.35rem;margin:0 0 8px}
.je-placement-card p{margin-bottom:9px}
.je-placement-pill{display:inline-block;color:#135188;background:#e9f2ff;padding:5px 12px;border-radius:24px;font-size:.84rem;font-weight:700}
.je-placement-empty{background:#fff;border:1px solid #dfe7f1;border-radius:18px;padding:40px;max-width:800px;margin:32px auto 0;text-align:center}
.je-placement-empty h2{font-size:1.55rem}
.je-placement-button{display:inline-block;margin-top:12px;padding:13px 22px;border-radius:8px;background:#f26d24;color:#fff;font-weight:700}
.je-placement-button:hover{color:#fff;background:#cf5417}
.je-placement-note{font-size:.92rem;color:#566277;margin-top:25px}
.je-placement-hero{background:linear-gradient(120deg,#fff5eb,#fff)!important;color:#171717!important;border-bottom:4px solid #ff6b16}.je-placement-hero h1{color:#171717!important}.je-placement-hero p{color:#444!important}.je-placement-section{background:#fffaf6}.je-placement-card{border:1px solid #ffd0af;transition:transform .2s,box-shadow .2s}.je-placement-card:hover{transform:translateY(-5px);box-shadow:0 18px 42px rgba(155,68,20,.16)}.je-placement-card img{height:auto;aspect-ratio:4/5;object-fit:cover}.je-placement-pill{background:#fff0e5;color:#a94409}.je-placement-card-content{border-top:3px solid #ff6b16}.je-placement-card .je-card-full-link{display:block;color:inherit;text-decoration:none}.je-placement-card .je-card-full-link:focus-visible{outline:3px solid #ff6b16;outline-offset:-3px}.je-placement-card .je-placement-read{font-weight:700;color:#db570f}</style>
<script type="application/ld+json"><?php echo json_encode(['@context'=>'https://schema.org','@type'=>'CollectionPage','name'=>'Student Placement Success Stories','url'=>'https://dishacomputerclasses.com/student-placements','description'=>'Student placement stories from Disha Computer Classes.','mainEntity'=>['@type'=>'ItemList','itemListElement'=>array_map(static fn($s,$i)=>['@type'=>'ListItem','position'=>$i+1,'name'=>$s['name'].' - '.$s['role'],'url'=>'https://dishacomputerclasses.com/placement-student?student='.rawurlencode($s['slug'])],$profiles,array_keys($profiles))]], JSON_UNESCAPED_SLASHES|JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT); ?></script>
</head>
<body class="defult-home">
<?php include __DIR__ . '/header.php'; ?>
<main>
<section class="je-placement-hero"><div class="container">
<p style="font-weight:700;letter-spacing:.08em;text-transform:uppercase">Student Achievements • Career Outcomes</p>
<h1>Student Placement Success Stories</h1>
<p>Meet Disha Computer Classes alumni through their training backgrounds and professional milestones.</p>
<a class="je-placement-button" href="placement-assistance">Explore Placement Assistance</a>
</div></section>
<section class="je-placement-section"><div class="container">
<h2 class="text-center">Meet Our Placed Students</h2>
<p class="text-center">Explore student journeys, courses and career outcomes.</p>
<?php if (!$profiles): ?>
<div class="je-placement-empty"><h2>Student success profiles are being verified</h2>
<p>We will feature student names, courses, employers and job roles after receiving confirmation and publishing permission. In the meantime, explore our career support and IT training programs.</p>
<a class="je-placement-button" href="courses">Explore Courses</a></div>
<?php else: ?>
<div class="je-placement-grid">
<?php foreach($profiles as $student): ?>
<article class="je-placement-card"><a class="je-card-full-link" href="placement-student?student=<?php echo rawurlencode($student['slug']); ?>" aria-label="View <?php echo je_placement_escape($student['name']); ?> placement profile">
<?php if (!empty($student['photo']) && is_file(__DIR__ . '/' . ltrim($student['photo'],'/'))): ?>
<img src="/<?php echo je_placement_escape(ltrim($student['photo'],'/')); ?>" loading="lazy" alt="Portrait of <?php echo je_placement_escape($student['name']); ?>">
<?php endif; ?>
<div class="je-placement-card-content">
<span class="je-placement-pill"><?php echo je_placement_escape($student['year']); ?> Placement</span>
<h2><?php echo je_placement_escape($student['name']); ?></h2>
<p><strong><?php echo je_placement_escape($student['role']); ?></strong> at <?php echo je_placement_escape($student['company']); ?></p>
<p>Course: <?php echo je_placement_escape($student['course']); ?></p>
<span class="je-placement-read">View Alumni Profile →</span>
</div></a></article>
<?php endforeach; ?>
</div>
<?php endif; ?>
<p class="je-placement-note">Hiring decisions depend on employers and each candidate's skills. Placement assistance does not guarantee employment.</p>
</div></section>
</main>
<?php include __DIR__ . '/footer.php'; ?>
</body></html>