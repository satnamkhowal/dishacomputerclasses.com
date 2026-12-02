<?php
$faculty = require __DIR__ . '/faculty-data.php';
$mentorKey = $mentorKey ?? '';
$mentor = $faculty[$mentorKey] ?? null;

if (!$mentor) {
    http_response_code(404);
    $pageTitle = 'Mentor Profile Not Found | Disha Computer Classes';
    $pageDescription = 'The requested Disha Computer Classes mentor profile could not be found.';
    $canonical = 'https://dishacomputerclasses.com/our-trainers';
} else {
    $pageTitle = $mentor['meta_title'];
    $pageDescription = $mentor['meta_description'];
    $canonical = 'https://dishacomputerclasses.com/' . $mentor['slug'];
}

function je_faculty_h($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>
<!doctype html>
<html lang="en-IN">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?php echo je_faculty_h($pageTitle); ?></title>
<meta name="description" content="<?php echo je_faculty_h($pageDescription); ?>">
<link rel="canonical" href="<?php echo je_faculty_h($canonical); ?>">
<?php include __DIR__ . '/head.php'; ?>
<link rel="stylesheet" href="/assets/css/faculty-profiles.css">
<?php if ($mentor): ?>
<meta property="og:type" content="profile">
<meta property="og:image" content="<?php echo je_faculty_h('https://dishacomputerclasses.com/' . $mentor['image']); ?>">
<meta property="og:image:width" content="1122">
<meta property="og:image:height" content="1402">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:image" content="<?php echo je_faculty_h('https://dishacomputerclasses.com/' . $mentor['image']); ?>">
<?php
$personSchema = [
    '@context' => 'https://schema.org',
    '@type' => 'Person',
    '@id' => $canonical . '#person',
    'name' => $mentor['name'],
    'jobTitle' => $mentor['role'],
    'url' => $canonical,
    'image' => 'https://dishacomputerclasses.com/' . $mentor['image'],
    'worksFor' => [
        '@type' => 'EducationalOrganization',
        'name' => 'Disha Computer Classes',
        'url' => 'https://dishacomputerclasses.com/',
    ],
    'knowsAbout' => $mentor['skills'],
];
$profileSchema = [
    '@context' => 'https://schema.org',
    '@type' => 'ProfilePage',
    'name' => $mentor['name'] . ' - ' . $mentor['role'],
    'url' => $canonical,
    'mainEntity' => ['@id' => $canonical . '#person'],
    'isPartOf' => ['@id' => 'https://dishacomputerclasses.com/#website'],
];
$breadcrumbSchema = [
    '@context' => 'https://schema.org',
    '@type' => 'BreadcrumbList',
    'itemListElement' => [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => 'https://dishacomputerclasses.com/'],
        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Our Trainers', 'item' => 'https://dishacomputerclasses.com/our-trainers'],
        ['@type' => 'ListItem', 'position' => 3, 'name' => $mentor['name'], 'item' => $canonical],
    ],
];
?>
<script type="application/ld+json"><?php echo json_encode($personSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?></script>
<script type="application/ld+json"><?php echo json_encode($profileSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?></script>
<script type="application/ld+json"><?php echo json_encode($breadcrumbSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?></script>
<?php endif; ?>
</head>
<body class="defult-home je-faculty-page">
<?php include __DIR__ . '/header.php'; ?>

<?php if (!$mentor): ?>
<main class="je-faculty-shell">
    <section class="je-faculty-section">
        <div class="container">
            <div class="je-empty-state">
                <span class="je-faculty-kicker">Disha Computer Classes</span>
                <h1>Mentor profile not found</h1>
                <p>Explore the current Disha Computer Classes mentor directory.</p>
                <a class="je-faculty-btn je-faculty-btn-primary" href="our-trainers">Meet Our Trainers</a>
            </div>
        </div>
    </section>
</main>
<?php else: ?>
<main class="je-faculty-shell">
    <section class="je-faculty-hero">
        <div class="je-faculty-grid-bg" aria-hidden="true"></div>
        <div class="container">
            <nav class="je-faculty-breadcrumb" aria-label="Breadcrumb">
                <a href="index">Home</a><span>/</span><a href="our-trainers">Our Trainers</a><span>/</span><span><?php echo je_faculty_h($mentor['name']); ?></span>
            </nav>
            <div class="row align-items-center">
                <div class="col-lg-5">
                    <div class="je-portrait-wrap">
                        <div class="je-portrait-frame">
                            <img src="/<?php echo je_faculty_h($mentor['image']); ?>"
                                 width="1122" height="1402"
                                 alt="<?php echo je_faculty_h($mentor['image_alt']); ?>"
                                 loading="eager" fetchpriority="high">
                        </div>
                        <div class="je-portrait-note">
                            <span class="je-live-dot"></span>
                            <div><strong>Mentor at Disha Computer Classes</strong><small>Jaipur, Rajasthan</small></div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="je-mentor-intro">
                        <span class="je-faculty-kicker">Meet Your Mentor</span>
                        <h1><?php echo je_faculty_h($mentor['name']); ?></h1>
                        <p class="je-role"><?php echo je_faculty_h($mentor['role']); ?></p>
                        <p class="je-summary"><?php echo je_faculty_h($mentor['summary']); ?></p>
                        <div class="je-skill-cloud" aria-label="Mentorship skills">
                            <?php foreach ($mentor['skills'] as $skill): ?>
                                <span><?php echo je_faculty_h($skill); ?></span>
                            <?php endforeach; ?>
                        </div>
                        <div class="je-hero-actions">
                            <a class="je-faculty-btn je-faculty-btn-primary" href="enquiry">Ask About Current Batches <i class="fa fa-arrow-right"></i></a>
                            <a class="je-faculty-btn je-faculty-btn-ghost" href="our-trainers">Explore All Mentors</a>
                        </div>
                        <p class="je-profile-note">Profile content describes the mentorship focus published by Disha Computer Classes; no unsupported employment history, ratings or placement claims are added.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="je-faculty-section je-faculty-section-white">
        <div class="container">
            <div class="row">
                <div class="col-lg-5">
                    <div class="je-section-heading je-sticky-heading">
                        <span class="je-faculty-kicker">Mentorship Focus</span>
                        <h2>What learners can work on with <?php echo je_faculty_h(explode(' ', $mentor['name'])[0]); ?></h2>
                        <p>A practical learning path built around understanding, practice, implementation and the ability to explain your work.</p>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="je-focus-list">
                        <?php foreach ($mentor['focus'] as $index => $item): ?>
                            <article class="je-focus-item">
                                <span><?php echo str_pad((string)($index + 1), 2, '0', STR_PAD_LEFT); ?></span>
                                <p><?php echo je_faculty_h($item); ?></p>
                            </article>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="je-faculty-section je-method-section">
        <div class="container">
            <div class="je-section-heading je-heading-center">
                <span class="je-faculty-kicker">How The Learning Flows</span>
                <h2>From concept clarity to practical application</h2>
                <p>The sequence below describes the intended mentorship workflow for this learning track.</p>
            </div>
            <div class="row">
                <?php foreach ($mentor['learning_path'] as $step): ?>
                    <div class="col-lg-3 col-md-6">
                        <article class="je-method-card">
                            <span class="je-method-number"><?php echo je_faculty_h($step['step']); ?></span>
                            <h3><?php echo je_faculty_h($step['title']); ?></h3>
                            <p><?php echo je_faculty_h($step['text']); ?></p>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="je-faculty-section je-faculty-section-white">
        <div class="container">
            <div class="row align-items-start">
                <div class="col-lg-7">
                    <div class="je-section-heading">
                        <span class="je-faculty-kicker">Related Learning Paths</span>
                        <h2>Courses connected to this mentorship area</h2>
                    </div>
                    <div class="je-course-links">
                        <?php foreach ($mentor['courses'] as $course): ?>
                            <a href="<?php echo je_faculty_h($course['url']); ?>">
                                <span><?php echo je_faculty_h($course['label']); ?></span>
                                <i class="fa fa-arrow-right"></i>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="col-lg-5">
                    <aside class="je-mentor-cta">
                        <span class="je-faculty-kicker">Need Guidance?</span>
                        <h2>Choose a course based on your current level and goal.</h2>
                        <p>Share the technology you want to learn and your current background. The Disha Computer Classes team can help you identify a suitable learning path and current batch options.</p>
                        <a class="je-faculty-btn je-faculty-btn-light" href="enquiry">Request Course Guidance</a>
                    </aside>
                </div>
            </div>
        </div>
    </section>

    <section class="je-faculty-section je-related-section">
        <div class="container">
            <div class="je-section-heading">
                <span class="je-faculty-kicker">Meet The Team</span>
                <h2>Explore more Disha Computer Classes mentors</h2>
            </div>
            <div class="row">
                <?php
                $related = array_filter($faculty, fn($item, $key) => $key !== $mentorKey, ARRAY_FILTER_USE_BOTH);
                foreach (array_slice($related, 0, 3, true) as $item):
                ?>
                <div class="col-lg-4 col-md-6">
                    <a class="je-related-card" href="<?php echo je_faculty_h($item['slug']); ?>">
                        <img src="/<?php echo je_faculty_h($item['image']); ?>" width="1122" height="1402" loading="lazy" alt="<?php echo je_faculty_h($item['image_alt']); ?>">
                        <div>
                            <span><?php echo je_faculty_h($item['short_role']); ?></span>
                            <h3><?php echo je_faculty_h($item['name']); ?></h3>
                            <strong>View mentor profile <i class="fa fa-arrow-right"></i></strong>
                        </div>
                    </a>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</main>
<?php endif; ?>

<?php include __DIR__ . '/footer.php'; ?>
</body>
</html>
