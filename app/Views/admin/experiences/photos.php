<?php
/**
 * @var array $experience
 * @var array $photos
 * @var float $maxMb
 */
?>
<section class="panel photos-panel" id="photos">
  <h2>Photos <span class="muted">(<?= count($photos) ?>)</span></h2>
  <p class="muted small">Photos appear on the <?= esc($experience['organization']) ?> card on your portfolio. Visitors can click one to see it larger.</p>

  <?php if ($photos !== []): ?>
    <div class="photo-grid">
      <?php foreach ($photos as $photo): ?>
        <div class="photo-item">
          <a href="<?= esc(asset_url($photo['path'])) ?>" target="_blank" rel="noopener">
            <img src="<?= esc(asset_url($photo['path'])) ?>" alt="<?= esc($photo['caption'] ?: 'Experience photo', 'attr') ?>" loading="lazy">
          </a>
          <form method="post" action="<?= site_url("admin/experiences/photos/{$photo['id']}") ?>" class="photo-edit">
            <?= csrf_field() ?>
            <label class="field">
              <span>Caption</span>
              <input type="text" name="caption" value="<?= esc($photo['caption'], 'attr') ?>" maxlength="200">
            </label>
            <label class="field">
              <span>Order</span>
              <input type="number" name="sort_order" value="<?= (int) $photo['sort_order'] ?>">
            </label>
            <button type="submit" class="btn btn-sm btn-ghost">Save</button>
          </form>
          <form method="post" action="<?= site_url("admin/experiences/photos/{$photo['id']}/delete") ?>" onsubmit="return confirm('Delete this photo? This cannot be undone.');">
            <?= csrf_field() ?>
            <button type="submit" class="btn btn-sm btn-danger btn-block">Delete photo</button>
          </form>
        </div>
      <?php endforeach ?>
    </div>
  <?php else: ?>
    <div class="empty">No photos yet. Add some below.</div>
  <?php endif ?>

  <form method="post" action="<?= site_url("admin/experiences/{$experience['id']}/photos") ?>" enctype="multipart/form-data" class="upload-box">
    <?= csrf_field() ?>
    <h3>Add photos</h3>
    <label class="field">
      <span>Images</span>
      <input type="file" name="photos[]" accept="image/jpeg,image/png,image/webp" multiple required>
      <small>JPG, PNG or WebP, up to <?= esc((string) $maxMb) ?> MB each. You can select several at once.</small>
    </label>
    <label class="field">
      <span>Caption (optional)</span>
      <input type="text" name="caption" maxlength="200" placeholder="e.g. Customers with their new bikes">
      <small>Applied to every photo in this upload. You can edit each caption afterwards.</small>
    </label>
    <div class="form-actions">
      <button type="submit" class="btn btn-primary">Upload</button>
    </div>
  </form>
</section>
