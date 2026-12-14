<?php
/**
 * Experience page.
 *
 * @var array $experiences
 * @var array $photos Experience photos grouped by experience id
 */
?>
<?= $this->extend('site/layout') ?>

<?= $this->section('content') ?>
<section id="experience">
  <div class="container">
    <div class="section-title reveal"><span class="num mono">02.</span><h2>Experience</h2></div>
    <?php
      // One tab per tag, in the order the tags first appear, with a count.
      $expTags = [];
      foreach ($experiences as $job) {
          if ($job['tag'] !== '') {
              $expTags[$job['tag']] = ($expTags[$job['tag']] ?? 0) + 1;
          }
      }
    ?>
    <?php if (count($expTags) > 1): ?>
      <div class="exp-tabs reveal" role="group" aria-label="Filter experience by type">
        <button type="button" class="exp-tab" data-filter="all" aria-pressed="true">All <span class="mono"><?= count($experiences) ?></span></button>
        <?php foreach ($expTags as $tag => $n): ?>
          <button type="button" class="exp-tab" data-filter="<?= esc($tag, 'attr') ?>" aria-pressed="false"><?= esc($tag) ?> <span class="mono"><?= $n ?></span></button>
        <?php endforeach ?>
      </div>
    <?php endif ?>
    <div class="timeline">
      <?php foreach ($experiences as $job): ?>
        <div class="item reveal" data-tag="<?= esc($job['tag'], 'attr') ?>">
          <div class="card">
            <div class="card-head">
              <h3><?= esc($job['role']) ?> <span class="at">@ <?= esc($job['organization']) ?></span></h3>
              <?php if ($job['tag']): ?><span class="tag"><?= esc($job['tag']) ?></span><?php endif ?>
            </div>
            <ul>
              <?php foreach (text_lines($job['points']) as $point): ?>
                <li><?= esc($point) ?></li>
              <?php endforeach ?>
            </ul>
            <?php if (! empty($job['link'])): ?>
              <a class="project-link" href="<?= esc($job['link'], 'attr') ?>" target="_blank" rel="noopener">
                View live project <span class="mono"><?= esc(parse_url($job['link'], PHP_URL_HOST) ?: $job['link']) ?></span>
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 17 17 7M8 7h9v9"/></svg>
                <span class="visually-hidden">(opens in a new tab)</span>
              </a>
            <?php endif ?>
            <?php if (! empty($photos[$job['id']])): ?>
              <div class="gallery">
                <?php foreach ($photos[$job['id']] as $photo): ?>
                  <button type="button" class="gallery-item" data-full="<?= esc(asset_url($photo['path'])) ?>" data-caption="<?= esc($photo['caption'], 'attr') ?>" aria-label="View photo: <?= esc($photo['caption'] ?: $job['organization'], 'attr') ?>">
                    <img src="<?= esc(asset_url($photo['path'])) ?>" width="150" height="113" alt="<?= esc($photo['caption'] ?: $job['organization'], 'attr') ?>" loading="lazy">
                  </button>
                <?php endforeach ?>
              </div>
            <?php endif ?>
          </div>
        </div>
      <?php endforeach ?>
    </div>
  </div>
</section>
<?= $this->endSection() ?>
