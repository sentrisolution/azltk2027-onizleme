<?php
/**
 * Admin panel üçün köməkçi funksiyalar: autentifikasiya, sahə render və saxlama.
 */
defined('ROOT') || exit;

function admin_url(string $r = 'dashboard', array $q = []): string
{
    return base_path() . '/admin/?' . http_build_query(['r' => $r] + $q);
}

function admin_user(): ?array
{
    static $u = false;
    if ($u === false) {
        $u = !empty($_SESSION['admin_id']) ? DB::row('SELECT * FROM users WHERE id = ?', [(int)$_SESSION['admin_id']]) : null;
    }
    return $u;
}

function require_admin(): void
{
    if (!admin_user()) {
        redirect(admin_url('login'));
    }
    // Sessiya 4 saat fəaliyyətsizlikdən sonra bitir
    if (!empty($_SESSION['admin_seen']) && time() - $_SESSION['admin_seen'] > 4 * 3600) {
        session_unset();
        redirect(admin_url('login'));
    }
    $_SESSION['admin_seen'] = time();
}

function require_csrf(): void
{
    if (!csrf_check()) {
        http_response_code(419);
        flash('Təhlükəsizlik tokeni etibarsızdır. Səhifəni yeniləyib yenidən cəhd edin.', 'error');
        redirect($_SERVER['HTTP_REFERER'] ?? admin_url());
    }
}

function login_blocked(): bool
{
    $n = (int)DB::val('SELECT COUNT(*) FROM login_attempts WHERE ip = ? AND created_at > ?', [client_ip(), date('Y-m-d H:i:s', time() - 900)]);
    return $n >= 6;
}

/** Sahənin bazadakı sütun adları */
function field_columns(array $f): array
{
    if (!empty($f['i18n'])) {
        return array_map(fn($l) => $f['name'] . '_' . $l, array_keys(LANGS));
    }
    return [$f['name']];
}

/* ---------- Sahə render ---------- */

function render_field(array $f, array $row, string $prefix = ''): string
{
    $langs = !empty($f['i18n']) ? array_keys(LANGS) : [null];
    $out = '';
    foreach ($langs as $l) {
        $col = $f['name'] . ($l ? '_' . $l : '');
        $name = $prefix ? $prefix . '[' . $col . ']' : $col;
        $id = 'f_' . preg_replace('/\W+/', '_', $name);
        $val = $row[$col] ?? ($f['default'] ?? '');
        $req = !empty($f['required']) && ($l === null || $l === DEFAULT_LANG);
        $fl = $l ?: ($f['lang'] ?? null);
        $label = $f['label'] . ($fl ? ' <span class="lang-tag">' . strtoupper($fl) . '</span>' : '') . ($req ? ' <i class="req">*</i>' : '');
        $wrapAttr = $fl ? ' data-lang="' . $fl . '"' : '';
        $full = in_array($f['type'], ['html', 'textarea', 'lines', 'code', 'image', 'file'], true) ? ' fld--full' : '';
        $hint = !empty($f['hint']) ? '<small class="hint">' . e($f['hint']) . '</small>' : '';
        $ro = !empty($f['readonly']) ? ' readonly' : '';

        switch ($f['type']) {
            case 'textarea':
            case 'lines':
                $input = '<textarea id="' . $id . '" name="' . e($name) . '" rows="' . ($f['type'] === 'lines' ? 6 : 3) . '"' . ($req ? ' required' : '') . '>' . e($val) . '</textarea>';
                break;
            case 'code':
                $input = '<textarea class="code" id="' . $id . '" name="' . e($name) . '" rows="6" spellcheck="false">' . e($val) . '</textarea>';
                break;
            case 'html':
                $input = '<textarea class="js-editor' . (!empty($f['mini']) ? ' js-editor-mini' : '') . '" id="' . $id . '" name="' . e($name) . '" rows="14">' . e($val) . '</textarea>';
                break;
            case 'number':
                $input = '<input type="number" id="' . $id . '" name="' . e($name) . '" value="' . e($val === '' ? 0 : $val) . '"' . $ro . '>';
                break;
            case 'bool':
                $input = '<input type="hidden" name="' . e($name) . '" value="0"><label class="switch"><input type="checkbox" id="' . $id . '" name="' . e($name) . '" value="1"' . ((string)$val === '1' ? ' checked' : '') . '><span></span></label>';
                break;
            case 'datetime':
                $v = $val ? date('Y-m-d\TH:i', strtotime($val)) : date('Y-m-d\TH:i');
                $input = '<input type="datetime-local" id="' . $id . '" name="' . e($name) . '" value="' . e($v) . '">';
                break;
            case 'url':
                $input = '<input type="url" id="' . $id . '" name="' . e($name) . '" value="' . e($val) . '" placeholder="https://">';
                break;
            case 'slug':
                $src = !empty($f['from']) ? 'f_' . preg_replace('/\W+/', '_', ($prefix ? $prefix . '[' : '') . $f['from'] . ($l ? '_' . $l : '') . ($prefix ? ']' : '')) : '';
                $input = '<div class="slug-wrap"><span>/</span><input type="text" class="js-slug" data-from="' . e($src) . '" id="' . $id . '" name="' . e($name) . '" value="' . e($val) . '" pattern="[a-z0-9-]*" placeholder="avtomatik"></div>';
                $hint = '<small class="hint">Boş saxlasanız, başlıqdan avtomatik yaradılacaq.</small>';
                break;
            case 'select':
                $opts = $f['options'] ?? [];
                if (!empty($f['table'])) {
                    $opts = [0 => 'Yoxdur'];
                    $where = !empty($f['where']) ? ' WHERE ' . $f['where'] : '';
                    $disp = $f['display'] . (empty($f['no_i18n']) ? '_az' : '');
                    foreach (DB::all('SELECT id, ' . DB::ident($disp) . ' AS d FROM ' . DB::ident($f['table']) . $where . ' ORDER BY id') as $o) {
                        if (isset($row['id']) && $f['table'] === ($GLOBALS['ENTITY'] ?? '') && (int)$o['id'] === (int)$row['id']) continue;
                        $opts[$o['id']] = $o['d'];
                    }
                }
                $input = '<select id="' . $id . '" name="' . e($name) . '">';
                foreach ($opts as $k => $v) {
                    $input .= '<option value="' . e($k) . '"' . ((string)$k === (string)$val ? ' selected' : '') . '>' . e($v) . '</option>';
                }
                $input .= '</select>';
                break;
            case 'icon':
                $input = '<div class="icon-pick"><input type="hidden" id="' . $id . '" name="' . e($name) . '" value="' . e($val) . '">';
                foreach (['scale', 'shield', 'lock', 'trophy', 'award', 'users', 'briefcase', 'building', 'gavel', 'file', 'doc', 'stamp', 'globe', 'passport', 'home', 'heart', 'handshake', 'chart', 'clock', 'target', 'lightbulb', 'star', 'check-circle', 'layers'] as $ic) {
                    $input .= '<button type="button" class="' . ($ic === $val ? 'is-active' : '') . '" data-icon="' . $ic . '" title="' . $ic . '">' . icon($ic) . '</button>';
                }
                $input .= '</div>';
                break;
            case 'link':
                $choices = link_choices();
                $isInternal = isset($choices[$val]);
                $input = '<div class="link-pick"><select class="js-link-select" data-target="' . $id . '"><option value="">Xarici link (aşağıda yazın)</option>';
                foreach ($choices as $k => $v) {
                    $input .= '<option value="' . e($k) . '"' . ($k === $val ? ' selected' : '') . '>' . e($v) . '</option>';
                }
                $input .= '</select><input type="text" id="' . $id . '" name="' . e($name) . '" value="' . e($val) . '" placeholder="https://... və ya yuxarıdan seçin"' . ($isInternal ? ' readonly' : '') . '></div>';
                break;
            case 'image':
            case 'file':
                $isImg = $f['type'] === 'image';
                $prev = $val ? ($isImg ? '<img src="' . e(media_url($val)) . '" alt="">' : '<a href="' . e(media_url($val)) . '" target="_blank">' . e(basename($val)) . '</a>') : '<span class="ph">' . icon($isImg ? 'image' : 'file') . '</span>';
                $input = '<div class="upl" data-type="' . $f['type'] . '"><div class="upl__prev">' . $prev . '</div><div class="upl__ctl">'
                    . '<input type="text" class="upl__path" id="' . $id . '" name="' . e($name) . '" value="' . e($val) . '" placeholder="uploads/... və ya https://">'
                    . '<div class="upl__btns"><label class="btn btn--sm btn--line">' . icon('upload') . ' Fayl seç<input type="file" name="__upload[' . e($name) . ']" accept="' . ($isImg ? 'image/*' : '.pdf,.doc,.docx,.xlsx,image/*') . '" hidden></label>'
                    . '<button type="button" class="btn btn--sm btn--line js-media-pick">' . icon('folder') . ' Kitabxanadan</button>'
                    . '<button type="button" class="btn btn--sm btn--ghost js-upl-clear">' . icon('x') . ' Sil</button></div></div></div>';
                break;
            default:
                $input = '<input type="text" id="' . $id . '" name="' . e($name) . '" value="' . e($val) . '"' . ($req ? ' required' : '') . $ro . '>';
        }
        $out .= '<div class="fld fld--' . $f['type'] . $full . '"' . $wrapAttr . '><label for="' . $id . '">' . $label . '</label>' . $input . $hint . '</div>';
    }
    return $out;
}

/**
 * POST-dan sahələrin dəyərlərini toplayır.
 * @param array $src $_POST və ya $_POST[prefix]
 * @param string $uploadPrefix fayl input adının prefiksi
 */
function collect_fields(array $fields, array $src, string $uploadPrefix = ''): array
{
    $data = [];
    $uploads = $_FILES['__upload'] ?? null;
    foreach ($fields as $f) {
        if (!empty($f['readonly'])) continue;
        foreach (field_columns($f) as $col) {
            $raw = $src[$col] ?? null;
            $key = $uploadPrefix ? $uploadPrefix . '[' . $col . ']' : $col;
            switch ($f['type']) {
                case 'number':
                    $data[$col] = (int)$raw;
                    break;
                case 'bool':
                    $data[$col] = $raw ? 1 : 0;
                    break;
                case 'datetime':
                    $data[$col] = $raw ? date('Y-m-d H:i:s', strtotime((string)$raw)) : null;
                    break;
                case 'html':
                    $data[$col] = clean_html((string)$raw);
                    break;
                case 'slug':
                    $data[$col] = slugify((string)$raw);
                    break;
                case 'select':
                    $data[$col] = !empty($f['table']) ? (int)$raw : (array_key_exists((string)$raw, $f['options'] ?? []) ? (string)$raw : (string)array_key_first($f['options'] ?? ['' => '']));
                    break;
                case 'url':
                    $v = trim((string)$raw);
                    $data[$col] = ($v === '' || preg_match('#^https?://#i', $v)) ? $v : 'https://' . $v;
                    break;
                case 'image':
                case 'file':
                    $v = trim((string)$raw);
                    if ($uploads && isset($uploads['error'][$key]) && $uploads['error'][$key] !== UPLOAD_ERR_NO_FILE) {
                        $file = [
                            'name' => $uploads['name'][$key], 'type' => $uploads['type'][$key], 'tmp_name' => $uploads['tmp_name'][$key],
                            'error' => $uploads['error'][$key], 'size' => $uploads['size'][$key],
                        ];
                        $v = handle_upload($file, $f['type'] === 'image');
                    }
                    if (preg_match('#^\s*javascript:#i', $v) || strpos($v, '..') !== false) $v = '';
                    $data[$col] = $v;
                    break;
                case 'code':
                    $data[$col] = (string)$raw;
                    break;
                default:
                    $data[$col] = trim((string)$raw);
            }
        }
    }
    return $data;
}

/** Slug-ları doldurur və təkrarlanmanın qarşısını alır */
function fill_slugs(string $table, array $fields, array &$data, int $id = 0): void
{
    foreach ($fields as $f) {
        if ($f['type'] !== 'slug') continue;
        $col = $f['name'];
        $from = $f['from'] ?? '';
        if (($data[$col] ?? '') === '' && $from !== '' && !empty($data[$from])) {
            $data[$col] = slugify($data[$from]);
        }
        if (($data[$col] ?? '') === '') continue;
        $base = $data[$col];
        $i = 2;
        while ((int)DB::val('SELECT COUNT(*) FROM ' . DB::ident($table) . ' WHERE ' . DB::ident($col) . ' = ? AND id <> ?', [$data[$col], $id]) > 0) {
            $data[$col] = $base . '-' . $i++;
        }
    }
}

function list_cell(array $f, array $row): string
{
    $col = !empty($f['i18n']) ? $f['name'] . '_az' : $f['name'];
    $v = $row[$col] ?? '';
    switch ($f['type']) {
        case 'image':
            return $v ? '<img class="thumb" src="' . e(media_url($v)) . '" alt="">' : '<span class="thumb thumb--ph">' . icon('image') . '</span>';
        case 'bool':
            return (string)$v === '1' ? '<span class="badge badge--ok">Bəli</span>' : '<span class="badge">Xeyr</span>';
        case 'icon':
            return '<span class="ico-cell">' . icon($v ?: 'check') . '</span>';
        case 'datetime':
            return $v ? e(date('d.m.Y H:i', strtotime($v))) : '';
        case 'select':
            if (!empty($f['table'])) {
                if (!(int)$v) return '';
                $disp = $f['display'] . (empty($f['no_i18n']) ? '_az' : '');
                return e((string)DB::val('SELECT ' . DB::ident($disp) . ' FROM ' . DB::ident($f['table']) . ' WHERE id = ?', [(int)$v]));
            }
            return e($f['options'][$v] ?? $v);
        case 'link':
            $choices = link_choices();
            return '<small>' . e($choices[$v] ?? $v) . '</small>';
        default:
            $s = str_limit((string)$v, 90);
            if (!empty($f['i18n'])) {
                $miss = [];
                foreach (array_keys(LANGS) as $l) {
                    if ($l !== DEFAULT_LANG && trim((string)($row[$f['name'] . '_' . $l] ?? '')) === '') $miss[] = strtoupper($l);
                }
                if ($miss) $s = e($s) . ' <span class="badge badge--warn" title="Tərcümə yoxdur">' . implode(', ', $miss) . ' yoxdur</span>';
                else $s = e($s);
                return $s;
            }
            return e($s);
    }
}
