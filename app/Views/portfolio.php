<?php
/** @var \Config\Portfolio $p */
$svg = static fn (string $inner): string => '<svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">' . $inner . '</svg>';
$pin = '<path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/>';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= esc($p->name) ?> | Portfolio</title>
  <meta name="description" content="Portfolio of <?= esc($p->name) ?>, BS Information Technology student majoring in Database at <?= esc($p->school) ?>.">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

  <header>
    <nav class="container">
      <?php [$first, $last] = array_pad(explode('.', $p->logo, 2), 2, ''); ?>
      <a href="#home" class="logo"><?= esc($first) ?><span>.</span><?= esc($last) ?></a>
      <button class="menu-btn" aria-label="Toggle menu" aria-expanded="false">&#9776;</button>
      <ul class="nav-links">
        <li><a href="#about">About</a></li>
        <li><a href="#experience">Experience</a></li>
        <li><a href="#skills">Skills</a></li>
        <li><a href="#education">Education</a></li>
        <li><a href="#contact">Contact</a></li>
      </ul>
    </nav>
  </header>

  <main>
    <!-- Hero -->
    <section class="hero" id="home">
      <div class="container hero-grid">
        <div>
          <p class="eyebrow mono">&gt; SELECT * FROM portfolio;</p>
          <h1>Hi, I'm <span class="grad"><?= esc($p->name) ?></span></h1>
          <p class="role"><?= esc($p->role) ?></p>
          <p class="lead"><?= esc($p->lead) ?></p>
          <div class="meta">
            <span><?= $svg($pin) ?> <?= esc($p->location) ?></span>
            <span><?= $svg('<path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/>') ?> <?= esc($p->school) ?></span>
          </div>
          <div class="btns">
            <a href="#contact" class="btn btn-primary">Get in touch</a>
            <a href="<?= esc($p->cv, 'attr') ?>" class="btn btn-ghost" download>
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
              Download CV
            </a>
          </div>
        </div>
        <div class="photo-wrap">
          <img src="<?= esc($p->photo, 'attr') ?>" alt="Portrait of <?= esc($p->name) ?>">
          <div class="badge"><strong><?= esc($p->badge) ?></strong><?= esc($p->badgeSub) ?></div>
        </div>
      </div>
    </section>

    <!-- About -->
    <section class="alt" id="about">
      <div class="container">
        <div class="section-title reveal"><span class="num mono">01.</span><h2>About Me</h2></div>
        <div class="about-grid">
          <div class="reveal">
            <?php foreach ($p->about as $para): ?>
              <p><?= strip_tags($para, '<strong>') ?></p>
            <?php endforeach ?>
          </div>
          <div class="stats reveal">
            <?php foreach ($p->stats as [$k, $v]): ?>
              <div class="stat"><div class="k"><?= esc($k) ?></div><div class="v"><?= esc($v) ?></div></div>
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
          <?php foreach ($p->experience as $job): ?>
            <div class="item reveal">
              <div class="card">
                <div class="card-head">
                  <h3><?= esc($job['role']) ?> <span class="at">@ <?= esc($job['org']) ?></span></h3>
                  <span class="tag"><?= esc($job['tag']) ?></span>
                </div>
                <ul>
                  <?php foreach ($job['points'] as $point): ?>
                    <li><?= esc($point) ?></li>
                  <?php endforeach ?>
                </ul>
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
        <div class="skills-grid">
          <?php foreach ($p->skills as $group): ?>
            <div class="skill-card reveal">
              <div class="icon"><?= $svg($group['icon']) ?></div>
              <h3><?= esc($group['title']) ?></h3>
              <div class="chips">
                <?php foreach ($group['items'] as $item): ?>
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
            <h3><?= esc($p->education['school']) ?></h3>
            <p class="sub"><?= esc($p->education['degree']) ?></p>
            <p style="margin-top:1rem"><span class="tag"><?= esc($p->education['year']) ?></span></p>
          </div>
          <div class="info-card reveal">
            <div class="label mono">Affiliations</div>
            <?php foreach ($p->affiliations as [$org, $title]): ?>
              <div class="aff"><strong><?= esc($org) ?></strong><span class="tag"><?= esc($title) ?></span></div>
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
        <p><?= esc($p->contactText) ?></p>
        <div class="contact-cards">
          <a class="contact-card" href="mailto:<?= esc($p->email, 'attr') ?>">
            <?= $svg('<path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/>') ?>
            <span class="t">Email</span><span class="d"><?= esc($p->email) ?></span>
          </a>
          <a class="contact-card" href="tel:<?= esc($p->phoneTel, 'attr') ?>">
            <?= $svg('<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"/>') ?>
            <span class="t">Phone</span><span class="d"><?= esc($p->phone) ?></span>
          </a>
          <div class="contact-card">
            <?= $svg($pin) ?>
            <span class="t">Location</span><span class="d"><?= esc($p->location) ?></span>
          </div>
        </div>
        <a href="mailto:<?= esc($p->email, 'attr') ?>" class="btn btn-primary">Say hello</a>
      </div>
    </section>
  </main>

  <footer>
    <div class="container">&copy; <span id="year"><?= date('Y') ?></span> <?= esc($p->name) ?>. All rights reserved.</div>
  </footer>

  <script src="assets/js/main.js"></script>
</body>
</html>
