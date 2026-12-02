<?php
/**
 * Shared course-review structured-data helper.
 *
 * The only source is data/verified-course-reviews.json; values are calculated
 * from approved first-party course-specific reviews or a separately verified
 * course-specific aggregate, never manufactured.
 * JSON-LD and visible page content are always generated from the same records.
 */
if (!function_exists('edu_verified_course_review_summary')) {
    function edu_verified_course_review_summary(string $canonical): ?array
    {
        static $registry = null;
        if ($registry === null) {
            $file = dirname(__DIR__) . '/data/verified-course-reviews.json';
            $parsed = is_readable($file) ? json_decode((string) file_get_contents($file), true) : [];
            $registry = is_array($parsed) ? $parsed : [];
        }
        $path = trim((string) (parse_url($canonical, PHP_URL_PATH) ?: ''), '/');
        $key = (string) preg_replace('/\\.php$/i', '', $path);
        // Aggregated source records are useful when hundreds of first-party
        // reviews exist in an audited system. A draft example never publishes.
        $aggregate = $registry['aggregates'][$key] ?? null;
        if (is_array($aggregate)
            && ($aggregate['verified'] ?? false) === true
            && ($aggregate['approved'] ?? false) === true) {
            $rating = $aggregate['ratingValue'] ?? null;
            $count = $aggregate['reviewCount'] ?? null;
            $sourceUrl = trim((string) ($aggregate['source_url'] ?? ''));
            $pageHost = strtolower((string) parse_url($canonical, PHP_URL_HOST));
            $sourceHost = strtolower((string) parse_url($sourceUrl, PHP_URL_HOST));
            if (is_numeric($rating) && (float) $rating >= 1 && (float) $rating <= 5
                && (is_int($count) || (is_string($count) && ctype_digit($count)))
                && (int) $count > 0
                && filter_var($sourceUrl, FILTER_VALIDATE_URL)
                && parse_url($sourceUrl, PHP_URL_SCHEME) === 'https'
                && $pageHost !== '' && $pageHost === $sourceHost) {
                return [
                    'count' => (int) $count,
                    'average' => round((float) $rating, 1),
                    'reviews' => [],
                    'source_url' => $sourceUrl,
                ];
            }
        }
        $entries = $registry['courses'][$key] ?? [];
        if (!is_array($entries)) return null;

        $reviews = [];
        foreach ($entries as $entry) {
            if (!is_array($entry) || ($entry['verified'] ?? false) !== true
                || ($entry['approved'] ?? false) !== true) continue;
            $author = trim((string) ($entry['author'] ?? ''));
            $body = trim((string) ($entry['body'] ?? ''));
            $rating = $entry['rating'] ?? null;
            if ($author === '' || $body === '' || strlen($author) > 100
                || !is_numeric($rating) || (float) $rating < 1 || (float) $rating > 5) continue;
            $reviews[] = ['author' => $author, 'body' => $body, 'rating' => (float) $rating];
        }
        if (!$reviews) return null;
        $count = count($reviews);
        return [
            'count' => $count,
            'average' => round(array_sum(array_column($reviews, 'rating')) / $count, 1),
            'reviews' => $reviews,
        ];
    }
}
if (!function_exists('edu_add_verified_course_reviews')) {
    function edu_add_verified_course_reviews(array $node, string $canonical): array
    {
        $summary = edu_verified_course_review_summary($canonical);
        if ($summary === null) return $node;
        $type = $node['@type'] ?? null;
        $isCourse = $type === 'Course' || (is_array($type) && in_array('Course', $type, true));
        if ($isCourse && rtrim((string) ($node['url'] ?? ''), '/') === rtrim($canonical, '/')) {
            // Do not conflict with an existing aggregate. Existing ratings require separate auditing.
            if (!isset($node['aggregateRating']) && !isset($node['review'])) {
                $node['aggregateRating'] = [
                    '@type' => 'AggregateRating', 'ratingValue' => $summary['average'],
                    'reviewCount' => $summary['count'], 'bestRating' => 5, 'worstRating' => 1,
                ];
                if ($summary['reviews']) {
                    $node['review'] = array_map(static function (array $review): array {
                    return [
                        '@type' => 'Review',
                        'author' => ['@type' => 'Person', 'name' => $review['author']],
                        'reviewBody' => $review['body'],
                        'reviewRating' => [
                            '@type' => 'Rating', 'ratingValue' => $review['rating'],
                            'bestRating' => 5, 'worstRating' => 1,
                        ],
                    ];
                    }, $summary['reviews']);
                }
            }
        }
        foreach ($node as $key => $value) {
            if (is_array($value) && $key !== 'review' && $key !== 'aggregateRating') {
                $node[$key] = edu_add_verified_course_reviews($value, $canonical);
            }
        }
        return $node;
    }
}
if (!function_exists('edu_render_verified_course_reviews')) {
    function edu_render_verified_course_reviews(string $canonical): string
    {
        $summary = edu_verified_course_review_summary($canonical);
        if ($summary === null) return '';
        $esc = static fn($s) => htmlspecialchars((string) $s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $score = number_format($summary['average'], 1);
        $count = $summary['count'];
        $out = '<section class="edu-verified-course-reviews" id="verified-student-reviews" aria-label="Student course reviews" style="max-width:1100px;margin:2rem auto;padding:1.5rem">';
        $out .= '<h2>Student course reviews</h2><p><strong aria-label="' . $esc($score) . ' out of 5 stars">★ ' . $esc($score) . '/5</strong> from ' . $count . ' verified course review' . ($count === 1 ? '' : 's') . '</p>';
        if (!empty($summary['source_url'])) {
            $out .= '<p><a href="' . $esc($summary['source_url']) . '">Read verified course reviews</a></p>';
        }
        foreach ($summary['reviews'] as $review) {
            $out .= '<article style="margin:1rem 0;padding:1rem;border:1px solid #ddd;border-radius:12px">';
            $out .= '<strong>' . $esc($review['author']) . '</strong> · <span aria-label="' . $esc($review['rating']) . ' out of 5 stars">' . str_repeat('★', (int) round($review['rating'])) . '</span>';
            $out .= '<p>' . $esc($review['body']) . '</p></article>';
        }
        return $out . '</section>';
    }
}
