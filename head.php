<!-- Google Analytics: Disha Computer Classes -->
<script>
(function (w, d) {
  'use strict';
  if (!/^(www\.)?dishacomputerclasses\.com$/.test(w.location.hostname) || w.grootAnalyticsLoaded) return;
  if (navigator.globalPrivacyControl || navigator.doNotTrack === '1') return;
  w.grootAnalyticsLoaded = true;
  var id = 'G-LNN0D16MMW';
  w.dataLayer = w.dataLayer || [];
  w.gtag = w.gtag || function () { w.dataLayer.push(arguments); };
  if (!d.querySelector('script[src*="googletagmanager.com/gtag/js"]')) {
    var tag = d.createElement('script');
    tag.async = true;
    tag.src = 'https://www.googletagmanager.com/gtag/js?id=' + id;
    d.head.appendChild(tag);
    w.gtag('js', new Date());
  }
  w.gtag('config', id);
  d.addEventListener('click', function (e) {
    var link = e.target.closest && e.target.closest('a[href]');
    if (!link) return;
    var href = link.getAttribute('href') || '';
    var method = /^tel:/i.test(href) ? 'Phone' : /^https:\/\/(wa\.me|api\.whatsapp\.com)\//i.test(href) ? 'WhatsApp' : '';
    if (method) w.gtag('event', 'contact_click', {send_to: id, contact_method: method});
  });
})(window, document);
</script>
<?php
require_once __DIR__ . '/includes/design-card.php';
require_once __DIR__ . '/includes/business.php';
?>
<script type="application/ld+json"><?php echo json_encode(je_business_schema(), JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?></script>
<?php
// Add consistent social-preview metadata when a page supplies its normal SEO variables.
// Reuse existing title/description/canonical values so social metadata cannot drift from page SEO.
if (isset($pageTitle, $pageDescription)) {
    $socialUrl = isset($canonical) && is_string($canonical) && $canonical !== ''
        ? $canonical
        : 'https://dishacomputerclasses.com/';
    ?>
<meta property="og:site_name" content="Disha Computer Classes">
<meta property="og:type" content="website">
<meta property="og:title" content="<?php echo htmlspecialchars((string)$pageTitle, ENT_QUOTES, 'UTF-8'); ?>">
<meta property="og:description" content="<?php echo htmlspecialchars((string)$pageDescription, ENT_QUOTES, 'UTF-8'); ?>">
<meta property="og:url" content="<?php echo htmlspecialchars($socialUrl, ENT_QUOTES, 'UTF-8'); ?>">
<meta name="twitter:card" content="summary">
<meta name="twitter:title" content="<?php echo htmlspecialchars((string)$pageTitle, ENT_QUOTES, 'UTF-8'); ?>">
<meta name="twitter:description" content="<?php echo htmlspecialchars((string)$pageDescription, ENT_QUOTES, 'UTF-8'); ?>">
<?php
}
// Keep error pages out of search indexes while allowing crawlers to follow useful recovery links.
// This shared guard applies automatically to templates that set a 404 status before including head.php.
if (http_response_code() === 404): ?>
<meta name="robots" content="noindex,follow">
<?php endif; ?>
<?php
// Add a minimal, factual WebSite entity on shared pages so search engines can consistently
// associate the site name with the canonical Disha Computer Classes domain without inventing claims.
$websiteSchema = [
    '@context' => 'https://schema.org',
    '@type' => 'WebSite',
    '@id' => 'https://dishacomputerclasses.com/#website',
    'url' => 'https://dishacomputerclasses.com/',
    'name' => 'Disha Computer Classes',
    'inLanguage' => 'en-IN',
];
$websiteSchemaJson = json_encode($websiteSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
if ($websiteSchemaJson !== false): ?>
<script type="application/ld+json"><?php echo $websiteSchemaJson; ?></script>
<?php endif; ?>
<?php
// Course templates define $course and $canonical before loading this shared head.
// Generate breadcrumb JSON-LD with json_encode so course names cannot break structured-data syntax.
if (isset($course) && is_array($course) && !empty($course['h1']) && !empty($canonical)) {
    $breadcrumbSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            [
                '@type' => 'ListItem',
                'position' => 1,
                'name' => 'Home',
                'item' => 'https://dishacomputerclasses.com/',
            ],
            [
                '@type' => 'ListItem',
                'position' => 2,
                'name' => 'Courses',
                'item' => 'https://dishacomputerclasses.com/courses',
            ],
            [
                '@type' => 'ListItem',
                'position' => 3,
                'name' => $course['h1'],
                'item' => $canonical,
            ],
        ],
    ];
    $breadcrumbJson = json_encode($breadcrumbSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    if ($breadcrumbJson !== false): ?>
<script type="application/ld+json"><?php echo $breadcrumbJson; ?></script>
<?php endif;
}
?>
<link rel="apple-touch-icon" href="/assets/images/jaipur-engieers-favicon-icon.png">
<link rel="icon" type="image/png" href="/assets/images/jaipur-engieers-favicon-icon.png">
<link rel="shortcut icon" type="image/png" href="/assets/images/jaipur-engieers-favicon-icon.png">
<!-- Bootstrap v4.4.1 css -->
<link rel="stylesheet" type="text/css" href="assets/css/bootstrap.min.css">
<!-- font-awesome css -->
<link rel="stylesheet" type="text/css" href="assets/css/font-awesome.min.css">
<!-- animate css -->
<link rel="stylesheet" type="text/css" href="assets/css/animate.css">
<!-- owl.carousel css -->
<link rel="stylesheet" type="text/css" href="assets/css/owl.carousel.css">
<!-- slick css -->
<link rel="stylesheet" type="text/css" href="assets/css/slick.css">
<!-- off canvas css -->
<link rel="stylesheet" type="text/css" href="assets/css/off-canvas.css">
<!-- linea-font css -->
<link rel="stylesheet" type="text/css" href="assets/fonts/linea-fonts.css">
<!-- flaticon css  -->
<link rel="stylesheet" type="text/css" href="assets/fonts/flaticon.css">
<!-- magnific popup css -->
<link rel="stylesheet" type="text/css" href="assets/css/magnific-popup.css">
<!-- Main Menu css -->
<link rel="stylesheet" href="assets/css/rsmenu-main.css">
<!-- spacing css -->
<link rel="stylesheet" type="text/css" href="assets/css/rs-spacing.css">
<!-- style css -->
<link rel="stylesheet" type="text/css" href="style.css"> <!-- This stylesheet dynamically changed from style.less -->
<!-- responsive css -->
<link rel="stylesheet" type="text/css" href="assets/css/responsive.css">
<!-- Disha Computer Classes device-specific fixes -->
<link rel="stylesheet" type="text/css" href="assets/css/site-responsive-overrides.css">
<!--[if lt IE 9]>
            <script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
            <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
        <![endif]-->

<!-- Shared page components inherit the homepage theme in one ordered stack. -->
<link rel="stylesheet" href="assets/css/disha-computer-classes-course-landing.css">
<link rel="stylesheet" href="assets/css/je-growth-system.css">
<link rel="stylesheet" href="assets/css/site-footer.css">
<link rel="stylesheet" href="assets/css/java-full-stack-course-card.css">
<link rel="stylesheet" href="assets/css/site-theme.css">
<!-- Local AI assistant: no paid external API required. -->
<link rel="stylesheet" href="/assets/css/je-ai-assistant.css">
<!-- Disha Computer Classes navy, orange and white brand palette (load after legacy styles). -->
<link rel="stylesheet" href="/assets/css/je-navy-orange-brand.css?v=20261028">
<script defer src="/assets/js/je-ai-assistant.js"></script>


<script>
;(function (w, d) {
  'use strict';
  if (!/^(www\.)?dishacomputerclasses\.com$/.test(w.location.hostname) || w.grootMetaPixelLoaded) return;
  if (navigator.globalPrivacyControl || navigator.doNotTrack === '1') return;
  w.grootMetaPixelLoaded = true;
  if (!w.fbq) {
    var n = w.fbq = function () { n.callMethod ? n.callMethod.apply(n, arguments) : n.queue.push(arguments); };
    if (!w._fbq) w._fbq = n;
    n.push = n; n.loaded = true; n.version = '2.0'; n.queue = [];
    var s = d.createElement('script'); s.async = true;
    s.src = 'https://connect.facebook.net/en_US/fbevents.js';
    d.head.appendChild(s);
  }
  var pixels = ['1252513150452333', '1224488060560935'];
  pixels.forEach(function (id) {
    w.fbq('set', 'autoConfig', false, id);
    w.fbq('init', id);
    w.fbq('trackSingle', id, 'PageView', {brand: 'Disha Computer Classes'});
  });
  d.addEventListener('click', function (event) {
    var link = event.target.closest && event.target.closest('a[href]');
    if (!link) return;
    var href = link.getAttribute('href') || '';
    var method = /^tel:/i.test(href) ? 'Phone' : (href.indexOf('https://wa.me/') === 0 || href.indexOf('https://api.whatsapp.com/') === 0) ? 'WhatsApp' : '';
    if (method) pixels.forEach(function (id) {
      w.fbq('trackSingle', id, 'Contact', {brand: 'Disha Computer Classes', contact_method: method});
    });
  });
})(window, document);
</script>
