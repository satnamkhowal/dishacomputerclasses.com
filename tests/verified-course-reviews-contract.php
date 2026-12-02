<?php
declare(strict_types=1);

$root = dirname(__DIR__);
$registryPath = $root . '/data/verified-course-reviews.json';
$helperPath = $root . '/includes/verified-course-reviews.php';

$raw = file_get_contents($registryPath);
$helperSource = file_get_contents($helperPath);
if ($raw === false || $helperSource === false) {
    fwrite(STDERR, "Unable to read review schema files.\n");
    exit(1);
}

function requireReviewContract(bool $condition, string $message): void
{
    if (!$condition) {
        fwrite(STDERR, "FAIL: {$message}\n");
        exit(1);
    }
}

$registry = json_decode($raw, true, 512, JSON_THROW_ON_ERROR);
requireReviewContract(is_array($registry), 'review registry is a JSON object');
requireReviewContract(($registry['courses'] ?? null) === [], 'individual review registry starts empty');
requireReviewContract(($registry['aggregates'] ?? null) === [], 'aggregate review registry starts empty');
requireReviewContract(!array_key_exists('_draft_example_not_published', $registry), 'no copy-ready numeric draft example remains');
requireReviewContract(!str_contains($raw, '"reviewCount": 750'), 'placeholder review count is absent');
requireReviewContract(!str_contains($raw, '"ratingValue": 5'), 'placeholder rating value is absent');

$requirements = $registry['_aggregate_requirements'] ?? null;
requireReviewContract(is_array($requirements) && count($requirements) >= 4, 'aggregate evidence requirements are documented');
requireReviewContract(str_contains($raw, 'same-site HTTPS source page'), 'visible same-site source evidence is required');
requireReviewContract(str_contains($raw, 'verified and approved'), 'dual editorial approval is required');

requireReviewContract(str_contains($helperSource, "(\$aggregate['verified'] ?? false) === true"), 'helper requires verified aggregate evidence');
requireReviewContract(str_contains($helperSource, "(\$aggregate['approved'] ?? false) === true"), 'helper requires approved aggregate evidence');
requireReviewContract(str_contains($helperSource, "parse_url(\$sourceUrl, PHP_URL_SCHEME) === 'https'"), 'helper requires HTTPS evidence source');
requireReviewContract(str_contains($helperSource, "\$pageHost !== '' && \$pageHost === \$sourceHost"), 'helper requires same-site evidence source');

require_once $helperPath;

$canonical = 'https://jaipurengineers.com/spring-boot-course-jaipur';
requireReviewContract(edu_verified_course_review_summary($canonical) === null, 'empty registry returns no review summary');

$courseNode = [
    '@context' => 'https://schema.org',
    '@type' => 'Course',
    'name' => 'Spring Boot Course in Jaipur',
    'url' => $canonical,
];
requireReviewContract(
    edu_add_verified_course_reviews($courseNode, $canonical) === $courseNode,
    'empty registry does not add aggregateRating or review JSON-LD'
);
requireReviewContract(
    edu_render_verified_course_reviews($canonical) === '',
    'empty registry renders no visible rating or review count'
);

echo "Verified course review guardrail contract passed.\n";
