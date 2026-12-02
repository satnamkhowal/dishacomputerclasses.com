<?php
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
// Run each mode in a fresh PHP process: home, course, standalone.
function bc_check(bool $value, string $message): void { if (!$value) { throw new RuntimeException($message); } }
$mode = $argv[1] ?? 'home';
$_SERVER['HTTP_HOST'] = 'calendar-ci.invalid';
$_SERVER['SERVER_NAME'] = 'calendar-ci.invalid';
$_SERVER['REQUEST_URI'] = '/';
$config = require dirname(__DIR__) . '/catalog.php';
bc_check(count($config['courses']) > 0, 'Empty course registry');
$ids = array_column($config['courses'], 'id');
bc_check(count($ids) === count(array_unique($ids)), 'Duplicate course IDs');
foreach ($config['courses'] as $c) {
    bc_check($c['id'] !== '' && $c['name'] !== '' && $c['url'] !== '', 'Incomplete course');
    bc_check(strpos($c['url'], 'javascript:') !== 0, 'Unsafe course URL');
}
if ($mode === 'course') { $_SERVER['REQUEST_URI'] = parse_url($config['courses'][0]['url'], PHP_URL_PATH); }
ob_start();
if ($mode === 'standalone') { require dirname(__DIR__) . '/index.php'; }
else { require dirname(__DIR__) . '/embed.php'; }
$html = ob_get_clean();
bc_check(substr_count($html, 'id="batch-calendar"') === 1, 'Expected one calendar');
bc_check(preg_match('/<script id="bc-config" type="application\/json">(.*?)<\/script>/s', $html, $matches) === 1, 'Missing config');
$decoded = json_decode($matches[1], true, 512, JSON_THROW_ON_ERROR);
bc_check(count($decoded['courses']) === count($ids), 'Registry mismatch');
bc_check(strpos($html, 'Upcoming batches') !== false && strpos($html, 'Ongoing batches') !== false, 'Missing lists');
if ($mode === 'course') { bc_check($decoded['currentCourse'] === $ids[0], 'Wrong course context'); }
if ($mode === 'standalone') { bc_check($decoded['full'] === true, 'Missing full-calendar flag'); }
echo 'PASS ' . $mode . ': ' . count($ids) . " canonical courses\n";
