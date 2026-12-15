<?php
defined('ROOT') || exit;
/** @var array $rows @var int $total @var int $p @var int $pages @var string $q */
?>
<div class="toolbar">
  <form class="search" method="get"><input type="hidden" name="r" value="media"><?= icon('search') ?><input type="search" name="q" value="<?= e($q) ?>" placeholder="Fayl adı..."></form>
  <span class="muted"><?= $total ?> fayl</span>
  <form method="post" enctype="multipart/form-data" class="upload-inline">
    <?= csrf_field() ?>
    <label class="btn btn--primary"><?= icon('upload') ?>Fayl yüklə<input type="file" name="files[]" multiple hidden onchange="this.form.submit()"></label>
  </form>
</div>
<div class="media-grid">
  <?php foreach ($rows as $m): $isImg = preg_match('/\.(jpe?g|png|gif|webp|svg|ico)$/i', $m['path']); ?>
    <div class="media-item">
      <a href="<?= e(media_url($m['path'])) ?>" target="_blank" class="media-item__thumb"><?= $isImg ? '<img src="' . e(media_url($m['path'])) . '" alt="" loading="lazy">' : icon('file') ?></a>
      <div class="media-item__meta">
        <small title="<?= e($m['path']) ?>"><?= e(basename($m['path'])) ?></small>
        <div>
          <button type="button" class="icon-btn js-copy" data-copy="<?= e($m['path']) ?>" title="Yolu kopyala"><?= icon('doc') ?></button>
          <form method="post"><?= csrf_field() ?><button class="icon-btn icon-btn--danger" name="delete" value="<?= (int)$m['id'] ?>" data-confirm="Fayl birdəfəlik silinsin? Saytda istifadə olunursa, şəkil görünməyəcək."><?= icon('trash') ?></button></form>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
</div>
<?php if ($pages > 1): ?><div class="pager pager--center"><?php for ($i = 1; $i <= $pages; $i++): ?><a class="<?= $i === $p ? 'is-active' : '' ?>" href="<?= e(admin_url('media', ['p' => $i, 'q' => $q])) ?>"><?= $i ?></a><?php endfor; ?></div><?php endif; ?>
