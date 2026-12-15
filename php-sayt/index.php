<?php
/**
 * Saytın giriş nöqtəsi (router).
 *   /             ana səhifə
 *   /{slug}       səhifə
 */
require __DIR__ . '/app/bootstrap.php';
require ROOT . '/app/site.php';

$path = rawurldecode((string)parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH));
if (base_path() !== '' && strpos($path, base_path()) === 0) {
    $path = substr($path, strlen(base_path()));
}
$path = trim($path, '/');
if ($path === 'index.php') $path = '';
if ($path === '' && !empty($_GET['p'])) $path = trim((string)$_GET['p'], '/'); // mod_rewrite olmadıqda

// İngilis versiyası: /en/...
if ($path === 'en' || strpos($path, 'en/') === 0) {
    $GLOBALS['LANG'] = 'en';
    $path = trim(substr($path, 2), '/');
}
$GLOBALS['PATH'] = $path;

if ($path === '') {
    $meta = ['title' => st('site_name', 'AZLTK & LAB EXPO 2027'), 'desc' => st('meta_desc'), 'home' => true];
    render('home', $meta);
}

$page = DB::row('SELECT * FROM pages WHERE slug = ? AND status = 1', [$path]);
if ($page) {
    render('page', ['title' => tr($page, 'title'), 'desc' => tr($page, 'meta_desc') ?: str_limit(tr($page, 'content'), 160), 'page' => $page, 'sidebar' => (bool)$page['show_sidebar'], 'current' => '@page:' . $page['id']]);
}

http_response_code(404);
render('404', ['title' => L('Səhifə tapılmadı')]);
