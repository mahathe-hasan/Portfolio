<?php
/** Private inbox for contact messages. Set 'inbox_password' in app/config.php to turn it on. */
require_once __DIR__ . '/../functions.php';
header('X-Robots-Tag: noindex');
$pw = (string) $contact_settings['inbox_password'];
if ($pw === '') { require __DIR__ . '/404.php'; exit; }
$error = '';
if (isset($_POST['logout']) && csrf_valid($_POST['csrf'] ?? null)) {
    unset($_SESSION['inbox_ok']);
    header('Location: ' . app_url('app/pages/inbox.php'), true, 303);
    exit;
}
if (isset($_POST['password'])) {
    if (csrf_valid($_POST['csrf'] ?? null) && hash_equals($pw, (string) $_POST['password'])) {
        session_regenerate_id(true); $_SESSION['inbox_ok'] = true; header('Location: ' . app_url('app/pages/inbox.php'), true, 303); exit;
    }
    sleep(1); $error = 'Wrong password.';
}
$page_title = 'Inbox — ' . $profile['logo']; $page_description = 'Private inbox.';
require __DIR__ . '/../partials/head.php';
?>
<main class="page">
<?php if (empty($_SESSION['inbox_ok'])): ?>
  <form method="post" class="cv glass narrow">
    <h1>Inbox</h1>
    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
    <div class="field"><label for="password">Password</label><input id="password" type="password" name="password" required><p class="ferr"><?= e($error) ?></p></div>
    <button class="btn btn-hero" type="submit">Open inbox</button>
  </form>
<?php else: $msgs = load_messages(); ?>
  <div class="toolbar">
    <a class="btn btn-ghost" href="<?= e(app_url('index.php')) ?>"><?= icon('left') ?> Back to site</a>
    <form method="post">
      <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
      <button class="btn btn-glass" name="logout" value="1">Log out</button>
    </form>
  </div>
  <article class="cv glass">
    <h1>Inbox <span class="muted small">(<?= count($msgs) ?>)</span></h1>
    <?php if (!$msgs): ?><p class="muted">No messages yet.</p><?php endif; ?>
    <?php foreach ($msgs as $m): ?><section><p><strong><?= e($m['subject']) ?></strong></p><p class="muted small"><?= e($m['name']) ?> · <a href="mailto:<?= e($m['email']) ?>"><?= e($m['email']) ?></a> · <?= e(date('d M Y, H:i', strtotime($m['created_at']))) ?> UTC</p><p class="pre"><?= e($m['message']) ?></p></section><?php endforeach; ?>
  </article>
<?php endif; ?>
</main>
</body></html>
