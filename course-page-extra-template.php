<?php
require_once __DIR__ . '/course-card-data.php';
require_once __DIR__ . '/includes/course-brochures.php';
$course = $course ?? null;
$courseBrochure = je_course_brochure_url($course['slug'] ?? '');
$courseAssetImages = [
    'advanced-excel-course-jaipur.php' => 'courses/advanced-excel-course-jaipur-disha-computer-classes.webp',
    'ai-tools-course-jaipur.php' => 'courses/ai-tools-course-jaipur-disha-computer-classes.webp',
    'android-course-jaipur.php' => 'courses/android-course-jaipur-disha-computer-classes.webp',
    'ccna-course-jaipur.php' => 'courses/ccna-course-jaipur-disha-computer-classes.webp',
    'ccnp-course-jaipur.php' => 'courses/ccnp-course-jaipur-disha-computer-classes.webp',
    'figma-course-jaipur.php' => 'courses/figma-course-jaipur-disha-computer-classes.webp',
    'flutter-course-jaipur.php' => 'courses/flutter-course-jaipur-disha-computer-classes.webp',
    'ios-app-development-course-jaipur.php' => 'courses/ios-app-development-course-jaipur-disha-computer-classes.webp',
];
$courseSyllabusPdfs = [
    'advanced-java-course-jaipur.php' => 'courses/disha-computer-classes-academy-advanced-java-course-syllabus.pdf',
    'c-plus-plus-course-jaipur.php' => 'courses/disha-computer-classes-academy-c-plus-plus-programming-course-syllabus.pdf',
    'c-programming-course-jaipur.php' => 'courses/disha-computer-classes-academy-c-programming-course-syllabus.pdf',
    'core-java-course-jaipur.php' => 'courses/disha-computer-classes-academy-core-java-course-syllabus.pdf',
    'data-analytics-course-jaipur.php' => 'courses/disha-computer-classes-academy-data-analytics-course-syllabus.pdf',
    'figma-course-jaipur.php' => 'courses/disha-computer-classes-academy-ux-ui-figma-course-syllabus.pdf',
    'javascript-course-jaipur.php' => 'courses/disha-computer-classes-academy-complete-javascript-course-syllabus.pdf',
    'machine-learning-course-jaipur.php' => 'courses/disha-computer-classes-academy-machine-learning-course-syllabus.pdf',
    'node-js-course-jaipur.php' => 'courses/disha-computer-classes-academy-node-js-course-syllabus.pdf',
    'node-js-development-course-jaipur.php' => 'courses/disha-computer-classes-academy-node-js-course-syllabus.pdf',
    'react-js-course-jaipur.php' => 'courses/disha-computer-classes-academy-react-js-course-syllabus.pdf',
    'react-development-course-jaipur.php' => 'courses/disha-computer-classes-academy-react-js-course-syllabus.pdf',
    'spring-boot-course-jaipur.php' => 'courses/disha-computer-classes-academy-backend-development-with-java-spring-boot-course-syllabus.pdf',
    'spring-framework-course-jaipur.php' => 'courses/disha-computer-classes-academy-java-frameworks-course-syllabus.pdf',
    'ui-ux-design-course-jaipur.php' => 'courses/disha-computer-classes-academy-ux-ui-figma-course-syllabus.pdf',
    'web-designing-course-jaipur.php' => 'courses/disha-computer-classes-academy-web-designing-course-syllabus.pdf',
];
$combinedBrochure = 'assets/brochures/mern-react-native-course-brochure-jaipur.pdf';
$hasCombinedBrochure = in_array($course['slug'] ?? '', ['mern-stack-course-jaipur.php', 'react-native-course-jaipur.php'], true)
    && is_file(__DIR__ . '/' . $combinedBrochure);
if ($course && !empty($course['slug'])) {
    if (isset($courseAssetImages[$course['slug']])) {
        $course['image'] = $courseAssetImages[$course['slug']];
    }
    $course['image'] = je_course_card_image($course['slug'], $course['image'] ?? 'assets/images/courses/home14/1.jpg');
    if (empty($course['syllabus']) && isset($courseSyllabusPdfs[$course['slug']])) {
        $course['syllabus'] = $courseSyllabusPdfs[$course['slug']];
    }
}
if (!$course || empty($course['slug']) || empty($course['name'])) {
    http_response_code(404);
    $pageTitle = 'Course Not Found | Disha Computer Classes';
    $pageDescription = 'The requested course page could not be found.';
    $canonical = 'https://dishacomputerclasses.com/courses';
} else {
    $pageTitle = !empty($course['seoTitle']) && is_string($course['seoTitle']) ? $course['seoTitle'] : ($course['name'] . ' | Disha Computer Classes');
    $pageDescription = $course['lead'] . ' Practical project-focused training at Disha Computer Classes.';
    $canonical = 'https://dishacomputerclasses.com/' . preg_replace('/\\.php$/i', '', $course['slug']);
}
?>
<!doctype html>
<html lang="en-IN">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?php echo htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?></title>
<meta name="description" content="<?php echo htmlspecialchars($pageDescription, ENT_QUOTES, 'UTF-8'); ?>">
<link rel="canonical" href="<?php echo htmlspecialchars($canonical, ENT_QUOTES, 'UTF-8'); ?>">
<?php include __DIR__ . '/head.php'; ?>
<?php if ($course): ?>
<script type="application/ld+json"><?php echo json_encode([
'@context'=>'https://schema.org','@type'=>'Course','name'=>$course['name'],
'description'=>$pageDescription,'url'=>$canonical,
'provider'=>['@type'=>'EducationalOrganization','name'=>'Disha Computer Classes','url'=>'https://dishacomputerclasses.com/'],
'areaServed'=>['@type'=>'City','name'=>'Jaipur'],'inLanguage'=>'en-IN'
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?></script>
<?php endif; ?>
</head>
<body class="defult-home je-course-page">
<?php include __DIR__ . '/header.php'; ?>
<?php if (!$course): ?>
<main class="je-section"><div class="container"><h1>Course not found</h1><p>Please visit our course catalog.</p><a class="je-primary-btn" href="courses">View Courses</a></div></main>
<?php else: ?>
<main>
<section class="je-hero"><div class="container"><div class="row align-items-center">
<div class="col-lg-8">
<div class="je-breadcrumb"><a href="index">Home</a> / <a href="courses">Courses</a> / <?php echo htmlspecialchars($course['name']); ?></div>
<span class="je-kicker"><?php echo htmlspecialchars($course['kicker']); ?></span>
<h1><?php echo htmlspecialchars($course['name']); ?></h1>
<p class="je-hero-lead"><?php echo htmlspecialchars($course['lead']); ?></p>
<ul class="je-hero-points"><?php foreach (array_slice($course['chips'],0,4) as $chip): ?><li><i class="fa <?php echo htmlspecialchars($course['icon']); ?>"></i><?php echo htmlspecialchars($chip); ?></li><?php endforeach; ?></ul>
<a href="#enquiry" class="je-primary-btn">Request Course Details <i class="fa fa-arrow-right ml-2"></i></a>
<a href="#curriculum" class="je-outline-btn">View Curriculum</a>
<?php if ($courseBrochure !== null): ?>
<a href="<?php echo htmlspecialchars($courseBrochure, ENT_QUOTES, 'UTF-8'); ?>" class="je-outline-btn" target="_blank" rel="noopener">Download Course Brochure (PDF)</a>
<?php elseif (!empty($course['syllabus'])): ?>
<a href="<?php echo htmlspecialchars($course['syllabus'], ENT_QUOTES, 'UTF-8'); ?>" class="je-outline-btn" target="_blank" rel="noopener">Download Syllabus PDF</a>
<?php endif; ?>
<?php if ($hasCombinedBrochure): ?>
<a href="/<?php echo htmlspecialchars($combinedBrochure, ENT_QUOTES, 'UTF-8'); ?>" class="je-outline-btn" download>MERN + React Native Brochure (PDF)</a>
<?php endif; ?>
</div>
<div class="col-lg-4"><div class="je-course-media-card">
<img src="<?php echo htmlspecialchars($course['image']); ?>" alt="<?php echo htmlspecialchars($course['name']); ?>" loading="eager" fetchpriority="high">
<div class="inner"><div class="je-chip-row"><?php foreach ($course['chips'] as $chip): ?><span><?php echo htmlspecialchars($chip); ?></span><?php endforeach; ?></div><a class="je-primary-btn w-100" href="#enquiry">Get Batch Details</a></div>
</div></div></div></div></section>

<section class="je-trust-bar"><div class="container"><div class="row no-gutters">
<div class="col-6 col-lg-3 je-trust-item"><strong>1996</strong><span>Established in Jaipur</span></div>
<div class="col-6 col-lg-3 je-trust-item"><strong>Hands-On</strong><span>Practical learning</span></div>
<div class="col-6 col-lg-3 je-trust-item"><strong>Projects</strong><span>Portfolio practice</span></div>
<div class="col-6 col-lg-3 je-trust-item"><strong>Career</strong><span>Interview guidance</span></div>
</div></div></section>

<section class="je-section" id="overview"><div class="container"><div class="row">
<div class="col-lg-8">
<div class="je-section-title"><span class="eyebrow">Course Overview</span><h2><?php echo htmlspecialchars($course['overviewTitle'] ?? 'Learn through a structured, practical development workflow.', ENT_QUOTES, 'UTF-8'); ?></h2><p><?php echo htmlspecialchars($course['lead']); ?> The training connects concepts, assignments and project implementation.</p></div>
<div class="row"><?php foreach (array_slice($course['chips'],0,4) as $i=>$chip): ?><div class="col-md-6 mb-4"><div class="je-feature-card"><div class="je-feature-icon"><i class="fa <?php echo htmlspecialchars($course['icon']); ?>"></i></div><h3><?php echo htmlspecialchars($chip); ?></h3><p><?php echo htmlspecialchars($course['chipDescriptions'][$i] ?? 'Learn with trainer-led examples, hands-on practice and project-oriented exercises.', ENT_QUOTES, 'UTF-8'); ?></p></div></div><?php endforeach; ?></div>
</div>
<div class="col-lg-4">
<?php je_render_design_card(); ?><div class="je-sidebar"><div class="je-sidebar-card" id="enquiry">
<h3>Get Course Details</h3>
<form action="lead-submit" method="post">
<input type="hidden" name="source" value="<?php echo htmlspecialchars($course['name']); ?>">
<input aria-label="Your name" class="je-form-control" type="text" name="name" placeholder="Your Name" autocomplete="name" required>
<input aria-label="Mobile number" class="je-form-control" type="tel" name="phone" placeholder="Mobile Number" autocomplete="tel" required>
<input aria-label="Email address (optional)" class="je-form-control" type="email" name="email" placeholder="Email Address" autocomplete="email">
<input aria-label="Course" class="je-form-control" type="text" name="course" value="<?php echo htmlspecialchars($course['name']); ?>" readonly>
<button class="je-submit-btn" type="submit">Request Callback</button>
</form></div></div></div>
</div></div></section>

<section class="je-section je-section-soft" id="curriculum"><div class="container">
<div class="je-section-title"><span class="eyebrow"><?php echo htmlspecialchars($course['curriculumEyebrow'] ?? 'Curriculum', ENT_QUOTES, 'UTF-8'); ?></span><h2><?php echo htmlspecialchars($course['curriculumTitle'] ?? ($course['name'] . ' syllabus'), ENT_QUOTES, 'UTF-8'); ?></h2><p><?php echo htmlspecialchars($course['curriculumLead'] ?? 'Foundations first, followed by practical implementation and project work.', ENT_QUOTES, 'UTF-8'); ?></p></div>
<div class="row"><?php foreach ($course['modules'] as $i=>$module): ?><div class="col-md-6 col-lg-3 mb-4"><div class="je-content-card h-100"><h3><?php echo sprintf('%02d',$i+1); ?></h3><p><?php echo htmlspecialchars($module); ?></p></div></div><?php endforeach; ?></div>
</div></section>

<?php if (!empty($course['lab']) && is_array($course['lab'])): ?>
<section class="je-section" id="backend-lab"><div class="container">
<div class="je-section-title">
<span class="eyebrow">Runnable Backend Lab</span>
<h2><?php echo htmlspecialchars((string)($course['lab']['title'] ?? 'Backend service lab'), ENT_QUOTES, 'UTF-8'); ?></h2>
<p><?php echo htmlspecialchars((string)($course['lab']['intro'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></p>
</div>
<div class="row">
<div class="col-lg-7 mb-4"><div class="je-content-card h-100">
<h3>Run the exercise</h3>
<p><code><?php echo htmlspecialchars((string)($course['lab']['command'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></code></p>
<p><a class="je-primary-btn" href="<?php echo htmlspecialchars((string)($course['lab']['download'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>" download>Download tested Java source</a></p>
<p>This plain Java 17 lab isolates service-layer retry behaviour before the same rule is connected to a Spring MVC controller and persistence layer.</p>
</div></div>
<div class="col-lg-5 mb-4"><div class="je-content-card h-100">
<h3>Review rubric</h3>
<ul><?php foreach (($course['lab']['checks'] ?? []) as $check): ?><li><?php echo htmlspecialchars((string)$check, ENT_QUOTES, 'UTF-8'); ?></li><?php endforeach; ?></ul>
<?php if (!empty($course['lab']['sources'])): ?>
<h3>Primary references</h3>
<ul><?php foreach ($course['lab']['sources'] as $source): ?><li><a href="<?php echo htmlspecialchars((string)($source['href'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener"><?php echo htmlspecialchars((string)($source['label'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></a></li><?php endforeach; ?></ul>
<?php endif; ?>
</div></div>
</div>
</div></section>
<?php endif; ?>

<?php if (!empty($course['relatedLinks'])): ?>
<section class="je-section"><div class="container">
<div class="je-section-title"><span class="eyebrow"><?php echo htmlspecialchars($course['relatedEyebrow'] ?? 'Java Learning Paths', ENT_QUOTES, 'UTF-8'); ?></span><h2><?php echo htmlspecialchars($course['relatedTitle'] ?? 'Continue into a focused Java specialization.', ENT_QUOTES, 'UTF-8'); ?></h2><p><?php echo htmlspecialchars($course['relatedLead'] ?? 'Choose a supporting path after reviewing the broad Java course roadmap.', ENT_QUOTES, 'UTF-8'); ?></p></div>
<div class="row"><?php foreach ($course['relatedLinks'] as $related): ?><div class="col-md-6 col-lg-3 mb-4"><div class="je-content-card h-100"><h3><a href="<?php echo htmlspecialchars($related['href'], ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($related['label'], ENT_QUOTES, 'UTF-8'); ?></a></h3><p><?php echo htmlspecialchars($related['description'] ?? 'Review the focused syllabus and practical learning path.', ENT_QUOTES, 'UTF-8'); ?></p></div></div><?php endforeach; ?></div>
</div></section>
<?php endif; ?>

<section class="je-section" id="projects"><div class="container">
<div class="je-section-title"><span class="eyebrow">Projects</span><h2>Practice with portfolio-ready development projects.</h2><p>Use the course tools to plan, build, test and explain practical work.</p></div>
<div class="row"><?php foreach ($course['projects'] as $i=>$project): ?><div class="col-md-6 col-lg-3 mb-4"><div class="je-project"><div class="num"><?php echo sprintf('%02d',$i+1); ?></div><h3><?php echo htmlspecialchars($project); ?></h3><p><?php echo htmlspecialchars($course['projectDescriptions'][$i] ?? 'Build and present this project using the course workflow.', ENT_QUOTES, 'UTF-8'); ?></p></div></div><?php endforeach; ?></div>
</div></section>

<section class="je-section je-section-dark"><div class="container">
<div class="je-section-title"><span class="eyebrow">Career Preparation</span><h2>Prepare for entry-level development roles.</h2><p>Role readiness depends on practice, projects, interview performance and employer requirements.</p></div>
<div class="row"><?php foreach ($course['roles'] as $role): ?><div class="col-6 col-lg-3 mb-4"><div class="je-stat-box"><strong><i class="fa fa-briefcase"></i></strong><span><?php echo htmlspecialchars($role); ?></span></div></div><?php endforeach; ?></div>
</div></section>
<?php if (($course['slug'] ?? '') === 'java-interview-preparation-jaipur.php') include __DIR__ . '/includes/industry-profile-reading.php'; ?>
</main>
<div class="je-mobile-cta"><a href="tel:<?php echo je_business_text('phone'); ?>"><i class="fa fa-phone mr-1"></i> Call</a><a href="#enquiry"><i class="fa fa-paper-plane mr-1"></i> Enquire</a></div>
<?php endif; ?>
<?php include __DIR__ . '/footer.php'; ?>
</body>
</html>
