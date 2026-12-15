<?php
defined('ROOT') || exit;
/** @var array $rows @var array|null $editUser */
?>
<div class="grid-2">
  <section class="panel panel--flush">
    <table class="table">
      <thead><tr><th>AD</th><th>E-POÇT</th><th>SON GİRİŞ</th><th></th></tr></thead>
      <tbody>
        <?php foreach ($rows as $u): ?>
          <tr>
            <td><b><?= e($u['name']) ?></b></td>
            <td><?= e($u['email']) ?></td>
            <td class="nowrap"><?= $u['last_login'] ? e(date('d.m.Y H:i', strtotime($u['last_login']))) : '' ?></td>
            <td class="actions">
              <a class="icon-btn" href="<?= e(admin_url('users', ['id' => $u['id']])) ?>"><?= icon('edit') ?></a>
              <?php if ((int)$u['id'] !== (int)admin_user()['id']): ?>
              <form method="post"><?= csrf_field() ?><input type="hidden" name="act" value="delete"><input type="hidden" name="id" value="<?= (int)$u['id'] ?>"><button class="icon-btn icon-btn--danger" data-confirm="İstifadəçi silinsin?"><?= icon('trash') ?></button></form>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </section>
  <section class="panel">
    <h2><?= $editUser ? 'İstifadəçini redaktə et' : 'Yeni istifadəçi' ?></h2>
    <form method="post" class="fields fields--side" autocomplete="off">
      <?= csrf_field() ?>
      <input type="hidden" name="act" value="save"><input type="hidden" name="id" value="<?= (int)($editUser['id'] ?? 0) ?>">
      <div class="fld"><label>Ad</label><input type="text" name="name" required value="<?= e($editUser['name'] ?? '') ?>"></div>
      <div class="fld"><label>E-poçt</label><input type="email" name="email" required value="<?= e($editUser['email'] ?? '') ?>"></div>
      <div class="fld"><label>Şifrə <?= $editUser ? '<small class="muted">(dəyişmək istəmirsinizsə boş saxlayın)</small>' : '' ?></label><input type="password" name="password" minlength="8" autocomplete="new-password" <?= $editUser ? '' : 'required' ?>></div>
      <div class="btn-row">
        <button class="btn btn--primary" type="submit"><?= icon('check') ?>Saxla</button>
        <?php if ($editUser): ?><a class="btn btn--ghost" href="<?= e(admin_url('users')) ?>">Ləğv et</a><?php endif; ?>
      </div>
    </form>
  </section>
</div>
