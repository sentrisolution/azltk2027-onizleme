<?php
defined('ROOT') || exit;
/** @var array $meta @var string $content */
$siteName = st('site_name', 'AZLTK & LAB EXPO 2027');
$docTitle = $meta['home'] ? $siteName : ($meta['title'] . ' | ' . $siteName);
$logo = st('logo');
$menu = menu_tree();
$current = $meta['current'] ?: ($meta['home'] ? '@home' : '');
$og = st('og_image') ?: $logo;
$social = array_filter(['facebook' => setting('facebook'), 'linkedin' => setting('linkedin'), 'instagram' => setting('instagram'), 'twitter' => setting('twitter'), 'youtube' => setting('youtube')]);
$cta = site_buttons()[0] ?? null;
?><!doctype html>
<html lang="<?= e(lang()) ?>">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($docTitle) ?></title>
<?php if ($meta['desc']): ?><meta name="description" content="<?= e(str_limit($meta['desc'], 170)) ?>"><?php endif; ?>
<meta property="og:title" content="<?= e($docTitle) ?>">
<?php if ($og): ?><meta property="og:image" content="<?= e(site_url(ltrim(media_url($og), '/'))) ?>"><?php endif; ?>
<meta name="theme-color" content="#083f63">
<?php foreach (['az' => '', 'en' => 'en/'] as $hl => $hp): ?><link rel="alternate" hreflang="<?= $hl ?>" href="<?= e(site_url($hp . trim((string)($GLOBALS['PATH'] ?? ''), '/'))) ?>">
<?php endforeach; ?>
<?php if ($fav = setting('favicon')): ?><link rel="icon" type="image/png" href="<?= e(media_url($fav)) ?>"><?php endif; ?><?php if ($ati = setting('apple_touch_icon')): ?><link rel="apple-touch-icon" href="<?= e(media_url($ati)) ?>"><?php endif; ?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= e(asset('css/site.css')) ?>">
<?= setting('head_code') ?>
</head>
<body class="<?= $meta['home'] ? 'is-home' : 'is-inner' ?>">

<header class="hdr" data-hdr>
  <div class="wrap hdr__in">
    <a class="hdr__logo" href="<?= e(url()) ?>"><?php if ($logo): ?><img src="<?= e(media_url($logo)) ?>" alt="<?= e($siteName) ?>"><?php else: ?><b><?= e($siteName) ?></b><?php endif; ?></a>

    <nav class="nav" aria-label="<?= e(L('Əsas menyu')) ?>" data-nav>
      <ul class="menu">
        <?php foreach ($menu as $m): $act = menu_is_active($m, $current); ?>
          <li class="<?= $m['children'] ? 'has-sub' : '' ?><?= $act ? ' is-active' : '' ?>">
            <a href="<?= e($m['href']) ?>"<?= link_attrs($m['href'], $m['new_tab']) ?>><?= e($m['title']) ?><?php if ($m['children']): ?><?= icon('chevron-down', 'ic menu__caret', 2) ?><?php endif; ?></a>
            <?php if ($m['children']): ?>
              <button class="menu__toggle" type="button" aria-label="<?= e(L('Alt menyu')) ?>" data-subtoggle><?= icon('chevron-down', 'ic', 2) ?></button>
              <ul class="menu__sub">
                <?php foreach ($m['children'] as $c): ?>
                  <li class="<?= $current !== '' && $c['link'] === $current ? 'is-active' : '' ?>"><a href="<?= e($c['href']) ?>"<?= link_attrs($c['href'], $c['new_tab']) ?>><?= e($c['title']) ?></a></li>
                <?php endforeach; ?>
              </ul>
            <?php endif; ?>
          </li>
        <?php endforeach; ?>
      </ul>
      <?php if ($cta): ?>
        <a class="btn btn--sm nav__cta-m" href="<?= e($cta['href']) ?>"<?= link_attrs($cta['href'], $cta['new_tab']) ?>><?= e($cta['title']) ?></a>
      <?php endif; ?>
    </nav>

    <div class="hdr__end">
      <nav class="langs" aria-label="<?= e(L('Dil')) ?>"><a class="<?= is_en() ? '' : 'is-active' ?>" href="<?= e(switch_url('az')) ?>" hreflang="az">AZ</a><a class="<?= is_en() ? 'is-active' : '' ?>" href="<?= e(switch_url('en')) ?>" hreflang="en">EN</a></nav>
      <?php if ($cta): ?>
        <a class="btn btn--sm hdr__cta" href="<?= e($cta['href']) ?>"<?= link_attrs($cta['href'], $cta['new_tab']) ?>><?= e($cta['title']) ?><?= icon('arrow-right', 'ic', 2) ?></a>
      <?php endif; ?>
      <button class="hdr__burger" type="button" aria-label="<?= e(L('Menyu')) ?>" aria-expanded="false" data-burger><span></span><span></span></button>
    </div>
  </div>
</header>

<?php if (!$meta['home']): ?>
<section class="phead">
  <div class="wrap">
    <nav class="crumbs" aria-label="<?= e(L('Naviqasiya')) ?>"><a href="<?= e(url()) ?>"><?= e(L('Ana səhifə')) ?></a><?= icon('chevron-right', 'ic', 2) ?><span><?= e($meta['title']) ?></span></nav>
    <h1 class="phead__title"><?= e($meta['title']) ?></h1>
  </div>
</section>
<?php endif; ?>

<main class="main"><?= $content ?></main>

<footer class="foot">
  <div class="wrap foot__cols">
    <div class="foot__col foot__col--about">
      <?php if ($t = st('footer_about_title')): ?><h4><?= e($t) ?></h4><?php endif; ?>
      <div class="foot__text"><?= render_html(st('footer_about')) ?></div>
      <?php if ($social): ?>
      <div class="foot__social">
        <?php foreach ($social as $net => $href): ?><a href="<?= e($href) ?>" target="_blank" rel="noopener" aria-label="<?= e(ucfirst($net)) ?>"><?= icon($net === 'twitter' ? 'x-twitter' : $net) ?></a><?php endforeach; ?>
      </div>
      <?php endif; ?>
    </div>
    <div class="foot__col">
      <?php if ($t = st('footer_links_title')): ?><h4><?= e($t) ?></h4><?php endif; ?>
      <ul class="foot__links">
        <?php foreach (footer_links() as $fl): ?><li><a href="<?= e($fl['href']) ?>"<?= link_attrs($fl['href']) ?>><?= e($fl['title']) ?></a></li><?php endforeach; ?>
      </ul>
    </div>
    <div class="foot__col">
      <?php if ($t = st('footer_contact_title')): ?><h4><?= e($t) ?></h4><?php endif; ?>
      <div class="foot__text"><?= render_html(st('footer_contact')) ?></div>
    </div>
  </div>
  <div class="foot__bottom">
    <div class="wrap foot__bottom-in">
      <span>&copy; <?= e(st('copyright', $siteName . '. ' . L('Bütün hüquqlar qorunur'))) ?></span>
      <span class="sby">website by <a href="https://sentri.az/" target="_blank" rel="noopener"><i aria-hidden="true"></i>Sentri</a></span>
    </div>
  </div>
</footer>

<div class="lb" data-lb hidden>
  <button class="lb__close" type="button" aria-label="<?= e(L('Bağla')) ?>" data-lb-close><?= icon('x', 'ic', 2) ?></button>
  <button class="lb__nav lb__nav--prev" type="button" aria-label="<?= e(L('Əvvəlki')) ?>" data-lb-prev><?= icon('arrow-left', 'ic', 2) ?></button>
  <img alt="" data-lb-img>
  <button class="lb__nav lb__nav--next" type="button" aria-label="<?= e(L('Növbəti')) ?>" data-lb-next><?= icon('arrow-right', 'ic', 2) ?></button>
</div>

<script src="<?= e(asset('js/site.js')) ?>" defer></script>
<?= setting('body_code') ?>
</body>
</html>
