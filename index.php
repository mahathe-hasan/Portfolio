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

  <!-- ================= SKILLS SECTION ================= -->
  <section id="skills" class="section">
    <div class="container">
      <?php heading('02', 'Skills', 'Tools I <em class="serif-italic text-gradient">work with</em>', 'My core frontend toolkit, plus the mobile development skills I trained in.'); ?>

      <div class="grid3">
        <?php foreach ($primary_skills as $s): ?>
          <div class="card glass gradient-border reveal">
            <span class="skill-icon">
              <?php if ($s['icon']): ?>
                <img src="<?= e($s['icon']) ?>" alt="" width="34" height="34">
              <?php else: ?>
                <?= icon($s['name'] === 'Frontend Development' ? 'code' : 'devices') ?>
              <?php endif; ?>
            </span>
            <h3><?= e($s['name']) ?></h3>
            <p class="muted small"><?= e($s['note']) ?></p>
          </div>
        <?php endforeach; ?>
      </div>

      <div class="additional reveal">
        <p class="eyebrow muted">Additional skills</p>
        <div class="chips">
          <?php foreach ($additional_skills as $s): ?>
            <span class="chip glass">
              <?php if (!empty($s['icon'])): ?><img src="<?= e($s['icon']) ?>" alt="" width="20" height="20"> <?php endif; ?><?= e($s['name']) ?>
            </span>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= EXPERIENCE SECTION ================= -->
  <section id="experience" class="section">
    <div class="container">
      <?php
      $exp_heading = "Where I've <em class=\"serif-italic text-gradient\">worked</em>";
      heading('03', 'Experience', $exp_heading);
      ?>

      <ol class="timeline">
        <?php foreach ($experience as $x): ?>
          <li class="reveal">
            <span class="dot"></span>
            <div class="card glass gradient-border">
              <h3><?= e($x['role']) ?></h3>
              <p class="company"><?= e($x['company']) ?></p>
              <?php if ($x['period'] || $x['location']): ?>
                <p class="mono tiny muted mt"><?= e(trim($x['period'] . ' · ' . $x['location'], ' ·')) ?></p>
              <?php endif; ?>
              <?php if (!empty($x['description'])): ?>
                <p class="muted mt"><?= e($x['description']) ?></p>
              <?php endif; ?>
              <?php if (!empty($x['highlights'])): ?>
                <ul class="checks">
                  <?php foreach ($x['highlights'] as $hl): ?>
                    <li><?= icon('check', 'icon xs') ?> <?= e($hl) ?></li>
                  <?php endforeach; ?>
                </ul>
              <?php endif; ?>
            </div>
          </li>
        <?php endforeach; ?>
      </ol>
    </div>
  </section>

  <!-- ================= PROJECTS SECTION (TOP 3 FEATURED) ================= -->
  <section id="projects" class="section section-ambient">
    <div class="section-glow glow-right" aria-hidden="true"></div>
    <div class="container">
      <?php
      $proj_heading = "Things I've <em class=\"serif-italic text-gradient\">built</em>";
      heading('04', 'Projects', $proj_heading, 'Selected featured projects. Explore the full archive to search and filter by technology.');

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

  <!-- ================= EDUCATION SECTION ================= -->
  <section id="education" class="section">
    <div class="container">
      <?php heading('05', 'Education', 'Education &amp; <em class="serif-italic text-gradient">Certifications</em>'); ?>

      <div class="grid2">
        <div class="stack">
          <?php foreach ($education as $ed): ?>
            <div class="card glass gradient-border row reveal">
              <span class="tile"><?= icon('cap') ?></span>
              <div>
                <h3><?= e($ed['title']) ?></h3>
                <p class="primary"><?= e($ed['detail']) ?></p>
                <?php if ($ed['institution']): ?>
                  <p class="muted small"><?= e($ed['institution']) ?></p>
                <?php endif; ?>
              </div>
            </div>
          <?php endforeach; ?>
        </div>

        <div class="stack">
          <?php foreach ($certifications as $c): ?>
            <div class="cert reveal">
              <div class="between">
                <span class="eyebrow">Certificate</span>
                <?= icon('award', 'icon big') ?>
              </div>
              <h3><?= e($c['title']) ?></h3>
              <div class="between">
                <span class="chip glass mono tiny"><?= e($c['level']) ?></span>
                <span class="status"><?= icon('check', 'icon xs') ?> <?= e($c['status']) ?></span>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= SERVICES SECTION (AUREM EDITORIAL NUMBERED LIST) ================= -->
  <section id="services" class="section">
    <div class="container">
      <?php heading('06', 'Services', 'Everything your website needs to <em class="serif-italic text-gradient">stand out</em>.', 'Services I offer based on my frontend skills.'); ?>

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
      heading('07', 'Contact', $contact_heading, $contact_intro);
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