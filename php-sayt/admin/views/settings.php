<?php
defined('ROOT') || exit;
/** @var array $groups @var array $values */
?>
<form method="post" enctype="multipart/form-data" class="edit-form">
  <?= csrf_field() ?>
  <input type="hidden" name="_tab" id="settingsTab" value="general">
  <div class="edit-head">
    <div class="tabs" role="tablist">
      <?php $first = true; foreach ($groups as $gk => $g): ?><button type="button" data-tab="<?= e($gk) ?>" class="<?= $first ? 'is-active' : '' ?>"><?= e($g['label']) ?></button><?php $first = false; endforeach; ?>
    </div>
  </div>
  <?php $first = true; foreach ($groups as $gk => $g): ?>
    <div class="panel tab-pane<?= $first ? ' is-active' : '' ?>" data-pane="<?= e($gk) ?>">
      <div class="fields"><?php foreach ($g['fields'] as $f) echo render_field($f, $values); ?></div>
    </div>
  <?php $first = false; endforeach; ?>
  <div class="savebar"><button class="btn btn--primary" type="submit"><?= icon('check') ?>Yadda saxla</button></div>
</form>
