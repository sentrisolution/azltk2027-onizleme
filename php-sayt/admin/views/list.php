<?php
defined('ROOT') || exit;
/** @var string $e @var array $def @var array $rows @var int $total @var int $p @var int $pages @var string $q */
$fieldsByName = [];
foreach ($def['fields'] as $f) $fieldsByName[$f['name']] = $f;
$hasSort = isset($fieldsByName['sort']);
$hasStatus = isset($fieldsByName['status']);
?>
<div class="toolbar">
  <form class="search" method="get">
    <input type="hidden" name="r" value="list"><input type="hidden" name="e" value="<?= e($e) ?>">
    <?= icon('search') ?><input type="search" name="q" value="<?= e($q) ?>" placeholder="Axtar...">
  </form>
  <span class="muted"><?= $total ?> qeyd</span>
  <a class="btn btn--primary" href="<?= e(admin_url('edit', ['e' => $e])) ?>"><?= icon('plus') ?>Yeni əlavə et</a>
</div>

<form method="post" class="panel panel--flush">
  <?= csrf_field() ?>
  <div class="table-wrap">
  <table class="table">
    <thead>
      <tr>
        <th class="w-check"><input type="checkbox" class="js-check-all"></th>
        <?php foreach ($def['list'] as $c): ?><th><?= e(up($fieldsByName[$c]['label'] ?? $c, 'az')) ?></th><?php endforeach; ?>
        <th class="w-act"></th>
      </tr>
    </thead>
    <tbody>
      <?php if (!$rows): ?><tr><td colspan="<?= count($def['list']) + 2 ?>" class="empty">Heç nə tapılmadı.</td></tr><?php endif; ?>
      <?php foreach ($rows as $row): $editUrl = admin_url('edit', ['e' => $e, 'id' => $row['id']]); ?>
        <tr>
          <td><input type="checkbox" name="ids[]" value="<?= (int)$row['id'] ?>"></td>
          <?php foreach ($def['list'] as $i => $c): $f = $fieldsByName[$c]; ?>
            <td class="col-<?= e($f['type']) ?>">
              <?php if ($c === 'sort'): ?>
                <input class="sort-input" type="number" name="sort[<?= (int)$row['id'] ?>]" value="<?= (int)$row['sort'] ?>">
              <?php elseif ($i === 0 || ($i === 1 && in_array($def['list'][0], ['image', 'icon', 'photo', 'logo'], true))): ?>
                <a href="<?= e($editUrl) ?>" class="cell-link"><?= list_cell($f, $row) ?></a>
              <?php else: ?>
                <?= list_cell($f, $row) ?>
              <?php endif; ?>
            </td>
          <?php endforeach; ?>
          <td class="actions">
            <a class="icon-btn" href="<?= e($editUrl) ?>" title="Redaktə"><?= icon('edit') ?></a>
            <button class="icon-btn" type="submit" formaction="<?= e(admin_url('duplicate', ['e' => $e, 'id' => $row['id']])) ?>" title="Surətini çıxar"><?= icon('layers') ?></button>
            <button class="icon-btn icon-btn--danger" type="submit" formaction="<?= e(admin_url('delete', ['e' => $e, 'id' => $row['id']])) ?>" data-confirm="Silmək istədiyinizə əminsiniz?" title="Sil"><?= icon('trash') ?></button>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  </div>
  <div class="table-foot">
    <select name="bulk">
      <option value="">Seçilənlərlə...</option>
      <?php if ($hasStatus): ?><option value="on">Aktiv et</option><option value="off">Deaktiv et</option><?php endif; ?>
      <option value="delete">Sil</option>
    </select>
    <button class="btn btn--sm btn--line" type="submit" data-confirm-bulk>Tətbiq et</button>
    <?php if ($hasSort): ?><button class="btn btn--sm btn--line" type="submit">Sıralamanı saxla</button><?php endif; ?>
    <?php if ($pages > 1): ?>
      <div class="pager">
        <?php for ($i = 1; $i <= $pages; $i++): ?>
          <a class="<?= $i === $p ? 'is-active' : '' ?>" href="<?= e(admin_url('list', ['e' => $e, 'p' => $i, 'q' => $q])) ?>"><?= $i ?></a>
        <?php endfor; ?>
      </div>
    <?php endif; ?>
  </div>
</form>
