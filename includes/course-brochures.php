<?php

function je_brochure_asset_url(string $asset): ?string
{
    $relative = 'assets/brochures/course-catalog/' . $asset;
    if (!is_file(dirname(__DIR__) . '/' . $relative)) {
        return null;
    }

    $script = $_SERVER['SCRIPT_NAME'] ?? '/';
    $directory = rtrim(str_replace(chr(92), '/', dirname($script)), '/');
    return $directory . '/' . $relative;
}

function je_course_brochure_url(string $slug): ?string
{
    $slug = preg_replace('/[.]php$/iD', '', $slug);
    if (!preg_match('/^[a-z0-9][a-z0-9-]*$/D', $slug)) {
        return null;
    }

    $aliases = [
        'java-programming-course-jaipur' => 'core-java-course-jaipur',
        'mern-stack-course-jaipur' => 'full-stack-development-course-jaipur',
    ];

    return je_brochure_asset_url('pdf/' . ($aliases[$slug] ?? $slug) . '.pdf');
}
