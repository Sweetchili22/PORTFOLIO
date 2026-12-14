<?php
/**
 * Skills page.
 *
 * @var array $skills
 */
?>
<?= $this->extend('site/layout') ?>

<?= $this->section('content') ?>
<section id="skills">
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
<?= $this->endSection() ?>
