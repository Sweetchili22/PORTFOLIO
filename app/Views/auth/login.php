<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="robots" content="noindex">
  <meta name="theme-color" content="#323232">
  <title>Admin Login | Portfolio</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= versioned_asset('assets/css/admin.css') ?>">
  <script>document.documentElement.dataset.theme = localStorage.getItem('theme') || 'dark';</script>
</head>
<body class="auth-page">
  <div class="auth-theme"><?= view('admin/partials/theme_toggle') ?></div>
  <main class="auth-card">
    <div class="brand">Dave<span>.</span>Plana <small class="mono">admin</small></div>
    <h1>Welcome back</h1>
    <p class="muted">Sign in to manage your portfolio.</p>

    <?= view('admin/partials/alerts') ?>

    <form method="post" action="<?= site_url('login') ?>" class="form">
      <?= csrf_field() ?>
      <label class="field">
        <span>Username</span>
        <input type="text" name="username" value="<?= esc(old('username'), 'attr') ?>" autocomplete="username" required autofocus>
      </label>
      <label class="field">
        <span>Password</span>
        <span class="pw-wrap">
          <input type="password" name="password" id="password" autocomplete="current-password" required>
          <button type="button" class="pw-toggle" aria-controls="password" aria-pressed="false">Show</button>
        </span>
      </label>
      <button type="submit" class="btn btn-primary btn-block">Log in</button>
    </form>
    <p class="back"><a href="<?= base_url('/') ?>">&larr; Back to portfolio</a></p>
  </main>

  <script src="<?= versioned_asset('assets/js/admin.js') ?>"></script>
</body>
</html>
