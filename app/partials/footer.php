<footer class="site-footer">
  <div class="container">
    <p class="footer-mark" aria-hidden="true"><?= e($profile['logo'] ?? 'TUHIN.DEV') ?></p>

    <div class="footer-grid">
      <div class="footer-brand">
        <a href="<?= e(app_url('')) ?>" class="footer-logo">
          Tuhin<sup class="footer-logo-sup text-gradient">Dev.</sup>
        </a>
        <p class="footer-note muted"><?= e($profile['footer_note'] ?? $profile['intro']) ?></p>

        <div class="footer-socials" aria-label="Social links">
          <a class="footer-social-btn" href="<?= e(cv_href($profile)) ?>" aria-label="Resume / CV" title="Resume / CV">
            <?= icon('briefcase') ?>
          </a>
          <?php if (!empty($profile['linkedin'])): ?>
            <a class="footer-social-btn" href="<?= e($profile['linkedin']) ?>" target="_blank" rel="noopener" aria-label="LinkedIn" title="LinkedIn">
              <?= icon('linkedin') ?>
            </a>
          <?php endif; ?>
          <?php if (!empty($profile['github'])): ?>
            <a class="footer-social-btn" href="<?= e($profile['github']) ?>" target="_blank" rel="noopener" aria-label="GitHub" title="GitHub">
              <?= icon('github') ?>
            </a>
          <?php endif; ?>
          <?php if (!empty($profile['email'])): ?>
            <a class="footer-social-btn" href="mailto:<?= e($profile['email']) ?>" aria-label="Email" title="Email">
              <?= icon('mail') ?>
            </a>
          <?php endif; ?>
        </div>
      </div>

      <nav class="footer-nav" aria-label="Footer navigation">
        <p class="footer-col-title mono">PAGES</p>
        <ul class="footer-pages">
          <?php foreach ($nav_items as $id => $l):
            $fhref = ($id === 'about')
                ? app_url('app/pages/about.php')
                : (($id === 'projects') ? app_url('app/pages/projects.php') : app_url('#' . $id));
          ?>
            <li><a href="<?= e($fhref) ?>"><?= e($l) ?></a></li>
          <?php endforeach; ?>
        </ul>
      </nav>
    </div>

    <div class="footer-bottom">
      <p>&copy; <?= date('Y') ?> <?= e($profile['name']) ?>. All rights reserved.</p>
    </div>
  </div>
</footer>

<button type="button" class="back-to-top no-print" id="back-to-top" aria-label="Back to top">
  <?= icon('up') ?>
</button>
<div class="toast" id="toast" role="status" aria-live="polite" hidden></div>

<script>
  window.PORTFOLIO = <?= json_encode(['github' => $profile['github_username'], 'typing' => $profile['typing_lines']], JSON_HEX_TAG) ?>;
</script>
<script src="<?= e(app_url('assets/js/main.js')) ?>?v=13" defer></script>
</body>
</html>
