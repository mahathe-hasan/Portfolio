<?php
require_once __DIR__ . '/../includes/functions.php';
http_response_code(403);
header('X-Robots-Tag: noindex, nofollow');
header('Cache-Control: no-store, no-cache, must-revalidate');

$ref_id   = 'TUHIN-403-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 6));
$req_path = strtok((string) ($_SERVER['REQUEST_URI'] ?? '/'), '?');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex, nofollow">
  <meta name="author" content="MD. MAHATHE HASAN TUHIN">
  <title>403 — Access Restricted | <?= e($profile['logo'] ?? 'TUHIN.DEV') ?></title>
  <link rel="icon" href="<?= e(app_url('favicon.svg')) ?>" type="image/svg+xml">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=JetBrains+Mono:wght@400;500;600&family=Manrope:wght@400;500;600;700;800&family=Syne:wght@700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= e(app_url('error/error.css')) ?>?v=2">
</head>
<body class="theme-403">
<div class="err-bg" aria-hidden="true">
  <div class="err-grid"></div>
  <div class="err-orb err-orb-1"></div>
  <div class="err-orb err-orb-2"></div>
</div>

<div class="err-shell">
  <header class="err-topbar">
    <a class="err-brand" href="<?= e(app_url('')) ?>">Tuhin<sup>Dev.</sup></a>
    <button type="button" class="err-ref" id="copy-ref" data-copy="<?= e($ref_id . ' | ' . $req_path) ?>">
      <span><?= e($ref_id) ?></span> · <span id="copy-lbl">Copy Ref</span>
    </button>
  </header>

  <main class="err-main">
    <section>
      <span class="err-badge"><span class="err-dot"></span> Error 403 · Forbidden</span>
      <h1 class="err-code tg">403</h1>
      <h2 class="err-title">This area is <em class="serif tg">locked down</em>.</h2>
      <p class="err-desc">
        You don't have permission to access this directory or file directly. Head back to the public portfolio, or test your focus with Memory Matrix.
      </p>
      <p class="err-path"><b>DENIED</b> <?= e($req_path) ?></p>

      <div class="err-actions">
        <a class="btn btn-primary" href="<?= e(app_url('')) ?>">Back to Home</a>
        <a class="btn btn-glass" href="<?= e(app_url('#contact')) ?>">Contact Tuhin</a>
      </div>

      <nav class="err-links" aria-label="Quick links">
        <a href="<?= e(app_url('about.php')) ?>">About</a>
        <a href="<?= e(app_url('projects.php')) ?>">Projects</a>
        <a href="<?= e(cv_href($profile)) ?>">Resume / CV</a>
      </nav>
    </section>

    <section class="arcade" aria-label="Memory Matrix mini game">
      <div class="arcade-bar">
        <span class="arcade-title">Memory Matrix</span>
        <div class="arcade-stats">
          <span>MOVES <b id="mm-moves">0</b></span>
          <span>BEST <b id="mm-best">--</b></span>
        </div>
      </div>

      <div class="arcade-stage">
        <div class="mem-grid" id="mem-grid"></div>
      </div>

      <div class="arcade-foot">
        <span id="mm-status">Match all 8 code symbol pairs!</span>
        <button type="button" class="btn btn-glass btn-sm" id="mm-reset">New Board</button>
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

  var symbols = ['<>', '{}', '[]', '=>', '&&', '++', '::', '/*'];
  var grid = document.getElementById('mem-grid'), movesEl = document.getElementById('mm-moves');
  var bestEl = document.getElementById('mm-best'), statusEl = document.getElementById('mm-status');
  var resetBtn = document.getElementById('mm-reset');
  var best = +(localStorage.getItem('tuhin-403-memory') || 0);
  if (best > 0) bestEl.textContent = best;

  var flipped = [], matched = 0, moves = 0, lock = false;

  function init() {
    var deck = symbols.concat(symbols).sort(function () { return Math.random() - 0.5; });
    flipped = []; matched = 0; moves = 0; lock = false;
    movesEl.textContent = '0';
    statusEl.textContent = 'Match all 8 code symbol pairs!';
    grid.innerHTML = '';

    deck.forEach(function (sym) {
      var btn = document.createElement('button');
      btn.type = 'button';
      btn.className = 'mem-card';
      btn.textContent = sym;
      btn.addEventListener('click', function () {
        if (lock || btn.classList.contains('open') || btn.classList.contains('matched')) return;
        btn.classList.add('open');
        flipped.push(btn);
        if (flipped.length === 2) {
          moves++; movesEl.textContent = moves; lock = true;
          if (flipped[0].textContent === flipped[1].textContent) {
            flipped[0].classList.add('matched'); flipped[1].classList.add('matched');
            flipped = []; matched++; lock = false;
            if (matched === symbols.length) {
              statusEl.textContent = 'Unlocked in ' + moves + ' moves!';
              if (best === 0 || moves < best) {
                best = moves; bestEl.textContent = best;
                localStorage.setItem('tuhin-403-memory', best);
              }
            }
          } else {
            setTimeout(function () {
              flipped[0].classList.remove('open'); flipped[1].classList.remove('open');
              flipped = []; lock = false;
            }, 620);
          }
        }
      });
      grid.appendChild(btn);
    });
  }

  resetBtn.addEventListener('click', init);
  init();
})();
</script>
</body>
</html>
