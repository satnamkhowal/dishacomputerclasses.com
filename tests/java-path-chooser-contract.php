<?php
declare(strict_types=1);

$root = dirname(__DIR__);
$chooser = file_get_contents($root . '/java-courses-jaipur.php');
$adapter = file_get_contents($root . '/course-page-quick.php');
$template = file_get_contents($root . '/course-page-extra-template.php');
$sitemap = file_get_contents($root . '/sitemap.xml');
$blogTemplate = file_get_contents($root . '/blogs/post.php');
$customPosts = file_get_contents($root . '/blogs/custom-posts.php');

if ($chooser === false || $adapter === false || $template === false || $sitemap === false || $blogTemplate === false || $customPosts === false) {
    fwrite(STDERR, "Unable to read Java chooser files.\n");
    exit(1);
}

function requireContract(bool $condition, string $message): void
{
    if (!$condition) {
        fwrite(STDERR, "FAIL: {$message}\n");
        exit(1);
    }
}

requireContract(str_contains($chooser, "'name' => 'Java Courses in Jaipur'"), 'chooser keeps a plural hub intent');
requireContract(str_contains($chooser, "'kicker' => 'Choose a Java Learning Path'"), 'chooser states its selection purpose');

$routes = [
    'java-programming-course-jaipur',
    'advanced-java-course-jaipur',
    'spring-boot-course-jaipur',
    'java-full-stack-course-jaipur',
];

foreach ($routes as $route) {
    requireContract(substr_count($chooser, "'href' => '{$route}'") === 1, "{$route} appears exactly once");
    requireContract(is_file($root . '/' . $route . '.php'), "{$route}.php exists");

    $cleanLocation = '<loc>https://dishacomputerclasses.com/' . $route . '</loc>';
    requireContract(substr_count($sitemap, $cleanLocation) === 1, "{$route} has one clean sitemap location");
    requireContract(!str_contains($sitemap, $route . '.php</loc>'), "{$route} has no .php sitemap location");
}

requireContract(substr_count($chooser, "'href' =>") === count($routes), 'chooser exposes only the four reviewed destinations');

$npeSlug = 'java-nullpointerexception-debugging-guide';
$npeCanonical = 'https://dishacomputerclasses.com/blogs/post?slug=' . $npeSlug;
requireContract(
    substr_count($sitemap, '<loc>' . $npeCanonical . '</loc>') === 1,
    'merged Java NPE guide has one canonical sitemap location'
);
requireContract(
    str_contains($customPosts, "'" . $npeSlug . "' => ["),
    'NPE sitemap entry belongs to the registered custom post'
);
requireContract(
    str_contains($blogTemplate, "\$canonical = 'https://dishacomputerclasses.com/blogs/post?slug=' . rawurlencode(\$post['slug']);"),
    'blog template emits the same canonical URL pattern'
);

foreach (['overviewTitle', 'curriculumEyebrow', 'curriculumTitle', 'curriculumLead', 'relatedEyebrow', 'relatedTitle', 'relatedLead'] as $copyKey) {
    requireContract(str_contains($adapter, "'{$copyKey}'"), "adapter passes {$copyKey}");
    requireContract(str_contains($template, "\$course['{$copyKey}']"), "template renders {$copyKey}");
}

requireContract(
    str_contains($template, "\$related['description'] ?? 'Review the focused syllabus and practical learning path.'"),
    'related cards retain a safe fallback description'
);
requireContract(
    str_contains($template, "htmlspecialchars(\$related['description']"),
    'related descriptions are escaped'
);

$unsupportedClaims = [
    'job guarantee',
    '100% placement',
    'guaranteed placement',
    'salary package',
    "'fees' =>",
    "'duration' =>",
    "'batch' =>",
];
foreach ($unsupportedClaims as $claim) {
    requireContract(!str_contains(strtolower($chooser), strtolower($claim)), "chooser excludes unsupported claim: {$claim}");
}

echo "Java path chooser contract passed for " . count($routes) . " distinct routes.\n";
