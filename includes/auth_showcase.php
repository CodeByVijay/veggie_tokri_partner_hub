<?php
if (!defined('PH_APP_ENTRY')) {
    http_response_code(403);
    exit('Direct access is not permitted.');
}
/**
 * Reusable Auth Split-Screen Left Brand Showcase — Partner Hub V4
 */
$showcaseImg = $app['config']['auth']['showcase_image'];
$points = t_array($app, 'auth.showcase_points');
?>
<div class="col-lg-5 order-2 order-lg-1">
    <aside class="ph-auth-showcase" aria-label="<?= e($app['config']['platform']['name']) ?> highlights">
        <div>
            <span class="ph-eyebrow-dark"><?= e(t($app, 'auth.showcase_eyebrow')) ?></span>
            <h2 class="h3 fw-bold mt-3 mb-3 text-white">
                <?= e(t($app, 'auth.showcase_title')) ?>
            </h2>
            <ul class="list-unstyled ph-auth-points mb-4">
                <?php foreach ($points as $pt): ?>
                    <li>
                        <?= ph_icon('check', 'ph-icon ph-lime-text flex-shrink-0 mt-1', 16) ?>
                        <span><?= e($pt) ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>

        <div class="ph-auth-media-group mt-auto pt-3">
            <div class="ph-auth-photo-box mb-3">
                <img src="<?= e($showcaseImg) ?>"
                     alt="<?= e(t($app, 'auth.showcase_alt')) ?>"
                     width="864" height="1152"
                     loading="lazy">
            </div>
            <a href="index.php" class="text-decoration-none small fw-bold ph-lime-text d-inline-flex align-items-center gap-1">
                <?= ph_icon('arrow-right', 'ph-icon', 15) ?>
                <span><?= e(t($app, 'auth.back_home')) ?></span>
            </a>
        </div>
    </aside>
</div>
