<?php defined('ROOT') || exit; ?>
<div class="wrap pg pg--full">
  <article class="pg__main empty">
    <p class="empty__code">404</p>
    <p><?= e(L('Axtardığınız səhifə mövcud deyil və ya köçürülüb.')) ?></p>
    <p><a class="btn" href="<?= e(url()) ?>"><?= e(L('Ana səhifəyə qayıt')) ?><?= icon('arrow-right', 'ic', 2) ?></a></p>
  </article>
</div>
