<?= $this->extend('admin/layout') ?>
<?= $this->section('title') ?><?= esc($title) ?><?= $this->endSection() ?>
<?= $this->section('content') ?>
<div class="page-head">
  <div>
    <h1><?= esc($title) ?></h1>
    <p class="muted"><?= count($rows) ?> item<?= count($rows) === 1 ? '' : 's' ?>, shown in sort order.</p>
  </div>
  <a class="btn btn-primary" href="<?= site_url("admin/{$slug}/new") ?>">+ Add <?= esc(strtolower($singular)) ?></a>
</div>

<?php if ($rows === []): ?>
  <div class="empty">Nothing here yet. <a href="<?= site_url("admin/{$slug}/new") ?>">Add the first one.</a></div>
<?php else: ?>
  <div class="table-wrap">
    <table class="table">
      <thead>
        <tr>
          <th class="num">Order</th>
          <?php foreach ($columns as $label): ?><th><?= esc($label) ?></th><?php endforeach ?>
          <th class="actions">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($rows as $row): ?>
          <tr>
            <td class="num"><?= (int) $row['sort_order'] ?></td>
            <?php foreach (array_keys($columns) as $col): ?>
              <td><?= esc(implode(', ', text_lines((string) $row[$col]))) ?></td>
            <?php endforeach ?>
            <td class="actions">
              <a class="btn btn-sm btn-ghost" href="<?= site_url("admin/{$slug}/{$row['id']}/edit") ?>">Edit</a>
              <form method="post" action="<?= site_url("admin/{$slug}/{$row['id']}/delete") ?>" onsubmit="return confirm('Delete this <?= esc(strtolower($singular), 'js') ?>? This cannot be undone.');">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-sm btn-danger">Delete</button>
              </form>
            </td>
          </tr>
        <?php endforeach ?>
      </tbody>
    </table>
  </div>
<?php endif ?>
<?= $this->endSection() ?>
