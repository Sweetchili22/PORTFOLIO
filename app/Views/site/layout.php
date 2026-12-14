<?php
/**
 * Shared frame of every public page.
 *
 * @var array       $p     Profile (all keys present)
 * @var string      $page  Current page slug ('' = intro)
 * @var array       $pages slug => menu label
 * @var string|null $prev  Previous page slug
 * @var string|null $next  Next page slug
 */
[$logoFirst, $logoLast] = array_pad(explode('.', $p['logo'] ?: $p['name'], 2), 2, '');
$title = $page === '' ? "{$p['name']} | Portfolio" : "{$pages[$page]} | {$p['name']}";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= esc($title) ?></title>
  <meta name="description" content="Portfolio of <?= esc($p['name'], 'attr') ?>, <?= esc($p['role'], 'attr') ?>.">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
  <meta name="theme-color" content="#323232">
  <link rel="stylesheet" href="<?= versioned_asset('assets/css/style.css') ?>">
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
      <a href="<?= site_url('/') ?>" class="logo"<?= $page === '' ? ' aria-current="page"' : '' ?>><?= esc($logoFirst) ?><?php if ($logoLast !== ''): ?><span>.</span><?= esc($logoLast) ?><?php endif ?></a>
      <div class="nav-right">
      <ul class="nav-links" id="nav-links">
        <?php foreach ($pages as $slug => $label): ?>
          <?php if ($slug === '') continue ?>
          <li><a href="<?= site_url($slug) ?>"<?= $slug === $page ? ' class="active" aria-current="page"' : '' ?>><?= esc($label) ?></a></li>
        <?php endforeach ?>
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

  <main id="main" class="page">
    <?= $this->renderSection('content') ?>

    <nav class="tab-pager container" aria-label="Page navigation">
      <?php if ($prev !== null): ?>
        <a href="<?= site_url($prev) ?>" class="tab-pager-prev" rel="prev">&larr; <span>Previous</span> <?= esc($pages[$prev]) ?></a>
      <?php else: ?><span></span><?php endif ?>
      <?php if ($next !== null): ?>
        <a href="<?= site_url($next) ?>" class="tab-pager-next" rel="next"><span>Next</span> <?= esc($pages[$next]) ?> &rarr;</a>
      <?php endif ?>
    </nav>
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
        <a href="#main">Back to top &uarr;</a>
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

  <script src="<?= versioned_asset('assets/js/main.js') ?>"></script>
</body>
</html>
