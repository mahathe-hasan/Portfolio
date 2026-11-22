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
  <meta name="twitter:card" content="summary">
  <link rel="icon" href="<?= e(app_url('favicon.svg')) ?>" type="image/svg+xml">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=JetBrains+Mono:wght@400;500&family=Manrope:wght@400;500;600;700&family=Syne:wght@600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= e(app_url('assets/css/style.css')) ?>?v=5">
  <script>
    document.documentElement.classList.add('js', 'dark');
  </script>
</head>
<body>
<div class="preloader" id="preloader" aria-hidden="true">
  <p class="eyebrow muted">TUHIN.DEV</p>
  <div class="preloader-num" id="preloader-num">000</div>
  <div class="preloader-bar"><span id="preloader-fill"></span></div>
</div>
