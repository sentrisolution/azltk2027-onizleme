<?php
defined('ROOT') || exit;
/** @var array $counts */
?>
<div class="cards">
  <a class="stat-card stat-card--accent" href="<?= e(admin_url('list', ['e' => 'pages'])) ?>"><?= icon('doc') ?><div><b><?= $counts['pages'] ?></b><span>Aktiv səhifə</span></div></a>
  <a class="stat-card" href="<?= e(admin_url('list', ['e' => 'slides'])) ?>"><?= icon('image') ?><div><b><?= $counts['slides'] ?></b><span>Poster</span></div></a>
  <a class="stat-card" href="<?= e(admin_url('list', ['e' => 'widgets'])) ?>"><?= icon('layers') ?><div><b><?= $counts['widgets'] ?></b><span>Blok</span></div></a>
  <a class="stat-card" href="<?= e(admin_url('list', ['e' => 'dates'])) ?>"><?= icon('calendar') ?><div><b><?= $counts['dates'] ?></b><span>Əhəmiyyətli tarix</span></div></a>
</div>

<section class="panel">
  <div class="panel__head"><h2>Tez keçidlər</h2><a href="<?= e(url()) ?>" target="_blank" rel="noopener">Sayta bax &rarr;</a></div>
  <div class="quick">
    <a href="<?= e(admin_url('list', ['e' => 'pages'])) ?>"><?= icon('doc') ?>Səhifələr</a>
    <a href="<?= e(admin_url('list', ['e' => 'menu_items'])) ?>"><?= icon('menu') ?>Menyu</a>
    <a href="<?= e(admin_url('list', ['e' => 'slides'])) ?>"><?= icon('image') ?>Posterlər</a>
    <a href="<?= e(admin_url('list', ['e' => 'widgets'])) ?>"><?= icon('layers') ?>Bloklar</a>
    <a href="<?= e(admin_url('list', ['e' => 'dates'])) ?>"><?= icon('calendar') ?>Tarixlər</a>
    <a href="<?= e(admin_url('settings')) ?>"><?= icon('settings') ?>Parametrlər</a>
  </div>
</section>
