<?php
require_once __DIR__ . '/../functions.php';

$errors_map = [
    400 => [
        'label' => 'Bad Request',
        'title' => 'That request could not be understood.',
        'desc'  => 'The link or request syntax appears to be malformed. Please check the URL and try again.',
    ],
    403 => [
        'label' => 'Access Denied',
        'title' => 'You do not have permission to view this page.',
        'desc'  => 'This resource is restricted or protected. If you think this is a mistake, feel free to get in touch.',
    ],
    404 => [
        'label' => 'Page Not Found',
        'title' => 'This page could not be found.',
        'desc'  => "The page you're looking for doesn't exist, was moved, or the link may be outdated.",
    ],
    500 => [
        'label' => 'Server Error',
        'title' => 'Something went wrong on our end.',
        'desc'  => 'An unexpected server error occurred. Please reload the page or try again in a moment.',
    ],
    503 => [
        'label' => 'Service Unavailable',
        'title' => 'Temporarily down for maintenance.',
        'desc'  => 'The server is currently busy or undergoing maintenance. Please check back shortly.',
    ],
];

$code = isset($error_code) ? (int) $error_code : (int) ($_GET['code'] ?? http_response_code());
if (!isset($errors_map[$code])) {
    $code = 404;
}

http_response_code($code);
header('X-Robots-Tag: noindex, nofollow');

$err_info         = $errors_map[$code];
$req_path         = strtok((string) ($_SERVER['REQUEST_URI'] ?? '/'), '?');
$page_title       = $code . ' ' . $err_info['label'] . ' — ' . ($profile['logo'] ?? 'TUHIN.DEV');
$page_description = $err_info['desc'];
$active_page      = '';

require __DIR__ . '/../partials/head.php';
require __DIR__ . '/../partials/navbar.php';
?>

<main id="main" class="notfound">
  <div class="hero-bg" aria-hidden="true">
    <div class="bg-grid"></div>
    <div class="smoke s1"></div>
    <div class="smoke s2"></div>
  </div>

  <div class="error-card glass gradient-border fade-up">
    <p class="eyebrow">Error <?= $code ?> · <?= e($err_info['label']) ?></p>
    <h1 class="nf text-gradient"><?= $code ?></h1>
    <h2 class="error-title"><?= e($err_info['title']) ?></h2>
    <p class="muted error-desc"><?= e($err_info['desc']) ?></p>

    <?php if ($req_path !== ''): ?>
      <p class="error-path mono tiny" aria-label="Requested path">
        <span class="primary">GET</span> <?= e($req_path) ?>
      </p>
    <?php endif; ?>

    <div class="btn-row center-row">
      <a class="btn btn-hero btn-xl" href="<?= e(app_url('')) ?>">
        <?= icon('left') ?> Back to Home
      </a>
      <button type="button" class="btn btn-glass btn-xl" onclick="window.history.length > 1 ? window.history.back() : (window.location.href = '<?= e(app_url('')) ?>')">
        Go Back
      </button>
    </div>

    <div class="error-quick">
      <span class="mono tiny muted upper">Quick links</span>
      <div class="error-links">
        <a href="<?= e(app_url('app/pages/about.php')) ?>">About</a>
        <a href="<?= e(app_url('app/pages/projects.php')) ?>">Projects</a>
        <a href="<?= e(cv_href($profile)) ?>">Resume / CV</a>
        <a href="<?= e(app_url('#contact')) ?>">Contact</a>
      </div>
    </div>
  </div>
</main>

<script src="<?= e(app_url('assets/js/main.js')) ?>?v=15" defer></script>
</body>
</html>
