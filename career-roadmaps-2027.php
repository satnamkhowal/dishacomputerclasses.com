<?php
/**
 * 2027 career roadmap hub. Uses only existing local course page URLs.
 * Suggested learning paths, not certified syllabus, fixed durations or placement promises.
 */
declare(strict_types=1);
$roadmapBrand = 'Disha Computer Classes';
$roadmapBase = 'https://dishacomputerclasses.com';
$roadmapMode = 'je';
$roadmapAccent = '#de6b1c';
$roadmapCourses = [];
$addCourse = static function (string $name, string $relative) use (&$roadmapCourses): void {
    $relative = ltrim($relative, '/');
    $local = __DIR__ . '/' . rtrim($relative, '/');
    if (!is_file($local) && !is_file($local . '/index.php') && !is_file($local . '/index.html')) {
        return; // no invented links or unpublished pages
    }
    $slug = preg_replace('/\.php$/i', '', basename(rtrim($relative, '/')));
    if ($slug === 'index') $slug = basename(dirname(rtrim($relative, '/')));
    $roadmapCourses[$relative] = ['title' => $name, 'path' => $relative, 'slug' => $slug];
};
$makeName = static function (string $slug): string {
    $slug = preg_replace('/\.(php|html)$/i', '', $slug);
    $slug = preg_replace('/(?:-course-in-jaipur|-course-jaipur|-jaipur|-course)$/i', '', $slug);
    $slug = str_replace(['-', '_'], ' ', $slug);
    $title = ucwords($slug);
    return str_ireplace(
        ['Ai ', 'Ml ', 'Sql ', 'Aws ', 'Ui ', 'Ux ', 'Seo ', 'Dsa ', 'Php ', 'Java Script', 'C Plus Plus', 'Dotnet', 'Power Bi', 'Mern ', 'Mean ', 'Devops'],
        ['AI ', 'ML ', 'SQL ', 'AWS ', 'UI ', 'UX ', 'SEO ', 'DSA ', 'PHP ', 'JavaScript', 'C++', '.NET', 'Power BI', 'MERN ', 'MEAN ', 'DevOps'],
        $title
    );
};
if ($roadmapMode === 'forsk' && is_file(__DIR__ . '/includes/course-catalog-data.php')) {
    $catalogue = require __DIR__ . '/includes/course-catalog-data.php';
    foreach ($catalogue as $course) {
        if (!empty($course['slug'])) $addCourse((string) ($course['name'] ?? $makeName($course['slug'])), $course['slug']);
    }
} elseif ($roadmapMode === 'je' && is_file(__DIR__ . '/course-page-data.php')) {
    require_once __DIR__ . '/course-page-data.php';
    if (function_exists('je_course_pages')) {
        foreach (je_course_pages() as $course) {
            if (!empty($course['slug'])) $addCourse((string) ($course['h1'] ?? $makeName($course['slug'])), $course['slug']);
        }
    }
} elseif ($roadmapMode === 'groot') {
    foreach (glob(__DIR__ . '/courses/*', GLOB_NOSORT) ?: [] as $entry) {
        $base = basename($entry);
        if (is_dir($entry) && is_file($entry . '/index.php')) {
            $addCourse($makeName($base), 'courses/' . $base . '/');
        } elseif (is_file($entry) && preg_match('/\.php$/', $base) && $base !== 'index.php') {
            $addCourse($makeName($base), 'courses/' . $base);
        }
    }
} elseif ($roadmapMode === 'clever') {
    foreach (glob(__DIR__ . '/courses/*course*.php') ?: [] as $entry) {
        $addCourse($makeName(basename($entry)), 'courses/' . basename($entry));
    }
} else {
    foreach (glob(__DIR__ . '/*course*jaipur.php') ?: [] as $entry) {
        $addCourse($makeName(basename($entry)), basename($entry));
    }
}
uasort($roadmapCourses, static function ($a, $b) { return strcasecmp($a['title'], $b['title']); });
$tracks = [
    'marketing' => ['patterns' => 'digital marketing|seo|google ads|social media|content marketing|email marketing|performance marketing', 'label' => 'Marketing & Growth', 'steps' => ['Audience research, positioning and business goals', 'Channel foundations, messaging and campaign planning', 'Platform setup, tracking and ethical experimentation', 'Create a documented cross-channel campaign', 'Measure KPIs, improve creatives and present a case study', 'Portfolio, campaign audit and interview presentation'], 'project' => 'A sample campaign brief, channel assets and performance dashboard'],
    'analytics' => ['patterns' => 'data analytics|business analytics|excel|power bi|tableau|sql|data visualization', 'label' => 'Analytics & BI', 'steps' => ['Spreadsheet literacy, data types and business questions', 'Data cleaning, SQL queries and exploratory analysis', 'Dashboards, KPIs, charts and stakeholder storytelling', 'Build a dashboard with reproducible sample data', 'Validate metrics and document assumptions', 'Present a portfolio case study and practice analyst interviews'], 'project' => 'A clean dataset, KPI dashboard and insight report'],
    'ai' => ['patterns' => 'data science|machine learning|artificial intelligence|generative ai|ai tools|nlp|deep learning|llm', 'label' => 'Data Science & AI', 'steps' => ['Python, mathematics and responsible data use', 'NumPy, Pandas, data preparation and evaluation', 'Models, prompts or workflows relevant to the subject', 'Build a reproducible project with a documented dataset', 'Test limitations, privacy, bias and real-world reliability', 'Publish notebooks, explanations and interview-ready demos'], 'project' => 'An evaluated model or AI-powered app with a reproducible demo'],
    'cloud' => ['patterns' => 'cloud|aws|azure|devops|docker|kubernetes|linux|terraform|jenkins|windows server|google cloud', 'label' => 'Cloud & DevOps', 'steps' => ['Operating systems, networking and command line', 'Git, cloud fundamentals and environment setup', 'Infrastructure, containers, automation and CI/CD', 'Deploy an isolated practice application', 'Monitoring, security, rollback and cost awareness', 'Document diagrams, logs and a deployment portfolio'], 'project' => 'A version-controlled deployment pipeline with monitoring notes'],
    'security' => ['patterns' => 'cyber|ethical hacking|ceh|soc analyst|penetration|network security', 'label' => 'Cybersecurity', 'steps' => ['Networks, Linux, systems and legal boundaries', 'Security concepts, identity and common risks', 'Authorized lab tooling and defensive monitoring', 'Perform an ethical assessment in an owned lab', 'Write mitigation notes and retest evidence', 'Create a security report and practice scenario interviews'], 'project' => 'An authorized lab audit with findings and remediation'],
    'testing' => ['patterns' => 'testing|selenium|playwright|cypress|quality assurance|api testing', 'label' => 'Software Testing', 'steps' => ['Software lifecycle, requirements and test design', 'Manual scenarios, bug reports and risk-based testing', 'API or UI automation with repeatable fixtures', 'Build a test suite for a sample application', 'Add CI, accessibility and regression checks', 'Publish test reports and practice QA interviews'], 'project' => 'An automated regression suite with issue reports'],
    'mobile' => ['patterns' => 'mobile|android|ios|flutter|react native|kotlin|swift', 'label' => 'Mobile Development', 'steps' => ['Programming fundamentals and mobile UX', 'Native or cross-platform SDK foundations', 'Navigation, state, APIs and local data handling', 'Build a complete small mobile application', 'Test on devices, optimize and prepare release builds', 'Publish a demo, code notes and interview walkthrough'], 'project' => 'A working mobile app with offline and API features'],
    'design' => ['patterns' => 'ui ux|figma|graphic design|web design|visual design', 'label' => 'UI/UX & Design', 'steps' => ['Design principles and user research', 'User flows, hierarchy and accessibility foundations', 'Wireframes, components and prototypes', 'Design a responsive product journey', 'Conduct usability feedback and iterate', 'Create a documented portfolio case study'], 'project' => 'A high-fidelity prototype and usability case study'],
    'network' => ['patterns' => 'networking|ccna|ccnp|routing|switching', 'label' => 'Networking', 'steps' => ['OSI/TCP-IP, IP addressing and subnetting', 'Switching, routing and network fundamentals', 'Troubleshooting and lab simulations', 'Build a documented multi-subnet practice topology', 'Test connectivity, security and recovery', 'Prepare configuration notes and technical interview labs'], 'project' => 'A simulated network topology with troubleshooting evidence'],
    'communication' => ['patterns' => 'spoken english|english speaking|personality|communication', 'label' => 'Communication', 'steps' => ['Assess vocabulary, listening and confidence', 'Build pronunciation and everyday speaking habits', 'Practice workplace dialogue and presentations', 'Record a short professional presentation', 'Review feedback and improve fluency', 'Practice interviews and create a communication portfolio'], 'project' => 'A recorded presentation and role-play assessment'],
    'java' => ['patterns' => 'java|spring|hibernate|jdbc|servlets|jpa|helidon|kafka', 'label' => 'Java Engineering', 'steps' => ['Core Java syntax, OOP and clean code', 'Collections, exceptions, testing and Git', 'Databases, REST APIs and relevant Java frameworks', 'Build a layered backend application', 'Secure, test, document and deploy the service', 'Practice DSA, code review and backend interviews'], 'project' => 'A tested Java REST service backed by a database'],
    'web' => ['patterns' => 'full stack|mern|mean|react|angular|node|next|frontend|backend|web development|php|javascript|django|dotnet|asp net|html|css', 'label' => 'Web Development', 'steps' => ['HTML, CSS, JavaScript and Git foundations', 'Component architecture and application state', 'APIs, databases, auth and framework fundamentals', 'Create an end-to-end responsive web application', 'Test security, accessibility and deploy a demo', 'Document the repository and practice project interviews'], 'project' => 'A responsive application with database and API integration'],
    'programming' => ['patterns' => 'python|c programming|c plus|c\+\+|c sharp|dsa|algorithm|rust|go programming|programming|computer science', 'label' => 'Programming Foundations', 'steps' => ['Setup, variables, expressions and problem solving', 'Control flow, functions and data structures', 'Debugging, version control and reusable code', 'Build a small command-line or utility project', 'Write tests and explain trade-offs', 'Practice coding challenges and review your project'], 'project' => 'A documented, tested programming utility'],
];
function roadmapTrack(string $text, array $tracks): array {
    $text = strtolower($text);
    foreach ($tracks as $track) {
        if (preg_match('~' . $track['patterns'] . '~i', $text)) return $track;
    }
    return ['label' => 'Technical Skills', 'steps' => ['Learn terminology, tools and safety foundations', 'Practice core concepts with short exercises', 'Explore advanced features and integration', 'Build a relevant practical mini-project', 'Review quality, documentation and limitations', 'Create a portfolio example and interview preparation'], 'project' => 'A documented subject-specific practical project'];
}
function roadmapEscape(string $value): string { return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
$siteCanonical = $roadmapBase . '/career-roadmaps-2027';
$schema = [
    '@context' => 'https://schema.org',
    '@type' => 'CollectionPage',
    'name' => 'IT Course and Career Roadmaps 2027 | ' . $roadmapBrand,
    'description' => '2027 learning roadmaps for existing courses, including skill milestones, portfolio projects and career preparation.',
    'url' => $siteCanonical,
    'publisher' => ['@type' => 'Organization', 'name' => $roadmapBrand, 'url' => $roadmapBase . '/'],
];
?><!doctype html>
<html lang="en-IN">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>IT Course & Career Roadmaps 2027 | <?=roadmapEscape($roadmapBrand)?></title>
<meta name="description" content="Explore <?=roadmapEscape($roadmapBrand)?> course roadmaps for 2027 in Jaipur: step-by-step skills, practice projects and portfolio milestones.">
<link rel="canonical" href="<?=roadmapEscape($siteCanonical)?>">
<script type="application/ld+json"><?=json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG)?></script>
<style>
:root{--roadmap-accent:#de6b1c}*{box-sizing:border-box}body{margin:0;background:#f8fafc;color:#19263b;font:16px/1.6 system-ui,-apple-system,"Segoe UI",Arial,sans-serif}a{color:var(--roadmap-accent)}a:focus-visible,input:focus-visible{outline:3px solid #2563eb;outline-offset:3px}.rm-wrap{max-width:1200px;margin:0 auto;padding:24px}.rm-head{background:#fff;border-bottom:1px solid #e2e8f0}.rm-nav{display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px}.rm-brand{font-weight:800;color:#0e1e30;text-decoration:none}.rm-home{text-decoration:none}.rm-hero{padding:54px 0 38px}.rm-eyebrow{font-weight:800;text-transform:uppercase;letter-spacing:.08em;color:var(--roadmap-accent);font-size:13px}h1{font-size:clamp(30px,4vw,48px);line-height:1.14;margin:12px 0 14px}h2{font-size:22px;line-height:1.3}h3{font-size:17px}.rm-lead{font-size:18px;max-width:800px;color:#435269}.rm-search{max-width:570px;width:100%;border:1px solid #cdd7e2;background:#fff;border-radius:12px;padding:15px;font:inherit}.rm-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(min(100%,360px),1fr));gap:20px;margin:26px 0 70px}.rm-card{min-width:0;background:white;border:1px solid #e4eaf1;border-radius:16px;padding:24px;box-shadow:0 6px 25px #2639510a;scroll-margin-top:20px}.rm-card[hidden]{display:none}.rm-card:target{border-color:var(--roadmap-accent);box-shadow:0 0 0 2px var(--roadmap-accent)}.rm-tag{display:inline-block;background:#f1f5f9;padding:4px 10px;font-size:12px;font-weight:700;border-radius:99px}.rm-card h2{margin:12px 0 6px}.rm-card ol{padding-left:22px}.rm-card li{padding:0 0 8px}.rm-card li::marker{color:var(--roadmap-accent);font-weight:800}.rm-project{background:#f5f8fc;border-radius:10px;padding:12px;font-size:14px}.rm-cta{display:inline-block;margin-top:15px;padding:10px 14px;border-radius:9px;background:var(--roadmap-accent);color:white;text-decoration:none;font-weight:700}.rm-note{padding:16px;background:#fff;border-left:4px solid var(--roadmap-accent);margin-bottom:20px}.rm-foot{padding:24px 0;border-top:1px solid #e2e8f0;font-size:14px}@media(max-width:600px){.rm-wrap{padding:18px}.rm-hero{padding:28px 0}.rm-card{padding:18px}}
</style>
</head>
<body>
<header class="rm-head"><nav class="rm-wrap rm-nav" aria-label="Roadmap navigation"><a class="rm-brand" href="<?=roadmapEscape($roadmapBase)?>/"><?=roadmapEscape($roadmapBrand)?></a><a class="rm-home" href="<?=roadmapEscape($roadmapBase)?>/">Home</a><a class="rm-home" href="<?=roadmapEscape($roadmapBase)?>/courses">All courses</a></nav></header>
<main class="rm-wrap">
<div class="rm-hero"><span class="rm-eyebrow">Jaipur · Plan your skills for 2027</span><h1>Course & Career Roadmaps 2027</h1>
<p class="rm-lead">Compare practical skill paths for courses offered on <?=roadmapEscape($roadmapBrand)?>. Each roadmap moves from foundations to portfolio work and interview preparation, so you can choose what to learn next.</p>
<label for="roadmapSearch"><strong>Search your course</strong></label><div><input class="rm-search" id="roadmapSearch" type="search" placeholder="Try Python, Java, MERN, Power BI, AWS, SEO…" autocomplete="off"></div><p id="roadmapCount" role="status" aria-live="polite"><?=count($roadmapCourses)?> course roadmaps</p></div>
<div class="rm-note"><strong>Important:</strong> These are suggested 2027 learning plans, not fixed-duration batch schedules, an official syllabus, certification promises or guaranteed job outcomes. Confirm the current course curriculum with the teaching team.</div>
<section class="rm-grid" id="roadmapGrid" aria-label="2027 course roadmaps">
<?php foreach ($roadmapCourses as $item):
$track = roadmapTrack($item['title'] . ' ' . $item['slug'], $tracks);
$link = $roadmapBase . '/' . ltrim($item['path'], '/');
$anchor = 'roadmap-' . preg_replace('/[^a-z0-9-]/', '-', strtolower($item['slug']));
?>
<article class="rm-card" id="<?=roadmapEscape($anchor)?>" data-course="<?=roadmapEscape(strtolower($item['title'] . ' ' . $track['label']))?>">
<span class="rm-tag"><?=roadmapEscape($track['label'])?></span>
<h2><?=roadmapEscape($item['title'])?> Roadmap 2027</h2>
<p>Follow these six learning milestones for <?=roadmapEscape($item['title'])?>:</p>
<ol><?php foreach ($track['steps'] as $step): ?><li><?=roadmapEscape($step)?></li><?php endforeach; ?></ol>
<p class="rm-project"><strong>Portfolio milestone:</strong> <?=roadmapEscape($track['project'])?>. Adapt it specifically to <?=roadmapEscape($item['title'])?>.</p>
<a class="rm-cta" href="<?=roadmapEscape($link)?>">View course details</a>
</article>
<?php endforeach; ?></section>
<p id="roadmapEmpty" hidden>No matching course roadmaps found. Try a different skill or course name.</p>
</main><footer class="rm-foot"><div class="rm-wrap">© <?=date('Y')?> <?=roadmapEscape($roadmapBrand)?> · Practical learning roadmaps for 2027 · <a href="<?=roadmapEscape($roadmapBase)?>/">Return to website</a></div></footer>
<script>
(function(){var field=document.getElementById('roadmapSearch'), cards=Array.prototype.slice.call(document.querySelectorAll('.rm-card')),count=document.getElementById('roadmapCount'),empty=document.getElementById('roadmapEmpty');function update(){var query=field.value.trim().toLowerCase(),shown=0;cards.forEach(function(card){var visible=card.dataset.course.indexOf(query)!==-1;card.hidden=!visible;if(visible)shown++;});count.textContent=shown+' course roadmaps';empty.hidden=shown!==0;}field.addEventListener('input',update);})();
</script></body></html>
