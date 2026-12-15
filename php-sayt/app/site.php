<?php
/**
 * Saytın ön hissəsi üçün funksiyalar: şablon render, menyu, sağ panel.
 */
defined('ROOT') || exit;

/** Şablonu layout daxilində göstərib dayandırır */
function render(string $tpl, array $meta = [], array $vars = []): void
{
    $meta += ['title' => '', 'desc' => '', 'home' => false, 'current' => ''];
    extract($vars, EXTR_SKIP);
    $page = $meta['page'] ?? null;
    ob_start();
    require ROOT . '/templates/' . $tpl . '.php';
    $content = ob_get_clean();
    require ROOT . '/templates/layout.php';
    exit;
}

/** Aktiv menyu ağacı */
function menu_tree(): array
{
    $rows = DB::all('SELECT * FROM menu_items WHERE status = 1 ORDER BY sort, id');
    $tree = [];
    $children = [];
    foreach ($rows as $r) {
        $r['href'] = resolve_link($r['link']) ?: '#';
        $r['title'] = tr($r, 'title');
        if ((int)$r['parent_id']) $children[(int)$r['parent_id']][] = $r;
        else $tree[] = $r;
    }
    foreach ($tree as &$t) $t['children'] = $children[(int)$t['id']] ?? [];
    return $tree;
}

function menu_is_active(array $item, string $current): bool
{
    if ($current !== '' && $item['link'] === $current) return true;
    foreach ($item['children'] ?? [] as $c) {
        if ($current !== '' && $c['link'] === $current) return true;
    }
    return false;
}

function link_attrs(string $href, $newTab = 0): string
{
    return ((int)$newTab || is_external($href)) ? ' target="_blank" rel="noopener"' : '';
}

/** Sağ panel blokları */
function widgets_for(bool $home): array
{
    return DB::all("SELECT * FROM widgets WHERE status = 1 AND place IN ('all', ?) ORDER BY sort, id", [$home ? 'home' : 'inner']);
}

function important_dates(): array
{
    return DB::all('SELECT * FROM dates WHERE status = 1 ORDER BY sort, id');
}

/** Footer keçidləri: "Ad | URL" sətirləri */
function footer_links(): array
{
    $out = [];
    foreach (lines_to_array(st('footer_links')) as $line) {
        $parts = array_map('trim', explode('|', $line, 2));
        if ($parts[0] === '') continue;
        $out[] = ['title' => $parts[0], 'href' => resolve_link($parts[1] ?? '') ?: '#'];
    }
    return $out;
}

/** Qeydiyyat bölməsi saytdan çıxarılıb: ona aparan linkləri göstərmirik */
function is_register_link(?string $link): bool
{
    $link = trim((string)$link);
    return $link === '@register' || (bool)preg_match('#^/?qeydiyyat(\?|/|$)#', $link);
}

/** Düymə tipli bloklar (başlıqda və ana səhifədə istifadə olunur) */
function site_buttons(bool $home = true): array
{
    static $cache = [];
    if (isset($cache[$home])) return $cache[$home];
    $out = [];
    foreach (widgets_for($home) as $w) {
        if ($w['type'] !== 'button' || is_register_link($w['link'])) continue;
        $w['href'] = resolve_link($w['link']) ?: '#';
        $w['title'] = tr($w, 'title');
        $out[] = $w;
    }
    return $cache[$home] = $out;
}

/** Geri sayım bloku */
function countdown_html(string $title = '', string $mod = ''): string
{
    $start = setting('event_start');
    if (!$start || !($ts = strtotime($start))) return '';
    ob_start(); ?>
<div class="cd<?= $mod ? ' cd--' . e($mod) : '' ?>" data-countdown="<?= e(date('c', $ts)) ?>">
  <?php if ($title !== ''): ?><p class="cd__title"><?= e($title) ?></p><?php endif; ?>
  <div class="cd__grid">
    <div><b data-cd="d">000</b><span><?= e(L('gün')) ?></span></div>
    <div><b data-cd="h">00</b><span><?= e(L('saat')) ?></span></div>
    <div><b data-cd="m">00</b><span><?= e(L('dəqiqə')) ?></span></div>
    <div><b data-cd="s">00</b><span><?= e(L('saniyə')) ?></span></div>
  </div>
  <p class="cd__done" hidden><?= e(L('Konqres başladı. Hamınızı gözləyirik!')) ?></p>
</div>
<?php
    return (string)ob_get_clean();
}

/** Səhifə məzmunundan ilk şəkil və ilk bir neçə abzas (ana səhifədəki qısa dəvət üçün) */
function page_excerpt(string $html, int $paras = 2): array
{
    $img = preg_match('#<img[^>]+src="([^"]+)"#i', $html, $m) ? $m[1] : '';
    $out = [];
    if (preg_match_all('#<p\b[^>]*>(.*?)</p>#is', $html, $mm)) {
        foreach ($mm[1] as $p) {
            $p = trim(preg_replace('#<img[^>]*>#i', '', $p));
            if (mb_strlen(trim(strip_tags($p))) < 60) continue;
            $out[] = '<p>' . $p . '</p>';
            if (count($out) >= $paras) break;
        }
    }
    return ['image' => $img, 'html' => implode("\n", $out)];
}
