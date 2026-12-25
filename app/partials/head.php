<?php
$og_image = '';
if (!empty($profile['photo_url']) && is_file(dirname(__DIR__, 2) . '/' . ltrim($profile['photo_url'], '/'))) {
    $og_image = absolute_url($profile['photo_url']);
}
$og_url = absolute_url($_SERVER['REQUEST_URI'] ?? '');
$person_schema = [
    '@context'    => 'https://schema.org',
    '@type'       => 'Person',
    'name'        => $profile['name'] ?? '',
    'jobTitle'    => $profile['title'] ?? '',
    'url'         => absolute_url(''),
    'email'       => !empty($profile['email']) ? 'mailto:' . $profile['email'] : null,
    'image'       => $og_image ?: null,
    'address'     => !empty($profile['location']) ? ['@type' => 'PostalAddress', 'addressLocality' => $profile['location']] : null,
    'sameAs'      => array_values(array_filter([$profile['github'] ?? '', $profile['linkedin'] ?? ''])),
    'knowsAbout'  => array_values(array_column($primary_skills ?? [], 'name')),
];
$person_schema = array_filter($person_schema, function ($v) { return $v !== null && $v !== '' && $v !== []; });
?>
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($page_title) ?></title>
  <meta name="description" content="<?= e($page_description) ?>">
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
  <link rel="stylesheet" href="<?= e(app_url('assets/css/style.css')) ?>?v=15">
  <script type="application/ld+json"><?= json_encode($person_schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?></script>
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
