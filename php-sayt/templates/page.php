<?php
defined('ROOT') || exit;
/** @var array $page @var array $meta */
$heading = trim(tr($page, 'heading'));
$showHeading = (bool)$page['show_title'] && $heading !== '' && $heading !== tr($page, 'title');
$side = (bool)($meta['sidebar'] ?? true);
?>
<div class="wrap pg<?= $side ? '' : ' pg--full' ?>">
  <article class="pg__main">
    <?php if ($showHeading): ?><h2 class="pg__heading"><?= e($heading) ?></h2><?php endif; ?>
    <div class="prose prose--page"><?= render_html(tr($page, 'content')) ?></div>
  </article>
  <?php if ($side): ?><aside class="pg__side"><?php require ROOT . '/templates/sidebar.php'; ?></aside><?php endif; ?>
</div>
