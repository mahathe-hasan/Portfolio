<?php
if (is_file(__DIR__ . '/../includes/functions.php')) {
    @require_once __DIR__ . '/../includes/functions.php';
}
http_response_code(503);
header('Retry-After: 60');
header('X-Robots-Tag: noindex, nofollow');
header('Cache-Control: no-store, no-cache, must-revalidate');

$ref_id   = 'TUHIN-503-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 6));
$req_path = strtok((string) ($_SERVER['REQUEST_URI'] ?? '/'), '?');
$home_url = function_exists('app_url') ? app_url('') : '/';
$css_url  = function_exists('app_url') ? app_url('error/error.css') : '/error/error.css';
$fav_url  = function_exists('app_url') ? app_url('favicon.svg') : '/favicon.svg';
$esc      = function ($s) { return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); };
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex, nofollow">
  <meta name="author" content="MD. MAHATHE HASAN TUHIN">
  <title>503 — Service Unavailable | TUHIN.DEV</title>
  <link rel="icon" href="<?= $esc($fav_url) ?>" type="image/svg+xml">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=JetBrains+Mono:wght@400;500;600&family=Manrope:wght@400;500;600;700;800&family=Syne:wght@700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= $esc($css_url) ?>?v=2">
</head>
<body class="theme-503">
<div class="err-bg" aria-hidden="true">
  <div class="err-grid"></div>
  <div class="err-orb err-orb-1"></div>
  <div class="err-orb err-orb-2"></div>
</div>

<div class="err-shell">
  <header class="err-topbar">
    <a class="err-brand" href="<?= $esc($home_url) ?>">Tuhin<sup>Dev.</sup></a>
    <button type="button" class="err-ref" id="copy-ref" data-copy="<?= $esc($ref_id . ' | ' . $req_path) ?>">
      <span><?= $esc($ref_id) ?></span> · <span id="copy-lbl">Copy Ref</span>
    </button>
  </header>

  <main class="err-main">
    <section>
      <span class="err-badge"><span class="err-dot"></span> Error 503 · Maintenance</span>
      <h1 class="err-code tg">503</h1>
      <h2 class="err-title">Taking a quick <em class="serif tg">pit stop</em>.</h2>
      <p class="err-desc">
        The server is momentarily busy or undergoing a quick update. Check back in a few seconds — or test your reflexes with Reaction Pulse!
      </p>
      <p class="err-path"><b>RETRY</b> Please try again shortly</p>

      <div class="err-actions">
        <button type="button" class="btn btn-primary" onclick="location.reload()">Try Again</button>
        <a class="btn btn-glass" href="<?= $esc($home_url) ?>">Back to Home</a>
      </div>
    </section>

    <section class="arcade" aria-label="Reaction Pulse mini game">
      <div class="arcade-bar">
        <span class="arcade-title">Reaction Pulse</span>
        <div class="arcade-stats">
          <span>LAST <b id="rp-last">--</b></span>
          <span>BEST <b id="rp-best">--</b></span>
        </div>
      </div>

      <div class="arcade-stage">
        <button type="button" class="pulse-pad" id="pulse-pad">
          <span class="pulse-big" id="rp-main">Tap to Start</span>
          <span class="mono muted" id="rp-sub">Wait for green, then tap as fast as you can</span>
        </button>
      </div>

      <div class="arcade-foot">
        <span>Precision reflex test in milliseconds</span>
        <span class="mono">AVG HUMAN: ~250ms</span>
      </div>
    </section>
  </main>

  <footer class="err-footer">
    <span>&copy; <?= date('Y') ?> MD. MAHATHE HASAN TUHIN · All rights reserved.</span>
    <span class="mono">TUHIN.DEV</span>
  </footer>
</div>

<script>
(function () {
  var copyBtn = document.getElementById('copy-ref'), copyLbl = document.getElementById('copy-lbl');
  if (copyBtn) {
    copyBtn.addEventListener('click', function () {
      if (navigator.clipboard) {
        navigator.clipboard.writeText(copyBtn.dataset.copy || '').then(function () {
          copyLbl.textContent = 'Copied!';
          setTimeout(function () { copyLbl.textContent = 'Copy Ref'; }, 1500);
        });
      }
    });
  }

  var pad = document.getElementById('pulse-pad'), mainEl = document.getElementById('rp-main');
  var subEl = document.getElementById('rp-sub'), lastEl = document.getElementById('rp-last');
  var bestEl = document.getElementById('rp-best');
  var best = +(localStorage.getItem('tuhin-503-pulse') || 0);
  if (best > 0) bestEl.textContent = best + 'ms';

  var state = 'idle', startAt = 0, waitTimer = null;

  pad.addEventListener('pointerdown', function () {
    if (state === 'idle' || state === 'done') {
      state = 'waiting';
      pad.className = 'pulse-pad wait';
      mainEl.textContent = 'Wait for green…';
      subEl.textContent = 'Do not tap early!';
      clearTimeout(waitTimer);
      waitTimer = setTimeout(function () {
        state = 'ready';
        startAt = performance.now();
        pad.className = 'pulse-pad go';
        mainEl.textContent = 'TAP NOW!';
        subEl.textContent = 'Go! Go! Go!';
      }, 1200 + Math.random() * 2400);
    } else if (state === 'waiting') {
      clearTimeout(waitTimer);
      state = 'done';
      pad.className = 'pulse-pad';
      mainEl.textContent = 'Too Early!';
      subEl.textContent = 'Tap again to retry';
    } else if (state === 'ready') {
      var ms = Math.round(performance.now() - startAt);
      state = 'done';
      pad.className = 'pulse-pad';
      mainEl.textContent = ms + ' ms';
      subEl.textContent = ms < 220 ? 'Lightning fast! Tap to go again' : 'Nice! Tap to beat your record';
      lastEl.textContent = ms + 'ms';
      if (best === 0 || ms < best) {
        best = ms; bestEl.textContent = best + 'ms';
        localStorage.setItem('tuhin-503-pulse', best);
      }
    }
  });
})();
</script>
</body>
</html>
