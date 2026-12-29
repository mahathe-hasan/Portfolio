<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/partials/project-card.php';
track_visit('home');

$page_title           = ($profile['logo'] ?? 'TUHIN.DEV') . ' — ' . $profile['name'] . ' | ' . $profile['title'];
$page_description     = 'TUHIN.DEV — Official portfolio of ' . $profile['name'] . ', a Frontend Web Developer from ' . $profile['location'] . ' building modern, responsive websites.';
$show_preloader       = true;
$show_scroll_progress = true;
$active_page          = 'home';

$flash = $_SESSION['contact_flash'] ?? null;
unset($_SESSION['contact_flash']);
$old  = $flash['old'] ?? [];
$errs = $flash['errors'] ?? [];

function heading($i, $eb, $title, $intro = '') {
    echo '<div class="section-heading reveal">';
    echo '<p class="eyebrow"><span class="muted">(' . $i . ')</span> ' . e($eb) . '</p>';
    echo '<h2>' . $title . '</h2>';
    if ($intro) {
        echo '<p class="section-intro">' . e($intro) . '</p>';
    }
    echo '</div>';
}

function field_attr($k, $errs) {
    return isset($errs[$k]) ? ' aria-invalid="true"' : '';
}

require __DIR__ . '/includes/partials/head.php';
require __DIR__ . '/includes/partials/navbar.php';
?>

<main id="main">
  <!-- ================= HERO SECTION (FULL-BLEED CENTER PORTRAIT + SPLIT COPY) ================= -->
  <section id="home" class="hero maxel-hero">
    <div class="hero-bg" aria-hidden="true">
      <div class="bg-grid"></div>
      <div class="smoke s1"></div>
      <div class="smoke s2"></div>
    </div>

    <!-- Centered Full-Height Portrait Backdrop -->
    <div class="hero-backdrop-wrap" aria-hidden="true">
      <?php if ($profile['photo_url']): ?>
        <img src="<?= e(app_url($profile['photo_url'])) ?>" alt="" class="hero-backdrop-photo" fetchpriority="high" decoding="async">
      <?php else: ?>
        <div class="hero-backdrop-ph">
          <span class="monogram text-gradient">MT</span>
        </div>
      <?php endif; ?>
      <div class="hero-backdrop-vignette"></div>
    </div>

    <div class="container hero-split">
      <!-- Left Massive Display Headline -->
      <div class="hero-left fade-up">
        <h1 class="hero-massive" aria-label="Build Digital Futures">
          <span class="hero-word-row"><span class="hw-build">Build</span></span>
          <span class="hero-word-row"><span class="hw-digital text-gradient">Digital</span></span>
          <span class="hero-word-row"><span class="hw-futures">Futures</span></span>
        </h1>
      </div>

      <!-- Right Tagline, Description & CTA Buttons -->
      <div class="hero-right fade-up">
        <p class="hero-subhead">
          Innovate. Develop.<br>
          <span class="typewriter-slot"><span id="typewriter" class="text-gradient"><?= e($profile['typing_lines'][0]) ?></span><span class="caret"></span></span>
        </p>
        <p class="hero-desc"><?= e($profile['intro']) ?></p>

        <div class="hero-cta-row">
          <a class="btn btn-hero btn-xl" href="#contact">Get in Touch <span class="btn-circle"><?= icon('arrow') ?></span></a>
          <a class="btn btn-glass btn-xl" href="#projects">Explore Work</a>
        </div>
      </div>
    </div>

    <!-- Bottom Centered Role Caption Pill -->
    <div class="hero-caption fade-up">
      <span class="pulse"></span>
      <span><?= e($profile['name']) ?> — <?= e($profile['title']) ?></span>
    </div>
  </section>

  <?php if (!empty($stats)): ?>
  <!-- ================= QUICK STATS STRIP ================= -->
  <div class="stats-wrap">
    <div class="container">
      <dl class="stats-strip glass gradient-border reveal">
        <?php foreach ($stats as $st): ?>
          <div class="stat-item">
            <dt class="mono tiny muted upper"><?= e($st['label']) ?></dt>
            <dd class="stat-val text-gradient" data-count="<?= e($st['value']) ?>"><?= e($st['value']) ?></dd>
          </div>
        <?php endforeach; ?>
      </dl>
    </div>
  </div>
  <?php endif; ?>

  <!-- ================= KINETIC TECH MARQUEE ================= -->
  <?php
  $marquee_items = array_values(array_unique(array_merge(
      array_column($primary_skills, 'name'),
      ['PHP', 'MySQL', 'Modern UI'],
      array_column($additional_skills, 'name')
  )));
  ?>
  <div class="marquee-wrap" aria-hidden="true">
    <div class="marquee-track">
      <?php for ($rep = 0; $rep < 2; $rep++): ?>
        <div class="marquee-group">
          <?php foreach ($marquee_items as $mi): ?>
            <span class="marquee-item mono"><?= e($mi) ?></span>
            <span class="marquee-sep">✦</span>
          <?php endforeach; ?>
        </div>
      <?php endfor; ?>
    </div>
  </div>

  <!-- ================= ABOUT SECTION (CONCISE PREVIEW) ================= -->
  <section id="about" class="section">
    <div class="container">
      <?php heading('01', 'About Me', 'About <em class="serif-italic text-gradient">Me</em>'); ?>

      <div class="about-grid">
        <div class="about-text">
          <p class="lead reveal">
            <?= e($about['lead_prefix']) ?> <em class="serif-italic text-gradient"><?= e($about['lead_em']) ?></em> <?= e($about['lead_suffix']) ?>
          </p>
          <p class="reveal">
            <?= e($about['blocks'][1]['text'] ?? $profile['intro']) ?> <?= e($about['blocks'][0]['text'] ?? '') ?>
          </p>
          <div class="btn-row reveal">
            <a class="btn btn-hero" href="<?= e(app_url('about.php')) ?>">
              More About Me <span class="btn-circle"><?= icon('arrow') ?></span>
            </a>
            <a class="btn btn-glass" href="<?= e(cv_href($profile)) ?>">
              <?= icon('download') ?> Download CV
            </a>
          </div>
        </div>

        <div class="hl-list">
          <?php foreach (array_slice($about['highlights'], 0, 4) as $h): ?>
            <div class="hl glass gradient-border reveal">
              <span class="tile"><?= icon($h[0]) ?></span>
              <div>
                <p class="h3"><?= e($h[1]) ?></p>
                <p class="muted small"><?= e($h[2]) ?></p>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= SKILLS SECTION (TECH ORBIT SHOWCASE) ================= -->
  <section id="skills" class="section">
    <div class="container">
      <?php heading('02', 'Skills', 'My Tech <em class="serif-italic text-gradient">Ecosystem</em>', 'Modern web technologies I use to craft fast, pixel-perfect, and scalable digital experiences.'); ?>

      <?php
      $orbit_items = [
          ['HTML5',      devicon('html5'),      'Semantic, accessible markup'],
          ['CSS3',       devicon('css3'),       'Flexbox, Grid, responsive layouts & motion'],
          ['JavaScript', devicon('javascript'), 'DOM, interactivity & modern ES6+'],
          ['Bootstrap',  devicon('bootstrap'),  'Rapid, consistent responsive UI'],
          ['PHP',        devicon('php'),        'Dynamic backend & server-side apps'],
          ['MySQL',      devicon('mysql'),      'Relational database design & queries'],
          ['Android',    devicon('android'),    'Native Android UI & mobile apps'],
          ['Java',       devicon('java'),       'Object-oriented programming'],
          ['Kotlin',     devicon('kotlin'),     'Modern Android development'],
          ['Git',        devicon('git'),        'Version control & collaboration'],
          ['VS Code',    devicon('vscode'),     'Daily code editor & workflow'],
      ];
      ?>
      <div class="tech-orbit reveal" aria-label="Technical skills constellation">
        <div class="orbit-icons" id="orbit-icons">
          <?php foreach ($orbit_items as $idx => $oi): ?>
            <button type="button" class="orbit-bubble" data-tech-name="<?= e($oi[0]) ?>" data-tech-note="<?= e($oi[2]) ?>" aria-label="<?= e($oi[0]) ?>" title="<?= e($oi[0]) ?>">
              <img src="<?= e($oi[1]) ?>" alt="<?= e($oi[0]) ?>" width="34" height="34" loading="lazy">
            </button>
            <?php if ($idx === 3 || $idx === 6): ?><span class="orbit-break-sm" aria-hidden="true"></span><?php endif; ?>
            <?php if ($idx === 5): ?><span class="orbit-break-lg" aria-hidden="true"></span><?php endif; ?>
          <?php endforeach; ?>
        </div>

        <div class="orbit-active-pill glass" id="orbit-active-pill" aria-live="polite" hidden>
          <strong class="text-gradient" id="orbit-active-name"></strong>
          <span class="muted small" id="orbit-active-note"></span>
        </div>

        <div class="orbit-stage" aria-hidden="true">
          <!-- Curved Energy Beams with Animated Flow -->
          <svg class="orbit-beams" viewBox="0 0 600 170" fill="none" preserveAspectRatio="xMidYMid meet">
            <defs>
              <linearGradient id="beamGrad" x1="0%" y1="0%" x2="0%" y2="100%">
                <stop offset="0%" stop-color="#38bdf8" stop-opacity="0.08"/>
                <stop offset="65%" stop-color="#38bdf8" stop-opacity="0.55"/>
                <stop offset="100%" stop-color="#2dd4bf" stop-opacity="0.95"/>
              </linearGradient>
            </defs>
            <g stroke="url(#beamGrad)" stroke-width="1.2">
              <path d="M135 0 C175 75, 255 110, 294 168"/>
              <path d="M200 0 C225 70, 270 112, 297 168"/>
              <path d="M265 0 C275 65, 290 115, 299 168"/>
              <path d="M335 0 C325 65, 310 115, 301 168"/>
              <path d="M400 0 C375 70, 330 112, 303 168"/>
              <path d="M465 0 C425 75, 345 110, 306 168"/>
            </g>
            <g class="beam-pulses" stroke="#2dd4bf" stroke-width="2" stroke-linecap="round">
              <path d="M135 0 C175 75, 255 110, 294 168"/>
              <path d="M265 0 C275 65, 290 115, 299 168"/>
              <path d="M400 0 C375 70, 330 112, 303 168"/>
              <path d="M465 0 C425 75, 345 110, 306 168"/>
            </g>
          </svg>

          <!-- Scroll-Driven Orbit Rings, Upright Tinted Logos & Glowing T Core -->
          <div class="orbit-core-wrap" id="orbit-drag-stage">
            <svg class="orbit-rings-svg" viewBox="0 0 760 220" fill="none" preserveAspectRatio="none">
              <defs>
                <linearGradient id="ringGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                  <stop offset="0%" stop-color="#3b82f6" stop-opacity="0.45"/>
                  <stop offset="50%" stop-color="#2dd4bf" stop-opacity="0.85"/>
                  <stop offset="100%" stop-color="#3b82f6" stop-opacity="0.38"/>
                </linearGradient>
              </defs>
              <ellipse cx="380" cy="110" rx="350" ry="88" stroke="url(#ringGrad)" stroke-width="1.25" vector-effect="non-scaling-stroke" opacity="0.65"/>
              <ellipse cx="380" cy="110" rx="270" ry="68" stroke="url(#ringGrad)" stroke-width="1.35" vector-effect="non-scaling-stroke" opacity="0.82"/>
              <ellipse cx="380" cy="110" rx="190" ry="48" stroke="url(#ringGrad)" stroke-width="1.45" vector-effect="non-scaling-stroke" opacity="0.95"/>
            </svg>

            <div class="orbit-satellites" id="orbit-satellites">
              <span class="orbit-glyph" data-ring="0" data-angle="0.3"><img src="<?= e(devicon('javascript')) ?>" alt="" width="24" height="24"></span>
              <span class="orbit-glyph" data-ring="0" data-angle="2.4"><img src="<?= e(devicon('html5')) ?>" alt="" width="24" height="24"></span>
              <span class="orbit-glyph" data-ring="0" data-angle="4.5"><img src="<?= e(devicon('php')) ?>" alt="" width="24" height="24"></span>
              <span class="orbit-glyph" data-ring="1" data-angle="1.2"><img src="<?= e(devicon('css3')) ?>" alt="" width="22" height="22"></span>
              <span class="orbit-glyph" data-ring="1" data-angle="3.3"><img src="<?= e(devicon('bootstrap')) ?>" alt="" width="22" height="22"></span>
              <span class="orbit-glyph" data-ring="1" data-angle="5.4"><img src="<?= e(devicon('git')) ?>" alt="" width="22" height="22"></span>
              <span class="orbit-glyph" data-ring="2" data-angle="0.8"><img src="<?= e(devicon('mysql')) ?>" alt="" width="20" height="20"></span>
              <span class="orbit-glyph" data-ring="2" data-angle="3.9"><img src="<?= e(devicon('kotlin')) ?>" alt="" width="20" height="20"></span>
            </div>

            <div class="orbit-orb">
              <span class="orbit-orb-halo"></span>
              <svg class="orbit-t-svg" viewBox="0 0 80 80" fill="none" xmlns="http://www.w3.org/2000/svg">
                <defs>
                  <linearGradient id="tLogoGrad" x1="12" y1="12" x2="68" y2="70" gradientUnits="userSpaceOnUse">
                    <stop offset="0%" stop-color="#ffffff"/>
                    <stop offset="55%" stop-color="#bae6fd"/>
                    <stop offset="100%" stop-color="#2dd4bf"/>
                  </linearGradient>
                </defs>
                <path d="M16 20H64L59 29H45V62L35 66V29H21L16 20Z" fill="url(#tLogoGrad)"/>
                <path d="M16 20H64L59 29H45V62L35 66V29H21L16 20Z" stroke="#ffffff" stroke-opacity="0.55" stroke-width="1.2"/>
                <circle cx="56" cy="56" r="4" fill="#2dd4bf"/>
              </svg>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= PROJECTS SECTION (TOP 3 FEATURED) ================= -->
  <section id="projects" class="section section-ambient">
    <div class="section-glow glow-right" aria-hidden="true"></div>
    <div class="container">
      <?php
      $proj_heading = "Things I've <em class=\"serif-italic text-gradient\">built</em>";
      heading('03', 'Projects', $proj_heading, 'Selected featured projects. Explore the full archive to search and filter by technology.');

      $all_projects      = array_values($projects ?? []);
      $featured_projects = sorted_featured_projects($all_projects, 3);
      ?>

      <?php if (!empty($featured_projects)): ?>
        <div id="featured" class="grid3">
          <?php foreach ($featured_projects as $p) { render_project_card($p, __DIR__, false); } ?>
        </div>

        <div class="center mt-lg reveal">
          <a class="btn btn-hero btn-xl" href="<?= e(app_url('projects.php')) ?>">
            View All Projects (<?= count($all_projects) ?>) <span class="btn-circle"><?= icon('arrow') ?></span>
          </a>
        </div>
      <?php else: ?>
        <p class="empty">No projects added yet.</p>
      <?php endif; ?>
    </div>
  </section>

  <!-- ================= SERVICES SECTION (AUREM EDITORIAL NUMBERED LIST) ================= -->
  <section id="services" class="section">
    <div class="container">
      <?php heading('04', 'Services', 'Everything your website needs to <em class="serif-italic text-gradient">stand out</em>.', 'Services I offer based on my frontend skills.'); ?>

      <div class="editorial-services">
        <?php
        $ic = ['devices', 'code', 'target', 'refresh', 'briefcase', 'award'];
        foreach ($services as $i => $s): ?>
          <div class="ed-service reveal">
            <span class="ed-num mono"><?= sprintf('%02d', $i + 1) ?></span>
            <div class="ed-main">
              <h3><?= e($s[0]) ?></h3>
              <p class="muted small"><?= e($s[1]) ?></p>
            </div>
            <span class="ed-arrow"><?= icon($ic[$i % count($ic)], 'icon') ?></span>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- ================= CONTACT SECTION ================= -->
  <section id="contact" class="section section-ambient">
    <div class="section-glow glow-left" aria-hidden="true"></div>
    <div class="container">
      <?php
      $contact_heading = "Let's Build Something <em class=\"serif-italic text-gradient\">Great Together</em>";
      $contact_intro   = "Have a project idea or an opportunity? Feel free to contact me. I'd love to hear from you.";
      heading('05', 'Contact', $contact_heading, $contact_intro);
      ?>

      <div class="contact-grid">
        <div class="stack reveal">
          <?php
          $contacts = [
              ['phone',  'Phone',  $profile['phone'],                           'tel:' . $profile['phone_intl'], $profile['phone']],
              ['mail',   'Email',  $profile['email'],                           'mailto:' . $profile['email'],   $profile['email']],
              ['github', 'GitHub', 'github.com/' . $profile['github_username'], $profile['github'],              ''],
          ];
          foreach ($contacts as $c): ?>
            <div class="contact-card glass">
              <a class="contact-card-link" href="<?= e($c[3]) ?>"<?= $c[0] === 'github' ? ' target="_blank" rel="noopener"' : '' ?>>
                <span class="tile"><?= icon($c[0]) ?></span>
                <span class="min0">
                  <span class="mono tiny muted upper"><?= $c[1] ?></span>
                  <span class="cval"><?= e($c[2]) ?></span>
                </span>
              </a>
              <?php if ($c[4] !== ''): ?>
                <button type="button" class="copy-btn" data-copy="<?= e($c[4]) ?>" data-copy-label="<?= e($c[1]) ?>" aria-label="Copy <?= e($c[1]) ?>" title="Copy <?= e($c[1]) ?>">
                  <?= icon('copy', 'icon xs') ?>
                </button>
              <?php endif; ?>
            </div>
          <?php endforeach; ?>

          <div class="two">
            <a class="btn btn-hero btn-xl" href="<?= e($profile['linkedin']) ?>" target="_blank" rel="noopener">
              <?= icon('linkedin') ?> LinkedIn
            </a>
            <a class="btn btn-glass btn-xl" href="mailto:<?= e($profile['email']) ?>">
              <?= icon('mail') ?> Send Email
            </a>
          </div>
        </div>

        <form id="contact-form" class="form glass gradient-border reveal" action="<?= e(app_url('actions/contact.php')) ?>" method="post" novalidate>
          <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
          <div class="hp" aria-hidden="true">
            <input type="text" name="hp_fax_number" value="" tabindex="-1" autocomplete="new-password">
          </div>

          <div class="two">
            <div class="field">
              <label for="name">Name</label>
              <input id="name" name="name" autocomplete="name" placeholder="Your name" maxlength="100" value="<?= e($old['name'] ?? '') ?>"<?= field_attr('name', $errs) ?>>
              <p class="ferr" data-error-for="name" role="alert"><?= e($errs['name'] ?? '') ?></p>
            </div>

            <div class="field">
              <label for="email">Email</label>
              <input id="email" name="email" type="email" autocomplete="email" placeholder="you@example.com" maxlength="255" value="<?= e($old['email'] ?? '') ?>"<?= field_attr('email', $errs) ?>>
              <p class="ferr" data-error-for="email" role="alert"><?= e($errs['email'] ?? '') ?></p>
            </div>
          </div>

          <div class="field">
            <label for="subject">Subject</label>
            <input id="subject" name="subject" placeholder="What's this about?" maxlength="150" value="<?= e($old['subject'] ?? '') ?>"<?= field_attr('subject', $errs) ?>>
            <p class="ferr" data-error-for="subject" role="alert"><?= e($errs['subject'] ?? '') ?></p>
          </div>

          <div class="field">
            <div class="field-head">
              <label for="message">Message</label>
              <span class="mono tiny muted" id="msg-count"><?= slen($old['message'] ?? '') ?> / 2000</span>
            </div>
            <textarea id="message" name="message" rows="6" placeholder="Tell me about your project or opportunity…" maxlength="2000"<?= field_attr('message', $errs) ?>><?= e($old['message'] ?? '') ?></textarea>
            <p class="ferr" data-error-for="message" role="alert"><?= e($errs['message'] ?? '') ?></p>
          </div>

          <div class="between wrap">
            <p class="muted tiny" id="form-status" aria-live="polite">
              <?= $flash ? e($flash['ok'] ? 'Thanks — your message was delivered.' : $flash['message']) : 'I usually reply within a couple of days.' ?>
            </p>
            <button type="submit" class="btn btn-hero btn-xl" id="contact-submit">
              <?= icon('send') ?> <span>Send Message</span>
            </button>
          </div>
        </form>
      </div>
    </div>
  </section>
</main>

<?php
require __DIR__ . '/includes/partials/project-modal.php';
require __DIR__ . '/includes/partials/footer.php';
?>