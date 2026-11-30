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

  // Typewriter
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
    var rules = {
      name: function (v) { return v.length < 2 ? 'Please enter your name' : v.length > 100 ? 'Name is too long' : ''; },
      email: function (v) { return !/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(v) ? 'Please enter a valid email' : ''; },
      subject: function (v) { return v.length < 2 ? 'Please add a subject' : v.length > 150 ? 'Subject is too long' : ''; },
      message: function (v) { return v.length < 10 ? 'Message should be at least 10 characters' : v.length > 2000 ? 'Message must be under 2000 characters' : ''; }
    };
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

  // Projects (3 bottom cards initially = 6 total with 3 featured; >3 bottom shows View All)
  var all = $('#all-projects'), fl = $('#project-filters'), q = $('#project-search'), emptyMsg = $('#projects-empty');
  var viewAllWrap = $('#projects-view-all-wrap'), viewAllBtn = $('#projects-view-all');
  if (all && fl && q) {
    var cards = $$('.pcard', all), filter = 'all', expanded = false, bottomLimit = 3;

    function setCardVisible(card, visible) {
      card.hidden = !visible;
      if (visible) {
        card.style.removeProperty('display');
      } else {
        card.style.setProperty('display', 'none', 'important');
      }
    }

    function filterProjects() {
      var s = q.value.trim().toLowerCase();
      var activeFilter = (filter || 'all').toLowerCase();
      var isFiltering = activeFilter !== 'all' || s.length > 0;

      var matched = cards.filter(function (card) {
        var isLive = card.getAttribute('data-live') === '1';
        var techData = (card.getAttribute('data-tech') || '').toLowerCase();
        var searchData = (card.getAttribute('data-search') || '').toLowerCase();

        if (activeFilter === 'live' && !isLive) return false;
        if (activeFilter !== 'all' && activeFilter !== 'live' && techData.indexOf('|' + activeFilter + '|') === -1) return false;
        if (s && searchData.indexOf(s) === -1) return false;
        return true;
      });

      var maxShow = (expanded || isFiltering) ? matched.length : bottomLimit;

      cards.forEach(function (card) { setCardVisible(card, false); });
      matched.forEach(function (card, idx) {
        if (idx < maxShow) {
          setCardVisible(card, true);
        }
      });

      if (emptyMsg) {
        emptyMsg.hidden = matched.length > 0;
        emptyMsg.style.display = matched.length > 0 ? 'none' : '';
      }

      if (viewAllWrap && viewAllBtn) {
        var hasMore = !isFiltering && !expanded && matched.length > bottomLimit;
        viewAllWrap.hidden = !hasMore;
        viewAllWrap.style.display = hasMore ? '' : 'none';
        if (hasMore) {
          viewAllBtn.textContent = 'View All';
        }
      }
    }

    fl.addEventListener('click', function (e) {
      var b = e.target.closest('[data-f]');
      if (!b) return;
      filter = b.getAttribute('data-f') || 'all';
      $$('[data-f]', fl).forEach(function (x) {
        x.setAttribute('aria-pressed', x === b ? 'true' : 'false');
      });
      filterProjects();
    });

    q.addEventListener('input', filterProjects);

    if (viewAllBtn) {
      viewAllBtn.addEventListener('click', function () {
        expanded = true;
        filterProjects();
      });
    }

    filterProjects();
  }
})();