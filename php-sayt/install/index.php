<?php
/**
 * Quraşdırma sihirbazı. Uğurlu quraşdırmadan sonra config.php yaranır və bu səhifə bağlanır.
 * Təhlükəsizlik üçün quraşdırmadan sonra /install qovluğunu silməyiniz tövsiyə olunur.
 */
define('ROOT', dirname(__DIR__));
const LANGS = ['az' => 'Azərbaycanca'];
const DEFAULT_LANG = 'az';
require ROOT . '/app/db.php';
require ROOT . '/app/schema.php';

mb_internal_encoding('UTF-8');
session_start();
if (empty($_SESSION['_csrf'])) $_SESSION['_csrf'] = bin2hex(random_bytes(32));

function h($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

$installed = is_file(ROOT . '/config.php');
$basePath = rtrim(preg_replace('#/install/?.*$#', '', str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '')), '/');
$errors = [];
$done = false;

// Mühit yoxlaması
$checks = [
    'PHP 7.4+' => version_compare(PHP_VERSION, '7.4.0', '>='),
    'PDO' => extension_loaded('pdo'),
    'PDO MySQL və ya SQLite' => extension_loaded('pdo_mysql') || extension_loaded('pdo_sqlite'),
    'mbstring' => extension_loaded('mbstring'),
    'fileinfo' => extension_loaded('fileinfo'),
    'Kök qovluq yazıla bilir (config.php üçün)' => is_writable(ROOT),
    'uploads/ yazıla bilir' => is_dir(ROOT . '/uploads') ? is_writable(ROOT . '/uploads') : is_writable(ROOT),
];

if (!$installed && ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    if (!hash_equals($_SESSION['_csrf'], (string)($_POST['_csrf'] ?? ''))) {
        $errors[] = 'Sessiya bitib, səhifəni yeniləyin.';
    }
    $driver = ($_POST['driver'] ?? 'mysql') === 'sqlite' ? 'sqlite' : 'mysql';
    $db = $driver === 'sqlite'
        ? ['driver' => 'sqlite', 'path' => ROOT . '/app/data/site.sqlite']
        : ['driver' => 'mysql', 'host' => trim($_POST['host'] ?? 'localhost'), 'port' => (int)($_POST['port'] ?? 3306), 'name' => trim($_POST['name'] ?? ''), 'user' => trim($_POST['user'] ?? ''), 'pass' => (string)($_POST['pass'] ?? '')];
    $adminName = trim($_POST['admin_name'] ?? '');
    $adminEmail = mb_strtolower(trim($_POST['admin_email'] ?? ''));
    $adminPass = (string)($_POST['admin_pass'] ?? '');
    $importDemo = !empty($_POST['import']);

    if ($driver === 'mysql' && ($db['name'] === '' || $db['user'] === '')) $errors[] = 'Verilənlər bazasının adı və istifadəçisi mütləqdir.';
    if ($adminName === '' || !filter_var($adminEmail, FILTER_VALIDATE_EMAIL)) $errors[] = 'Admin adı və düzgün e-poçt daxil edin.';
    if (strlen($adminPass) < 8) $errors[] = 'Admin şifrəsi ən azı 8 simvol olmalıdır.';

    if (!$errors) {
        try {
            if ($driver === 'sqlite' && !is_dir(ROOT . '/app/data')) mkdir(ROOT . '/app/data', 0755, true);
            DB::connect($db);
            $entities = (function () { return require ROOT . '/app/entities.php'; })();
            foreach (schema_sql($entities, $driver) as $sql) {
                try {
                    DB::pdo()->exec($sql);
                } catch (PDOException $e) {
                    // İndeks artıq mövcuddursa (təkrar quraşdırma) davam et
                    if (stripos($sql, 'CREATE INDEX') === false && stripos($sql, 'CREATE UNIQUE INDEX') === false) throw $e;
                }
            }

            $pdo = DB::pdo();
            $pdo->beginTransaction();
            if ($importDemo && is_file(__DIR__ . '/seed.json')) {
                $seed = json_decode((string)file_get_contents(__DIR__ . '/seed.json'), true);
                if (!is_array($seed)) throw new RuntimeException('seed.json oxunmadı.');
                foreach ($seed['tables'] ?? [] as $table => $rows) {
                    if ($table !== 'media' && !isset($entities[$table])) continue;
                    DB::q('DELETE FROM ' . DB::ident($table));
                    foreach ($rows as $row) {
                        foreach ($row as $k => $v) {
                            if (is_string($v) && strpos($v, '{{BASE}}') !== false) $row[$k] = str_replace('{{BASE}}', $basePath, $v);
                        }
                        if (!isset($row['created_at'])) $row['created_at'] = date('Y-m-d H:i:s');
                        if ($table !== 'media' && !isset($row['updated_at'])) $row['updated_at'] = date('Y-m-d H:i:s');
                        DB::insert($table, $row);
                    }
                }
                DB::q('DELETE FROM settings');
                foreach ($seed['settings'] ?? [] as $k => $v) {
                    DB::insert('settings', ['k' => $k, 'v' => (string)$v]);
                }
            }
            DB::q('DELETE FROM users WHERE email = ?', [$adminEmail]);
            DB::insert('users', ['name' => $adminName, 'email' => $adminEmail, 'password' => password_hash($adminPass, PASSWORD_DEFAULT), 'created_at' => date('Y-m-d H:i:s')]);
            $pdo->commit();

            $config = [
                'db' => $db,
                'base_path' => $basePath,
                'site_host' => '',
                'timezone' => 'Asia/Baku',
                'debug' => false,
                'upload_max_mb' => 30,
            ];
            $php = "<?php\n// Avtomatik yaradılıb: " . date('Y-m-d H:i') . "\nreturn " . var_export($config, true) . ";\n";
            if (file_put_contents(ROOT . '/config.php', $php) === false) {
                throw new RuntimeException('config.php yazıla bilmədi. Kök qovluğa yazma icazəsi verin.');
            }
            @chmod(ROOT . '/config.php', 0640);
            if (!is_dir(ROOT . '/uploads')) @mkdir(ROOT . '/uploads', 0755, true);
            $done = true;
            $installed = true;
        } catch (Throwable $e) {
            try { if (DB::pdo()->inTransaction()) DB::pdo()->rollBack(); } catch (Throwable $x) {}
            $errors[] = 'Xəta: ' . $e->getMessage();
        }
    }
}
?><!doctype html>
<html lang="az">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title>Quraşdırma | AZLTK &amp; LAB EXPO 2027</title>
<link rel="stylesheet" href="<?= h($basePath) ?>/admin/assets/admin.css">
<style>
  .wrap { max-width: 720px; margin: 40px auto; padding: 0 16px; }
  .box { background: #fff; border-radius: 18px; padding: 32px; box-shadow: 0 30px 70px -20px rgba(0,0,0,.45); border-top: 5px solid var(--gold-500); }
  .box h1 { font-size: 1.4rem; margin-bottom: 6px; }
  .checks { list-style: none; padding: 0; margin: 16px 0 24px; display: grid; gap: 6px; }
  .checks li { display: flex; justify-content: space-between; padding: 8px 12px; border-radius: 8px; background: var(--navy-50); font-size: .9rem; }
  .ok { color: var(--ok); font-weight: 700; } .no { color: var(--danger); font-weight: 700; }
  fieldset { border: 1px solid var(--line); border-radius: 12px; padding: 16px 18px 18px; margin: 0 0 18px; }
  legend { font-weight: 700; padding: 0 6px; color: var(--ink); }
  .row { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
  .radio { display: flex; gap: 18px; margin-bottom: 14px; }
  .radio label { display: flex; gap: 6px; align-items: center; font-weight: 600; }
  @media (max-width: 600px) { .row { grid-template-columns: 1fr; } }
</style>
</head>
<body class="login-body" style="display:block">
<div class="wrap">
  <div class="box">
    <img src="<?= h($basePath) ?>/uploads/kohne/logo-1.png" alt="" style="height:52px;margin-bottom:18px">
    <?php if ($done): ?>
      <h1>Quraşdırma tamamlandı</h1>
      <p>Sayt və admin panel hazırdır.</p>
      <div class="alert alert--error"><b>Vacib:</b> təhlükəsizlik üçün serverdən <code>install</code> qovluğunu silin.</div>
      <div class="btn-row">
        <a class="btn btn--primary" href="<?= h($basePath) ?>/admin/">Admin panelə keç</a>
        <a class="btn btn--line" href="<?= h($basePath) ?>/">Sayta bax</a>
      </div>
    <?php elseif ($installed): ?>
      <h1>Sayt artıq quraşdırılıb</h1>
      <p class="muted">Yenidən quraşdırmaq üçün əvvəlcə <code>config.php</code> faylını silin. Təhlükəsizlik üçün <code>install</code> qovluğunu silməyiniz tövsiyə olunur.</p>
      <a class="btn btn--primary" href="<?= h($basePath) ?>/admin/">Admin panel</a>
    <?php else: ?>
      <h1>AZLTK &amp; LAB EXPO 2027 saytının quraşdırılması</h1>
      <p class="muted">Hostinq panelinizdə (cPanel, hPanel) MySQL verilənlər bazası və istifadəçi yaradın, sonra məlumatları aşağıya daxil edin.</p>
      <ul class="checks">
        <?php foreach ($checks as $k => $ok): ?><li><span><?= h($k) ?></span><span class="<?= $ok ? 'ok' : 'no' ?>"><?= $ok ? 'OK' : 'YOXDUR' ?></span></li><?php endforeach; ?>
      </ul>
      <?php foreach ($errors as $er): ?><div class="alert alert--error"><?= h($er) ?></div><?php endforeach; ?>
      <form method="post" autocomplete="off">
        <input type="hidden" name="_csrf" value="<?= h($_SESSION['_csrf']) ?>">
        <fieldset>
          <legend>Verilənlər bazası</legend>
          <div class="radio">
            <label><input type="radio" name="driver" value="mysql" <?= ($_POST['driver'] ?? 'mysql') === 'mysql' ? 'checked' : '' ?>> MySQL / MariaDB (tövsiyə olunur)</label>
            <label><input type="radio" name="driver" value="sqlite" <?= ($_POST['driver'] ?? '') === 'sqlite' ? 'checked' : '' ?> <?= extension_loaded('pdo_sqlite') ? '' : 'disabled' ?>> SQLite (fayl)</label>
          </div>
          <div class="row" id="mysqlFields">
            <div class="fld"><label>Host</label><input type="text" name="host" value="<?= h($_POST['host'] ?? 'localhost') ?>"></div>
            <div class="fld"><label>Port</label><input type="number" name="port" value="<?= h($_POST['port'] ?? '3306') ?>"></div>
            <div class="fld"><label>Baza adı</label><input type="text" name="name" value="<?= h($_POST['name'] ?? '') ?>"></div>
            <div class="fld"><label>İstifadəçi</label><input type="text" name="user" value="<?= h($_POST['user'] ?? '') ?>"></div>
            <div class="fld"><label>Şifrə</label><input type="password" name="pass" value=""></div>
          </div>
        </fieldset>
        <fieldset>
          <legend>Administrator hesabı</legend>
          <div class="row">
            <div class="fld"><label>Ad</label><input type="text" name="admin_name" required value="<?= h($_POST['admin_name'] ?? 'Admin') ?>"></div>
            <div class="fld"><label>E-poçt (giriş üçün)</label><input type="email" name="admin_email" required value="<?= h($_POST['admin_email'] ?? '') ?>"></div>
            <div class="fld"><label>Şifrə (min. 8 simvol)</label><input type="password" name="admin_pass" required minlength="8" autocomplete="new-password"></div>
          </div>
        </fieldset>
        <label style="display:flex;gap:8px;align-items:center;margin-bottom:20px;font-weight:600">
          <input type="checkbox" name="import" value="1" checked> Köhnə saytdan köçürülmüş bütün məzmunu yüklə (tövsiyə olunur)
        </label>
        <button class="btn btn--primary btn--block" type="submit">Quraşdır</button>
      </form>
      <script>
        (function () {
          var f = document.getElementById('mysqlFields');
          var upd = function () { f.style.display = document.querySelector('input[name=driver]:checked').value === 'mysql' ? '' : 'none'; };
          document.querySelectorAll('input[name=driver]').forEach(function (r) { r.addEventListener('change', upd); });
          upd();
        })();
      </script>
    <?php endif; ?>
  </div>
</div>
</body>
</html>
