/* TUHIN.DEV — site interactions (no libraries) */
(function () {
  'use strict';
  var cfg = window.PORTFOLIO || {}, $ = function (s, r) { return (r || document).querySelector(s); };
  var $$ = function (s, r) { return [].slice.call((r || document).querySelectorAll(s)); };
  var still = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  function esc(s) { return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]; }); }
  var tt; function toast(m, bad) { var t = $('#toast'); if (!t) return; t.textContent = m; t.className = 'toast' + (bad ? ' error' : ''); t.hidden = false; clearTimeout(tt); tt = setTimeout(function () { t.hidden = true; }, 5000); }

  // Cinematic Percentage Preloader (000 -> 100, once per session)
  var pre = $('#preloader'), pnum = $('#preloader-num'), pfill = $('#preloader-fill');
  var seenPre = document.documentElement.classList.contains('preloader-skip');
  if (pre && pnum && !still && !seenPre) {
    var count = 0;
    var timer = setInterval(function () {
      count += Math.floor(Math.random() * 16) + 9;
      if (count >= 100) {
        count = 100;
        clearInterval(timer);
        try { sessionStorage.setItem('preloader_seen', '1'); } catch (e) {}
        setTimeout(function () { pre.classList.add('done'); }, 120);
      }
      pnum.textContent = String(count).padStart(3, '0');
      if (pfill) pfill.style.width = count + '%';
    }, 24);
  } else if (pre) {
    pre.classList.add('done');
  }

  // Scroll: navbar glass + back to top + scroll progress bar
  var nav = $('#nav'), top = $('#back-to-top'), prog = $('#scroll-progress span');
  function sc() {
    var y = window.scrollY;
    if (nav) nav.classList.toggle('scrolled', y > 24);
    if (top) top.classList.toggle('show', y > 700);
    if (prog) {
      var docH = document.documentElement.scrollHeight - window.innerHeight;
      prog.style.width = (docH > 0 ? Math.min(100, Math.max(0, (y / docH) * 100)) : 0).toFixed(2) + '%';
    }
  }
  addEventListener('scroll', sc, { passive: true }); sc();
  if (top) top.addEventListener('click', function () { scrollTo({ top: 0, behavior: still ? 'auto' : 'smooth' }); });

  // One-click Copy (Email / Phone)
  $$('[data-copy]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var val = btn.getAttribute('data-copy') || '';
      var label = btn.getAttribute('data-copy-label') || 'Text';
      if (!val) return;
      function done() {
        btn.classList.add('copied');
        toast(label + ' copied to clipboard!');
        setTimeout(function () { btn.classList.remove('copied'); }, 1800);
      }
      if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(val).then(done).catch(function () { toast('Could not copy ' + label.toLowerCase(), true); });
      } else {
        var ta = document.createElement('textarea');
        ta.value = val; ta.setAttribute('readonly', ''); ta.style.position = 'fixed'; ta.style.opacity = '0';
        document.body.appendChild(ta); ta.select();
        try { document.execCommand('copy'); done(); } catch (e) { toast('Could not copy ' + label.toLowerCase(), true); }
        document.body.removeChild(ta);
      }
    });
  });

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

  // Stats Count-Up Animation
  var statEls = $$('[data-count]');
  if (statEls.length && !still) {
    function runCounter(el) {
      var raw = (el.getAttribute('data-count') || '').trim();
      var m = raw.match(/^([^0-9]*)(\d+(?:\.\d+)?)(.*)$/);
      if (!m) return;
      var prefix = m[1], target = parseFloat(m[2]), suffix = m[3];
      var isFloat = m[2].indexOf('.') !== -1;
      var dur = target <= 5 ? 750 : 1200;
      var start = null;
      el.textContent = prefix + '0' + suffix;
      function step(ts) {
        if (!start) start = ts;
        var p = Math.min((ts - start) / dur, 1);
        var eased = 1 - Math.pow(1 - p, 3);
        var cur = target * eased;
        el.textContent = prefix + (isFloat ? cur.toFixed(1) : Math.round(cur)) + suffix;
        if (p < 1) requestAnimationFrame(step);
        else el.textContent = raw;
      }
      requestAnimationFrame(step);
    }

    if ('IntersectionObserver' in window) {
      var co = new IntersectionObserver(function (es) {
        es.forEach(function (e) {
          if (e.isIntersecting) {
            runCounter(e.target);
            co.unobserve(e.target);
          }
        });
      }, { threshold: 0.35 });
      statEls.forEach(function (el) { co.observe(el); });
    } else {
      statEls.forEach(runCounter);
    }
  }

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

      var card = e.target.closest('.card, .hl, .pcard, .contact-card, .ed-service');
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
      var interactive = e.target.closest('a, button, input, textarea, .card, .hl, .pcard, .contact-card, .ed-service, .chip');
      document.body.classList.toggle('cursor-hover', !!interactive);
    });

    (function animateCursor() {
      rx += (mx - rx) * 0.16;
      ry += (my - ry) * 0.16;
      ring.style.transform = 'translate3d(' + rx.toFixed(2) + 'px,' + ry.toFixed(2) + 'px,0)';
      requestAnimationFrame(animateCursor);
    })();

    // Subtle Magnetic CTA Buttons
    $$('.btn-hero').forEach(function (btn) {
      btn.addEventListener('mousemove', function (e) {
        var r = btn.getBoundingClientRect();
        var dx = ((e.clientX - (r.left + r.width / 2)) / (r.width / 2)) * 5;
        var dy = ((e.clientY - (r.top + r.height / 2)) / (r.height / 2)) * 4;
        btn.style.transform = 'translate3d(' + dx.toFixed(2) + 'px,' + (dy - 2).toFixed(2) + 'px,0)';
      });
      btn.addEventListener('mouseleave', function () {
        btn.style.transform = '';
      });
    });
  }

  // Contact form
  var f = $('#contact-form');
  var msgEl = $('#message'), msgCount = $('#msg-count');
  function updateCount() {
    if (msgEl && msgCount) msgCount.textContent = msgEl.value.length + ' / 2000';
  }
  if (msgEl && msgCount) {
    msgEl.addEventListener('input', updateCount);
    updateCount();
  }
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
        .then(function (r) { if (r.ok) { f.reset(); updateCount(); show({}); st.textContent = 'Thanks — your message was delivered.'; toast(r.message); } else { if (r.errors) show(r.errors); st.textContent = r.message; toast(r.message, true); } })
        .catch(function () { toast('Network error — please try again.', true); })
        .then(function () { btn.disabled = false; btn.innerHTML = html; });
    });
  }

  // Projects search & filter (data-limit="0" shows all projects on dedicated projects page)
  var all = $('#all-projects'), fl = $('#project-filters'), q = $('#project-search'), emptyMsg = $('#projects-empty');
  var viewAllWrap = $('#projects-view-all-wrap'), viewAllBtn = $('#projects-view-all');
  if (all && fl && q) {
    var cards = $$('.pcard', all), filter = 'all', expanded = false;
    var parsedLimit = parseInt(all.getAttribute('data-limit') || '3', 10);
    var bottomLimit = isNaN(parsedLimit) ? 3 : parsedLimit;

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

      var maxShow = (bottomLimit <= 0 || expanded || isFiltering) ? matched.length : bottomLimit;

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
        var hasMore = bottomLimit > 0 && !isFiltering && !expanded && matched.length > bottomLimit;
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

  // Project Quick-View Modal
  var pmodal = $('#project-modal');
  if (pmodal) {
    var pmMedia = $('#pmodal-media'), pmBadge = $('#pmodal-badge'), pmTitle = $('#pmodal-title');
    var pmDesc = $('#pmodal-desc'), pmFeatWrap = $('#pmodal-features-wrap'), pmFeat = $('#pmodal-features');
    var pmTech = $('#pmodal-tech'), pmActions = $('#pmodal-actions');
    var lastTrigger = null;

    function closeModal() {
      pmodal.classList.remove('open');
      setTimeout(function () {
        pmodal.hidden = true;
        document.body.style.overflow = '';
        if (lastTrigger) { lastTrigger.focus(); lastTrigger = null; }
      }, 200);
    }

    function openModal(data, trigger) {
      lastTrigger = trigger || null;
      pmTitle.textContent = data.title || '';
      pmDesc.textContent = data.description || '';
      pmBadge.textContent = data.live ? 'Live Project' : 'UI Showcase';

      if (data.image) {
        pmMedia.innerHTML = '<img src="' + esc(data.image) + '" alt="' + esc(data.title) + '">';
      } else {
        pmMedia.innerHTML = '<div class="thumb-placeholder"><span class="thumb-monogram text-gradient">' + esc(data.initials || 'PR') + '</span><span class="mono tiny muted">' + esc((data.tech && data.tech[0]) || 'Web Project') + '</span></div>';
      }

      var feats = Array.isArray(data.features) ? data.features : [];
      if (feats.length) {
        pmFeat.innerHTML = feats.map(function (item) {
          return '<li><svg class="icon xs" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg><span>' + esc(item) + '</span></li>';
        }).join('');
        pmFeatWrap.hidden = false;
      } else {
        pmFeat.innerHTML = '';
        pmFeatWrap.hidden = true;
      }

      var techs = Array.isArray(data.tech) ? data.tech : [];
      pmTech.innerHTML = techs.map(function (t) { return '<span class="lang">' + esc(t) + '</span>'; }).join('');

      var acts = '';
      if (data.url) {
        acts += '<a class="btn btn-hero" href="' + esc(data.url) + '" target="_blank" rel="noopener">Visit Live Site ↗</a>';
      }
      if (data.github) {
        acts += '<a class="btn btn-glass" href="' + esc(data.github) + '" target="_blank" rel="noopener">View Source Code</a>';
      }
      if (!acts) {
        acts = '<span class="mono tiny muted">Live preview &amp; source link coming soon.</span>';
      }
      pmActions.innerHTML = acts;

      pmodal.hidden = false;
      document.body.style.overflow = 'hidden';
      requestAnimationFrame(function () { pmodal.classList.add('open'); });
      var closeBtn = pmodal.querySelector('.pmodal-close');
      if (closeBtn) closeBtn.focus();
    }

    document.addEventListener('click', function (e) {
      var openBtn = e.target.closest('[data-project-open]');
      if (openBtn) {
        try {
          openModal(JSON.parse(openBtn.getAttribute('data-project-open') || '{}'), openBtn);
        } catch (err) {}
        return;
      }
      if (e.target.closest('[data-pmodal-close]') && !pmodal.hidden) {
        closeModal();
      }
    });

    addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && !pmodal.hidden) closeModal();
    });
  }

  // Tech Orbit interactive logo click -> show name & note below; click outside hides it
  var orbitWrap = $('#orbit-icons'), orbitPill = $('#orbit-active-pill');
  var orbitName = $('#orbit-active-name'), orbitNote = $('#orbit-active-note');
  if (orbitWrap && orbitPill && orbitName && orbitNote) {
    function clearOrbit() {
      $$('.orbit-bubble', orbitWrap).forEach(function (b) { b.classList.remove('active'); });
      orbitPill.hidden = true;
    }

    document.addEventListener('click', function (e) {
      var btn = e.target.closest('.orbit-bubble');
      if (btn && orbitWrap.contains(btn)) {
        if (btn.classList.contains('active') && !orbitPill.hidden) {
          clearOrbit();
          return;
        }
        $$('.orbit-bubble', orbitWrap).forEach(function (b) { b.classList.remove('active'); });
        btn.classList.add('active');
        orbitName.textContent = btn.getAttribute('data-tech-name') || '';
        orbitNote.textContent = btn.getAttribute('data-tech-note') || '';
        orbitPill.hidden = false;
        orbitPill.classList.remove('pop');
        void orbitPill.offsetWidth;
        orbitPill.classList.add('pop');
        setTimeout(function () { orbitPill.classList.remove('pop'); }, 220);
      } else if (!e.target.closest('#orbit-active-pill')) {
        clearOrbit();
      }
    });
  }

  // Scroll-Driven Orbit Rotation (rotates smoothly when scrolling page up/down on PC & Phone)
  var dragStage = $('#orbit-drag-stage'), satWrap = $('#orbit-satellites');
  if (dragStage && satWrap) {
    var glyphs = $$('.orbit-glyph', satWrap);
    var ringRadii = [
      { rx: 350 / 760, ry: 88 / 220, dir: 1 },
      { rx: 270 / 760, ry: 68 / 220, dir: -1.15 },
      { rx: 190 / 760, ry: 48 / 220, dir: 1.3 }
    ];
    var currentAngle = 0, targetAngle = 0, rafId = null;

    function layoutOrbit() {
      var w = dragStage.clientWidth, h = dragStage.clientHeight;
      var cx = w / 2, cy = h / 2;
      glyphs.forEach(function (el) {
        var rIdx = parseInt(el.getAttribute('data-ring') || '0', 10);
        var base = parseFloat(el.getAttribute('data-angle') || '0');
        var r = ringRadii[rIdx] || ringRadii[0];
        var a = base + currentAngle * r.dir;
        var x = cx + Math.cos(a) * (w * r.rx);
        var y = cy + Math.sin(a) * (h * r.ry);
        var depth = (Math.sin(a) + 1) / 2;
        var scale = 0.78 + depth * 0.34;
        el.style.transform = 'translate3d(' + (x - 16).toFixed(1) + 'px,' + (y - 16).toFixed(1) + 'px,0) scale(' + scale.toFixed(2) + ')';
        el.style.opacity = (0.35 + depth * 0.65).toFixed(2);
        el.style.zIndex = depth > 0.5 ? '5' : '2';
      });
    }

    function animateScrollOrbit() {
      var diff = targetAngle - currentAngle;
      if (Math.abs(diff) < 0.0008) {
        currentAngle = targetAngle;
        layoutOrbit();
        rafId = null;
        return;
      }
      currentAngle += diff * 0.08;
      layoutOrbit();
      rafId = requestAnimationFrame(animateScrollOrbit);
    }

    function onScrollOrbit() {
      targetAngle = window.scrollY * 0.0014;
      if (!rafId) rafId = requestAnimationFrame(animateScrollOrbit);
    }

    addEventListener('scroll', onScrollOrbit, { passive: true });
    addEventListener('resize', layoutOrbit);
    currentAngle = targetAngle = window.scrollY * 0.0014;
    layoutOrbit();
  }
})();