<?php
if (!defined('PH_APP_ENTRY')) {
    http_response_code(403);
    exit('Direct access is not permitted.');
}
$benefits      = $app['config']['benefits'];
$defaultSlug   = $app['config']['marketing_studio']['default_slug'];
$defaultCoupon = $app['config']['marketing_studio']['default_coupon'];
$domain        = $app['config']['platform']['domain_placeholder'];
?>
<section class="ph-section ph-section-white" id="benefits" data-section="benefits">
    <div class="container">
        <div class="ph-section-head text-center mx-auto" data-reveal="up">
            <span class="ph-eyebrow-light"><?= e(t($app, 'benefits.eyebrow')) ?></span>
            <h2 class="ph-section-title mt-2"><?= e(t($app, 'benefits.title')) ?></h2>
            <p class="ph-section-lead mt-3"><?= e(t($app, 'benefits.lead')) ?></p>
        </div>

        <div class="ph-bento-grid mt-5" data-stagger-group>
            <?php foreach ($benefits as $benefit): ?>
                <?php
                $bId       = $benefit['id'];
                $sizeClass = 'bento-' . $benefit['size'];
                $variantClass = '';
                if ($bId === 'free_to_join') {
                    $variantClass = 'is-bento-midnight';
                } elseif ($bId === 'ready_creatives') {
                    $variantClass = 'is-bento-violet';
                } elseif ($bId === 'transparent_track') {
                    $variantClass = 'is-bento-lavender';
                }
                ?>
                <article class="ph-bento-card <?= e($sizeClass) ?> <?= e($variantClass) ?>" data-stagger-item>
                    <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
                        <span class="ph-bento-icon flex-shrink-0">
                            <?= ph_icon($benefit['icon'], 'ph-icon', 20) ?>
                        </span>
                        <span class="ph-bento-tag">
                            <?= e(t($app, 'benefits.items.' . $bId . '.tag')) ?>
                        </span>
                    </div>

                    <h3 class="ph-bento-title">
                        <?= e(t($app, 'benefits.items.' . $bId . '.title')) ?>
                    </h3>
                    <p class="ph-bento-desc mb-0">
                        <?= e(t($app, 'benefits.items.' . $bId . '.desc')) ?>
                    </p>

                    <?php if ($bId === 'free_to_join'): ?>
                        <div class="ph-bento-widget">
                            <div class="ph-bento-snippet justify-content-between">
                                <span class="small fw-bold text-white"><?= e(t($app, 'plans.free_label')) ?></span>
                                <span class="ph-badge-lime-ink flex-shrink-0">₹0 / mo</span>
                            </div>
                        </div>
                    <?php elseif ($bId === 'ready_creatives'): ?>
                        <div class="ph-bento-widget">
                            <div class="ph-bento-mini-gallery" aria-hidden="true">
                                <img src="assets/images/studio-veggie-box.webp" alt="" width="120" height="120" loading="lazy">
                                <img src="assets/images/studio-stirfry-kit.webp" alt="" width="120" height="120" loading="lazy">
                                <img src="assets/images/studio-curry-prep.webp" alt="" width="120" height="120" loading="lazy">
                            </div>
                        </div>
                    <?php elseif ($bId === 'custom_tools'): ?>
                        <div class="ph-bento-widget">
                            <div class="ph-bento-snippet justify-content-between">
                                <span class="ph-coupon-code-light flex-shrink-0"><?= e($defaultCoupon) ?></span>
                                <span class="small ph-muted-text fw-semibold text-truncate"><?= e($domain . '/r/' . $defaultSlug) ?></span>
                            </div>
                        </div>
                    <?php elseif ($bId === 'transparent_track'): ?>
                        <div class="ph-bento-widget">
                            <div class="ph-bento-snippet justify-content-between">
                                <span class="small fw-semibold ph-violet-ink">Real Delivered Order Attribution</span>
                                <span class="ph-badge-lavender-light flex-shrink-0">Verified Rules</span>
                            </div>
                        </div>
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
