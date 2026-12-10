<?= $this->extend('admin/layout') ?>
<?= $this->section('title') ?>Account<?= $this->endSection() ?>
<?= $this->section('content') ?>
<div class="page-head">
  <div>
    <h1>Account</h1>
    <p class="muted">Signed in as <strong><?= esc(session('username')) ?></strong>.</p>
  </div>
</div>

<form method="post" action="<?= site_url('admin/account') ?>" class="form panel narrow">
  <?= csrf_field() ?>
  <h2>Change password</h2>
  <label class="field">
    <span>Current password</span>
    <input type="password" name="current_password" autocomplete="current-password" required>
  </label>
  <label class="field">
    <span>New password</span>
    <input type="password" name="new_password" autocomplete="new-password" minlength="8" required>
    <small>At least 8 characters.</small>
  </label>
  <label class="field">
    <span>Confirm new password</span>
    <input type="password" name="confirm_password" autocomplete="new-password" minlength="8" required>
  </label>
  <div class="form-actions">
    <button type="submit" class="btn btn-primary">Change password</button>
  </div>
</form>
<?= $this->endSection() ?>
