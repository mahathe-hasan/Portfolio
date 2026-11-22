<header class="site-header no-print" id="site-header">
  <nav class="nav" id="nav" aria-label="Main navigation">
    <a href="<?= e(app_url('#home')) ?>" class="logo">TUHIN<span class="text-gradient">.DEV</span></a>

    <ul class="nav-links">
      <?php foreach ($nav_items as $id => $l): ?>
        <li><a href="<?= e(app_url('#' . $id)) ?>" data-nav="<?= $id ?>"><?= e($l) ?></a></li>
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
          <a href="<?= e(app_url('#' . $id)) ?>" data-nav="<?= $id ?>">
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
