<?php $bcPageConfig = require __DIR__ . '/catalog.php'; ?>
<!doctype html>
<html lang="en-IN"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= htmlspecialchars($bcPageConfig['brand'], ENT_QUOTES, 'UTF-8') ?> — Online &amp; Offline Batch Calendar</title>
<meta name="description" content="Explore daily course batches, online and offline timings, ongoing batches and upcoming starts for the next six months.">
<link rel="canonical" href="<?= htmlspecialchars($bcPageConfig['canonicalBase'], ENT_QUOTES, 'UTF-8') ?>/batch-calendar/">
<style>body{margin:0;background:#fff;font:16px/1.6 system-ui;color:#17233b}header{max-width:1200px;margin:auto;padding:24px}header a{color:#4c3ce0;font-weight:700;text-decoration:none}</style>
</head><body><header><a href="<?= htmlspecialchars($bcPageConfig['base'], ENT_QUOTES, 'UTF-8') ?>/">← <?= htmlspecialchars($bcPageConfig['brand'], ENT_QUOTES, 'UTF-8') ?></a></header>
<main><h1 style="max-width:1152px;margin:12px auto;padding:0 24px;font-size:32px">Course batch calendar</h1><?php $batchCalendarFull = true; require __DIR__ . '/embed.php'; ?></main></body></html>
