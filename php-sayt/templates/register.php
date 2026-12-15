<?php
defined('ROOT') || exit;
/** @var array $fields @var bool $open @var string $closedReason @var array $errors @var array $values @var array|null $done @var string $preselect @var string $title */
?>
<article class="box">
  <div class="box__body">
    <?php if ($done): ?>
      <div class="reg-ok">
        <div class="reg-ok__no"><small>Qeydiyyat nömrəniz</small><b><?= e($done['no']) ?></b></div>
        <div class="prose"><?= strtr(render_html(setting('reg_success', false, '<p>Qeydiyyatınız uğurla qəbul olundu.</p>')), ['{no}' => e($done['no']), '{name}' => e($done['name'])]) ?></div>
        <p><a class="rbtn rbtn--line" href="<?= e(url()) ?>">Ana səhifəyə qayıt</a></p>
      </div>
    <?php elseif (!$open): ?>
      <div class="prose reg-closed">
        <?php if ($closedReason === 'full'): ?>
          <p>İştirakçı sayı limitə çatdığı üçün qeydiyyat bağlanıb.</p>
        <?php else: ?>
          <?= render_html(setting('reg_closed_text', false, '<p>Qeydiyyat hazırda bağlıdır.</p>')) ?>
        <?php endif; ?>
      </div>
    <?php else: ?>
      <?php if ($intro = setting('reg_intro')): ?><div class="prose reg-intro"><?= render_html($intro) ?></div><?php endif; ?>
      <?php if ($errors): ?>
        <div class="reg-alert"><?= e($errors['_'] ?? 'Zəhmət olmasa, qırmızı ilə qeyd olunan sahələri yoxlayın.') ?></div>
      <?php endif; ?>
      <form class="reg" method="post" action="<?= e(register_url()) ?>" novalidate>
        <?= csrf_field() ?>
        <div class="reg__hp" aria-hidden="true"><label>Vebsayt<input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
        <div class="reg__grid">
        <?php foreach ($fields as $f):
            $k = $f['name'];
            $id = 'r_' . preg_replace('/\W+/', '_', $k);
            $req = (int)$f['required'];
            $err = $errors[$k] ?? '';
            $opts = lines_to_array($f['options']);
            $val = $values[$k] ?? null;
            if ($val === null && $preselect !== '' && in_array($preselect, $opts, true)) $val = $f['type'] === 'checkbox' ? [$preselect] : $preselect;
            $cls = 'reg__f reg__f--' . ($f['width'] === 'half' ? 'half' : 'full') . ($err ? ' has-error' : '');
            $lbl = e($f['label']) . ($req ? ' <i>*</i>' : '');
            $ph = $f['placeholder'] !== '' ? ' placeholder="' . e($f['placeholder']) . '"' : '';
            if ($f['type'] === 'heading'): ?>
          <h3 class="reg__h"><?= e($f['label']) ?></h3>
          <?php if ($f['help'] !== ''): ?><p class="reg__hint reg__hint--h"><?= e($f['help']) ?></p><?php endif; ?>
          <?php continue; endif; ?>
          <div class="<?= $cls ?>">
            <?php switch ($f['type']):
                case 'textarea': ?>
              <label for="<?= $id ?>"><?= $lbl ?></label>
              <textarea id="<?= $id ?>" name="f[<?= e($k) ?>]" rows="4"<?= $ph ?><?= $req ? ' required' : '' ?>><?= e((string)$val) ?></textarea>
            <?php break; case 'select': ?>
              <label for="<?= $id ?>"><?= $lbl ?></label>
              <select id="<?= $id ?>" name="f[<?= e($k) ?>]"<?= $req ? ' required' : '' ?>>
                <option value=""><?= e($f['placeholder'] ?: 'Seçin') ?></option>
                <?php foreach ($opts as $o): ?><option<?= (string)$val === $o ? ' selected' : '' ?>><?= e($o) ?></option><?php endforeach; ?>
              </select>
            <?php break; case 'radio': case 'checkbox': $multi = $f['type'] === 'checkbox'; ?>
              <span class="reg__label"><?= $lbl ?></span>
              <div class="reg__opts">
                <?php foreach ($opts as $i => $o): $chk = $multi ? in_array($o, (array)$val, true) : (string)$val === $o; ?>
                  <label class="reg__opt"><input type="<?= $multi ? 'checkbox' : 'radio' ?>" name="f[<?= e($k) ?>]<?= $multi ? '[]' : '' ?>" value="<?= e($o) ?>"<?= $chk ? ' checked' : '' ?>><span><?= e($o) ?></span></label>
                <?php endforeach; ?>
              </div>
            <?php break; case 'consent': ?>
              <label class="reg__opt reg__opt--consent"><input type="checkbox" name="f[<?= e($k) ?>]" value="1"<?= $val ? ' checked' : '' ?>><span><?= $lbl ?></span></label>
            <?php break; default:
                $type = in_array($f['type'], ['email', 'tel', 'number', 'date'], true) ? $f['type'] : 'text'; ?>
              <label for="<?= $id ?>"><?= $lbl ?></label>
              <input type="<?= $type ?>" id="<?= $id ?>" name="f[<?= e($k) ?>]" value="<?= e((string)$val) ?>"<?= $ph ?><?= $req ? ' required' : '' ?><?= $type === 'email' ? ' autocomplete="email"' : ($type === 'tel' ? ' autocomplete="tel"' : '') ?>>
            <?php endswitch; ?>
            <?php if ($err): ?><small class="reg__err"><?= e($err) ?></small><?php elseif ($f['help'] !== ''): ?><small class="reg__hint"><?= e($f['help']) ?></small><?php endif; ?>
          </div>
        <?php endforeach; ?>
        </div>
        <button class="rbtn" type="submit">Qeydiyyatdan keç</button>
        <p class="reg__note"><i>*</i> ilə qeyd olunan sahələr mütləqdir.</p>
      </form>
    <?php endif; ?>
  </div>
</article>
