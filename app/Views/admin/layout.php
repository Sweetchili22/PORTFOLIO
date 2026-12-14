<?php
$nav = [
    ''             => 'Dashboard',
    'profile'      => 'Profile',
    'experiences'  => 'Experience',
    'skills'       => 'Skills',
    'highlights'   => 'Highlights',
    'affiliations' => 'Affiliations',
    'account'      => 'Account',
];
$current = trim(substr(uri_string(), strlen('admin')), '/');
$section = explode('/', $current)[0];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="robots" content="noindex">
  <meta name="theme-color" content="#323232">
  <title><?= esc($this->renderSection('title')) ?> | Portfolio Admin</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= versioned_asset('assets/css/admin.css') ?>">
  <script>document.documentElement.dataset.theme = localStorage.getItem('theme') || 'dark';</script>
</head>
<body>
  <aside class="sidebar">
    <div class="brand">Dave<span>.</span>Plana <small class="mono">admin</small></div>
    <nav aria-label="Admin">
      <?php foreach ($nav as $slug => $label): ?>
        <a href="<?= site_url('admin' . ($slug ? "/{$slug}" : '')) ?>"<?= $section === $slug ? ' class="active" aria-current="page"' : '' ?>><?= esc($label) ?></a>
      <?php endforeach ?>
    </nav>
    <div class="sidebar-foot">
      <a href="<?= base_url('/') ?>" class="view-site">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 17 17 7M8 7h9v9"/></svg>
        View site
      </a>
      <div class="foot-row">
        <form method="post" action="<?= site_url('logout') ?>">
          <?= csrf_field() ?>
          <button type="submit" class="link-btn">Log out (<?= esc(session('username')) ?>)</button>
        </form>
        <?= view('admin/partials/theme_toggle') ?>
      </div>
    </div>
  </aside>

  <main class="content">
    <?= view('admin/partials/alerts') ?>
    <?= $this->renderSection('content') ?>
  </main>

  <script src="<?= versioned_asset('assets/js/admin.js') ?>"></script>
</body>
</html>
