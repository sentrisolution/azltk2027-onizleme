<?php
defined('ROOT') || exit;
/** @var array $reg @var array $answers */
?>
<div class="toolbar"><a class="btn btn--sm btn--ghost" href="<?= e(admin_url('registrations')) ?>"><?= icon('arrow-left') ?>Qeydiyyatlar</a></div>
<div class="edit-grid">
  <div class="panel msg-view">
    <dl>
      <dt>Qeydiyyat nömrəsi</dt><dd><b><?= e($reg['reg_no']) ?></b></dd>
      <?php foreach ($answers as $a): ?>
        <dt><?= e($a['label']) ?></dt>
        <dd><?php if ($a['value'] !== '' && filter_var($a['value'], FILTER_VALIDATE_EMAIL)): ?><a href="mailto:<?= e($a['value']) ?>"><?= e($a['value']) ?></a><?php else: ?><?= nl2br(e($a['value'])) ?><?php endif; ?></dd>
      <?php endforeach; ?>
      <dt>Tarix</dt><dd><?= e(date('d.m.Y H:i', strtotime($reg['created_at']))) ?></dd>
      <dt>IP</dt><dd><small><?= e($reg['ip']) ?></small></dd>
    </dl>
  </div>
  <form method="post" class="panel panel--side fields fields--side">
    <?= csrf_field() ?>
    <div class="fld"><label>Status</label>
      <select name="status"><?php foreach (REG_STATUSES as $k => $v): ?><option value="<?= e($k) ?>"<?= $reg['status'] === $k ? ' selected' : '' ?>><?= e($v) ?></option><?php endforeach; ?></select>
    </div>
    <div class="fld"><label>Admin qeydi (saytda görünmür)</label><textarea name="note" rows="5"><?= e($reg['note']) ?></textarea></div>
    <div class="btn-row"><button class="btn btn--primary" type="submit"><?= icon('check') ?>Yadda saxla</button></div>
  </form>
</div>
<form method="post" action="<?= e(admin_url('registrations')) ?>" style="margin-top:16px">
  <?= csrf_field() ?><input type="hidden" name="ids[]" value="<?= (int)$reg['id'] ?>">
  <button class="btn btn--ghost btn--danger-text" name="bulk" value="delete" data-confirm="Qeydiyyat birdəfəlik silinsin?"><?= icon('trash') ?>Qeydiyyatı sil</button>
</form>
