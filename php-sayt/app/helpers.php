<?php
/**
 * Ümumi köməkçi funksiyalar (sayt və admin panel üçün).
 */
defined('ROOT') || exit;

/* ---------- Konfiqurasiya ---------- */

function cfg(string $key, $default = null)
{
    return $GLOBALS['CONFIG'][$key] ?? $default;
}

function entities(): array
{
    static $e = null;
    return $e ??= require ROOT . '/app/entities.php';
}

/** Saytın kök URL yolu, məs. "" və ya "/azltk" (alt qovluqda quraşdırıldıqda) */
function base_path(): string
{
    static $b = null;
    if ($b === null) {
        $b = rtrim((string)cfg('base_path', ''), '/');
    }
    return $b;
}

function site_url(string $path = ''): string
{
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https') ? 'https' : 'http';
    $host = cfg('site_host') ?: ($_SERVER['HTTP_HOST'] ?? 'localhost');
    return $scheme . '://' . $host . base_path() . '/' . ltrim($path, '/');
}

/* ---------- Mətn ---------- */

function e($s): string
{
    return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function str_limit(string $s, int $len = 160): string
{
    $s = trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags($s), ENT_QUOTES, 'UTF-8')));
    if (mb_strlen($s) <= $len) return $s;
    $cut = mb_substr($s, 0, $len);
    $sp = mb_strrpos($cut, ' ');
    return rtrim(mb_substr($cut, 0, $sp ?: $len), ' ,.;:') . '…';
}

/** Böyük hərf: i → İ, ı → I (brauzerdən asılı olmadan) */
function up(string $s, ?string $lang = 'az'): string
{
    return mb_strtoupper(strtr($s, ['i' => 'İ', 'ı' => 'I']), 'UTF-8');
}

function lines_to_array(?string $s): array
{
    return array_values(array_filter(array_map('trim', preg_split('/\r?\n/', (string)$s)), 'strlen'));
}

function slugify(string $s): string
{
    $map = ['ə' => 'e', 'Ə' => 'e', 'ı' => 'i', 'İ' => 'i', 'ş' => 's', 'Ş' => 's', 'ç' => 'c', 'Ç' => 'c', 'ğ' => 'g', 'Ğ' => 'g', 'ö' => 'o', 'Ö' => 'o', 'ü' => 'u', 'Ü' => 'u'];
    $s = mb_strtolower(strtr($s, $map), 'UTF-8');
    $s = strtr($s, $map);
    $s = preg_replace('/[^a-z0-9]+/', '-', $s);
    return trim(substr($s, 0, 120), '-');
}

/* ---------- Parametrlər ---------- */

function settings_all(bool $reload = false): array
{
    static $s = null;
    if ($s === null || $reload) {
        $s = [];
        try {
            foreach (DB::all('SELECT k, v FROM settings') as $r) {
                $s[$r['k']] = $r['v'];
            }
        } catch (Throwable $e) {
        }
    }
    return $s;
}

function setting(string $key, bool $unused = false, string $default = ''): string
{
    $s = settings_all();
    return ($s[$key] ?? '') !== '' ? (string)$s[$key] : $default;
}

/* ---------- URL-lər ---------- */

/* ---------- Dil ---------- */

function lang(): string
{
    return $GLOBALS['LANG'] ?? DEFAULT_LANG;
}

function is_en(): bool
{
    return lang() === 'en';
}

/** Sətrin cari dildəki dəyəri: ingiliscə boşdursa, azərbaycanca göstərilir */
function tr(?array $row, string $col): string
{
    if (!$row) return '';
    if (is_en() && trim((string)($row[$col . '_en'] ?? '')) !== '') return (string)$row[$col . '_en'];
    return (string)($row[$col] ?? '');
}

/** Parametrin cari dildəki dəyəri (açar_en) */
function st(string $key, string $default = ''): string
{
    if (is_en()) {
        $v = setting($key . '_en');
        if ($v !== '') return $v;
    }
    return setting($key, false, $default);
}

/** Şablondakı sabit yazılar */
function L(string $az): string
{
    static $en = null;
    if (!is_en()) return $az;
    if ($en === null) $en = require ROOT . '/app/lang_en.php';
    return $en[$az] ?? $az;
}

/** Cari səhifənin digər dildəki ünvanı */
function switch_url(string $to): string
{
    $p = trim((string)($GLOBALS['PATH'] ?? ''), '/');
    return base_path() . '/' . ($to === 'en' ? 'en/' : '') . $p;
}

function url(string $path = ''): string
{
    $path = trim($path, '/');
    $pre = is_en() ? 'en/' : '';
    return base_path() . '/' . $pre . ($path === '' ? '' : $path);
}

function page_url(array $page): string
{
    return url($page['slug']);
}

function register_url(array $query = []): string
{
    return url('qeydiyyat') . ($query ? '?' . http_build_query($query) : '');
}

function asset(string $path): string
{
    $file = ROOT . '/assets/' . $path;
    $v = is_file($file) ? '?v=' . filemtime($file) : '';
    return base_path() . '/assets/' . $path . $v;
}

/** Yüklənmiş fayl yolu (bazada "uploads/2027/01/x.jpg" kimi saxlanılır) */
function media_url(?string $path): string
{
    if (!$path) return '';
    if (preg_match('#^(https?:)?//#', $path)) return $path;
    return base_path() . '/' . ltrim($path, '/');
}

/** Menyu linki: "@home", "@register", "@page:3" və ya tam URL */
function resolve_link(?string $link): string
{
    $link = trim((string)$link);
    if ($link === '') return '';
    if ($link[0] !== '@') {
        if ($link[0] === '/' && strpos($link, '//') !== 0) return base_path() . $link;
        return $link;
    }
    $ref = substr($link, 1);
    if ($ref === 'home') return url();
    if ($ref === 'register') return register_url();
    if (strpos($ref, 'page:') === 0) {
        $row = DB::row('SELECT slug FROM pages WHERE id = ?', [(int)substr($ref, 5)]);
        return $row ? url($row['slug']) : '#';
    }
    return '#';
}

function is_external(string $href): bool
{
    return (bool)preg_match('#^https?://#i', $href) && strpos($href, site_url()) !== 0;
}

/** Admin paneldə link seçimi üçün daxili linklər */
function link_choices(): array
{
    $out = ['@home' => 'Ana səhifə', '@register' => 'Qeydiyyat forması'];
    foreach (DB::all('SELECT id, title FROM pages ORDER BY sort, id') as $r) {
        $out['@page:' . $r['id']] = 'Səhifə: ' . $r['title'];
    }
    return $out;
}

/* ---------- HTTP ---------- */

function redirect(string $to, int $code = 302): void
{
    header('Location: ' . $to, true, $code);
    exit;
}

function is_post(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

function client_ip(): string
{
    return substr((string)($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0'), 0, 45);
}

function csrf_token(): string
{
    if (empty($_SESSION['_csrf'])) {
        $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['_csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">';
}

function csrf_check(): bool
{
    $t = $_POST['_csrf'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
    return is_string($t) && !empty($_SESSION['_csrf']) && hash_equals($_SESSION['_csrf'], $t);
}

function flash(?string $msg = null, string $type = 'success')
{
    if ($msg !== null) {
        $_SESSION['_flash'][] = [$type, $msg];
        return null;
    }
    $f = $_SESSION['_flash'] ?? [];
    unset($_SESSION['_flash']);
    return $f;
}

/* ---------- Tarix ---------- */

const AZ_MONTHS = ['yanvar', 'fevral', 'mart', 'aprel', 'may', 'iyun', 'iyul', 'avqust', 'sentyabr', 'oktyabr', 'noyabr', 'dekabr'];

function format_date(?string $d, bool $time = false): string
{
    if (!$d || !($ts = strtotime($d))) return '';
    return date('j', $ts) . ' ' . AZ_MONTHS[(int)date('n', $ts) - 1] . ' ' . date('Y', $ts) . ($time ? ', ' . date('H:i', $ts) : '');
}

/* ---------- Qeydiyyat ---------- */

/** Aktiv qeydiyyat sahələri (sıralı) */
function reg_fields(bool $activeOnly = true): array
{
    return DB::all('SELECT * FROM reg_fields' . ($activeOnly ? ' WHERE status = 1' : '') . ' ORDER BY sort, id');
}

/** Qeydiyyat hazırda açıqdırmı? [bool, səbəb] */
function reg_is_open(): array
{
    if (setting('reg_open', false, '0') !== '1') return [false, 'closed'];
    $dl = setting('reg_deadline');
    if ($dl !== '' && strtotime($dl) && time() > strtotime($dl)) return [false, 'deadline'];
    $limit = (int)setting('reg_limit', false, '0');
    if ($limit > 0 && (int)DB::val("SELECT COUNT(*) FROM registrations WHERE status <> 'cancelled'") >= $limit) return [false, 'full'];
    return [true, ''];
}

const REG_STATUSES = ['new' => 'Yeni', 'confirmed' => 'Təsdiqlənib', 'paid' => 'Ödənilib', 'cancelled' => 'Ləğv edilib'];

/** Qeydiyyatın cavablarını sahələrə görə oxunaqlı siyahı kimi qaytarır */
function reg_answers(array $reg, ?array $fields = null): array
{
    $data = json_decode((string)$reg['data'], true) ?: [];
    $fields = $fields ?? reg_fields(false);
    $out = [];
    foreach ($fields as $f) {
        if ($f['type'] === 'heading') continue;
        $v = $data[$f['name']] ?? '';
        if (is_array($v)) $v = implode(', ', $v);
        $out[$f['name']] = ['label' => $f['label'], 'value' => (string)$v];
    }
    foreach ($data as $k => $v) {
        if (!isset($out[$k])) $out[$k] = ['label' => $k, 'value' => is_array($v) ? implode(', ', $v) : (string)$v];
    }
    return $out;
}

/** Sadə e-poçt göndərmə (hostinqin mail() funksiyası) */
function send_mail(string $to, string $subject, string $html): bool
{
    if (!filter_var($to, FILTER_VALIDATE_EMAIL)) return false;
    $from = setting('mail_from') ?: ('noreply@' . preg_replace('/^www\./', '', (string)($_SERVER['HTTP_HOST'] ?? 'localhost')));
    $name = setting('site_name', false, 'AZLTK & LAB EXPO 2027');
    $headers = [
        'MIME-Version: 1.0',
        'Content-Type: text/html; charset=UTF-8',
        'From: =?UTF-8?B?' . base64_encode($name) . '?= <' . $from . '>',
        'Reply-To: ' . (setting('reg_notify_email') ?: $from),
    ];
    $body = '<!doctype html><html><body style="font-family:Arial,sans-serif;font-size:14px;color:#222;line-height:1.6">' . $html . '</body></html>';
    return @mail($to, '=?UTF-8?B?' . base64_encode($subject) . '?=', $body, implode("\r\n", $headers));
}

/* ---------- Fayl yükləmə ---------- */

const UPLOAD_TYPES = [
    'jpg' => ['image/jpeg'], 'jpeg' => ['image/jpeg'], 'png' => ['image/png'], 'gif' => ['image/gif'],
    'webp' => ['image/webp'], 'svg' => ['image/svg+xml', 'text/xml', 'text/plain', 'application/xml'],
    'ico' => ['image/x-icon', 'image/vnd.microsoft.icon'],
    'pdf' => ['application/pdf'], 'doc' => ['application/msword', 'application/octet-stream'],
    'docx' => ['application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'application/zip', 'application/octet-stream'],
    'xlsx' => ['application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'application/zip', 'application/octet-stream'],
    'pptx' => ['application/vnd.openxmlformats-officedocument.presentationml.presentation', 'application/zip', 'application/octet-stream'],
    'mp4' => ['video/mp4'],
];

/**
 * $_FILES elementini yoxlayıb uploads/YYYY/MM/ qovluğuna saxlayır.
 * @return string nisbi yol (uploads/2027/01/fayl.jpg)
 */
function handle_upload(array $file, bool $imagesOnly = false): string
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Fayl yüklənmədi (kod ' . ($file['error'] ?? '?') . ').');
    }
    $max = (int)cfg('upload_max_mb', 30) * 1024 * 1024;
    if ($file['size'] > $max) {
        throw new RuntimeException('Fayl çox böyükdür.');
    }
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $images = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg', 'ico'];
    if (!isset(UPLOAD_TYPES[$ext]) || ($imagesOnly && !in_array($ext, $images, true))) {
        throw new RuntimeException('Bu fayl növünə icazə verilmir: .' . $ext);
    }
    $mime = function_exists('finfo_open') ? (finfo_file(finfo_open(FILEINFO_MIME_TYPE), $file['tmp_name']) ?: '') : '';
    if ($mime !== '' && !in_array($mime, UPLOAD_TYPES[$ext], true)) {
        throw new RuntimeException('Faylın məzmunu uzantısına uyğun deyil.');
    }
    if ($ext === 'svg') {
        $svg = (string)file_get_contents($file['tmp_name']);
        if (preg_match('/<script|on\w+\s*=|javascript:/i', $svg)) {
            throw new RuntimeException('SVG faylında icazəsiz kod var.');
        }
    }
    $dir = 'uploads/' . date('Y/m');
    if (!is_dir(ROOT . '/' . $dir) && !mkdir(ROOT . '/' . $dir, 0755, true)) {
        throw new RuntimeException('Qovluq yaradıla bilmədi: ' . $dir);
    }
    $base = slugify(pathinfo($file['name'], PATHINFO_FILENAME)) ?: 'file';
    $name = $base . '.' . $ext;
    $i = 1;
    while (file_exists(ROOT . '/' . $dir . '/' . $name)) {
        $name = $base . '-' . $i++ . '.' . $ext;
    }
    if (!move_uploaded_file($file['tmp_name'], ROOT . '/' . $dir . '/' . $name)) {
        throw new RuntimeException('Fayl saxlanıla bilmədi.');
    }
    @chmod(ROOT . '/' . $dir . '/' . $name, 0644);
    $rel = $dir . '/' . $name;
    try {
        DB::insert('media', ['path' => $rel, 'name' => mb_substr($file['name'], 0, 290), 'mime' => $mime ?: $ext, 'size' => (int)$file['size'], 'created_at' => DB::now()]);
    } catch (Throwable $e) {
    }
    return $rel;
}

/* ---------- HTML təmizləmə ---------- */

function clean_html(string $html): string
{
    $html = preg_replace('#<(script|style|object|embed|form|input|button|meta|link)\b[^>]*>.*?</\1>#is', '', $html);
    $html = preg_replace('#<(script|object|embed|meta|link|input)\b[^>]*/?>#is', '', $html);
    $html = preg_replace('/\son\w+\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $html);
    $html = preg_replace('/(href|src)\s*=\s*(["\'])\s*javascript:[^"\']*\2/i', '$1="#"', $html);
    // iframe yalnız YouTube / Google Maps / Google Forms üçün
    $html = preg_replace_callback('#<iframe\b[^>]*src=["\']([^"\']+)["\'][^>]*>.*?</iframe>#is', function ($m) {
        return preg_match('#^https://(www\.)?(youtube\.com|youtube-nocookie\.com|google\.com/maps|maps\.google\.com|docs\.google\.com)/#', $m[1]) ? $m[0] : '';
    }, $html);
    return trim($html);
}

/** Saytda göstəriləcək HTML: köhnə saytdan gələn köhnə yolları düzəldir */
function render_html(?string $html): string
{
    $html = (string)$html;
    return str_replace('{{BASE}}', base_path(), $html);
}
