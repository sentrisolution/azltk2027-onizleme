<?php
defined('ROOT') || exit;
/** @var array $meta  Daxili səhifələrin yan paneli (admin: "Bloklar") */
$home = (bool)$meta['home'];
$btns = site_buttons($home);
if ($btns): ?>
<div class="side-btns">
  <?php foreach ($btns as $i => $b): ?>
    <a class="btn btn--block<?= $i ? ' btn--outline' : '' ?>" href="<?= e($b['href']) ?>"<?= link_attrs($b['href'], $b['new_tab']) ?>><?= e($b['title']) ?><?= icon('arrow-right', 'ic', 2) ?></a>
  <?php endforeach; ?>
</div>
<?php endif;
foreach (widgets_for($home) as $w):
    if ($w['type'] === 'button' || is_register_link($w['link'])) continue;
    $href = resolve_link($w['link']);
    switch ($w['type']):
        case 'countdown': ?>
<section class="sbox sbox--cd"><?= countdown_html(tr($w, 'title'), 'side') ?></section>
<?php break;
        case 'dates':
            $dates = important_dates();
            if (!$dates) break; ?>
<section class="sbox">
  <h3 class="sbox__title"><?= e(st('dates_title', L('Əhəmiyyətli tarixlər'))) ?></h3>
  <ul class="sdates">
    <?php foreach ($dates as $d): ?>
      <li><span class="sdates__cal"><b><?= e($d['day']) ?></b><small><?= e(mb_substr(tr($d, 'month'), 0, 3)) ?></small></span><span><?= e(preg_replace('/:\s*\d.*$/u', '', tr($d, 'text'))) ?></span></li>
    <?php endforeach; ?>
  </ul>
</section>
<?php break;
        case 'image': ?>
<section class="sbox sbox--img">
  <?php if ($href): ?><a href="<?= e($href) ?>"<?= link_attrs($href, $w['new_tab']) ?>><?php endif; ?>
  <?php if ($w['image']): ?><img src="<?= e(media_url($w['image'])) ?>" alt="" loading="lazy"><?php endif; ?>
  <span class="sbox__cap"><?= e(tr($w, 'title')) ?></span>
  <?php if ($href): ?></a><?php endif; ?>
</section>
<?php break;
        default: ?>
<section class="sbox">
  <?php if (tr($w, 'title')): ?><h3 class="sbox__title"><?= e(tr($w, 'title')) ?></h3><?php endif; ?>
  <div class="prose"><?= render_html(tr($w, 'content')) ?></div>
</section>
<?php endswitch;
endforeach;
