<?php
/**
 * Contact page.
 *
 * @var array $p
 */
$svg = static fn (string $inner): string => '<svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">' . $inner . '</svg>';
$pin = '<path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/>';
?>
<?= $this->extend('site/layout') ?>

<?= $this->section('content') ?>
<section class="contact" id="contact">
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
<?= $this->endSection() ?>
