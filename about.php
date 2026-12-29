<?php
require_once __DIR__ . '/includes/functions.php';
track_visit('about');

$root_dir             = __DIR__;
$page_title           = 'About ' . $profile['name'] . ' — ' . ($profile['logo'] ?? 'TUHIN.DEV');
$page_description     = 'TUHIN.DEV — Learn more about ' . $profile['name'] . ', a ' . $profile['title'] . ' from ' . $profile['location'] . ' — background, experience, education, and skills.';
$active_page          = 'about';
$show_scroll_progress = true;
$has_photo            = !empty($profile['photo_url']) && is_file($root_dir . '/' . ltrim($profile['photo_url'], '/'));

require __DIR__ . '/includes/partials/head.php';
require __DIR__ . '/includes/partials/navbar.php';
?>

<main id="main">
  <section class="subpage-hero section-ambient">
    <div class="hero-bg" aria-hidden="true">
      <div class="bg-grid"></div>
      <div class="smoke s1"></div>
      <div class="smoke s2"></div>
    </div>

    <div class="container">
      <a class="back-link mono tiny" href="<?= e(app_url('')) ?>"><?= icon('left', 'icon xs') ?> Back to Home</a>

      <div class="about-hero-grid mt">
        <div class="fade-up">
          <p class="eyebrow">About Me</p>
          <h1 class="subpage-title">Crafting clean, <em class="serif-italic text-gradient">modern web</em> experiences.</h1>
          <p class="subpage-intro">
            <?= e($about['lead_prefix']) ?> <strong class="primary"><?= e($about['lead_em']) ?></strong> <?= e($about['lead_suffix']) ?>
          </p>

          <div class="subpage-pills">
            <span class="chip glass mono tiny"><?= icon('pin', 'icon xs') ?> <?= e($profile['location']) ?></span>
            <span class="chip glass mono tiny"><?= icon('code', 'icon xs') ?> <?= e($profile['title']) ?></span>
          </div>

          <div class="btn-row">
            <a class="btn btn-hero btn-xl" href="<?= e(app_url('#contact')) ?>">Get in Touch <span class="btn-circle"><?= icon('arrow') ?></span></a>
            <a class="btn btn-glass btn-xl" href="<?= e(cv_href($profile)) ?>"><?= icon('download') ?> Download CV</a>
          </div>
        </div>

        <div class="about-portrait-card glass gradient-border fade-up">
          <?php if ($has_photo): ?>
            <img src="<?= e(app_url($profile['photo_url'])) ?>" alt="<?= e($profile['name']) ?>" class="about-portrait-img" fetchpriority="high" decoding="async">
          <?php else: ?>
            <div class="thumb-placeholder about-portrait-ph" aria-hidden="true">
              <span class="monogram text-gradient">MT</span>
            </div>
          <?php endif; ?>
          <div class="about-portrait-meta">
            <p class="h3"><?= e($profile['name']) ?></p>
            <p class="mono tiny muted"><?= e($profile['title']) ?> · <?= e($profile['location']) ?></p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= STORY & HIGHLIGHTS ================= -->
  <section class="section section-tight">
    <div class="container">
      <div class="about-grid">
        <div class="about-text">
          <?php foreach ($about['blocks'] as $blk): ?>
            <div class="card glass gradient-border reveal">
              <h2 class="eyebrow"><?= e($blk['heading']) ?></h2>
              <p><?= e($blk['text']) ?></p>
            </div>
          <?php endforeach; ?>
        </div>

        <div class="hl-list">
          <?php foreach ($about['highlights'] as $h): ?>
            <div class="hl glass gradient-border reveal">
              <span class="tile"><?= icon($h[0]) ?></span>
              <div>
                <p class="h3"><?= e($h[1]) ?></p>
                <p class="muted small"><?= e($h[2]) ?></p>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= EXPERIENCE SECTION ================= -->
  <section id="experience" class="section section-tight section-ambient">
    <div class="section-glow glow-left" aria-hidden="true"></div>
    <div class="container">
      <div class="section-heading reveal">
        <p class="eyebrow"><span class="muted">(01)</span> Experience</p>
        <h2>Where I've <em class="serif-italic text-gradient">worked</em></h2>
      </div>

      <ol class="timeline">
        <?php foreach ($experience as $x): ?>
          <li class="reveal">
            <span class="dot"></span>
            <div class="card glass gradient-border">
              <h3><?= e($x['role']) ?></h3>
              <p class="company"><?= e($x['company']) ?></p>
              <?php if ($x['period'] || $x['location']): ?>
                <p class="mono tiny muted mt"><?= e(trim($x['period'] . ' · ' . $x['location'], ' ·')) ?></p>
              <?php endif; ?>
              <?php if (!empty($x['description'])): ?>
                <p class="muted mt"><?= e($x['description']) ?></p>
              <?php endif; ?>
              <?php if (!empty($x['highlights'])): ?>
                <ul class="checks">
                  <?php foreach ($x['highlights'] as $hl): ?>
                    <li><?= icon('check', 'icon xs') ?> <?= e($hl) ?></li>
                  <?php endforeach; ?>
                </ul>
              <?php endif; ?>
            </div>
          </li>
        <?php endforeach; ?>
      </ol>
    </div>
  </section>

  <!-- ================= EDUCATION SECTION ================= -->
  <section id="education" class="section section-tight">
    <div class="container">
      <div class="section-heading reveal">
        <p class="eyebrow"><span class="muted">(02)</span> Education</p>
        <h2>Academic <em class="serif-italic text-gradient">Background</em></h2>
      </div>

      <div class="grid2">
        <?php foreach ($education as $ed): ?>
          <div class="card glass gradient-border row reveal">
            <span class="tile"><?= icon('cap') ?></span>
            <div>
              <h3><?= e($ed['title']) ?></h3>
              <p class="primary"><?= e($ed['detail']) ?></p>
              <?php if ($ed['institution']): ?>
                <p class="muted small"><?= e($ed['institution']) ?></p>
              <?php endif; ?>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- ================= CERTIFICATIONS & TRAINING SECTION ================= -->
  <section id="certifications" class="section section-tight section-ambient">
    <div class="section-glow glow-right" aria-hidden="true"></div>
    <div class="container">
      <div class="section-heading reveal">
        <p class="eyebrow"><span class="muted">(03)</span> Training</p>
        <h2>Certifications &amp; <em class="serif-italic text-gradient">Training</em></h2>
      </div>

      <div class="grid2">
        <?php foreach ($certifications as $c): ?>
          <div class="cert reveal">
            <div class="between">
              <span class="eyebrow">Certificate</span>
              <?= icon('award', 'icon big') ?>
            </div>
            <h3><?= e($c['title']) ?></h3>
            <div class="between">
              <span class="chip glass mono tiny"><?= e($c['level']) ?></span>
              <span class="status"><?= icon('check', 'icon xs') ?> <?= e($c['status']) ?></span>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- ================= DETAILED SKILLS SECTION ================= -->
  <section id="skills" class="section section-tight">
    <div class="container">
      <div class="section-heading reveal">
        <p class="eyebrow"><span class="muted">(04)</span> Skills</p>
        <h2>Tools I <em class="serif-italic text-gradient">work with</em></h2>
        <p class="section-intro">My core frontend toolkit, plus the mobile development skills I trained in.</p>
      </div>

      <div class="grid3">
        <?php foreach ($primary_skills as $s): ?>
          <div class="card glass gradient-border reveal">
            <span class="skill-icon">
              <?php if (!empty($s['icon'])): ?>
                <img src="<?= e($s['icon']) ?>" alt="" width="34" height="34">
              <?php else: ?>
                <?= icon($s['name'] === 'Frontend Development' ? 'code' : 'devices') ?>
              <?php endif; ?>
            </span>
            <h3><?= e($s['name']) ?></h3>
            <p class="muted small"><?= e($s['note']) ?></p>
          </div>
        <?php endforeach; ?>
      </div>

      <div class="additional reveal">
        <p class="eyebrow muted">Additional skills</p>
        <div class="chips">
          <?php foreach ($additional_skills as $s): ?>
            <span class="chip glass">
              <?php if (!empty($s['icon'])): ?><img src="<?= e($s['icon']) ?>" alt="" width="20" height="20"> <?php endif; ?><?= e($s['name']) ?>
            </span>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="cta-banner glass gradient-border reveal mt-lg">
        <div>
          <p class="eyebrow">Explore More</p>
          <h3>See what I've built so far</h3>
          <p class="muted small mt">Browse all my projects, live demos, and frontend interfaces.</p>
        </div>
        <div class="cta-banner-actions">
          <a class="btn btn-hero btn-xl" href="<?= e(app_url('projects.php')) ?>">View All Projects <span class="btn-circle"><?= icon('arrow') ?></span></a>
          <a class="btn btn-glass btn-xl" href="<?= e(app_url('#contact')) ?>">Contact Me</a>
        </div>
      </div>
    </div>
  </section>
</main>

<?php require __DIR__ . '/includes/partials/footer.php'; ?>
