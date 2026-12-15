<?php
/**
 * Tətbiqin başlanğıcı: konfiq, sessiya, verilənlər bazası.
 */
define('ROOT', dirname(__DIR__));
const LANGS = ['az' => 'Azərbaycanca', 'en' => 'English'];
const DEFAULT_LANG = 'az';

if (!is_file(ROOT . '/config.php')) {
    $base = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/');
    $base = preg_replace('#/admin$#', '', $base);
    header('Location: ' . $base . '/install/');
    exit;
}

$GLOBALS['CONFIG'] = require ROOT . '/config.php';

date_default_timezone_set($GLOBALS['CONFIG']['timezone'] ?? 'Asia/Baku');
mb_internal_encoding('UTF-8');

if (!empty($GLOBALS['CONFIG']['debug'])) {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    error_reporting(E_ALL & ~E_DEPRECATED & ~E_NOTICE);
    ini_set('display_errors', '0');
}

require ROOT . '/app/db.php';
require ROOT . '/app/helpers.php';
require ROOT . '/app/icons.php';

$secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
session_name('azltk_sid');
session_set_cookie_params([
    'lifetime' => 0,
    'path' => (rtrim((string)($GLOBALS['CONFIG']['base_path'] ?? ''), '/') ?: '') . '/',
    'secure' => $secure,
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_start();

try {
    DB::connect($GLOBALS['CONFIG']['db']);
} catch (Throwable $e) {
    http_response_code(503);
    error_log('DB connection failed: ' . $e->getMessage());
    echo '<!doctype html><meta charset="utf-8"><title>Texniki işlər</title><div style="font-family:sans-serif;max-width:520px;margin:15vh auto;text-align:center"><h1>Texniki işlər aparılır</h1><p>Sayt müvəqqəti əlçatmazdır. Zəhmət olmasa, bir az sonra yenidən cəhd edin.</p></div>';
    exit;
}

header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');
header('X-Frame-Options: SAMEORIGIN');
