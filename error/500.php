<?php
if (is_file(__DIR__ . '/../includes/functions.php')) {
    @require_once __DIR__ . '/../includes/functions.php';
}
http_response_code(500);
header('X-Robots-Tag: noindex, nofollow');
header('Cache-Control: no-store, no-cache, must-revalidate');

$ref_id   = 'TUHIN-500-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 6));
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
  <title>500 — Server Error | TUHIN.DEV</title>
  <link rel="icon" href="<?= $esc($fav_url) ?>" type="image/svg+xml">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=JetBrains+Mono:wght@400;500;600&family=Manrope:wght@400;500;600;700;800&family=Syne:wght@700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= $esc($css_url) ?>?v=2">
</head>
<body class="theme-500">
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
      <span class="err-badge"><span class="err-dot"></span> Error 500 · Server Fault</span>
      <h1 class="err-code tg">500</h1>
      <h2 class="err-title">A wild bug slipped into the <em class="serif tg">server</em>.</h2>
      <p class="err-desc">
        Something unexpected happened while processing your request. Try refreshing in a moment — or help squash a few glowing bugs in the grid!
      </p>
      <p class="err-path"><b>FAULT</b> <?= $esc($req_path) ?></p>

      <div class="err-actions">
        <button type="button" class="btn btn-primary" onclick="location.reload()">Refresh Page</button>
        <a class="btn btn-glass" href="<?= $esc($home_url) ?>">Back to Home</a>
      </div>
    </section>

    <section class="arcade" aria-label="Bug Catcher mini game">
      <div class="arcade-bar">
        <span class="arcade-title">Bug Catcher</span>
        <div class="arcade-stats">
          <span>TIME <b id="bc-time">30s</b></span>
          <span>SCORE <b id="bc-score">0</b></span>
          <span>BEST <b id="bc-best">0</b></span>
        </div>
      </div>

      <div class="arcade-stage">
        <div class="bug-grid" id="bug-grid"></div>
      </div>

      <div class="arcade-foot">
        <span id="bc-status">Tap glowing bugs before they vanish!</span>
        <button type="button" class="btn btn-glass btn-sm" id="bc-start">Start 30s Run</button>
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

  var grid = document.getElementById('bug-grid'), timeEl = document.getElementById('bc-time');
  var scoreEl = document.getElementById('bc-score'), bestEl = document.getElementById('bc-best');
  var statusEl = document.getElementById('bc-status'), startBtn = document.getElementById('bc-start');
  var best = +(localStorage.getItem('tuhin-500-bugs') || 0);
  bestEl.textContent = best;

  var cells = [], activeIdx = -1, score = 0, timeLeft = 30, spawnTimer = null, clockTimer = null, running = false;

  for (var i = 0; i < 9; i++) {
    (function (idx) {
      var b = document.createElement('button');
      b.type = 'button'; b.className = 'bug-cell'; b.textContent = '·';
      b.addEventListener('pointerdown', function () {
        if (!running || idx !== activeIdx) return;
        score++; scoreEl.textContent = score;
        if (score > best) { best = score; bestEl.textContent = best; localStorage.setItem('tuhin-500-bugs', best); }
        b.classList.remove('bug'); b.classList.add('hit'); b.textContent = '✓';
        activeIdx = -1;
        setTimeout(function () { b.classList.remove('hit'); b.textContent = '·'; }, 180);
      });
      grid.appendChild(b);
      cells.push(b);
    })(i);
  }

  function clearActive() {
    if (activeIdx >= 0) {
      cells[activeIdx].classList.remove('bug');
      cells[activeIdx].textContent = '·';
      activeIdx = -1;
    }
  }

  function spawn() {
    clearActive();
    activeIdx = Math.floor(Math.random() * cells.length);
    cells[activeIdx].classList.add('bug');
    cells[activeIdx].textContent = 'BUG';
  }

  function start() {
    clearInterval(spawnTimer); clearInterval(clockTimer); clearActive();
    score = 0; timeLeft = 30; running = true;
    scoreEl.textContent = '0'; timeEl.textContent = '30s';
    statusEl.textContent = 'Squash as many bugs as you can!';
    spawn();
    spawnTimer = setInterval(spawn, 680);
    clockTimer = setInterval(function () {
      timeLeft--; timeEl.textContent = timeLeft + 's';
      if (timeLeft <= 0) {
        running = false; clearInterval(spawnTimer); clearInterval(clockTimer); clearActive();
        statusEl.textContent = 'Time up! You squashed ' + score + ' bugs.';
      }
    }, 1000);
  }

  startBtn.addEventListener('click', start);
})();
</script>
</body>
</html>
