<?php defined('ROOT') || exit; /** @var string $error */ ?><!doctype html>
<html lang="az">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title>Giriş | Admin panel</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= base_path() ?>/admin/assets/admin.css?v=<?= filemtime(__DIR__ . '/../assets/admin.css') ?>">
</head>
<body class="login-body">
  <form class="login" method="post" action="<?= e(admin_url('login')) ?>">
    <img class="login__logo" src="<?= e(media_url(setting('logo', false, 'uploads/kohne/logo-1.png'))) ?>" alt="">
    <h1>Admin panelə giriş</h1>
    <?php if ($error): ?><div class="alert alert--error"><?= e($error) ?></div><?php endif; ?>
    <?= csrf_field() ?>
    <label class="fld"><span>E-poçt</span><input type="email" name="email" required autofocus autocomplete="username" value="<?= e($_POST['email'] ?? '') ?>"></label>
    <label class="fld"><span>Şifrə</span><input type="password" name="password" required autocomplete="current-password"></label>
    <button class="btn btn--primary btn--block" type="submit">Daxil ol</button>
    <a class="login__back" href="<?= e(base_path() . '/') ?>">← Sayta qayıt</a>
  </form>
</body>
</html>
