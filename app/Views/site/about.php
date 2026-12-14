<?php
/**
 * About page.
 *
 * @var array $p
 * @var array $highlights
 */
?>
<?= $this->extend('site/layout') ?>

<?= $this->section('content') ?>
<section id="about">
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
<?= $this->endSection() ?>
