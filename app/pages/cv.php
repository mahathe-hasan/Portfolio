<?php
require_once __DIR__ . '/../functions.php';
$page_title = 'CV — ' . $profile['name'] . ', ' . $profile['title'];
$page_description = 'Printable résumé of ' . $profile['name'] . ', ' . $profile['title'] . ' from ' . $profile['location'] . '.';
require __DIR__ . '/../partials/head.php';
?>
<main class="page">
  <div class="toolbar no-print">
    <a class="btn btn-ghost" href="<?= e(app_url('index.php')) ?>"><?= icon('left') ?> Back to portfolio</a>
    <button type="button" class="btn btn-hero" onclick="window.print()"><?= icon('printer') ?> Save as PDF / Print</button>
  </div>
  <article class="cv glass">
    <header>
      <h1><?= e($profile['name']) ?></h1>
      <p class="primary big-text"><?= e($profile['title']) ?></p>
      <p class="cv-contact muted small">
        <span><?= e($profile['location']) ?></span>
        <a href="tel:<?= e($profile['phone_intl']) ?>"><?= e($profile['phone']) ?></a>
        <a href="mailto:<?= e($profile['email']) ?>"><?= e($profile['email']) ?></a>
        <a href="<?= e($profile['github']) ?>">github.com/<?= e($profile['github_username']) ?></a>
        <?php if (!empty($profile['linkedin'])): ?>
          <a href="<?= e($profile['linkedin']) ?>"><?= e($profile['linkedin_label'] ?: 'LinkedIn') ?></a>
        <?php endif; ?>
      </p>
    </header>
    <section><h2 class="eyebrow">Profile</h2><p class="muted"><?= e($profile['intro']) ?></p></section>
    <section><h2 class="eyebrow">Primary skills</h2><p><?= e(implode(' · ', array_column($primary_skills, 'name'))) ?></p><p class="muted small">Additional training: <?= e(implode(', ', array_column($additional_skills, 'name'))) ?></p></section>
    <section><h2 class="eyebrow">Experience</h2><?php foreach ($experience as $x): ?><p><strong><?= e($x['role']) ?> — <?= e($x['company']) ?></strong><?= $x['period'] ? ' <span class="muted">· ' . e($x['period']) . '</span>' : '' ?></p><?php if (!empty($x['description'])): ?><p class="muted small"><?= e($x['description']) ?></p><?php endif; ?><?php endforeach; ?></section>
    <section><h2 class="eyebrow">Education</h2><ul class="stack-sm"><?php foreach ($education as $ed): ?><li><strong><?= e($ed['title']) ?></strong> — <?= e($ed['detail']) ?><?= $ed['institution'] ? '<span class="muted">, ' . e($ed['institution']) . '</span>' : '' ?></li><?php endforeach; ?></ul></section>
    <section><h2 class="eyebrow">Certifications</h2><ul class="stack-sm"><?php foreach ($certifications as $c): ?><li><strong><?= e($c['title']) ?></strong> — <?= e($c['level']) ?> (<?= e($c['status']) ?>)</li><?php endforeach; ?></ul></section>
  </article>
</main>
</body></html>
