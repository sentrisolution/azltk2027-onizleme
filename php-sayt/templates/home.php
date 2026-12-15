<?php
defined('ROOT') || exit;
$siteName = st('site_name', 'AZLTK & LAB EXPO 2027');
$slides = DB::all('SELECT * FROM slides WHERE status = 1 ORDER BY sort, id');
$home = DB::row("SELECT * FROM pages WHERE slug = 'devet' AND status = 1");
$homeId = (int)setting('home_page_id');
if ($homeId) $home = DB::row('SELECT * FROM pages WHERE id = ? AND status = 1', [$homeId]) ?: $home;
$widgets = widgets_for(true);
$types = array_column($widgets, 'type');
$buttons = site_buttons(true);
$dates = in_array('dates', $types, true) ? important_dates() : [];
$datesTitle = '';
$cdTitle = L('Konqresə qalan müddət');
foreach ($widgets as $w) {
    if ($w['type'] === 'dates') $datesTitle = trim(preg_replace('/\s+/', ' ', tr($w, 'title')));
    if ($w['type'] === 'countdown' && trim(tr($w, 'title')) !== '') $cdTitle = tr($w, 'title');
}
$datesTitle = st('dates_title') ?: ($datesTitle ? mb_convert_case(mb_strtolower(strtr($datesTitle, ['İ' => 'i', 'I' => 'ı'])), MB_CASE_TITLE) : L('Əhəmiyyətli tarixlər'));
$cards = array_values(array_filter($widgets, fn($w) => in_array($w['type'], ['image', 'html'], true) && !is_register_link($w['link'])));
$excerpt = $home ? page_excerpt(tr($home, 'content')) : null;
$aboutImg = setting('about_image');
?>

<?php $heroImgs = array_values(array_filter([setting('hero_image_1'), setting('hero_image_2'), setting('hero_image_3')])); ?>
<section class="hero<?= $heroImgs ? ' hero--photo' : '' ?>">
  <?php if ($heroImgs): ?>
  <div class="hero__bg" data-hero-bg aria-hidden="true">
    <?php foreach ($heroImgs as $i => $img): ?><img class="<?= $i ? '' : 'is-active' ?>" src="<?= e(media_url($img)) ?>" alt=""<?= $i ? ' loading="lazy"' : '' ?>><?php endforeach; ?>
  </div>
  <?php if ($c = st('hero_credit')): ?><p class="hero__credit"><?= e($c) ?></p><?php endif; ?>
  <?php endif; ?>
  <div class="wrap hero__in">
    <div class="hero__text">
      <p class="hero__eyebrow"><?= e(st('hero_eyebrow', 'Beşinci Beynəlxalq Azərbaycan Laborator Tibb Konqresi')) ?></p>
      <h1 class="hero__title"><?= e(st('hero_title', $siteName)) ?></h1>
      <ul class="hero__meta">
        <?php if ($t = st('event_dates_text')): ?><li><?= icon('calendar') ?><?= e($t) ?></li><?php endif; ?>
        <?php if ($t = st('event_venue')): ?><li><?= icon('pin') ?><?= e($t) ?></li><?php endif; ?>
      </ul>
      <?php if ($t = st('hero_note')): ?><p class="hero__note"><?= nl2br(e($t)) ?></p><?php endif; ?>
      <?php if ($buttons): ?>
      <div class="hero__btns">
        <?php foreach ($buttons as $i => $b): ?>
          <a class="btn<?= $i ? ' btn--ghost' : ' btn--light' ?>" href="<?= e($b['href']) ?>"<?= link_attrs($b['href'], $b['new_tab']) ?>><?= e($b['title']) ?><?= icon('arrow-right', 'ic', 2) ?></a>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>
    </div>
    <?php if (in_array('countdown', $types, true)): ?>
    <div class="hero__cd"><?= countdown_html($cdTitle, 'hero') ?></div>
    <?php endif; ?>
  </div>
</section>

<?php if ($dates): ?>
<section class="sec sec--dates">
  <div class="wrap">
    <div class="sec__head"><h2 class="sec__title"><?= e($datesTitle) ?></h2></div>
    <ol class="dates">
      <?php foreach ($dates as $i => $d): ?>
        <li class="dates__item">
          <span class="dates__step"><?= $i + 1 ?></span>
          <span class="dates__day"><?= e($d['day']) ?> <small><?= e(is_en() ? tr($d, 'month') : mb_strtolower(strtr($d['month'], ['İ' => 'i', 'I' => 'ı']))) ?></small></span>
          <span class="dates__text"><?= e(preg_replace('/:\s*\d.*$/u', '', tr($d, 'text'))) ?></span>
        </li>
      <?php endforeach; ?>
    </ol>
  </div>
</section>
<?php endif; ?>

<?php if ($home && $excerpt): ?>
<section class="sec">
  <div class="wrap welcome">
    <?php if ($excerpt['image']): ?>
      <figure class="welcome__photo">
        <img src="<?= e(render_html($excerpt['image'])) ?>" alt="<?= e(st('welcome_sign_name')) ?>" loading="lazy">
      </figure>
    <?php endif; ?>
    <div class="welcome__body">
      <p class="kicker"><?= e(tr($home, 'title')) ?></p>
      <h2 class="sec__title"><?= e(tr($home, 'heading') ?: L('Hörmətli həmkarlar!')) ?></h2>
      <div class="prose"><?= render_html($excerpt['html']) ?></div>
      <div class="welcome__foot">
        <?php if ($n = st('welcome_sign_name')): ?>
          <p class="welcome__sign"><b><?= e($n) ?></b><span><?= e(st('welcome_sign_role')) ?></span></p>
        <?php endif; ?>
        <a class="link-arrow" href="<?= e(url($home['slug'])) ?>"><?= e(L('Məktubu tam oxu')) ?><?= icon('arrow-right', 'ic', 2) ?></a>
      </div>
    </div>
  </div>
</section>
<?php endif; ?>

<section class="sec sec--soft">
  <div class="wrap about">
    <div class="about__body">
      <p class="kicker"><?= e(L('Konqres haqqında')) ?></p>
      <h2 class="sec__title"><?= e(st('about_title')) ?></h2>
      <div class="prose"><?= render_html(st('about_text')) ?></div>
      <ul class="facts">
        <?php foreach (lines_to_array(st('about_facts')) as $line): $p = array_map('trim', explode('|', $line, 2)); ?>
          <li><b><?= e($p[0]) ?></b><span><?= e($p[1] ?? '') ?></span></li>
        <?php endforeach; ?>
      </ul>
    </div>
    <?php if ($aboutImg): ?>
    <figure class="about__photo">
      <img src="<?= e(media_url($aboutImg)) ?>" alt="<?= e(st('about_image_caption')) ?>" loading="lazy">
      <?php if ($c = st('about_image_caption')): ?><figcaption><?= e($c) ?></figcaption><?php endif; ?>
    </figure>
    <?php endif; ?>
  </div>
</section>

<?php if ($slides): ?>
<section class="sec">
  <div class="wrap">
    <div class="sec__head">
      <h2 class="sec__title"><?= e(st('slides_title', L('Elmi proqramdan'))) ?></h2>
      <p class="sec__lead"><?= e(L('Konqres çərçivəsində keçiriləcək simpozium və kurslar. Böyütmək üçün üzərinə klikləyin.')) ?></p>
    </div>
    <div class="posters" data-gallery>
      <?php foreach ($slides as $s): $href = resolve_link($s['link']); ?>
        <?php if ($href): ?>
          <a class="poster" href="<?= e($href) ?>"<?= link_attrs($href) ?>><img src="<?= e(media_url($s['image'])) ?>" alt="<?= e(tr($s, 'title')) ?>" loading="lazy"></a>
        <?php else: ?>
          <button class="poster" type="button" data-lb-src="<?= e(media_url($s['image'])) ?>"><img src="<?= e(media_url($s['image'])) ?>" alt="<?= e(tr($s, 'title')) ?>" loading="lazy"></button>
        <?php endif; ?>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php if ($cards): ?>
<section class="sec sec--soft">
  <div class="wrap">
    <div class="sec__head"><h2 class="sec__title"><?= e(st('cards_title', L('Faydalı materiallar'))) ?></h2></div>
    <div class="cards">
      <?php foreach ($cards as $w): $href = resolve_link($w['link']); $tag = $href ? 'a' : 'div'; ?>
        <<?= $tag ?> class="card"<?= $href ? ' href="' . e($href) . '"' . link_attrs($href, $w['new_tab']) : '' ?>>
          <?php if ($w['type'] === 'image' && $w['image']): ?>
            <span class="card__img"><img src="<?= e(media_url($w['image'])) ?>" alt="" loading="lazy"></span>
          <?php endif; ?>
          <span class="card__body">
            <span class="card__title"><?= e(tr($w, 'title')) ?></span>
            <?php if ($w['type'] === 'html' && tr($w, 'content')): ?><span class="card__text prose"><?= render_html(tr($w, 'content')) ?></span><?php endif; ?>
            <?php if ($href): ?><span class="card__more"><?= e(L(is_external($href) ? 'Keçid' : 'Ətraflı')) ?><?= icon(is_external($href) ? 'external' : 'arrow-right', 'ic', 2) ?></span><?php endif; ?>
          </span>
        </<?= $tag ?>>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>
