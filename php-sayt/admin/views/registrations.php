<?php
defined('ROOT') || exit;
/** @var array $rows @var int $total @var int $p @var int $pages @var string $q @var string $st @var string $fk @var string $fv @var array $filterFields @var array $listFields */
$qs = array_filter(['q' => $q, 'st' => $st, 'fk' => $fk, 'fv' => $fv], 'strlen');
?>
<form class="toolbar reg-filter" method="get">
  <input type="hidden" name="r" value="registrations">
  <div class="search"><?= icon('search') ?><input type="search" name="q" value="<?= e($q) ?>" placeholder="Ad, e-poçt, telefon, nömrə..."></div>
  <select name="st" onchange="this.form.submit()">
    <option value="">Bütün statuslar</option>
    <?php foreach (REG_STATUSES as $k => $v): ?><option value="<?= e($k) ?>"<?= $st === $k ? ' selected' : '' ?>><?= e($v) ?></option><?php endforeach; ?>
  </select>
  <?php if ($filterFields): ?>
  <select name="fv" onchange="this.form.fk.value=this.options[this.selectedIndex].dataset.fk||'';this.form.submit()">
    <option value="">Seçimə görə filtr</option>
    <?php foreach ($filterFields as $f): ?>
      <optgroup label="<?= e($f['label']) ?>">
        <?php foreach (lines_to_array($f['options']) as $o): ?><option data-fk="<?= e($f['name']) ?>" value="<?= e($o) ?>"<?= $fk === $f['name'] && $fv === $o ? ' selected' : '' ?>><?= e($o) ?></option><?php endforeach; ?>
      </optgroup>
    <?php endforeach; ?>
  </select>
  <input type="hidden" name="fk" value="<?= e($fk) ?>">
  <?php endif; ?>
  <?php if ($qs): ?><a class="btn btn--sm btn--ghost" href="<?= e(admin_url('registrations')) ?>">Filtri sıfırla</a><?php endif; ?>
  <span class="muted"><?= $total ?> qeydiyyat</span>
  <a class="btn btn--line" href="<?= e(admin_url('registrations', $qs + ['export' => 1])) ?>"><?= icon('download') ?>Excel (CSV) yüklə</a>
</form>

<form method="post" class="panel panel--flush">
  <?= csrf_field() ?>
  <div class="table-wrap">
  <table class="table">
    <thead><tr>
      <th class="w-check"><input type="checkbox" class="js-check-all"></th><th>NÖMRƏ</th><th>AD SOYAD</th><th>ƏLAQƏ</th>
      <?php foreach ($listFields as $lf): ?><th><?= e(up($lf['label'])) ?></th><?php endforeach; ?>
      <th>STATUS</th><th>TARİX</th>
    </tr></thead>
    <tbody>
      <?php if (!$rows): ?><tr><td colspan="<?= 6 + count($listFields) ?>" class="empty">Qeydiyyat tapılmadı.</td></tr><?php endif; ?>
      <?php foreach ($rows as $m): $u = admin_url('registration', ['id' => $m['id']]); $d = json_decode((string)$m['data'], true) ?: []; ?>
        <tr class="<?= $m['status'] === 'new' ? 'is-unread' : '' ?>">
          <td><input type="checkbox" name="ids[]" value="<?= (int)$m['id'] ?>"></td>
          <td class="nowrap"><a class="cell-link" href="<?= e($u) ?>"><?= e($m['reg_no']) ?></a></td>
          <td><a href="<?= e($u) ?>"><b><?= e($m['name']) ?></b></a></td>
          <td><?= e($m['phone']) ?><br><small class="muted"><?= e($m['email']) ?></small></td>
          <?php foreach ($listFields as $lf): $v = $d[$lf['name']] ?? ''; ?><td><small><?= e(is_array($v) ? implode(', ', $v) : $v) ?></small></td><?php endforeach; ?>
          <td><span class="badge badge--st-<?= e($m['status']) ?>"><?= e(REG_STATUSES[$m['status']] ?? $m['status']) ?></span></td>
          <td class="nowrap"><?= e(date('d.m.Y H:i', strtotime($m['created_at']))) ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  </div>
  <div class="table-foot">
    <select name="bulk">
      <option value="">Seçilənlərlə...</option>
      <?php foreach (REG_STATUSES as $k => $v): ?><option value="<?= e($k) ?>">Status: <?= e($v) ?></option><?php endforeach; ?>
      <option value="delete">Sil</option>
    </select>
    <button class="btn btn--sm btn--line" type="submit" data-confirm-bulk>Tətbiq et</button>
    <?php if ($pages > 1): ?><div class="pager"><?php for ($i = 1; $i <= $pages; $i++): ?><a class="<?= $i === $p ? 'is-active' : '' ?>" href="<?= e(admin_url('registrations', $qs + ['p' => $i])) ?>"><?= $i ?></a><?php endfor; ?></div><?php endif; ?>
  </div>
</form>
