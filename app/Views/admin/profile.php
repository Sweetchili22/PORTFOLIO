<?php
$v = static fn (string $f): string => (string) old($f, $profile[$f] ?? '');
$text = [
    'Basics' => [
        'name'     => ['Full name', 'text', ''],
        'logo'     => ['Logo text', 'text', 'Shown top-left. A dot splits it into two colours, e.g. Dave.Plana.'],
        'role'     => ['Headline', 'text', ''],
        'lead'     => ['Intro paragraph', 'textarea', ''],
        'badge'    => ['Photo badge', 'text', 'e.g. Open to Opportunities'],
        'badge_sub'=> ['Photo badge subtitle', 'text', ''],
    ],
    'About' => [
        'about' => ['About me', 'textarea', 'Leave a blank line between paragraphs. Wrap words in **double asterisks** to make them bold.'],
    ],
    'Education' => [
        'school'           => ['School (shown in header)', 'text', ''],
        'education_school' => ['School', 'text', ''],
        'education_degree' => ['Degree', 'text', ''],
        'education_year'   => ['Year level', 'text', ''],
    ],
    'Contact' => [
        'email'        => ['Email', 'text', ''],
        'phone'        => ['Phone (as shown)', 'text', ''],
        'phone_tel'    => ['Phone (for dialing)', 'text', 'Digits only, with country code, e.g. +639660770732'],
        'location'     => ['Location', 'text', ''],
        'contact_text' => ['Contact message', 'textarea', ''],
    ],
];
?>
<?= $this->extend('admin/layout') ?>
<?= $this->section('title') ?>Profile<?= $this->endSection() ?>
<?= $this->section('content') ?>
<div class="page-head">
  <div>
    <h1>Profile</h1>
    <p class="muted">Your details, photo and CV.</p>
  </div>
</div>

<form method="post" action="<?= site_url('admin/profile') ?>" enctype="multipart/form-data" class="form">
  <?= csrf_field() ?>

  <?php foreach ($text as $group => $fields): ?>
    <fieldset class="panel">
      <legend><?= esc($group) ?></legend>
      <?php foreach ($fields as $name => [$label, $type, $help]): ?>
        <label class="field">
          <span><?= esc($label) ?></span>
          <?php if ($type === 'textarea'): ?>
            <textarea name="<?= $name ?>" rows="<?= $name === 'about' ? 8 : 3 ?>"><?= esc($v($name)) ?></textarea>
          <?php else: ?>
            <input type="<?= $name === 'email' ? 'email' : 'text' ?>" name="<?= $name ?>" value="<?= esc($v($name), 'attr') ?>" <?= $name === 'name' ? 'required' : '' ?>>
          <?php endif ?>
          <?php if ($help): ?><small><?= esc($help) ?></small><?php endif ?>
        </label>
      <?php endforeach ?>
    </fieldset>
  <?php endforeach ?>

  <fieldset class="panel">
    <legend>Files</legend>
    <div class="file-row">
      <?php if (! empty($profile['photo'])): ?>
        <img class="thumb" src="<?= esc(asset_url($profile['photo'])) ?>" alt="Current photo">
      <?php endif ?>
      <label class="field">
        <span>Photo</span>
        <input type="file" name="photo" accept="image/jpeg,image/png,image/webp">
        <small>JPG, PNG or WebP, up to 2 MB. Leave empty to keep the current photo.</small>
      </label>
    </div>
    <label class="field">
      <span>CV (PDF)</span>
      <input type="file" name="cv" accept="application/pdf">
      <small>
        PDF up to 5 MB. Leave empty to keep the current file.
        <?php if (! empty($profile['cv'])): ?><a href="<?= esc(asset_url($profile['cv'])) ?>" target="_blank" rel="noopener">View current CV</a><?php endif ?>
      </small>
    </label>
  </fieldset>

  <div class="form-actions">
    <button type="submit" class="btn btn-primary">Save profile</button>
  </div>
</form>
<?= $this->endSection() ?>
