<?php
/**
 * @var array $profile
 * @var array $highlights
 * @var array $experiences
 * @var array $photos       Experience photos grouped by experience id
 * @var array $skills
 * @var array $affiliations
 */
$p    = $profile + array_fill_keys(['name', 'logo', 'role', 'location', 'school', 'email', 'phone', 'phone_tel', 'photo', 'cv', 'badge', 'badge_sub', 'lead', 'about', 'contact_text', 'education_school', 'education_degree', 'education_year'], '');
$svg  = static fn (string $inner): string => '<svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">' . $inner . '</svg>';
$pin  = '<path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/>';
[$logoFirst, $logoLast] = array_pad(explode('.', $p['logo'] ?: $p['name'], 2), 2, '');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= esc($p['name']) ?> | Portfolio</title>
  <meta name="description" content="Portfolio of <?= esc($p['name'], 'attr') ?>, <?= esc($p['role'], 'attr') ?>.">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
  <meta name="theme-color" content="#323232">
  <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
  <script>
    (function () {
      var t = localStorage.getItem('theme') || 'dark';
      document.documentElement.dataset.theme = t;
      document.documentElement.classList.add('js');
    })();
  </script>
</head>
<body>
  <a class="skip-link" href="#main">Skip to content</a>
  <div class="progress" aria-hidden="true"></div>

  <header>
    <nav class="container">
      <a href="#home" class="logo"><?= esc($logoFirst) ?><?php if ($logoLast !== ''): ?><span>.</span><?= esc($logoLast) ?><?php endif ?></a>
      <div class="nav-right">
      <ul class="nav-links" id="nav-links">
        <li><a href="#about">About</a></li>
        <li><a href="#experience">Experience</a></li>
        <li><a href="#skills">Skills</a></li>
        <li><a href="#education">Education</a></li>
        <li><a href="#contact">Contact</a></li>
      </ul>
      <?php if (session()->get('user_id')): ?>
      <a href="<?= site_url('admin') ?>" class="admin-link" aria-label="Back to the admin dashboard">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
        <span>Admin</span>
      </a>
      <?php else: ?>
      <a href="<?= site_url('login') ?>" class="admin-link" aria-label="Log in to the admin dashboard">
        <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="5" y="11" width="14" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg>
        <span>Login</span>
      </a>
      <?php endif ?>
      <button type="button" class="icon-btn theme-toggle" aria-label="Switch between dark and light theme">
        <svg class="sun" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></svg>
        <svg class="moon" viewBox="0 0 24 24" aria-hidden="true"><path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8z"/></svg>
      </button>
      <button type="button" class="icon-btn menu-btn" aria-label="Toggle menu" aria-expanded="false" aria-controls="nav-links"><span></span><span></span></button>
      </div>
    </nav>
  </header>

  <main id="main">
    <!-- Hero -->
    <section class="hero" id="home">
      <div class="container hero-grid">
        <div>
          <p class="eyebrow mono" data-type>&gt; SELECT * FROM portfolio;</p>
          <h1>Hi, I'm <span class="grad"><?= esc($p['name']) ?></span></h1>
          <p class="role"><?= esc($p['role']) ?></p>
          <p class="lead"><?= esc($p['lead']) ?></p>
          <div class="meta">
            <?php if ($p['location']): ?><span><?= $svg($pin) ?> <?= esc($p['location']) ?></span><?php endif ?>
            <?php if ($p['school']): ?><span><?= $svg('<path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/>') ?> <?= esc($p['school']) ?></span><?php endif ?>
          </div>
          <div class="btns">
            <a href="#contact" class="btn btn-primary">Get in touch</a>
            <?php if ($p['cv']): ?>
            <a href="<?= esc(asset_url($p['cv'])) ?>" class="btn btn-ghost" download>
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
              Download CV
            </a>
            <?php endif ?>
          </div>
        </div>
        <?php if ($p['photo']): ?>
        <div class="photo-wrap">
          <div class="photo-frame">
          <img src="<?= esc(asset_url($p['photo'])) ?>" width="320" height="320" alt="Portrait of <?= esc($p['name'], 'attr') ?>">
          <?php if ($p['badge']): ?><div class="badge"><strong><?= esc($p['badge']) ?></strong><?= esc($p['badge_sub']) ?></div><?php endif ?>
          </div>
        </div>
        <?php endif ?>
      </div>
    </section>

    <!-- About -->
    <section class="alt" id="about">
      <div class="container">
        <div class="section-title reveal"><span class="num mono">01.</span><h2>About Me</h2></div>
        <div class="about-grid">
          <div class="reveal">
            <?php foreach (text_paragraphs($p['about']) as $para): ?>
              <p><?= rich_text($para) ?></p>
            <?php endforeach ?>
          </div>
          <div class="stats reveal">
            <?php foreach ($highlights as $h): ?>
              <div class="stat"><div class="k"><?= esc($h['title']) ?></div><div class="v"><?= esc($h['subtitle']) ?></div></div>
            <?php endforeach ?>
          </div>
        </div>
      </div>
    </section>

    <!-- Experience -->
    <section id="experience">
      <div class="container">
        <div class="section-title reveal"><span class="num mono">02.</span><h2>Experience</h2></div>
        <div class="timeline">
          <?php foreach ($experiences as $job): ?>
            <div class="item reveal">
              <div class="card">
                <div class="card-head">
                  <h3><?= esc($job['role']) ?> <span class="at">@ <?= esc($job['organization']) ?></span></h3>
                  <?php if ($job['tag']): ?><span class="tag"><?= esc($job['tag']) ?></span><?php endif ?>
                </div>
                <ul>
                  <?php foreach (text_lines($job['points']) as $point): ?>
                    <li><?= esc($point) ?></li>
                  <?php endforeach ?>
                </ul>
                <?php if (! empty($job['link'])): ?>
                  <a class="project-link" href="<?= esc($job['link'], 'attr') ?>" target="_blank" rel="noopener">
                    View live project <span class="mono"><?= esc(parse_url($job['link'], PHP_URL_HOST) ?: $job['link']) ?></span>
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 17 17 7M8 7h9v9"/></svg>
                    <span class="visually-hidden">(opens in a new tab)</span>
                  </a>
                <?php endif ?>
                <?php if (! empty($photos[$job['id']])): ?>
                  <div class="gallery">
                    <?php foreach ($photos[$job['id']] as $photo): ?>
                      <button type="button" class="gallery-item" data-full="<?= esc(asset_url($photo['path'])) ?>" data-caption="<?= esc($photo['caption'], 'attr') ?>" aria-label="View photo: <?= esc($photo['caption'] ?: $job['organization'], 'attr') ?>">
                        <img src="<?= esc(asset_url($photo['path'])) ?>" width="150" height="113" alt="<?= esc($photo['caption'] ?: $job['organization'], 'attr') ?>" loading="lazy">
                      </button>
                    <?php endforeach ?>
                  </div>
                <?php endif ?>
              </div>
            </div>
          <?php endforeach ?>
        </div>
      </div>
    </section>

    <!-- Skills -->
    <section class="alt" id="skills">
      <div class="container">
        <div class="section-title reveal"><span class="num mono">03.</span><h2>Skills</h2></div>
        <div class="skills-toolbar reveal">
          <label class="visually-hidden" for="skill-search">Search skills</label>
          <input type="search" id="skill-search" class="skill-search" placeholder="Search a skill, e.g. SQL" autocomplete="off">
          <span class="skill-count" aria-live="polite"></span>
        </div>
        <div class="skills-grid">
          <?php foreach ($skills as $group): ?>
            <div class="skill-card reveal">
              <div class="icon"><?= icon_svg($group['icon']) ?></div>
              <h3><?= esc($group['title']) ?></h3>
              <div class="chips">
                <?php foreach (text_lines($group['items']) as $item): ?>
                  <span class="chip"><?= esc($item) ?></span>
                <?php endforeach ?>
              </div>
            </div>
          <?php endforeach ?>
        </div>
      </div>
    </section>

    <!-- Education & Affiliations -->
    <section id="education">
      <div class="container">
        <div class="section-title reveal"><span class="num mono">04.</span><h2>Education &amp; Affiliations</h2></div>
        <div class="two-col">
          <div class="info-card reveal">
            <div class="label mono">Education</div>
            <h3><?= esc($p['education_school']) ?></h3>
            <p class="sub"><?= esc($p['education_degree']) ?></p>
            <?php if ($p['education_year']): ?><p style="margin-top:1rem"><span class="tag"><?= esc($p['education_year']) ?></span></p><?php endif ?>
          </div>
          <div class="info-card reveal">
            <div class="label mono">Affiliations</div>
            <?php foreach ($affiliations as $a): ?>
              <div class="aff"><strong><?= esc($a['organization']) ?></strong><?php if ($a['title']): ?><span class="tag"><?= esc($a['title']) ?></span><?php endif ?></div>
            <?php endforeach ?>
          </div>
        </div>
      </div>
    </section>

    <!-- Contact -->
    <section class="alt contact" id="contact">
      <div class="container reveal">
        <p class="eyebrow mono">05. What's next?</p>
        <h2>Let's work together</h2>
        <p><?= esc($p['contact_text']) ?></p>
        <div class="contact-cards">
          <?php if ($p['email']): ?>
          <a class="contact-card" href="mailto:<?= esc($p['email'], 'attr') ?>">
            <?= $svg('<path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/>') ?>
            <span class="t">Email</span><span class="d"><?= esc($p['email']) ?></span>
          </a>
          <?php endif ?>
          <?php if ($p['phone']): ?>
          <a class="contact-card" href="tel:<?= esc($p['phone_tel'] ?: $p['phone'], 'attr') ?>">
            <?= $svg('<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"/>') ?>
            <span class="t">Phone</span><span class="d"><?= esc($p['phone']) ?></span>
          </a>
          <?php endif ?>
          <?php if ($p['location']): ?>
          <div class="contact-card">
            <?= $svg($pin) ?>
            <span class="t">Location</span><span class="d"><?= esc($p['location']) ?></span>
          </div>
          <?php endif ?>
        </div>
        <?php if ($p['email']): ?>
        <div class="btns">
          <a href="mailto:<?= esc($p['email'], 'attr') ?>" class="btn btn-primary">Say hello</a>
          <button type="button" class="btn btn-ghost copy-email" data-email="<?= esc($p['email'], 'attr') ?>">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
            Copy email
          </button>
        </div>
        <?php endif ?>
      </div>
    </section>
  </main>

  <footer>
    <div class="container">
      <span>&copy; <span id="year"><?= date('Y') ?></span> <?= esc($p['name']) ?></span>
      <span class="foot-links">
        <?php if (session()->get('user_id')): ?>
          <a href="<?= site_url('admin') ?>">Admin dashboard</a>
        <?php else: ?>
          <a href="<?= site_url('login') ?>">Admin login</a>
        <?php endif ?>
        <a href="#home">Back to top &uarr;</a>
      </span>
    </div>
  </footer>

  <button type="button" class="icon-btn to-top" aria-label="Back to top">
    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 19V5M5 12l7-7 7 7"/></svg>
  </button>
  <div class="toast" role="status" aria-live="polite"></div>

  <div class="lightbox" id="lightbox" role="dialog" aria-modal="true" aria-label="Photo viewer" hidden>
    <button type="button" class="lightbox-close" aria-label="Close">&times;</button>
    <figure>
      <img src="" alt="">
      <figcaption></figcaption>
    </figure>
  </div>

  <script src="<?= base_url('assets/js/main.js') ?>"></script>
</body>
</html>
