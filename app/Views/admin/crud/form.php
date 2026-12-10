<?php
$isEdit = isset($row['id']);
$action = $isEdit ? site_url("admin/{$slug}/{$row['id']}") : site_url("admin/{$slug}");
$heading = ($isEdit ? 'Edit ' : 'Add ') . strtolower($singular);
?>
<?= $this->extend('admin/layout') ?>
<?= $this->section('title') ?><?= esc(ucfirst($heading)) ?><?= $this->endSection() ?>
<?= $this->section('content') ?>
<div class="page-head">
  <div>
    <p class="crumb"><a href="<?= site_url("admin/{$slug}") ?>">&larr; <?= esc($title) ?></a></p>
    <h1><?= esc(ucfirst($heading)) ?></h1>
  </div>
</div>

<form method="post" action="<?= $action ?>" class="form panel">
  <?= csrf_field() ?>
  <?php foreach ($fields as $name => $field): ?>
    <?php $value = old($name, $row[$name] ?? ''); ?>
    <label class="field">
      <span><?= esc($field['label']) ?></span>
      <?php if ($field['type'] === 'textarea'): ?>
        <textarea name="<?= esc($name, 'attr') ?>" rows="5"><?= esc($value) ?></textarea>
      <?php elseif ($field['type'] === 'select'): ?>
        <select name="<?= esc($name, 'attr') ?>">
          <?php foreach ($field['options'] as $optValue => $optLabel): ?>
            <option value="<?= esc($optValue, 'attr') ?>" <?= (string) $value === (string) $optValue ? 'selected' : '' ?>><?= esc($optLabel) ?></option>
          <?php endforeach ?>
        </select>
      <?php else: ?>
        <input type="<?= in_array($field['type'], ['number', 'url'], true) ? $field['type'] : 'text' ?>" name="<?= esc($name, 'attr') ?>" value="<?= esc($value, 'attr') ?>">
      <?php endif ?>
      <?php if (! empty($field['help'])): ?><small><?= esc($field['help']) ?></small><?php endif ?>
    </label>
  <?php endforeach ?>

  <div class="form-actions">
    <button type="submit" class="btn btn-primary"><?= $isEdit ? 'Save changes' : 'Add ' . esc(strtolower($singular)) ?></button>
    <a class="btn btn-ghost" href="<?= site_url("admin/{$slug}") ?>">Cancel</a>
  </div>
</form>

<?= $after ?? '' ?>
<?= $this->endSection() ?>
