<?php
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }

$_SERVER['HTTP_HOST'] = 'dishacomputerclasses.com';
$_SERVER['SERVER_NAME'] = 'dishacomputerclasses.com';
$_SERVER['HTTPS'] = 'on';
$_SERVER['SERVER_PORT'] = '443';
$_SERVER['REQUEST_URI'] = '/java-interview-preparation-jaipur';
$_SERVER['SCRIPT_NAME'] = '/java-interview-preparation-jaipur.php';

ob_start();
require dirname(__DIR__) . '/java-interview-preparation-jaipur.php';
$html = (string) ob_get_clean();

function je_spoken_check(bool $ok, string $message): void {
    if (!$ok) { fwrite(STDERR, $message . PHP_EOL); exit(1); }
}

preg_match_all('~<h1\b[^>]*>(.*?)</h1>~is', $html, $h1Matches);
je_spoken_check(count($h1Matches[1]) === 1, 'Expected exactly one H1');
$h1 = trim(html_entity_decode(strip_tags($h1Matches[1][0]), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
je_spoken_check($h1 === 'Java Interview Preparation in Jaipur', 'Existing H1/URL intent changed');

preg_match('~<title>(.*?)</title>~is', $html, $titleMatch);
$title = isset($titleMatch[1]) ? trim(html_entity_decode(strip_tags($titleMatch[1]), ENT_QUOTES | ENT_HTML5, 'UTF-8')) : '';
je_spoken_check($title === 'Java Interview Preparation & Spoken English | Disha Computer Classes', 'Spoken English SEO title missing or changed');

preg_match('~<meta\s+name=["\']description["\']\s+content=["\']([^"\']+)["\']~i', $html, $descriptionMatch);
$description = isset($descriptionMatch[1]) ? html_entity_decode($descriptionMatch[1], ENT_QUOTES | ENT_HTML5, 'UTF-8') : '';
je_spoken_check(stripos($description, 'Spoken English') !== false, 'Meta description must describe the Spoken English practice');

$canonical = 'https://dishacomputerclasses.com/java-interview-preparation-jaipur';
je_spoken_check(
    preg_match('~<link\s+rel=["\']canonical["\']\s+href=["\']([^"\']+)["\']~i', $html, $canonicalMatch) === 1
    && $canonicalMatch[1] === $canonical,
    'Self-canonical changed or missing'
);
je_spoken_check(
    preg_match('~<meta\s+name=["\']robots["\'][^>]*content=["\'][^"\']*noindex~i', $html) !== 1,
    'Course URL must remain indexable'
);

$text = strtolower(html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
foreach (['spoken english', 'java', 'backend', 'rest api', 'debugging', 'technical interview', 'stand-up update', 'technical presentation'] as $term) {
    je_spoken_check(strpos($text, strtolower($term)) !== false, 'Missing communication topic: ' . $term);
}

foreach (['core-java-course-jaipur', 'spring-boot-course-jaipur', 'java-rest-api-course-jaipur', 'personality-development-course-jaipur'] as $path) {
    je_spoken_check(strpos($html, 'href="' . $path . '"') !== false, 'Missing related course link: ' . $path);
}
je_spoken_check(strpos($html, 'href="java-interview-preparation-jaipur"') !== false, 'Existing Java Interview navigation link missing');
je_spoken_check(strpos($html, 'action="/lead-submit"') !== false, 'Existing enquiry form action missing');
je_spoken_check(strpos($html, 'Request Course Details') !== false, 'Existing enquiry CTA missing');

preg_match_all('~<script\b[^>]*type=["\']application/ld\+json["\'][^>]*>(.*?)</script>~is', $html, $schemaMatches);
je_spoken_check(count($schemaMatches[1]) >= 3, 'Expected business, website and course JSON-LD blocks');
$courseSchemaCount = 0;
$organizationFound = false;
$websiteFound = false;
foreach ($schemaMatches[1] as $raw) {
    $schema = json_decode(trim($raw), true);
    je_spoken_check(is_array($schema), 'Invalid JSON-LD block: ' . json_last_error_msg());
    $types = $schema['@type'] ?? [];
    $types = is_array($types) ? $types : [$types];
    if (in_array('Course', $types, true)) {
        $courseSchemaCount++;
        je_spoken_check(($schema['name'] ?? null) === $h1, 'Course schema name must match the visible H1');
        je_spoken_check(stripos((string)($schema['description'] ?? ''), 'Spoken English') !== false, 'Course schema description must include visible Spoken English practice');
        je_spoken_check(($schema['url'] ?? null) === $canonical, 'Course schema URL must match canonical');
    }
    if (in_array('EducationalOrganization', $types, true)) {
        $organizationFound = ($schema['name'] ?? null) === 'Disha Computer Classes'
            && rtrim((string)($schema['url'] ?? ''), '/') === 'https://dishacomputerclasses.com';
    }
    if (in_array('WebSite', $types, true)) {
        $websiteFound = ($schema['name'] ?? null) === 'Disha Computer Classes'
            && rtrim((string)($schema['url'] ?? ''), '/') === 'https://dishacomputerclasses.com';
    }
    if (in_array('BreadcrumbList', $types, true)) {
        $items = $schema['itemListElement'] ?? [];
        $last = is_array($items) && count($items) ? $items[count($items) - 1] : [];
        je_spoken_check(is_array($last) && ($last['name'] ?? null) === $h1 && ($last['item'] ?? null) === $canonical, 'BreadcrumbList must end at the visible course H1 and canonical');
    }
}
je_spoken_check($courseSchemaCount === 1, 'Expected exactly one Course JSON-LD block');
je_spoken_check($organizationFound, 'Organization schema must identify Disha Computer Classes and its canonical domain');
je_spoken_check($websiteFound, 'WebSite schema must identify Disha Computer Classes and its canonical domain');

$sitemap = file_get_contents(dirname(__DIR__) . '/sitemap.xml');
je_spoken_check(is_string($sitemap), 'Could not read sitemap.xml');
$entryPattern = '~<url>\s*<loc>' . preg_quote($canonical, '~') . '</loc>(.*?)</url>~s';
preg_match_all($entryPattern, $sitemap, $entries);
je_spoken_check(count($entries[1]) === 1, 'Canonical sitemap URL must occur exactly once');
je_spoken_check(strpos($entries[1][0], '<lastmod>2026-11-26</lastmod>') !== false, 'Sitemap lastmod must match the content update date');
je_spoken_check(strpos($sitemap, 'java-interview-preparation-jaipur.php') === false, 'Legacy PHP alias must not appear in sitemap');

echo "PASS Disha Computer Classes Java interview Spoken English contract: content, metadata, indexability, navigation, enquiry, JSON-LD and sitemap" . PHP_EOL;
