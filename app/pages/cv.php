<?php
require_once __DIR__ . '/../functions.php';

$page_title = 'CV — ' . ($profile['name'] ?? 'Portfolio') . ' | ' . ($profile['title'] ?? '');
$page_description = 'Curriculum Vitae of ' . ($profile['name'] ?? '') . ', ' . ($profile['title'] ?? '') . ' from ' . ($profile['location'] ?? '') . '.';

require __DIR__ . '/../partials/head.php';
?>
<main class="page cv-page">
  <div class="toolbar no-print">
    <a class="btn btn-ghost" href="<?= e(app_url('index.php')) ?>"><?= icon('left') ?> Back to portfolio</a>
    <button type="button" class="btn btn-hero" onclick="window.print()"><?= icon('printer') ?> Save as PDF / Print</button>
  </div>

  <article class="cv glass gradient-border cv-sheet">
    <header class="cv-head">
      <div class="cv-head-main">
        <p class="eyebrow cv-kicker">Curriculum Vitae</p>
        <h1 class="cv-name"><?= e($profile['name'] ?? '') ?></h1>
        <p class="primary big-text cv-role"><?= e($profile['title'] ?? '') ?></p>
      </div>

      <ul class="cv-meta-list small muted">
        <?php if (!empty($profile['location'])): ?>
          <li><span class="cv-meta-label">Location</span><span><?= e($profile['location']) ?></span></li>
        <?php endif; ?>
        <?php if (!empty($profile['phone'])): ?>
          <li><span class="cv-meta-label">Phone</span><a href="tel:<?= e($profile['phone_intl'] ?? $profile['phone']) ?>"><?= e($profile['phone']) ?></a></li>
        <?php endif; ?>
        <?php if (!empty($profile['email'])): ?>
          <li><span class="cv-meta-label">Email</span><a href="mailto:<?= e($profile['email']) ?>"><?= e($profile['email']) ?></a></li>
        <?php endif; ?>
        <?php if (!empty($profile['github']) && !empty($profile['github_username'])): ?>
          <li><span class="cv-meta-label">GitHub</span><a href="<?= e($profile['github']) ?>" target="_blank" rel="noopener">github.com/<?= e($profile['github_username']) ?></a></li>
        <?php endif; ?>
        <?php if (!empty($profile['linkedin'])): ?>
          <li><span class="cv-meta-label">LinkedIn</span><a href="<?= e($profile['linkedin']) ?>" target="_blank" rel="noopener"><?= e($profile['linkedin_label'] ?: 'LinkedIn Profile') ?></a></li>
        <?php endif; ?>
      </ul>
    </header>

    <?php if (!empty($profile['intro'])): ?>
      <section class="cv-sec">
        <h2 class="eyebrow">Professional Summary</h2>
        <p class="cv-summary"><?= e($profile['intro']) ?></p>
      </section>
    <?php endif; ?>

    <?php if (!empty($primary_skills) || !empty($additional_skills)): ?>
      <section class="cv-sec">
        <h2 class="eyebrow">Technical Skills</h2>
        <?php if (!empty($primary_skills)): ?>
          <div class="cv-skill-badges">
            <?php foreach ($primary_skills as $s): ?>
              <span class="cv-badge"><?= e($s['name']) ?></span>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
        <?php if (!empty($additional_skills)): ?>
          <p class="muted small mt cv-subnote">
            <strong>Additional &amp; Mobile Development:</strong>
            <?= e(implode(', ', array_column($additional_skills, 'name'))) ?>
          </p>
        <?php endif; ?>
      </section>
    <?php endif; ?>

    <?php if (!empty($experience)): ?>
      <section class="cv-sec">
        <h2 class="eyebrow">Experience</h2>
        <div class="cv-items">
          <?php foreach ($experience as $x): ?>
            <div class="cv-item">
              <div class="cv-item-top">
                <div>
                  <h3 class="cv-item-title"><?= e($x['role']) ?></h3>
                  <p class="cv-item-sub"><?= e($x['company']) ?></p>
                </div>
                <?php if (!empty($x['period']) || !empty($x['location'])): ?>
                  <span class="cv-period mono tiny muted"><?= e(trim(($x['period'] ?? '') . (!empty($x['location']) ? ' · ' . $x['location'] : ''), ' ·')) ?></span>
                <?php endif; ?>
              </div>
              <?php if (!empty($x['description'])): ?>
                <p class="muted small mt"><?= e($x['description']) ?></p>
              <?php endif; ?>
              <?php if (!empty($x['highlights'])): ?>
                <ul class="cv-bullets small muted mt">
                  <?php foreach ($x['highlights'] as $hl): ?>
                    <li><?= e($hl) ?></li>
                  <?php endforeach; ?>
                </ul>
              <?php endif; ?>
            </div>
          <?php endforeach; ?>
        </div>
      </section>
    <?php endif; ?>

    <?php $cv_projects = array_slice($projects ?? [], 0, 3); ?>
    <?php if (!empty($cv_projects)): ?>
      <section class="cv-sec">
        <h2 class="eyebrow">Selected Projects</h2>
        <div class="cv-proj-grid">
          <?php foreach ($cv_projects as $p): ?>
            <div class="cv-proj-card">
              <div class="between">
                <h3 class="cv-proj-title"><?= e($p['title']) ?></h3>
                <?php if (!empty($p['live']) && !empty($p['url'])): ?>
                  <a class="cv-proj-link mono tiny" href="<?= e($p['url']) ?>" target="_blank" rel="noopener">Live ↗</a>
                <?php endif; ?>
              </div>
              <?php if (!empty($p['description'])): ?>
                <p class="muted small mt"><?= e($p['description']) ?></p>
              <?php endif; ?>
              <?php if (!empty($p['tech'])): ?>
                <p class="cv-proj-tech mono tiny muted mt"><?= e(implode(' · ', $p['tech'])) ?></p>
              <?php endif; ?>
            </div>
          <?php endforeach; ?>
        </div>
      </section>
    <?php endif; ?>

    <?php if (!empty($education)): ?>
      <section class="cv-sec">
        <h2 class="eyebrow">Education</h2>
        <div class="cv-items">
          <?php foreach ($education as $ed): ?>
            <div class="cv-item cv-row-item">
              <div>
                <h3 class="cv-item-title"><?= e($ed['title']) ?></h3>
                <p class="muted small"><?= e($ed['detail']) ?><?= !empty($ed['institution']) ? ' — ' . e($ed['institution']) : '' ?></p>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </section>
    <?php endif; ?>

    <?php if (!empty($certifications)): ?>
      <section class="cv-sec">
        <h2 class="eyebrow">Certifications &amp; Training</h2>
        <div class="cv-items">
          <?php foreach ($certifications as $c): ?>
            <div class="cv-item cv-row-item">
              <div class="between wrap">
                <div>
                  <h3 class="cv-item-title"><?= e($c['title']) ?></h3>
                  <p class="muted small"><?= e($c['level']) ?></p>
                </div>
                <?php if (!empty($c['status'])): ?>
                  <span class="cv-status mono tiny"><?= e($c['status']) ?></span>
                <?php endif; ?>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </section>
    <?php endif; ?>
  </article>
</main>

<script>
  (function () {
    var pre = document.getElementById('preloader');
    var pnum = document.getElementById('preloader-num');
    var pfill = document.getElementById('preloader-fill');
    if (pnum) pnum.textContent = '100';
    if (pfill) pfill.style.width = '100%';
    if (pre) pre.classList.add('done');
  })();
</script>
</body>
</html>