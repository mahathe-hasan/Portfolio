<?php
require_once __DIR__ . '/../includes/functions.php';
http_response_code(404);
header('X-Robots-Tag: noindex, nofollow');
header('Cache-Control: no-store, no-cache, must-revalidate');

$ref_id   = 'TUHIN-404-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 6));
$req_path = strtok((string) ($_SERVER['REQUEST_URI'] ?? '/'), '?');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex, nofollow">
  <meta name="author" content="MD. MAHATHE HASAN TUHIN">
  <title>404 — Page Not Found | <?= e($profile['logo'] ?? 'TUHIN.DEV') ?></title>
  <link rel="icon" href="<?= e(app_url('favicon.svg')) ?>" type="image/svg+xml">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=JetBrains+Mono:wght@400;500;600&family=Manrope:wght@400;500;600;700;800&family=Syne:wght@700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= e(app_url('error/error.css')) ?>?v=2">
</head>
<body class="theme-404">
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
      <span class="err-badge"><span class="err-dot"></span> Error 404 · Not Found</span>
      <h1 class="err-code tg">404</h1>
      <h2 class="err-title">Looks like this route <em class="serif tg">drifted off</em>.</h2>
      <p class="err-desc">
        The page you tried to open doesn't exist or may have been moved. Jump back to my portfolio, or play a quick round of Neon Snake while you're here.
      </p>
      <p class="err-path"><b>GET</b> <?= e($req_path) ?></p>

      <div class="err-actions">
        <a class="btn btn-primary" href="<?= e(app_url('')) ?>">Back to Home</a>
        <button type="button" class="btn btn-glass" onclick="history.length > 1 ? history.back() : (location.href='<?= e(app_url('')) ?>')">Go Back</button>
      </div>

      <nav class="err-links" aria-label="Quick links">
        <a href="<?= e(app_url('about.php')) ?>">About</a>
        <a href="<?= e(app_url('projects.php')) ?>">Projects</a>
        <a href="<?= e(cv_href($profile)) ?>">Resume / CV</a>
        <a href="<?= e(app_url('#contact')) ?>">Contact</a>
      </nav>
    </section>

    <section class="arcade" aria-label="Neon Snake mini game">
      <div class="arcade-bar">
        <span class="arcade-title">Neon Snake</span>
        <div class="arcade-stats">
          <span>SCORE <b id="sn-score">0</b></span>
          <span>BEST <b id="sn-best">0</b></span>
        </div>
      </div>

      <div class="arcade-stage">
        <canvas id="snake-canvas" class="arcade-canvas" width="360" height="360"></canvas>
        <div class="dpad" aria-label="Direction controls">
          <span></span><button type="button" data-dir="up" aria-label="Up">▲</button><span></span>
          <button type="button" data-dir="left" aria-label="Left">◀</button>
          <button type="button" data-dir="down" aria-label="Down">▼</button>
          <button type="button" data-dir="right" aria-label="Right">▶</button>
        </div>
      </div>

      <div class="arcade-foot">
        <span id="sn-status">Use Arrow keys / WASD or tap Start</span>
        <button type="button" class="btn btn-glass btn-sm" id="sn-start">Start / Restart</button>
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

  var cv = document.getElementById('snake-canvas'), ctx = cv.getContext('2d');
  var scoreEl = document.getElementById('sn-score'), bestEl = document.getElementById('sn-best');
  var statusEl = document.getElementById('sn-status'), startBtn = document.getElementById('sn-start');
  var cells = 18, size = cv.width / cells;
  var snake = [], dir = { x: 1, y: 0 }, nextDir = { x: 1, y: 0 }, food = { x: 12, y: 9 };
  var score = 0, best = +(localStorage.getItem('tuhin-404-snake') || 0), timer = null, running = false;
  bestEl.textContent = best;

  function placeFood() {
    do {
      food = { x: Math.floor(Math.random() * cells), y: Math.floor(Math.random() * cells) };
    } while (snake.some(function (s) { return s.x === food.x && s.y === food.y; }));
  }

  function reset() {
    snake = [{ x: 7, y: 9 }, { x: 6, y: 9 }, { x: 5, y: 9 }];
    dir = { x: 1, y: 0 }; nextDir = { x: 1, y: 0 };
    score = 0; scoreEl.textContent = '0';
    placeFood();
    running = true;
    statusEl.textContent = 'Collect glowing nodes — avoid walls & tail!';
    clearInterval(timer);
    timer = setInterval(tick, 115);
    draw();
  }

  function draw() {
    ctx.fillStyle = '#0d1322';
    ctx.fillRect(0, 0, cv.width, cv.height);
    ctx.strokeStyle = 'rgba(120,180,255,0.06)';
    for (var i = 1; i < cells; i++) {
      ctx.beginPath(); ctx.moveTo(i * size, 0); ctx.lineTo(i * size, cv.height); ctx.stroke();
      ctx.beginPath(); ctx.moveTo(0, i * size); ctx.lineTo(cv.width, i * size); ctx.stroke();
    }
    ctx.fillStyle = '#2dd4bf';
    ctx.shadowColor = '#2dd4bf'; ctx.shadowBlur = 12;
    ctx.beginPath();
    ctx.arc(food.x * size + size / 2, food.y * size + size / 2, size * 0.34, 0, Math.PI * 2);
    ctx.fill();
    ctx.shadowBlur = 0;

    snake.forEach(function (seg, idx) {
      ctx.fillStyle = idx === 0 ? '#a78bfa' : 'rgba(139,92,246,' + Math.max(0.35, 1 - idx * 0.04) + ')';
      ctx.fillRect(seg.x * size + 2, seg.y * size + 2, size - 4, size - 4);
    });
  }

  function tick() {
    dir = nextDir;
    var head = { x: snake[0].x + dir.x, y: snake[0].y + dir.y };
    if (head.x < 0 || head.x >= cells || head.y < 0 || head.y >= cells || snake.some(function (s) { return s.x === head.x && s.y === head.y; })) {
      running = false; clearInterval(timer);
      statusEl.textContent = 'Game Over! Score: ' + score + ' — tap Start to play again.';
      return;
    }
    snake.unshift(head);
    if (head.x === food.x && head.y === food.y) {
      score += 10; scoreEl.textContent = score;
      if (score > best) { best = score; bestEl.textContent = best; localStorage.setItem('tuhin-404-snake', best); }
      placeFood();
    } else {
      snake.pop();
    }
    draw();
  }

  function setDir(d) {
    if (!running) reset();
    if (d === 'up' && dir.y !== 1) nextDir = { x: 0, y: -1 };
    if (d === 'down' && dir.y !== -1) nextDir = { x: 0, y: 1 };
    if (d === 'left' && dir.x !== 1) nextDir = { x: -1, y: 0 };
    if (d === 'right' && dir.x !== -1) nextDir = { x: 1, y: 0 };
  }

  window.addEventListener('keydown', function (e) {
    var map = { ArrowUp: 'up', w: 'up', W: 'up', ArrowDown: 'down', s: 'down', S: 'down', ArrowLeft: 'left', a: 'left', A: 'left', ArrowRight: 'right', d: 'right', D: 'right' };
    if (map[e.key]) { e.preventDefault(); setDir(map[e.key]); }
  });
  document.querySelectorAll('[data-dir]').forEach(function (b) {
    b.addEventListener('click', function () { setDir(b.dataset.dir); });
  });
  startBtn.addEventListener('click', reset);

  snake = [{ x: 7, y: 9 }, { x: 6, y: 9 }, { x: 5, y: 9 }];
  draw();
})();
</script>
</body>
</html>
