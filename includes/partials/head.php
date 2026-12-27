<?php
$og_image = '';
if (!empty($profile['photo_url']) && is_file(dirname(__DIR__, 2) . '/' . ltrim($profile['photo_url'], '/'))) {
    $og_image = absolute_url($profile['photo_url']);
}
$req_clean = strtok((string) ($_SERVER['REQUEST_URI'] ?? '/'), '?');
$og_url    = absolute_url($req_clean);
$site_root = absolute_url('');

$person_node = array_filter([
    '@type'         => 'Person',
    '@id'           => $site_root . '#person',
    'name'          => $profile['name'] ?? '',
    'alternateName' => $profile['logo'] ?? 'TUHIN.DEV',
    'jobTitle'      => $profile['title'] ?? 'Frontend Web Developer',
    'description'   => $profile['intro'] ?? '',
    'url'           => $site_root,
    'email'         => !empty($profile['email']) ? 'mailto:' . $profile['email'] : null,
    'telephone'     => $profile['phone_intl'] ?? null,
    'image'         => $og_image ?: null,
    'address'       => [
        '@type'           => 'PostalAddress',
        'addressLocality' => 'Dhaka',
        'addressCountry'  => 'BD',
    ],
    'alumniOf'      => [
        '@type' => 'CollegeOrUniversity',
        'name'  => 'Dhaka Polytechnic Institute',
    ],
    'sameAs'        => array_values(array_filter([$profile['github'] ?? '', $profile['linkedin'] ?? ''])),
    'knowsAbout'    => array_values(array_unique(array_merge(
        array_column($primary_skills ?? [], 'name'),
        array_column($additional_skills ?? [], 'name'),
        ['Frontend Web Development', 'Responsive Web Design', 'UI Development', 'PHP']
    ))),
], function ($v) { return $v !== null && $v !== '' && $v !== []; });

$service_node = array_filter([
    '@type'       => 'ProfessionalService',
    '@id'         => $site_root . '#service',
    'name'        => ($profile['name'] ?? 'Md. Mahathe Hasan Tuhin') . ' — Frontend Web Development',
    'url'         => $site_root,
    'image'       => $og_image ?: null,
    'provider'    => ['@id' => $site_root . '#person'],
    'areaServed'  => ['Bangladesh', 'Worldwide'],
    'serviceType' => array_map(function ($s) { return $s[0]; }, $services ?? []),
], function ($v) { return $v !== null && $v !== '' && $v !== []; });

$schema_graph = [
    '@context' => 'https://schema.org',
    '@graph'   => [
        $person_node,
        [
            '@type'         => 'WebSite',
            '@id'           => $site_root . '#website',
            'name'          => 'TUHIN.DEV',
            'alternateName' => ['tuhin.dev', 'Tuhin Dev', 'Tuhin.dev Portfolio', $profile['name'] ?? 'Md. Mahathe Hasan Tuhin'],
            'url'           => $site_root,
            'description'   => $page_description,
            'publisher'     => ['@id' => $site_root . '#person'],
            'inLanguage'    => 'en',
        ],
        $service_node,
    ],
];
?>
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($page_title) ?></title>
  <meta name="author" content="MD. MAHATHE HASAN TUHIN">
  <meta name="description" content="<?= e($page_description) ?>">
  <meta name="keywords" content="tuhin.dev, TUHIN.DEV, Tuhin Dev, Md. Mahathe Hasan Tuhin, Frontend Web Developer, Frontend Developer Bangladesh, Dhaka Web Developer, HTML5, CSS3, JavaScript, Bootstrap, Responsive Web Design">
  <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1">
  <meta name="geo.region" content="BD-C">
  <meta name="geo.placename" content="Dhaka, Bangladesh">
  <link rel="canonical" href="<?= e($og_url) ?>">
  <meta property="og:site_name" content="<?= e($profile['logo'] ?? 'TUHIN.DEV') ?>">
  <meta property="og:title" content="<?= e($page_title) ?>">
  <meta property="og:description" content="<?= e($page_description) ?>">
  <meta property="og:type" content="profile">
  <meta property="og:url" content="<?= e($og_url) ?>">
  <?php if ($og_image): ?>
    <meta property="og:image" content="<?= e($og_image) ?>">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:image" content="<?= e($og_image) ?>">
  <?php else: ?>
    <meta name="twitter:card" content="summary">
  <?php endif; ?>
  <link rel="icon" href="<?= e(app_url('favicon.svg')) ?>" type="image/svg+xml">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=JetBrains+Mono:wght@400;500&family=Manrope:wght@400;500;600;700&family=Syne:wght@600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= e(app_url('assets/css/style.css')) ?>?v=17">
  <script type="application/ld+json"><?= json_encode($schema_graph, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?></script>
  <script>
    document.documentElement.classList.add('js', 'dark');
    try {
      if (sessionStorage.getItem('preloader_seen') === '1') {
        document.documentElement.classList.add('preloader-skip');
      }
    } catch (e) {}
  </script>
</head>
<body>
<a class="skip-link no-print" href="#main">Skip to main content</a>
<?php if (!empty($show_scroll_progress) || !empty($show_preloader)): ?>
<div class="scroll-progress no-print" id="scroll-progress" aria-hidden="true"><span></span></div>
<?php endif; ?>
<?php if (!empty($show_preloader)): ?>
<div class="preloader" id="preloader" aria-hidden="true">
  <p class="eyebrow muted"><?= e($profile['logo'] ?? 'TUHIN.DEV') ?></p>
  <div class="preloader-num" id="preloader-num">000</div>
  <div class="preloader-bar"><span id="preloader-fill"></span></div>
</div>
<?php endif; ?>
