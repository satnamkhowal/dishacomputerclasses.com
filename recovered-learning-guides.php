<?php
$pages = json_decode(file_get_contents(__DIR__ . '/includes/recovered-learning-pages.json'), true);
$esc = static fn($value) => htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
?>
<!doctype html><html lang="en-IN"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Practical Programming and IT Study Guides | Disha Computer Classes</title>
<meta name="description" content="Study DBMS, DSA, system design, deep learning, computer vision, NLP, operating systems, Python data analysis and web development with practical exercises.">
<link rel="canonical" href="https://dishacomputerclasses.com/recovered-learning-guides">
<?php include __DIR__ . '/head.php'; ?>
</head><body class="defult-home je-course-page">
<?php include __DIR__ . '/header.php'; ?>
<main><section class="je-hero"><div class="container"><h1>Practical Programming and IT Study Guides</h1><p class="je-hero-lead">Work through a focused topic, build a small project and check what you can explain.</p></div></section>
<section class="je-section"><div class="container"><div class="row">
<?php foreach ($pages as $slug => $page): ?><article class="col-md-6 mb-4"><div class="je-content-card h-100"><h2><a href="/<?= $esc($slug) ?>"><?= $esc($page['title']) ?></a></h2><p><?= $esc($page['lead']) ?></p></div></article><?php endforeach; ?>
</div><p><a href="/courses">Explore trainer-led course options</a> or <a href="/free-tutorials">browse the tutorial library</a>.</p></div></section></main>
<?php include __DIR__ . '/footer.php'; ?>
</body></html>
