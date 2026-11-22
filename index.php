<?php
require_once __DIR__ . '/app/functions.php';

$page_title       = $profile['name'] . ' — ' . $profile['title'];
$page_description = 'Portfolio of ' . $profile['name'] . ', a Frontend Web Developer from ' . $profile['location'] . ' building modern, responsive websites.';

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

require __DIR__ . '/app/partials/head.php';
require __DIR__ . '/app/partials/navbar.php';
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
        <img src="<?= e(app_url($profile['photo_url'])) ?>" alt="" class="hero-backdrop-photo">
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

    <!-- Bottom Centered Role Caption Pill (Desktop & Laptop Only) -->
    <div class="hero-caption fade-up">
      <span class="pulse"></span>
      <span><?= e($profile['name']) ?> — <?= e($profile['title']) ?></span>
    </div>
  </section>

  <!-- ================= ABOUT SECTION ================= -->
  <section id="about" class="section">
    <div class="container">
      <?php heading('01', 'About Me', 'About <em class="serif-italic text-gradient">Me</em>'); ?>

      <div class="about-grid">
        <div class="about-text">
          <p class="lead reveal">
            I'm Md. Mahathe Hasan Tuhin, a Computer Science and Technology student and aspiring <em class="serif-italic text-gradient">Frontend Web Developer</em> from Dhaka, Bangladesh.
          </p>
          <div class="reveal">
            <h3 class="eyebrow">The journey</h3>
            <p>I have completed professional training in Web Design and Development for Freelancing (Level 3) and Android Mobile Application Development (Level 4), with past internship experience at NextSphere Technologies.</p>
          </div>
          <div class="reveal">
            <h3 class="eyebrow">What I do</h3>
            <p>My primary focus is frontend development, where I work with HTML, CSS, JavaScript, Bootstrap, and responsive web design.</p>
          </div>
          <div class="reveal">
            <h3 class="eyebrow">Where I'm heading</h3>
            <p>I continuously work on improving my technical knowledge, developing practical projects, and learning new technologies — with the goal of growing into a frontend developer who builds fast, accessible, and genuinely useful websites.</p>
          </div>
          <div class="reveal">
            <a class="btn btn-glass" href="<?= e(cv_href($profile)) ?>"><?= icon('download') ?> Download Resume / CV</a>
          </div>
        </div>

        <div class="hl-list">
          <?php
          $highlights = [
              ['cap',       'CST Diploma',           'Computer Science & Technology at Dhaka Polytechnic Institute'],
              ['award',     '2 Professional Courses','Web Design & Development (L3) and Android App Development (L4)'],
              ['briefcase', 'Internship Background', 'Former Junior Developer Intern at NextSphere Technologies'],
              ['target',    'Frontend Focus',        'HTML, CSS, JavaScript, Bootstrap & responsive design'],
          ];
          foreach ($highlights as $h): ?>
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
              <img src="<?= e($s['icon']) ?>" alt="" width="20" height="20"> <?= e($s['name']) ?>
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

  <!-- ================= PROJECTS SECTION ================= -->
  <section id="projects" class="section">
    <div class="container">
      <?php
      $proj_heading = "Things I've <em class=\"serif-italic text-gradient\">built</em>";
      heading('04', 'Projects', $proj_heading, 'Loaded live from my GitHub — every project, always up to date.');
      ?>

      <div id="featured" class="grid3">
        <div class="skeleton"></div>
        <div class="skeleton"></div>
        <div class="skeleton"></div>
      </div>

      <div class="tools" id="project-tools" hidden>
        <label class="search glass">
          <?= icon('search') ?>
          <span class="sr-only">Search projects</span>
          <input type="search" id="project-search" placeholder="Search projects…">
        </label>
        <div class="filters" id="project-filters" role="group" aria-label="Filter projects"></div>
      </div>

      <div id="all-projects" class="grid3"></div>

      <div id="projects-error" class="card glass center" hidden>
        <p class="h3">Couldn't load projects from GitHub right now.</p>
        <p class="muted small">You can still browse everything on my GitHub profile.</p>
        <div class="btn-row center-row">
          <a class="btn btn-hero" href="<?= e($profile['github']) ?>" target="_blank" rel="noopener"><?= icon('github') ?> View GitHub profile</a>
          <button type="button" class="btn btn-glass" id="projects-retry"><?= icon('refresh') ?> Try again</button>
        </div>
      </div>

      <div class="center mt-lg">
        <a class="btn btn-glass" href="<?= e($profile['github']) ?>" target="_blank" rel="noopener"><?= icon('github') ?> See all on GitHub</a>
      </div>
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
            <span class="ed-num mono">0<?= $i + 1 ?></span>
            <div class="ed-main">
              <h3><?= e($s[0]) ?></h3>
              <p class="muted small"><?= e($s[1]) ?></p>
            </div>
            <span class="ed-arrow"><?= icon($ic[$i], 'icon') ?></span>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- ================= CONTACT SECTION ================= -->
  <section id="contact" class="section">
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
              ['phone',  'Phone',  $profile['phone'],                        'tel:' . $profile['phone_intl']],
              ['mail',   'Email',  $profile['email'],                        'mailto:' . $profile['email']],
              ['github', 'GitHub', 'github.com/' . $profile['github_username'], $profile['github']],
          ];
          foreach ($contacts as $c): ?>
            <a class="contact-card glass" href="<?= e($c[3]) ?>"<?= $c[0] === 'github' ? ' target="_blank" rel="noopener"' : '' ?>>
              <span class="tile"><?= icon($c[0]) ?></span>
              <span class="min0">
                <span class="mono tiny muted upper"><?= $c[1] ?></span>
                <span class="cval"><?= e($c[2]) ?></span>
              </span>
            </a>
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

        <form id="contact-form" class="form glass gradient-border reveal" action="<?= e(app_url('app/pages/contact.php')) ?>" method="post" novalidate>
          <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
          <div class="hp" aria-hidden="true">
            <input type="text" name="website" tabindex="-1" autocomplete="off">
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
            <label for="message">Message</label>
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

<?php require __DIR__ . '/app/partials/footer.php'; ?>
