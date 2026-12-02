<?php
$faculty = require __DIR__ . '/faculty-data.php';
$pageTitle = 'Our Trainers & Mentors in Jaipur | Disha Computer Classes';
$pageDescription = 'Meet Disha Computer Classes trainers and mentors across programming, MERN Stack, Java backend, machine learning, data science and Full Stack Java in Jaipur.';
$canonical = 'https://dishacomputerclasses.com/our-trainers';

function je_trainers_h($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

$itemList = [];
$position = 1;
foreach ($faculty as $mentor) {
    $itemList[] = [
        '@type' => 'ListItem',
        'position' => $position++,
        'url' => 'https://dishacomputerclasses.com/' . $mentor['slug'],
        'name' => $mentor['name'] . ' - ' . $mentor['role'],
    ];
}
?>
<!doctype html>
<html lang="en-IN">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?php echo je_trainers_h($pageTitle); ?></title>
<meta name="description" content="<?php echo je_trainers_h($pageDescription); ?>">
<link rel="canonical" href="<?php echo je_trainers_h($canonical); ?>">
<?php include __DIR__ . '/head.php'; ?>
<link rel="stylesheet" href="/assets/css/faculty-profiles.css">
<meta property="og:image" content="https://dishacomputerclasses.com/assets/images/faculty/deepika-paliwal-c-cpp-java-dsa-mentor-disha-computer-classes.webp">
<meta name="twitter:card" content="summary_large_image">
<script type="application/ld+json"><?php echo json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'ItemList',
    'name' => 'Disha Computer Classes Trainers and Mentors',
    'url' => $canonical,
    'itemListElement' => $itemList,
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?></script>
<script type="application/ld+json"><?php echo json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'BreadcrumbList',
    'itemListElement' => [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => 'https://dishacomputerclasses.com/'],
        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Our Trainers', 'item' => $canonical],
    ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?></script>
</head>
<body class="defult-home je-faculty-page je-faculty-directory-page">
<?php include __DIR__ . '/header.php'; ?>
<main class="je-faculty-shell">
    <section class="je-directory-hero">
        <div class="je-faculty-grid-bg" aria-hidden="true"></div>
        <div class="container">
            <nav class="je-faculty-breadcrumb" aria-label="Breadcrumb"><a href="index">Home</a><span>/</span><span>Our Trainers</span></nav>
            <div class="row align-items-end">
                <div class="col-lg-8">
                    <span class="je-faculty-kicker">Disha Computer Classes Faculty</span>
                    <h1>Learn with mentors focused on practical technology skills.</h1>
                    <p>Explore mentorship tracks across programming, full-stack development, Java backend, data science and machine learning. Each profile shows the learning focus without inflated ratings, invented experience claims or unsupported placement promises.</p>
                </div>
                <div class="col-lg-4">
                    <div class="je-directory-stat">
                        <strong><?php echo count($faculty); ?></strong>
                        <span>mentor profiles in this directory</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="je-faculty-section je-directory-section">
        <div class="container">
            <div class="je-section-heading">
                <span class="je-faculty-kicker">Meet The Mentors</span>
                <h2>Choose the skill path you want to explore</h2>
                <p>Open a mentor profile to see its focus areas, practical learning flow and related Disha Computer Classes courses.</p>
            </div>
            <div class="row">
                <?php foreach ($faculty as $mentor): ?>
                <div class="col-xl-4 col-md-6">
                    <article class="je-directory-card">
                        <a class="je-directory-image" href="<?php echo je_trainers_h($mentor['slug']); ?>">
                            <img src="/<?php echo je_trainers_h($mentor['image']); ?>"
                                 width="1122" height="1402"
                                 loading="lazy"
                                 alt="<?php echo je_trainers_h($mentor['image_alt']); ?>">
                            <span><?php echo je_trainers_h($mentor['short_role']); ?></span>
                        </a>
                        <div class="je-directory-content">
                            <h2><a href="<?php echo je_trainers_h($mentor['slug']); ?>"><?php echo je_trainers_h($mentor['name']); ?></a></h2>
                            <p><?php echo je_trainers_h($mentor['role']); ?></p>
                            <div class="je-skill-cloud">
                                <?php foreach (array_slice($mentor['skills'], 0, 4) as $skill): ?><span><?php echo je_trainers_h($skill); ?></span><?php endforeach; ?>
                            </div>
                            <a class="je-profile-link" href="<?php echo je_trainers_h($mentor['slug']); ?>">View mentor profile <i class="fa fa-arrow-right"></i></a>
                        </div>
                    </article>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="je-directory-bottom">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <span class="je-faculty-kicker">Not Sure Which Track Fits?</span>
                    <h2>Start from your goal, not from a list of tools.</h2>
                    <p>Tell us whether you are starting from scratch, preparing for interviews, building a project or moving toward a specific technology role.</p>
                </div>
                <div class="col-lg-4 text-lg-right">
                    <a class="je-faculty-btn je-faculty-btn-primary" href="enquiry">Get Course Guidance</a>
                </div>
            </div>
        </div>
    </section>
</main>
<?php include __DIR__ . '/footer.php'; ?>
</body>
</html>
