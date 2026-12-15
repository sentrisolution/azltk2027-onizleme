<?php
defined('ROOT') || exit;
if (!function_exists('render_box')) {
    /** Sadə məzmun bloku (köhnə şablonlarla uyğunluq üçün) */
    function render_box(string $title, ?string $html, bool $showTitle = true, string $tag = 'h2'): void
    {
        ?>
<article class="pg__main">
  <?php if ($showTitle && $title !== ''): ?><<?= $tag ?> class="pg__heading"><?= e($title) ?></<?= $tag ?>><?php endif; ?>
  <div class="prose prose--page"><?= render_html($html) ?></div>
</article>
<?php
    }
}
