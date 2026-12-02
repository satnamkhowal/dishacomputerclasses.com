<?php
return (static function (): array {
    require_once dirname(__DIR__) . '/course-page-data.php';
    $catalogue = je_course_cards();
    foreach (je_course_pages() as $course) { $catalogue[$course['slug']] = $course; }
    $courses = [];
    foreach ($catalogue as $course) {
        $slug = preg_replace('/\\.php$/', '', $course['slug']);
        $courses[] = ['id' => $slug, 'name' => $course['h1'], 'url' => '/' . $slug];
    }
    return ['brand' => 'Disha Computer Classes', 'base' => '', 'canonicalBase' => 'https://dishacomputerclasses.com', 'enquiryUrl' => '/enquiry', 'courses' => $courses, 'excludedDates' => []];
})();
