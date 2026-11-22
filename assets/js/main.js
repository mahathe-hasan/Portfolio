/* TUHIN.DEV — site interactions (no libraries) */
(function () {
  'use strict';
  var cfg = window.PORTFOLIO || {}, $ = function (s, r) { return (r || document).querySelector(s); };
  var $$ = function (s, r) { return [].slice.call((r || document).querySelectorAll(s)); };
  var still = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  function esc(s) { return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]; }); }
  var tt; function toast(m, bad) { var t = $('#toast'); if (!t) return; t.textContent = m; t.className = 'toast' + (bad ? ' error' : ''); t.hidden = false; clearTimeout(tt); tt = setTimeout(function () { t.hidden = true; }, 5000); }


  // Cinematic Percentage Preloader (000 -> 100)
  var pre = $('#preloader'), pnum = $('#preloader-num'), pfill = $('#preloader-fill');
  if (pre && pnum && !still) {
    var count = 0;
    var timer = setInterval(function () {
      count += Math.floor(Math.random() * 14) + 7;
      if (count >= 100) {
        count = 100;
        clearInterval(timer);
        setTimeout(function () { pre.classList.add('done'); }, 180);
      }
      pnum.textContent = String(count).padStart(3, '0');
      if (pfill) pfill.style.width = count + '%';
    }, 35);
  } else if (pre) {
    pre.classList.add('done');
  }

  // Theme
  var tb = $('#theme-toggle');
  if (tb) tb.addEventListener('click', function () { var d = document.documentElement.classList.toggle('dark'); try { localStorage.setItem('theme', d ? 'dark' : 'light'); } catch (e) {} });

  // Scroll: navbar glass + back to top
  var nav = $('#nav'), top = $('#back-to-top');
  function sc() { var y = window.scrollY; if (nav) nav.classList.toggle('scrolled', y > 24); if (top) top.classList.toggle('show', y > 700); }
  addEventListener('scroll', sc, { passive: true }); sc();
  if (top) top.addEventListener('click', function () { scrollTo({ top: 0, behavior: still ? 'auto' : 'smooth' }); });

  // Mobile menu
  var hd = $('#site-header'), mb = $('#menu-toggle'), mm = $('#mobile-menu');
  function setMenu(o) { mm.hidden = !o; hd.classList.toggle('menu-open', o); mb.setAttribute('aria-expanded', o); mb.setAttribute('aria-label', o ? 'Close menu' : 'Open menu'); document.body.style.overflow = o ? 'hidden' : ''; }
  if (mb && mm) { mb.addEventListener('click', function () { setMenu(mm.hidden); }); $$('a', mm).forEach(function (a) { a.addEventListener('click', function () { setMenu(false); }); });
    addEventListener('keydown', function (e) { if (e.key === 'Escape' && !mm.hidden) setMenu(false); }); }

  // Scroll spy + reveal
  if ('IntersectionObserver' in window) {
    var links = $$('[data-nav]');
    var spy = new IntersectionObserver(function (es) { es.forEach(function (e) { if (e.isIntersecting) links.forEach(function (a) { a.classList.toggle('active', a.dataset.nav === e.target.id); }); }); }, { rootMargin: '-45% 0px -50% 0px' });
    $$('main section[id]').forEach(function (s) { spy.observe(s); });
    var ro = new IntersectionObserver(function (es) { es.forEach(function (e) { if (e.isIntersecting) { e.target.classList.add('in'); ro.unobserve(e.target); } }); }, { threshold: .1 });
    $$('.reveal').forEach(function (el, i) { el.style.transitionDelay = (i % 4) * 70 + 'ms'; ro.observe(el); });
  } else $$('.reveal').forEach(function (el) { el.classList.add('in'); });

  // Typewriter (fixed slot height so longer lines like "Responsive Web Experiences" never push content down)
  var tw = $('#typewriter'), lines = cfg.typing || [];
  if (tw && lines.length && !still) {
    var li = 0, ci = lines[0].length, del = true;
    (function tick() {
      if (del) {
        tw.textContent = lines[li].slice(0, --ci) || '\u00A0';
        if (ci <= 0) { del = false; li = (li + 1) % lines.length; return setTimeout(tick, 350); }
        return setTimeout(tick, 35);
      }
      tw.textContent = lines[li].slice(0, ++ci);
      if (ci >= lines[li].length) { del = true; return setTimeout(tick, 1800); }
      setTimeout(tick, 70);
    })();
  }


  // Custom Cursor Follower & Card Spotlight Hover Animation
  if (!still && window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
    var dot = document.createElement('div');
    var ring = document.createElement('div');
    dot.className = 'cursor-dot';
    ring.className = 'cursor-ring';
    document.body.appendChild(dot);
    document.body.appendChild(ring);

    var mx = -100, my = -100, rx = -100, ry = -100;
    document.addEventListener('mousemove', function (e) {
      mx = e.clientX;
      my = e.clientY;
      document.body.classList.add('cursor-active');
      dot.style.transform = 'translate3d(' + mx + 'px,' + my + 'px,0)';

      var card = e.target.closest('.card, .hl, .pcard, .contact-card, .service');
      if (card) {
        var rect = card.getBoundingClientRect();
        card.style.setProperty('--mx', (e.clientX - rect.left) + 'px');
        card.style.setProperty('--my', (e.clientY - rect.top) + 'px');
      }
    }, { passive: true });

    document.addEventListener('mouseleave', function () {
      document.body.classList.remove('cursor-active');
    });

    document.addEventListener('mouseover', function (e) {
      var interactive = e.target.closest('a, button, input, textarea, .card, .hl, .pcard, .contact-card, .chip, .float-icon');
      document.body.classList.toggle('cursor-hover', !!interactive);
    });

    (function animateCursor() {
      rx += (mx - rx) * 0.16;
      ry += (my - ry) * 0.16;
      ring.style.transform = 'translate3d(' + rx.toFixed(2) + 'px,' + ry.toFixed(2) + 'px,0)';
      requestAnimationFrame(animateCursor);
    })();
  }

  // Contact form
  var f = $('#contact-form');
  if (f && window.fetch) {
    var btn = $('#contact-submit'), html = btn.innerHTML, st = $('#form-status');
    var rules = { name: function (v) { return v.length < 2 ? 'Please enter your name' : v.length > 100 ? 'Name is too long' : ''; },
      email: function (v) { return !/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(v) ? 'Please enter a valid email' : ''; },
      subject: function (v) { return v.length < 2 ? 'Please add a subject' : v.length > 150 ? 'Subject is too long' : ''; },
      message: function (v) { return v.length < 10 ? 'Message should be at least 10 characters' : v.length > 2000 ? 'Message must be under 2000 characters' : ''; } };
    function show(errs) { Object.keys(rules).forEach(function (k) { var p = f.querySelector('[data-error-for="' + k + '"]'); p.textContent = errs[k] || ''; if (errs[k]) f.elements[k].setAttribute('aria-invalid', 'true'); else f.elements[k].removeAttribute('aria-invalid'); }); }
    f.addEventListener('submit', function (e) {
      e.preventDefault();
      var errs = {}; Object.keys(rules).forEach(function (k) { var m = rules[k](f.elements[k].value.trim()); if (m) errs[k] = m; });
      show(errs); var first = Object.keys(errs)[0]; if (first) return f.elements[first].focus();
      btn.disabled = true; btn.innerHTML = '<svg class="icon spin" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12a9 9 0 1 1-6.2-8.6"/></svg> <span>Sending…</span>';
      fetch(f.action, { method: 'POST', body: new FormData(f), headers: { Accept: 'application/json' }, credentials: 'same-origin' })
        .then(function (r) { return r.json(); })
        .then(function (r) { if (r.ok) { f.reset(); show({}); st.textContent = 'Thanks — your message was delivered.'; toast(r.message); } else { if (r.errors) show(r.errors); st.textContent = r.message; toast(r.message, true); } })
        .catch(function () { toast('Network error — please try again.', true); })
        .then(function () { btn.disabled = false; btn.innerHTML = html; });
    });
  }

  // Projects (live from GitHub)
  var fe = $('#featured'); if (!fe) return;
  var all = $('#all-projects'), tools = $('#project-tools'), fl = $('#project-filters'), q = $('#project-search'), err = $('#projects-error');
  var I = { gh: '<path d="M15 22v-4a4.8 4.8 0 0 0-1-3.5c3 0 6-2 6-5.5.08-1.25-.27-2.48-1-3.5.28-1.15.28-2.35 0-3.5 0 0-1 0-3 1.5-2.64-.5-5.36-.5-8 0C6 2 5 2 5 2c-.3 1.15-.3 2.35 0 3.5A5.4 5.4 0 0 0 4 9c0 3.5 3 5.5 6 5.5-.39.49-.68 1.05-.85 1.65-.17.6-.22 1.23-.15 1.85v4"/><path d="M9 18c-4.51 2-5-2-7-2"/>',
    ext: '<path d="M15 3h6v6M10 14 21 3M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/>', star: '<path d="m12 2 3.1 6.3 6.9 1-5 4.9 1.2 6.8L12 17.8 5.8 21l1.2-6.8-5-4.9 6.9-1z"/>', clock: '<circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>' };
  function svg(n) { return '<svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' + I[n] + '</svg>'; }
  // Live demo only when GitHub reports a real one (homepage URL or GitHub Pages)
  function demo(r) { var h = (r.homepage || '').trim(); if (/^https?:\/\//i.test(h)) return h; if (r.has_pages) { var o = r.owner.login.toLowerCase(); return r.name.toLowerCase() === o + '.github.io' ? 'https://' + o + '.github.io/' : 'https://' + o + '.github.io/' + r.name + '/'; } return null; }
  function pretty(n) { return n.replace(/[-_]+/g, ' ').trim(); }
  function ago(iso) { var d = (Date.parse(iso) - Date.now()) / 1000, u = [['year', 31536e3], ['month', 2592e3], ['day', 86400], ['hour', 3600], ['minute', 60]];
    for (var i = 0; i < u.length; i++) if (Math.abs(d) >= u[i][1] || i === u.length - 1) { try { return new Intl.RelativeTimeFormat('en', { numeric: 'auto' }).format(Math.round(d / u[i][1]), u[i][0]); } catch (e) { return ''; } } }
  function desc(r) { return r.description ? esc(r.description) : 'A ' + esc(r.language || 'web') + ' project. See the code on GitHub for details.'; }
  function langs(a) { return a.slice(0, 4).map(function (l) { return '<span class="lang">' + esc(l) + '</span>'; }).join(''); }
  function meta(r) { return '<div class="meta"><span>' + svg('star') + ' ' + r.stargazers_count + '</span><span>' + svg('clock') + ' Updated ' + esc(ago(r.updated_at)) + '</span></div>'; }
  function acts(r) { var d = demo(r); return '<div class="actions"><a class="btn btn-glass btn-sm" href="' + esc(r.html_url) + '" target="_blank" rel="noopener">' + svg('gh') + ' Source Code</a>' + (d ? '<a class="btn btn-hero btn-sm" href="' + esc(d) + '" target="_blank" rel="noopener">' + svg('ext') + ' Live Demo</a>' : '') + '</div>'; }
  function card(r, featured) { var d = demo(r);
    return '<article class="pcard glass gradient-border">' + (featured ? '<a class="thumb" href="' + esc(d || r.html_url) + '" target="_blank" rel="noopener" tabindex="-1"><img src="https://opengraph.githubassets.com/1/' + esc(r.full_name) + '" alt="" loading="lazy"><span class="tag">' + (d ? 'Featured · Live' : 'Featured') + '</span></a>' : '') +
      '<div class="pbody"><h3><a href="' + esc(r.html_url) + '" target="_blank" rel="noopener">' + esc(pretty(r.name)) + '</a></h3><p class="pdesc">' + desc(r) + '</p><div class="langs" data-l="' + esc(r.full_name) + '">' + langs(r.language ? [r.language] : []) + '</div>' + meta(r) + acts(r) + '</div></article>'; }
  var repos = [], filter = 'all';
  function list() { var s = q.value.trim().toLowerCase();
    var l = repos.filter(function (r) { if (filter === 'live' && !demo(r)) return false; if (filter !== 'all' && filter !== 'live' && r.language !== filter) return false;
      return !s || (r.name + ' ' + (r.description || '') + ' ' + (r.topics || []).join(' ')).toLowerCase().indexOf(s) > -1; });
    all.innerHTML = l.length ? l.map(function (r) { return card(r, false); }).join('') : '<p class="empty">No projects match your search.</p>'; }
  function render(data) {
    repos = data.filter(function (r) { return !r.fork && !r.archived; }); err.hidden = true;
    if (!repos.length) { fe.innerHTML = '<p class="empty">No public projects yet.</p>'; return; }
    var tagged = repos.filter(function (r) { return (r.topics || []).indexOf('featured') > -1; });
    var feat = (tagged.length ? tagged : repos.slice().sort(function (a, b) { return (!!demo(b) - !!demo(a)) || (b.stargazers_count - a.stargazers_count) || (Date.parse(b.updated_at) - Date.parse(a.updated_at)); })).slice(0, 3);
    fe.innerHTML = feat.map(function (r) { return card(r, true); }).join('');
    feat.forEach(function (r) { fetch(r.languages_url).then(function (x) { return x.ok ? x.json() : null; }).then(function (d) { var b = fe.querySelector('[data-l="' + r.full_name + '"]'); if (d && b && Object.keys(d).length) b.innerHTML = langs(Object.keys(d)); }).catch(function () {}); });
    var ls = []; repos.forEach(function (r) { if (r.language && ls.indexOf(r.language) < 0) ls.push(r.language); }); ls.sort();
    var opts = [['all', 'All (' + repos.length + ')']].concat(ls.map(function (l) { return [l, l]; })); if (repos.some(demo)) opts.push(['live', 'Live demo']);
    fl.innerHTML = opts.map(function (o) { return '<button type="button" class="filter" data-f="' + esc(o[0]) + '" aria-pressed="' + (o[0] === filter) + '">' + esc(o[1]) + '</button>'; }).join('');
    tools.hidden = false; list(); }
  fl.addEventListener('click', function (e) { var b = e.target.closest('[data-f]'); if (!b) return; filter = b.dataset.f; $$('[data-f]', fl).forEach(function (x) { x.setAttribute('aria-pressed', x === b); }); list(); });
  q.addEventListener('input', list);
  var key = 'gh-' + cfg.github;
  function load() {
    try { var c = JSON.parse(sessionStorage.getItem(key)); if (c && Date.now() - c.t < 6e5) return render(c.d); } catch (e) {}
    fetch('https://api.github.com/users/' + encodeURIComponent(cfg.github) + '/repos?sort=updated&per_page=100', { headers: { Accept: 'application/vnd.github+json' } })
      .then(function (r) { if (!r.ok) throw 0; return r.json(); })
      .then(function (d) { try { sessionStorage.setItem(key, JSON.stringify({ t: Date.now(), d: d })); } catch (e) {} render(d); })
      .catch(function () { fe.innerHTML = ''; all.innerHTML = ''; tools.hidden = true; err.hidden = false; });
  }
  $('#projects-retry').addEventListener('click', function () { fe.innerHTML = '<div class="skeleton"></div><div class="skeleton"></div><div class="skeleton"></div>'; load(); });
  load();
})();
