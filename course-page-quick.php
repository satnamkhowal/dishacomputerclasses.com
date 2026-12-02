<?php
require_once __DIR__ . '/course-card-data.php';

$quickCourse = $quickCourse ?? [];
$slug = (string)($quickCourse['slug'] ?? basename($_SERVER['PHP_SELF'] ?? 'course.php'));
$name = (string)($quickCourse['name'] ?? 'IT Course in Jaipur');
$chips = $quickCourse['chips'] ?? ['Practical Skills', 'Projects', 'Career Preparation'];
$category = (string)($quickCourse['category'] ?? 'IT Training');
$icon = (string)($quickCourse['icon'] ?? 'fa-code');
$image = (string)($quickCourse['image'] ?? 'assets/images/courses/home14/1.jpg');
$image = je_course_card_image($slug, $image);
$kicker = (string)($quickCourse['kicker'] ?? ($category . ' in Jaipur'));
$lead = (string)($quickCourse['lead'] ?? ('Learn ' . preg_replace('/ Course in Jaipur$/', '', $name) . ' through practical, trainer-guided learning, assignments and project-oriented training at Disha Computer Classes.'));
$modules = $quickCourse['modules'] ?? [];
$chipDescriptions = $quickCourse['chipDescriptions'] ?? [];
$projectDescriptions = $quickCourse['projectDescriptions'] ?? [];
if (!$modules) {
    $modules[] = 'Foundations, setup and core concepts';
    foreach (array_slice($chips, 0, 5) as $chip) {
        $modules[] = $chip . ' concepts and guided practice';
    }
    $modules[] = 'Practical integration and assignments';
    $modules[] = 'Project work and interview preparation';
}
$projects = $quickCourse['projects'] ?? [
    'Topic-wise practical assignments',
    'Guided mini project',
    'Real-world workflow exercise',
    'Final portfolio project',
];
$relatedLinks = $quickCourse['relatedLinks'] ?? [];
$lab = $quickCourse['lab'] ?? null;
$roles = $quickCourse['roles'] ?? [
    $category . ' Trainee',
    'Junior Developer / Associate',
    'Project Trainee',
    'Entry-Level IT Professional',
];
$course = compact('slug','name','kicker','icon','image','lead','chips','chipDescriptions','modules','projects','projectDescriptions','roles','relatedLinks','lab');
foreach (['seoTitle', 'overviewTitle', 'curriculumEyebrow', 'curriculumTitle', 'curriculumLead', 'relatedEyebrow', 'relatedTitle', 'relatedLead'] as $copyKey) {
    if (isset($quickCourse[$copyKey]) && is_string($quickCourse[$copyKey]) && trim($quickCourse[$copyKey]) !== '') {
        $course[$copyKey] = $quickCourse[$copyKey];
    }
}
include __DIR__ . '/course-page-extra-template.php';
?>
