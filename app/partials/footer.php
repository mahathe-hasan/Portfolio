<footer class="site-footer">
  <div class="container">
    <p class="footer-mark" aria-hidden="true">TUHIN.DEV</p>

    <div class="footer-grid">
      <div>
        <p class="logo">TUHIN<span class="text-gradient">.DEV</span></p>
        <p class="mt"><?= e($profile['name']) ?></p>
        <p class="muted small"><?= e($profile['title']) ?></p>
      </div>

      <nav aria-label="Footer navigation">
        <p class="eyebrow muted">Quick links</p>
        <ul class="footer-links">
          <?php foreach ($nav_items as $id => $l): ?>
            <li><a href="<?= e(app_url('#' . $id)) ?>"><?= e($l) ?></a></li>
          <?php endforeach; ?>
        </ul>
      </nav>

      <div>
        <p class="eyebrow muted">Get in touch</p>
        <ul class="footer-contact">
          <li>
            <a href="<?= e($profile['github']) ?>" target="_blank" rel="noopener">
              <?= icon('github') ?> github.com/<?= e($profile['github_username']) ?>
            </a>
          </li>
          <li>
            <a href="mailto:<?= e($profile['email']) ?>">
              <?= icon('mail') ?> <?= e($profile['email']) ?>
            </a>
          </li>
          <li>
            <a href="tel:<?= e($profile['phone_intl']) ?>">
              <?= icon('phone') ?> <?= e($profile['phone']) ?>
            </a>
          </li>
          <?php if (!empty($profile['linkedin'])): ?>
            <li>
              <a href="<?= e($profile['linkedin']) ?>" target="_blank" rel="noopener">
                <?= icon('linkedin') ?> <?= e($profile['linkedin_label'] ?: 'LinkedIn') ?>
              </a>
            </li>
          <?php endif; ?>
        </ul>
      </div>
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
<script src="<?= e(app_url('assets/js/main.js')) ?>?v=5" defer></script>
</body>
</html>
