<?php
defined('ROOT') || exit;
/** @var string $title @var string $view @var string $r */
$me = admin_user();
$navGroups = ['content' => 'Məzmun', 'home' => 'Ana səhifə və bloklar', 'site' => 'Sayt'];
$curE = $_GET['e'] ?? '';
?><!doctype html>
<html lang="az">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<meta name="csrf" content="<?= e(csrf_token()) ?>">
<title><?= e($title) ?> | Admin panel</title>
<?php if ($fav = setting('favicon')): ?><link rel="icon" href="<?= e(media_url($fav)) ?>"><?php endif; ?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/jodit@3.24.9/build/jodit.min.css">
<link rel="stylesheet" href="<?= base_path() ?>/admin/assets/admin.css?v=<?= filemtime(__DIR__ . '/../assets/admin.css') ?>">
</head>
<body>
<div class="app">
  <aside class="side" id="side">
    <a class="side__brand" href="<?= e(admin_url()) ?>">
      <img src="<?= e(media_url(setting('logo', false, 'uploads/kohne/logo-1.png'))) ?>" alt="">
    </a>
    <nav class="side__nav">
      <a class="<?= $r === 'dashboard' ? 'is-active' : '' ?>" href="<?= e(admin_url()) ?>"><?= icon('grid') ?>İdarə paneli</a>
      <?php foreach ($navGroups as $gk => $gl): ?>
        <div class="side__group"><?= e(up($gl, 'az')) ?></div>
        <?php foreach (entities() as $ek => $ed): if ($ed['group'] !== $gk) continue; ?>
          <a class="<?= $curE === $ek ? 'is-active' : '' ?>" href="<?= e(admin_url('list', ['e' => $ek])) ?>"><?= icon($ed['icon']) ?><?= e($ed['label']) ?></a>
        <?php endforeach; ?>
        <?php if ($gk === 'site'): ?>
          <a class="<?= $r === 'settings' ? 'is-active' : '' ?>" href="<?= e(admin_url('settings')) ?>"><?= icon('settings') ?>Parametrlər</a>
          <a class="<?= $r === 'media' ? 'is-active' : '' ?>" href="<?= e(admin_url('media')) ?>"><?= icon('folder') ?>Media</a>
          <a class="<?= $r === 'users' ? 'is-active' : '' ?>" href="<?= e(admin_url('users')) ?>"><?= icon('key') ?>İstifadəçilər</a>
        <?php endif; ?>
      <?php endforeach; ?>
    </nav>
  </aside>
  <div class="main">
    <header class="top">
      <button class="top__burger" type="button" onclick="document.getElementById('side').classList.toggle('is-open')" aria-label="Menyu"><?= icon('menu') ?></button>
      <h1><?= e($title) ?></h1>
      <div class="top__right">
        <a class="btn btn--sm btn--line" href="<?= e(base_path() . '/') ?>" target="_blank"><?= icon('external') ?><span class="hide-sm">Sayta bax</span></a>
        <span class="top__user hide-sm"><?= icon('user') ?><?= e($me['name']) ?></span>
        <form method="post" action="<?= e(admin_url('logout')) ?>"><?= csrf_field() ?><button class="btn btn--sm btn--ghost" type="submit" title="Çıxış"><?= icon('logout') ?></button></form>
      </div>
    </header>
    <div class="content">
      <?php foreach (flash() as [$ft, $fm]): ?>
        <div class="alert alert--<?= e($ft) ?>"><?= e($fm) ?></div>
      <?php endforeach; ?>
      <?php require __DIR__ . '/' . $view . '.php'; ?>
    </div>
  </div>
</div>

<dialog class="media-modal" id="mediaModal">
  <div class="media-modal__head">
    <b>Media kitabxanası</b>
    <input type="search" placeholder="Axtar..." id="mediaSearch">
    <button type="button" class="btn btn--sm btn--ghost" onclick="this.closest('dialog').close()"><?= icon('x') ?></button>
  </div>
  <div class="media-modal__grid" id="mediaGrid"></div>
</dialog>

<script>window.ADMIN = { base: <?= json_encode(base_path()) ?>, upload: <?= json_encode(admin_url('upload')) ?>, media: <?= json_encode(admin_url('media_json')) ?>, csrf: <?= json_encode(csrf_token()) ?> };</script>
<script src="https://cdn.jsdelivr.net/npm/jodit@3.24.9/build/jodit.min.js"></script>
<script src="<?= base_path() ?>/admin/assets/admin.js?v=<?= filemtime(__DIR__ . '/../assets/admin.js') ?>"></script>
</body>
</html>
