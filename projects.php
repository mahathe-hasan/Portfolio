<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/partials/project-card.php';
track_visit('projects');

$root_dir            = __DIR__;
$page_title          = 'Projects — ' . ($profile['logo'] ?? 'TUHIN.DEV') . ' | ' . $profile['name'];
$page_description    = 'TUHIN.DEV Projects — Explore all web development projects, live websites, and UI builds by ' . $profile['name'] . '.';
$active_page         = 'projects';
$show_scroll_progress = true;

$all_projects = sorted_featured_projects(array_values($projects ?? []), 0);
$tech_list    = [];
$live_count   = 0;

foreach ($all_projects as $p) {
    $href = trim((string) ($p['url'] ?? ''));
    if (!empty($p['live']) && $href !== '') {
        $live_count++;
    }
    foreach (($p['tech'] ?? []) as $t) {
        $t = trim((string) $t);
        if ($t !== '' && !in_array($t, $tech_list, true)) {
            $tech_list[] = $t;
        }
    }
}
sort($tech_list);

require __DIR__ . '/includes/partials/head.php';
require __DIR__ . '/includes/partials/navbar.php';
?>

<main id="main">
  <section class="subpage-hero section-ambient">
    <div class="hero-bg" aria-hidden="true">
      <div class="bg-grid"></div>
      <div class="smoke s1"></div>
    </div>
    <div class="container">
      <a class="back-link mono tiny" href="<?= e(app_url('')) ?>"><?= icon('left', 'icon xs') ?> Back to Home</a>
      <p class="eyebrow mt">Projects Archive</p>
      <h1 class="subpage-title fade-up">All Projects &amp; <em class="serif-italic text-gradient">Builds</em></h1>
      <p class="subpage-intro fade-up">
        A complete collection of websites, student portals, and frontend interfaces I have designed and built. Search or filter by technology below.
      </p>
      <div class="subpage-pills fade-up">
        <span class="chip glass mono tiny"><?= count($all_projects) ?> Total Projects</span>
        <span class="chip glass mono tiny"><?= $live_count ?> Live Websites</span>
        <span class="chip glass mono tiny"><?= count($tech_list) ?> Technologies</span>
      </div>
    </div>
  </section>

  <section class="section section-tight section-ambient">
    <div class="section-glow glow-right" aria-hidden="true"></div>
    <div class="container">
      <?php if (!empty($all_projects)): ?>
        <div class="tools tools-compact" id="project-tools">
          <label class="search glass">
            <?= icon('search') ?>
            <span class="sr-only">Search projects</span>
            <input type="search" id="project-search" placeholder="Search projects by title or tech…">
          </label>
          <div class="filters" id="project-filters" role="group" aria-label="Filter projects">
            <button type="button" class="filter" data-f="all" aria-pressed="true">All (<?= count($all_projects) ?>)</button>
            <?php foreach ($tech_list as $t): ?>
              <button type="button" class="filter" data-f="<?= e(strtolower($t)) ?>" aria-pressed="false"><?= e($t) ?></button>
            <?php endforeach; ?>
            <?php if ($live_count > 0): ?>
              <button type="button" class="filter" data-f="live" aria-pressed="false">Live (<?= $live_count ?>)</button>
            <?php endif; ?>
          </div>
        </div>

        <div id="all-projects" class="grid3" data-limit="0">
          <?php foreach ($all_projects as $p) { render_project_card($p, $root_dir, true); } ?>
        </div>

        <p class="empty" id="projects-empty" hidden>No projects match your search or filter.</p>
      <?php else: ?>
        <p class="empty">No projects added yet.</p>
      <?php endif; ?>

      <div class="cta-banner glass gradient-border reveal mt-lg">
        <div>
          <p class="eyebrow">Have an idea?</p>
          <h3>Want to build something together?</h3>
          <p class="muted small mt">Let's discuss your website, landing page, or frontend project.</p>
        </div>
        <div class="cta-banner-actions">
          <a class="btn btn-hero btn-xl" href="<?= e(app_url('#contact')) ?>">Get in Touch <span class="btn-circle"><?= icon('arrow') ?></span></a>
          <a class="btn btn-glass btn-xl" href="<?= e(app_url('about.php')) ?>">About Me</a>
        </div>
      </div>
    </div>
  </section>
</main>

<?php
require __DIR__ . '/includes/partials/project-modal.php';
require __DIR__ . '/includes/partials/footer.php';
?>
