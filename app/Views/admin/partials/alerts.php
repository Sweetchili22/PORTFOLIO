<?php if ($msg = session()->getFlashdata('success')): ?>
  <div class="alert alert-success" role="status"><?= esc($msg) ?></div>
<?php endif ?>
<?php if ($msg = session()->getFlashdata('error')): ?>
  <div class="alert alert-error" role="alert"><?= esc($msg) ?></div>
<?php endif ?>
<?php if ($errors = session()->getFlashdata('errors')): ?>
  <div class="alert alert-error" role="alert">
    <strong>Please fix the following:</strong>
    <ul><?php foreach ((array) $errors as $e): ?><li><?= esc($e) ?></li><?php endforeach ?></ul>
  </div>
<?php endif ?>
