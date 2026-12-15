<?php
/**
 * Qeydiyyat forması: göstərmə, yoxlama, saxlama, bildirişlər.
 * Sahələr admin paneldəki "Qeydiyyat forması" bölməsindən idarə olunur.
 */
defined('ROOT') || exit;

$fields = reg_fields();
[$open, $closedReason] = reg_is_open();
$errors = [];
$values = [];
$done = null;

/* Uğurlu qeydiyyatdan sonra (PRG) */
if (!empty($_GET['ok']) && !empty($_SESSION['reg_done'])) {
    $done = $_SESSION['reg_done'];
}

/* Linkdən əvvəlcədən seçim: /qeydiyyat?sec=Biokimya kursu */
$preselect = trim((string)($_GET['sec'] ?? ''));

if (is_post() && $open) {
    $src = (array)($_POST['f'] ?? []);
    if (!csrf_check()) {
        $errors['_'] = 'Sessiyanın vaxtı bitib. Səhifəni yeniləyib yenidən göndərin.';
    } elseif (!empty($_POST['website']) || (time() - (int)($_SESSION['reg_form_ts'] ?? 0)) < 3) {
        $errors['_'] = 'Form göndərilmədi. Bir az gözləyib yenidən cəhd edin.'; // bot qoruması
    } elseif ((int)DB::val('SELECT COUNT(*) FROM registrations WHERE ip = ? AND created_at > ?', [client_ip(), date('Y-m-d H:i:s', time() - 3600)]) >= 10) {
        $errors['_'] = 'Bu cihazdan çox sayda qeydiyyat edilib. Bir saat sonra yenidən cəhd edin.';
    }

    foreach ($fields as $f) {
        $k = $f['name'];
        if ($f['type'] === 'heading') continue;
        $opts = lines_to_array($f['options']);
        $raw = $src[$k] ?? '';
        if ($f['type'] === 'checkbox') {
            $v = array_values(array_intersect($opts, array_map('strval', (array)$raw)));
            $empty = !$v;
        } elseif ($f['type'] === 'consent') {
            $v = $raw ? 'Bəli' : '';
            $empty = $v === '';
        } else {
            $v = trim(mb_substr((string)$raw, 0, $f['type'] === 'textarea' ? 5000 : 300));
            $empty = $v === '';
            if (!$empty && in_array($f['type'], ['select', 'radio'], true) && !in_array($v, $opts, true)) {
                $errors[$k] = 'Siyahıdan seçim edin.';
            }
            if (!$empty && $f['type'] === 'email' && !filter_var($v, FILTER_VALIDATE_EMAIL)) {
                $errors[$k] = 'E-poçt ünvanı düzgün deyil.';
            }
            if (!$empty && $f['type'] === 'tel' && !preg_match('/^[0-9+()\s.]{7,25}$/', $v)) {
                $errors[$k] = 'Telefon nömrəsi düzgün deyil.';
            }
        }
        if ($empty && (int)$f['required']) {
            $errors[$k] = $f['type'] === 'consent' ? 'Davam etmək üçün razılıq verməlisiniz.' : 'Bu sahə mütləqdir.';
        }
        $values[$k] = $v;
    }

    // Əsas sütunlar (axtarış və siyahı üçün)
    $email = $phone = '';
    $nameParts = [];
    foreach ($fields as $f) {
        $v = $values[$f['name']] ?? '';
        if (is_array($v)) continue;
        if ($f['type'] === 'email' && $email === '') $email = mb_strtolower($v);
        if ($f['type'] === 'tel' && $phone === '') $phone = $v;
        if (in_array($f['name'], ['soyad', 'ad', 'ata-adi', 'ad-soyad'], true)) $nameParts[$f['name']] = $v;
    }
    $name = trim(implode(' ', array_filter([$nameParts['ad'] ?? '', $nameParts['soyad'] ?? '', $nameParts['ad-soyad'] ?? ''])));

    if (!$errors && $email !== '' && setting('reg_unique_email', false, '1') === '1'
        && (int)DB::val("SELECT COUNT(*) FROM registrations WHERE email = ? AND status <> 'cancelled'", [$email])) {
        foreach ($fields as $f) if ($f['type'] === 'email') { $errors[$f['name']] = 'Bu e-poçt ünvanı ilə artıq qeydiyyatdan keçilib.'; break; }
    }

    if (!$errors) {
        $id = DB::insert('registrations', [
            'reg_no' => '', 'name' => mb_substr($name, 0, 290), 'email' => mb_substr($email, 0, 190), 'phone' => mb_substr($phone, 0, 60),
            'data' => json_encode($values, JSON_UNESCAPED_UNICODE), 'status' => 'new', 'note' => '', 'ip' => client_ip(),
            'created_at' => DB::now(), 'updated_at' => DB::now(),
        ]);
        $regNo = setting('reg_prefix', false, 'AZLTK27-') . str_pad((string)$id, 4, '0', STR_PAD_LEFT);
        DB::q('UPDATE registrations SET reg_no = ? WHERE id = ?', [$regNo, $id]);
        $reg = DB::row('SELECT * FROM registrations WHERE id = ?', [$id]);

        $table = '<table cellpadding="6" style="border-collapse:collapse">';
        foreach (reg_answers($reg, $fields) as $a) {
            $table .= '<tr><td style="border-bottom:1px solid #eee;color:#666">' . e($a['label']) . '</td><td style="border-bottom:1px solid #eee"><b>' . e($a['value']) . '</b></td></tr>';
        }
        $table .= '</table>';
        $repl = ['{no}' => e($regNo), '{name}' => e($name), '{answers}' => $table];

        // Admin bildirişi
        foreach (array_filter(array_map('trim', explode(',', setting('reg_notify_email')))) as $to) {
            send_mail($to, 'Yeni qeydiyyat: ' . $regNo . ' (' . $name . ')', '<p>Saytda yeni qeydiyyat var: <b>' . e($regNo) . '</b></p>' . $table);
        }
        // İştirakçıya təsdiq
        if ($email !== '' && setting('reg_send_confirm', false, '1') === '1') {
            $body = setting('reg_mail_body') ?: '<p>Hörmətli {name},</p><p>Qeydiyyatınız qəbul olundu. Qeydiyyat nömrəniz: <b>{no}</b></p>{answers}';
            send_mail($email, strtr(setting('reg_mail_subject', false, 'Qeydiyyatınız qəbul olundu'), ['{no}' => $regNo]), strtr($body, $repl));
        }

        $_SESSION['reg_done'] = ['no' => $regNo, 'name' => $name];
        unset($_SESSION['reg_form_ts']);
        redirect(register_url(['ok' => 1]));
    }
}

if (!is_post()) $_SESSION['reg_form_ts'] = time();
elseif (empty($_SESSION['reg_form_ts'])) $_SESSION['reg_form_ts'] = time() - 10;

$title = setting('reg_title', false, 'Qeydiyyat');
render('register', ['title' => $title, 'current' => '@register'], compact('fields', 'open', 'closedReason', 'errors', 'values', 'done', 'preselect', 'title'));
