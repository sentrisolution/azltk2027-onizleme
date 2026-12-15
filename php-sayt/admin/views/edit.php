<?php
defined('ROOT') || exit;
/** @var string $e @var array $def @var array $row @var int $id */
$hasI18n = (bool)array_filter($def['fields'], fn($f) => !empty($f['i18n']) || !empty($f['lang']));
$main = array_filter($def['fields'], fn($f) => ($f['tab'] ?? '') !== 'seo' && !in_array($f['name'], ['sort', 'status', 'featured', 'published_at', 'category_id', 'template', 'views', 'new_tab', 'parent_id', 'album'], true));
$side = array_filter($def['fields'], fn($f) => in_array($f['name'], ['status', 'featured', 'published_at', 'category_id', 'template', 'sort', 'views', 'new_tab', 'parent_id', 'album'], true));
$seo = array_filter($def['fields'], fn($f) => ($f['tab'] ?? '') === 'seo');
$viewUrl = '';
if ($id && $e === 'pages') $viewUrl = page_url($row);
?>
<form method="post" enctype="multipart/form-data" class="edit-form" id="editForm">
  <?= csrf_field() ?>
  <div class="edit-head">
    <a class="btn btn--sm btn--ghost" href="<?= e(admin_url('list', ['e' => $e])) ?>"><?= icon('arrow-left') ?>Siyahıya qayıt</a>
    <?php if ($hasI18n): ?>
    <div class="lang-tabs" role="tablist">
      <?php foreach (LANGS as $l => $n): ?><button type="button" data-lang-tab="<?= $l ?>" class="<?= $l === DEFAULT_LANG ? 'is-active' : '' ?>"><?= strtoupper($l) ?> <small><?= e($n) ?></small></button><?php endforeach; ?>
      <button type="button" data-lang-tab="all" title="Bütün dilləri göstər">Hamısı</button>
    </div>
    <?php endif; ?>
    <?php if ($viewUrl): ?><a class="btn btn--sm btn--line" href="<?= e($viewUrl) ?>" target="_blank"><?= icon('external') ?>Saytda bax</a><?php endif; ?>
  </div>

  <div class="edit-grid<?= $side ? '' : ' edit-grid--single' ?>">
    <div class="panel">
      <div class="fields"><?php foreach ($main as $f) echo render_field($f, $row); ?></div>
      <?php if ($seo): ?>
        <details class="seo-box">
          <summary><?= icon('search') ?>SEO parametrləri</summary>
          <div class="fields"><?php foreach ($seo as $f) echo render_field($f, $row); ?></div>
        </details>
      <?php endif; ?>
    </div>
    <?php if ($side): ?>
    <div class="panel panel--side">
      <div class="fields fields--side"><?php foreach ($side as $f) echo render_field($f, $row); ?></div>
      <?php if ($id && !empty($row['updated_at'])): ?><p class="muted small">Son dəyişiklik: <?= e(date('d.m.Y H:i', strtotime($row['updated_at']))) ?></p><?php endif; ?>
    </div>
    <?php endif; ?>
  </div>

  <div class="savebar">
    <button class="btn btn--primary" type="submit" name="save"><?= icon('check') ?>Yadda saxla</button>
    <button class="btn btn--line" type="submit" name="save_close">Saxla və bağla</button>
    <button class="btn btn--line hide-sm" type="submit" name="save_new">Saxla və yenisini əlavə et</button>
    <?php if ($id): ?>
      <button class="btn btn--ghost btn--danger-text" type="submit" formaction="<?= e(admin_url('delete', ['e' => $e, 'id' => $id])) ?>" formnovalidate data-confirm="Silmək istədiyinizə əminsiniz?"><?= icon('trash') ?>Sil</button>
    <?php endif; ?>
  </div>
</form>
