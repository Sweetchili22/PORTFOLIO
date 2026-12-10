<?= $this->extend('admin/layout') ?>
<?= $this->section('title') ?>Dashboard<?= $this->endSection() ?>
<?= $this->section('content') ?>
<div class="page-head">
  <div>
    <h1>Dashboard</h1>
    <p class="muted">Manage what visitors see on your portfolio.</p>
  </div>
  <a class="btn btn-ghost" href="<?= base_url('/') ?>">View site &#8599;</a>
</div>

<div class="cards">
  <a class="stat-card" href="<?= site_url('admin/profile') ?>">
    <span class="stat-label">Profile</span>
    <span class="stat-value small"><?= esc($profile['name'] ?? 'Not set') ?></span>
    <span class="stat-link">Edit details, photo &amp; CV &rarr;</span>
  </a>
  <?php foreach ($counts as $slug => [$label, $count]): ?>
    <a class="stat-card" href="<?= site_url("admin/{$slug}") ?>">
      <span class="stat-label"><?= esc($label) ?></span>
      <span class="stat-value"><?= (int) $count ?></span>
      <span class="stat-link">Manage &rarr;</span>
    </a>
  <?php endforeach ?>
</div>
<?= $this->endSection() ?>
