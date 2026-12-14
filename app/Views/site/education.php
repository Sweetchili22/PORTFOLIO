<?php
/**
 * Education page.
 *
 * @var array $p
 * @var array $affiliations
 */
?>
<?= $this->extend('site/layout') ?>

<?= $this->section('content') ?>
<section id="education">
  <div class="container">
    <div class="section-title reveal"><span class="num mono">04.</span><h2>Education &amp; Affiliations</h2></div>
    <div class="two-col">
      <div class="info-card reveal">
        <div class="label mono">Education</div>
        <h3><?= esc($p['education_school']) ?></h3>
        <p class="sub"><?= esc($p['education_degree']) ?></p>
        <?php if ($p['education_year']): ?><p style="margin-top:1rem"><span class="tag"><?= esc($p['education_year']) ?></span></p><?php endif ?>
      </div>
      <div class="info-card reveal">
        <div class="label mono">Affiliations</div>
        <?php foreach ($affiliations as $a): ?>
          <div class="aff"><strong><?= esc($a['organization']) ?></strong><?php if ($a['title']): ?><span class="tag"><?= esc($a['title']) ?></span><?php endif ?></div>
        <?php endforeach ?>
      </div>
    </div>
  </div>
</section>
<?= $this->endSection() ?>
