<?php
$cur_page = $active_page ?? 'home';
$nav_href = function ($id) use ($cur_page) {
    if ($cur_page !== 'home') {
        if ($id === 'about') return app_url('app/pages/about.php');
        if ($id === 'projects') return app_url('app/pages/projects.php');
    }
    return app_url('#' . $id);
};
?>
<header class="site-header no-print" id="site-header">
  <nav class="nav" id="nav" aria-label="Main navigation">
    <a href="<?= e(app_url('')) ?>" class="logo"><?= render_logo($profile['logo'] ?? 'TUHIN.DEV') ?></a>

    <ul class="nav-links">
      <?php foreach ($nav_items as $id => $l): ?>
        <li>
          <a href="<?= e($nav_href($id)) ?>" data-nav="<?= $id ?>"<?= $cur_page === $id ? ' class="active" aria-current="page"' : '' ?>><?= e($l) ?></a>
        </li>
      <?php endforeach; ?>
    </ul>

    <div class="nav-actions">
      <a class="btn btn-ghost hide-xs" href="<?= e(cv_href($profile)) ?>">
        <?= icon('download') ?> Download CV
      </a>

      <button type="button" class="icon-btn menu-btn" id="menu-toggle" aria-label="Open menu" aria-expanded="false" aria-controls="mobile-menu">
        <span class="when-closed"><?= icon('menu') ?></span>
        <span class="when-open"><?= icon('x') ?></span>
      </button>
    </div>
  </nav>

  <div class="mobile-menu glass" id="mobile-menu" hidden>
    <ul>
      <?php $i = 1; foreach ($nav_items as $id => $l): ?>
        <li>
          <a href="<?= e($nav_href($id)) ?>" data-nav="<?= $id ?>"<?= $cur_page === $id ? ' class="active" aria-current="page"' : '' ?>>
            <span class="mono muted">0<?= $i++ ?></span> <?= e($l) ?>
          </a>
        </li>
      <?php endforeach; ?>
    </ul>
    <a class="btn btn-glass" href="<?= e(cv_href($profile)) ?>">
      <?= icon('download') ?> Download CV
    </a>
  </div>
</header>
