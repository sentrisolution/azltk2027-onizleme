<?php
/**
 * Admin panel: vahid giriş nöqtəsi (?r=route).
 */
require dirname(__DIR__) . '/app/bootstrap.php';
require __DIR__ . '/inc.php';

header('X-Robots-Tag: noindex, nofollow');
header('Cache-Control: no-store');

$r = preg_replace('/[^a-z_]/', '', (string)($_GET['r'] ?? 'dashboard'));
$ENT = entities();

/* ---------- Giriş / çıxış ---------- */
if ($r === 'login') {
    if (admin_user()) redirect(admin_url());
    $error = '';
    if (is_post()) {
        if (!csrf_check()) {
            $error = 'Sessiya bitib, yenidən cəhd edin.';
        } elseif (login_blocked()) {
            $error = 'Çox sayda uğursuz cəhd. 15 dəqiqə sonra yenidən yoxlayın.';
        } else {
            $u = DB::row('SELECT * FROM users WHERE email = ?', [mb_strtolower(trim((string)($_POST['email'] ?? '')))]);
            if ($u && password_verify((string)($_POST['password'] ?? ''), $u['password'])) {
                session_regenerate_id(true);
                $_SESSION['admin_id'] = (int)$u['id'];
                $_SESSION['admin_seen'] = time();
                DB::q('UPDATE users SET last_login = ? WHERE id = ?', [DB::now(), $u['id']]);
                DB::q('DELETE FROM login_attempts WHERE ip = ?', [client_ip()]);
                if (password_needs_rehash($u['password'], PASSWORD_DEFAULT)) {
                    DB::q('UPDATE users SET password = ? WHERE id = ?', [password_hash((string)$_POST['password'], PASSWORD_DEFAULT), $u['id']]);
                }
                redirect(admin_url());
            }
            DB::insert('login_attempts', ['ip' => client_ip(), 'created_at' => DB::now()]);
            $error = 'E-poçt və ya şifrə yanlışdır.';
        }
    }
    require __DIR__ . '/views/login.php';
    exit;
}

if ($r === 'logout') {
    if (is_post() && csrf_check()) {
        session_unset();
        session_destroy();
    }
    redirect(admin_url('login'));
}

require_admin();

/* ---------- Redaktor üçün yükləmə (JSON) ---------- */
if ($r === 'upload') {
    header('Content-Type: application/json; charset=utf-8');
    if (!is_post() || !csrf_check()) {
        echo json_encode(['success' => false, 'message' => 'CSRF']);
        exit;
    }
    try {
        $f = $_FILES['file'] ?? null;
        if (is_array($f['name'] ?? null)) {
            $f = ['name' => $f['name'][0], 'type' => $f['type'][0], 'tmp_name' => $f['tmp_name'][0], 'error' => $f['error'][0], 'size' => $f['size'][0]];
        }
        if (!$f) throw new RuntimeException('Fayl yoxdur');
        $path = handle_upload($f);
        $isImg = (bool)preg_match('/\.(jpe?g|png|gif|webp|svg)$/i', $path);
        echo json_encode(['success' => true, 'url' => media_url($path), 'path' => $path, 'isImage' => $isImg]);
    } catch (Throwable $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
    exit;
}

/* ---------- Media kitabxanası (JSON, seçici üçün) ---------- */
if ($r === 'media_json') {
    header('Content-Type: application/json; charset=utf-8');
    $q = '%' . trim((string)($_GET['q'] ?? '')) . '%';
    $type = ($_GET['type'] ?? '') === 'image' ? " AND (path LIKE '%.jpg' OR path LIKE '%.jpeg' OR path LIKE '%.png' OR path LIKE '%.webp' OR path LIKE '%.gif' OR path LIKE '%.svg')" : '';
    $rows = DB::all("SELECT id, path, name FROM media WHERE (path LIKE ? OR name LIKE ?) $type ORDER BY id DESC LIMIT 200", [$q, $q]);
    foreach ($rows as &$m) $m['url'] = media_url($m['path']);
    echo json_encode($rows);
    exit;
}

$GLOBALS['ENTITY'] = '';

switch ($r) {
    case 'dashboard':
        $counts = [
            'pages' => (int)DB::val('SELECT COUNT(*) FROM pages WHERE status = 1'),
            'slides' => (int)DB::val('SELECT COUNT(*) FROM slides WHERE status = 1'),
            'widgets' => (int)DB::val('SELECT COUNT(*) FROM widgets WHERE status = 1'),
            'dates' => (int)DB::val('SELECT COUNT(*) FROM dates WHERE status = 1'),
        ];
        $title = 'İdarə paneli';
        $view = 'dashboard';
        break;

    case 'registrations':
    case 'registration':
        redirect(admin_url());
        break;

    case 'list':
        $e = (string)($_GET['e'] ?? '');
        if (!isset($ENT[$e])) redirect(admin_url());
        $GLOBALS['ENTITY'] = $e;
        $def = $ENT[$e];
        if (is_post()) {
            require_csrf();
            $ids = array_map('intval', (array)($_POST['ids'] ?? []));
            $act = $_POST['bulk'] ?? '';
            if ($ids) {
                $in = implode(',', array_fill(0, count($ids), '?'));
                if ($act === 'delete') DB::q("DELETE FROM $e WHERE id IN ($in)", $ids);
                if ($act === 'on' && has_field($def, 'status')) DB::q("UPDATE $e SET status = 1 WHERE id IN ($in)", $ids);
                if ($act === 'off' && has_field($def, 'status')) DB::q("UPDATE $e SET status = 0 WHERE id IN ($in)", $ids);
                flash(count($ids) . ' qeyd yeniləndi.');
            }
            if (isset($_POST['sort']) && is_array($_POST['sort'])) {
                foreach ($_POST['sort'] as $id => $s) DB::q("UPDATE $e SET sort = ? WHERE id = ?", [(int)$s, (int)$id]);
                flash('Sıralama saxlanıldı.');
            }
            redirect(admin_url('list', ['e' => $e] + array_intersect_key($_GET, ['q' => 1, 'p' => 1])));
        }
        $where = '1=1';
        $params = [];
        $q = trim((string)($_GET['q'] ?? ''));
        if ($q !== '') {
            $cols = $def['search'] ?? array_merge(...array_map('field_columns', array_filter($def['fields'], fn($f) => in_array($f['type'], ['text'], true))));
            if ($cols) {
                $where .= ' AND (' . implode(' OR ', array_map(fn($c) => DB::ident($c) . ' LIKE ?', $cols)) . ')';
                foreach ($cols as $_) $params[] = '%' . $q . '%';
            }
        }
        $per = $def['per_page'] ?? 50;
        $total = (int)DB::val("SELECT COUNT(*) FROM $e WHERE $where", $params);
        $pages = max(1, (int)ceil($total / $per));
        $p = min(max(1, (int)($_GET['p'] ?? 1)), $pages);
        $rows = DB::all("SELECT * FROM $e WHERE $where ORDER BY {$def['order']} LIMIT $per OFFSET " . (($p - 1) * $per), $params);
        $title = $def['label'];
        $view = 'list';
        break;

    case 'edit':
        $e = (string)($_GET['e'] ?? '');
        if (!isset($ENT[$e])) redirect(admin_url());
        $GLOBALS['ENTITY'] = $e;
        $def = $ENT[$e];
        $id = (int)($_GET['id'] ?? 0);
        $row = $id ? DB::row("SELECT * FROM $e WHERE id = ?", [$id]) : [];
        if ($id && !$row) redirect(admin_url('list', ['e' => $e]));
        if (is_post()) {
            require_csrf();
            try {
                $data = collect_fields($def['fields'], $_POST);
                foreach ($def['fields'] as $f) {
                    if (!empty($f['required'])) {
                        $col = $f['name'];
                        if (($data[$col] ?? '') === '' || $data[$col] === 0 && $f['type'] !== 'number') {
                            throw new RuntimeException('"' . $f['label'] . '" sahəsi mütləqdir.');
                        }
                    }
                }
                if (isset($data['parent_id']) && $id && (int)$data['parent_id'] === $id) $data['parent_id'] = 0;
                fill_slugs($e, $def['fields'], $data, $id);
                $data['updated_at'] = DB::now();
                if ($id) {
                    DB::update($e, $data, $id);
                } else {
                    $data['created_at'] = DB::now();
                    $id = DB::insert($e, $data);
                }
                flash('Yadda saxlanıldı.');
                redirect(isset($_POST['save_new']) ? admin_url('edit', ['e' => $e]) : (isset($_POST['save_close']) ? admin_url('list', ['e' => $e]) : admin_url('edit', ['e' => $e, 'id' => $id])));
            } catch (Throwable $ex) {
                flash($ex->getMessage(), 'error');
                $row = array_merge($row ?: [], $_POST);
            }
        }
        $title = ($id ? 'Redaktə: ' : 'Yeni: ') . $def['label'];
        $view = 'edit';
        break;

    case 'delete':
        $e = (string)($_GET['e'] ?? '');
        if (!isset($ENT[$e]) || !is_post()) redirect(admin_url());
        require_csrf();
        DB::delete($e, (int)($_GET['id'] ?? 0));
        if ($e === 'menu_items') DB::q('UPDATE menu_items SET parent_id = 0 WHERE parent_id = ?', [(int)($_GET['id'] ?? 0)]);
        flash('Silindi.');
        redirect(admin_url('list', ['e' => $e]));
        break;

    case 'duplicate':
        $e = (string)($_GET['e'] ?? '');
        if (!isset($ENT[$e]) || !is_post()) redirect(admin_url());
        require_csrf();
        $src = DB::row("SELECT * FROM $e WHERE id = ?", [(int)($_GET['id'] ?? 0)]);
        if ($src) {
            unset($src['id']);
            foreach ($src as $k => $v) {
                if (in_array($k, ['slug', 'name'], true) && $e !== 'menu_items' && $v !== '') $src[$k] = $v . '-' . substr(bin2hex(random_bytes(2)), 0, 4);
            }
            if (isset($src['status'])) $src['status'] = 0;
            $src['created_at'] = $src['updated_at'] = DB::now();
            $nid = DB::insert($e, $src);
            flash('Surəti yaradıldı (deaktiv vəziyyətdə).');
            redirect(admin_url('edit', ['e' => $e, 'id' => $nid]));
        }
        redirect(admin_url('list', ['e' => $e]));
        break;

    case 'settings':
        $groups = require ROOT . '/app/settings_def.php';
        if (is_post()) {
            require_csrf();
            try {
                $all = [];
                foreach ($groups as $g) $all = array_merge($all, $g['fields']);
                $data = collect_fields($all, $_POST);
                foreach ($data as $k => $v) {
                    if (DB::$driver === 'sqlite') {
                        DB::q('INSERT INTO settings (k, v) VALUES (?, ?) ON CONFLICT(k) DO UPDATE SET v = excluded.v', [$k, $v]);
                    } else {
                        DB::q('INSERT INTO settings (k, v) VALUES (?, ?) ON DUPLICATE KEY UPDATE v = VALUES(v)', [$k, $v]);
                    }
                }
                flash('Parametrlər saxlanıldı.');
            } catch (Throwable $ex) {
                flash($ex->getMessage(), 'error');
            }
            redirect(admin_url('settings') . '#' . preg_replace('/\W/', '', (string)($_POST['_tab'] ?? '')));
        }
        $values = settings_all();
        $title = 'Parametrlər';
        $view = 'settings';
        break;

    case 'registrations':
        $fieldsAll = reg_fields(false);
        if (is_post()) {
            require_csrf();
            $ids = array_map('intval', (array)($_POST['ids'] ?? []));
            $act = (string)($_POST['bulk'] ?? '');
            if ($ids && $act !== '') {
                $in = implode(',', array_fill(0, count($ids), '?'));
                if ($act === 'delete') DB::q("DELETE FROM registrations WHERE id IN ($in)", $ids);
                elseif (isset(REG_STATUSES[$act])) DB::q("UPDATE registrations SET status = ?, updated_at = ? WHERE id IN ($in)", array_merge([$act, DB::now()], $ids));
                flash(count($ids) . ' qeydiyyat yeniləndi.');
            }
            redirect(admin_url('registrations', array_intersect_key($_GET, ['q' => 1, 'st' => 1, 'p' => 1, 'fk' => 1, 'fv' => 1])));
        }
        // Filtrlər
        $q = trim((string)($_GET['q'] ?? ''));
        $st = (string)($_GET['st'] ?? '');
        $fk = (string)($_GET['fk'] ?? '');
        $fv = (string)($_GET['fv'] ?? '');
        $where = '1=1';
        $params = [];
        if ($q !== '') {
            $where .= ' AND (reg_no LIKE ? OR name LIKE ? OR email LIKE ? OR phone LIKE ? OR data LIKE ?)';
            array_push($params, "%$q%", "%$q%", "%$q%", "%$q%", '%' . trim(json_encode($q, JSON_UNESCAPED_UNICODE), '"') . '%');
        }
        if (isset(REG_STATUSES[$st])) {
            $where .= ' AND status = ?';
            $params[] = $st;
        }
        $rowsAll = DB::all("SELECT * FROM registrations WHERE $where ORDER BY id DESC", $params);
        if ($fk !== '' && $fv !== '') {
            $rowsAll = array_values(array_filter($rowsAll, function ($r) use ($fk, $fv) {
                $d = json_decode((string)$r['data'], true) ?: [];
                return in_array($fv, array_map('strval', (array)($d[$fk] ?? [])), true);
            }));
        }
        if (isset($_GET['export'])) {
            $cols = array_values(array_filter($fieldsAll, fn($f) => $f['type'] !== 'heading'));
            header('Content-Type: text/csv; charset=utf-8');
            header('Content-Disposition: attachment; filename="qeydiyyatlar-' . date('Y-m-d') . '.csv"');
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            $sep = ';'; // Excel (Azərbaycan regional parametrləri) üçün
            fputcsv($out, array_merge(['Nömrə', 'Tarix', 'Status'], array_map(fn($f) => $f['label'], $cols), ['Admin qeydi']), $sep);
            foreach ($rowsAll as $r) {
                $d = json_decode((string)$r['data'], true) ?: [];
                $line = [$r['reg_no'], date('d.m.Y H:i', strtotime($r['created_at'])), REG_STATUSES[$r['status']] ?? $r['status']];
                foreach ($cols as $f) {
                    $v = $d[$f['name']] ?? '';
                    $line[] = is_array($v) ? implode(', ', $v) : $v;
                }
                $line[] = $r['note'];
                fputcsv($out, $line, $sep);
            }
            exit;
        }
        $filterFields = array_values(array_filter($fieldsAll, fn($f) => in_array($f['type'], ['select', 'radio', 'checkbox'], true)));
        $listFields = array_slice(array_values(array_filter($filterFields, fn($f) => (int)$f['status'])), 0, 2);
        $per = 50;
        $total = count($rowsAll);
        $pages = max(1, (int)ceil($total / $per));
        $p = min(max(1, (int)($_GET['p'] ?? 1)), $pages);
        $rows = array_slice($rowsAll, ($p - 1) * $per, $per);
        $title = 'Qeydiyyatlar';
        $view = 'registrations';
        break;

    case 'registration':
        $reg = DB::row('SELECT * FROM registrations WHERE id = ?', [(int)($_GET['id'] ?? 0)]);
        if (!$reg) redirect(admin_url('registrations'));
        if (is_post()) {
            require_csrf();
            $stNew = (string)($_POST['status'] ?? $reg['status']);
            DB::update('registrations', [
                'status' => isset(REG_STATUSES[$stNew]) ? $stNew : $reg['status'],
                'note' => trim((string)($_POST['note'] ?? '')),
                'updated_at' => DB::now(),
            ], (int)$reg['id']);
            flash('Yadda saxlanıldı.');
            redirect(admin_url('registration', ['id' => $reg['id']]));
        }
        $answers = reg_answers($reg);
        $title = 'Qeydiyyat ' . $reg['reg_no'];
        $view = 'registration';
        break;

    case 'media':
        if (is_post()) {
            require_csrf();
            if (!empty($_FILES['files']['name'][0])) {
                $ok = 0;
                foreach ($_FILES['files']['name'] as $i => $n) {
                    try {
                        handle_upload(['name' => $n, 'type' => $_FILES['files']['type'][$i], 'tmp_name' => $_FILES['files']['tmp_name'][$i], 'error' => $_FILES['files']['error'][$i], 'size' => $_FILES['files']['size'][$i]]);
                        $ok++;
                    } catch (Throwable $ex) {
                        flash($n . ': ' . $ex->getMessage(), 'error');
                    }
                }
                if ($ok) flash($ok . ' fayl yükləndi.');
            }
            if (!empty($_POST['delete'])) {
                $m = DB::row('SELECT * FROM media WHERE id = ?', [(int)$_POST['delete']]);
                if ($m) {
                    $file = realpath(ROOT . '/' . $m['path']);
                    $uploads = realpath(ROOT . '/uploads');
                    if ($file && $uploads && strpos($file, $uploads) === 0 && is_file($file)) @unlink($file);
                    DB::delete('media', (int)$m['id']);
                    flash('Fayl silindi.');
                }
            }
            redirect(admin_url('media'));
        }
        $q = trim((string)($_GET['q'] ?? ''));
        $per = 60;
        $params = $q !== '' ? ['%' . $q . '%', '%' . $q . '%'] : [];
        $where = $q !== '' ? 'WHERE path LIKE ? OR name LIKE ?' : '';
        $total = (int)DB::val("SELECT COUNT(*) FROM media $where", $params);
        $pages = max(1, (int)ceil($total / $per));
        $p = min(max(1, (int)($_GET['p'] ?? 1)), $pages);
        $rows = DB::all("SELECT * FROM media $where ORDER BY id DESC LIMIT $per OFFSET " . (($p - 1) * $per), $params);
        $title = 'Media kitabxanası';
        $view = 'media';
        break;

    case 'users':
        if (is_post()) {
            require_csrf();
            $act = $_POST['act'] ?? '';
            try {
                if ($act === 'save') {
                    $uid = (int)($_POST['id'] ?? 0);
                    $name = trim((string)$_POST['name']);
                    $email = mb_strtolower(trim((string)$_POST['email']));
                    $pass = (string)($_POST['password'] ?? '');
                    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) throw new RuntimeException('Ad və düzgün e-poçt daxil edin.');
                    if ((int)DB::val('SELECT COUNT(*) FROM users WHERE email = ? AND id <> ?', [$email, $uid])) throw new RuntimeException('Bu e-poçt artıq istifadə olunur.');
                    if (!$uid && strlen($pass) < 8) throw new RuntimeException('Şifrə ən azı 8 simvol olmalıdır.');
                    if ($pass !== '' && strlen($pass) < 8) throw new RuntimeException('Şifrə ən azı 8 simvol olmalıdır.');
                    $data = ['name' => $name, 'email' => $email];
                    if ($pass !== '') $data['password'] = password_hash($pass, PASSWORD_DEFAULT);
                    if ($uid) DB::update('users', $data, $uid);
                    else DB::insert('users', $data + ['created_at' => DB::now()]);
                    flash('İstifadəçi saxlanıldı.');
                } elseif ($act === 'delete') {
                    $uid = (int)$_POST['id'];
                    if ($uid === (int)admin_user()['id']) throw new RuntimeException('Öz hesabınızı silə bilməzsiniz.');
                    DB::delete('users', $uid);
                    flash('İstifadəçi silindi.');
                }
            } catch (Throwable $ex) {
                flash($ex->getMessage(), 'error');
            }
            redirect(admin_url('users'));
        }
        $rows = DB::all('SELECT id, name, email, last_login, created_at FROM users ORDER BY id');
        $editUser = !empty($_GET['id']) ? DB::row('SELECT id, name, email FROM users WHERE id = ?', [(int)$_GET['id']]) : null;
        $title = 'İstifadəçilər';
        $view = 'users';
        break;

    default:
        redirect(admin_url());
}

function has_field(array $def, string $name): bool
{
    foreach ($def['fields'] as $f) if ($f['name'] === $name) return true;
    return false;
}

require __DIR__ . '/views/layout.php';
