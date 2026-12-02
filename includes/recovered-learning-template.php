<?php
// Included only by an explicit, reviewed public wrapper; no query-based page generation.
$pages = json_decode(file_get_contents(__DIR__ . '/recovered-learning-pages.json'), true);
$page = $pages[$learningSlug ?? ''] ?? null;
if (!$page) { http_response_code(404); exit('Page not found'); }
$esc = static fn($value) => htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
$canonical = 'https://dishacomputerclasses.com/' . $learningSlug;
$pageTitle = $page['title'] . ' | Disha Computer Classes';
$pageDescription = $page['lead'] . '. Read practical exercises, project checkpoints and study guidance from Disha Computer Classes.';
?>
<!doctype html>
<html lang="en-IN">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= $esc($pageTitle) ?></title>
<meta name="description" content="<?= $esc($pageDescription) ?>">
<link rel="canonical" href="<?= $esc($canonical) ?>">
<?php include dirname(__DIR__) . '/head.php'; ?>
<script type="application/ld+json"><?= json_encode(['@context'=>'https://schema.org','@type'=>'LearningResource','name'=>$page['title'],'description'=>$page['lead'],'url'=>$canonical,'inLanguage'=>'en-IN','learningResourceType'=>'Study guide','provider'=>['@type'=>'EducationalOrganization','name'=>'Disha Computer Classes','url'=>'https://dishacomputerclasses.com/']], JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) ?></script>
</head>
<body class="defult-home je-course-page">
<?php include dirname(__DIR__) . '/header.php'; ?>
<main>
<section class="je-hero"><div class="container">
<p class="je-breadcrumb"><a href="/">Home</a> / <a href="/free-tutorials">Free Tutorials</a></p>
<span class="je-kicker">Practical Learning Guide</span>
<h1><?= $esc($page['title']) ?></h1>
<p class="je-hero-lead"><?= $esc($page['lead']) ?></p>
<p>This self-study guide explains the topic and provides a practical starting point. For trainer-led learning, review the related course and request the current syllabus and batch details.</p>
<a class="je-primary-btn" href="#study-plan">Read the Study Plan</a>
</div></section>
<section class="je-section" id="study-plan"><div class="container"><div class="row">
<article class="col-lg-8">
<?php foreach ($page['sections'] as [$heading, $body]): ?>
<section class="je-content-card mb-4"><h2><?= $esc($heading) ?></h2><p><?= $esc($body) ?></p></section>
<?php endforeach; ?>
<?php foreach (($page['examples'] ?? []) as $example): ?>
<section class="je-content-card mb-4"><h2><?= $esc($example['heading']) ?></h2>
<pre class="je-lesson-code" tabindex="0" aria-label="<?= $esc($example['heading']) ?>" style="max-width:100%;overflow:auto;white-space:pre;"><code><?= $esc($example['code']) ?></code></pre>
<h3>Expected result</h3><pre style="max-width:100%;overflow:auto;white-space:pre-wrap;"><?= $esc($example['expected']) ?></pre></section>
<?php endforeach; ?>
<?php if (!empty($page['sources'])): ?><section class="je-content-card mb-4"><h2>Further reading</h2><ul>
<?php foreach ($page['sources'] as $source): ?><li><a href="<?= $esc($source['url']) ?>" rel="noopener"><?= $esc($source['label']) ?></a></li><?php endforeach; ?>
</ul></section><?php endif; ?>
<section class="je-content-card"><h2>Check your progress</h2><p>Keep your working files, test cases and notes together. Explain one design decision, demonstrate a failure case and list what you would improve next. These concrete outputs make it easier to identify the next skill to practice.</p></section>
</article>
<aside class="col-lg-4"><div class="je-sidebar-card">
<h2>Continue learning</h2>
<p><a href="/<?= $esc($page['course']) ?>">Explore the related course</a></p>
<p><a href="/recovered-learning-guides">Browse practical study guides</a></p>
<p><a href="/courses">View the course catalog</a></p>
<a class="je-primary-btn" href="/enquiry">Ask for Course Details</a>
</div></aside>
</div></div></section>
</main>
<?php include dirname(__DIR__) . '/footer.php'; ?>
</body></html>
