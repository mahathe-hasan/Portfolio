<?php
require_once __DIR__ . '/../functions.php';
http_response_code(404);
$page_title = 'Page not found — ' . $profile['logo'];
$page_description = "This page doesn't exist on " . $profile['name'] . "'s portfolio.";
require __DIR__ . '/../partials/head.php';
?>
<main class="notfound">
  <div class="hero-bg" aria-hidden="true"><div class="bg-grid"></div><div class="smoke s1"></div><div class="smoke s2"></div></div>
  <p class="eyebrow">Error 404</p>
  <h1 class="nf text-gradient">404</h1>
  <h2>This page wandered off.</h2>
  <p class="muted">The page you're looking for doesn't exist or has been moved.</p>
  <div class="btn-row center-row">
    <a class="btn btn-hero btn-xl" href="<?= e(app_url('index.php')) ?>"><?= icon('left') ?> Back to home</a>
    <a class="btn btn-glass btn-xl" href="<?= e(app_url('#contact')) ?>"><?= icon('message') ?> Contact me</a>
  </div>
</main>
</body></html>
