<?php
/**
 * Home page.
 *
 * @var array $p
 */
$svg = static fn (string $inner): string => '<svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">' . $inner . '</svg>';
$pin = '<path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/>';
?>
<?= $this->extend('site/layout') ?>

<?= $this->section('content') ?>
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
        <a href="<?= site_url('contact') ?>" class="btn btn-primary">Get in touch</a>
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
<?= $this->endSection() ?>
