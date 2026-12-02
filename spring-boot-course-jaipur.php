<?php
$quickCourse = [
    'slug' => 'spring-boot-course-jaipur.php',
    'name' => 'Spring Boot Course in Jaipur',
    'category' => 'Java Development',
    'chips' => ['Spring Boot', 'REST APIs', 'JPA', 'Validation', 'Microservices'],
    'icon' => 'fa-leaf',
    'image' => 'assets/images/courses/home14/2.jpg',
    'lab' => [
        'title' => 'Idempotent REST write behaviour with Java 17',
        'intro' => 'Use a deterministic service-layer exercise to see how a retry key can return the original result, reject a changed payload and avoid duplicate writes.',
        'download' => 'resources/java/IdempotentOrderServiceLab.java',
        'command' => 'java resources/java/IdempotentOrderServiceLab.java',
        'checks' => [
            'The same key and payload return the stored response without creating a second order.',
            'The same key with a different payload is rejected as a conflict.',
            'A new key creates a distinct order and the final count remains deterministic.',
            'The explanation distinguishes HTTP method semantics from an application-managed retry contract.',
        ],
        'sources' => [
            [
                'label' => 'Spring guide: Building a RESTful Web Service',
                'href' => 'https://spring.io/guides/gs/rest-service/',
            ],
            [
                'label' => 'Spring MVC annotated controllers',
                'href' => 'https://docs.spring.io/spring-framework/reference/web/webmvc/mvc-controller.html',
            ],
            [
                'label' => 'RFC 9110: Idempotent Methods',
                'href' => 'https://datatracker.ietf.org/doc/html/rfc9110#section-9.2.2',
            ],
        ],
    ],
];
include __DIR__ . '/course-page-quick.php';
?>
