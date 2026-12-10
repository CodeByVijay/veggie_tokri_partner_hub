<?php
if (!defined('PH_APP_ENTRY')) {
    http_response_code(403);
    exit('Direct access is not permitted.');
}
$benefits = $app['config']['benefits'];
$defaultSlug = $app['config']['marketing_studio']['default_slug'];
$defaultCoupon = $app['config']['marketing_studio']['default_coupon'];
$domain = $app['config']['platform']['domain_placeholder'];
?>
<section class="ph-section ph-section-cream" id="benefits" data-section="benefits">
    <div class="container">
        <div class="ph-section-head text-center mx-auto" data-reveal="up">
            <span class="ph-section-eyebrow"><?= e(t($app, 'benefits.eyebrow')) ?></span>
            <h2 class="ph-section-title mt-2"><?= e(t($app, 'benefits.title')) ?></h2>
            <p class="ph-section-lead mt-3"><?= e(t($app, 'benefits.lead')) ?></p>
        </div>

        <div class="ph-bento-grid mt-5" data-stagger-group>
            <?php foreach ($benefits as $benefit): ?>
                <?php
                $bId = $benefit['id'];
                $sizeClass = 'bento-' . $benefit['size'];
                ?>
                <article class="ph-bento-card <?= e($sizeClass) ?>" data-stagger-item>
                    <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
                        <span class="ph-bento-icon">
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

                    <?php if ($bId === 'free_membership'): ?>
                        <div class="ph-bento-widget">
                            <div class="ph-bento-snippet justify-content-between">
                                <span class="small fw-bold text-success"><?= e(t($app, 'plans.free_label')) ?></span>
                                <span class="ph-mini-pill-green">₹0 / mo</span>
                            </div>
                        </div>
                    <?php elseif ($bId === 'custom_coupons'): ?>
                        <div class="ph-bento-widget">
                            <div class="ph-bento-snippet justify-content-between">
                                <span class="ph-coupon-code-light"><?= e($defaultCoupon) ?></span>
                                <span class="small fw-semibold text-muted">10% Off</span>
                            </div>
                        </div>
                    <?php elseif ($bId === 'referral_links'): ?>
                        <div class="ph-bento-widget">
                            <div class="ph-bento-snippet">
                                <?= ph_icon('qr', 'ph-icon text-success flex-shrink-0', 18) ?>
                                <span class="small fw-semibold text-truncate text-muted"><?= e($domain . '/r/' . $defaultSlug) ?></span>
                            </div>
                        </div>
                    <?php elseif ($bId === 'digital_creatives'): ?>
                        <div class="ph-bento-widget">
                            <div class="ph-bento-mini-gallery" aria-hidden="true">
                                <img src="assets/images/studio-veggie-box.webp" alt="" width="120" height="120" loading="lazy">
                                <img src="assets/images/studio-stirfry-kit.webp" alt="" width="120" height="120" loading="lazy">
                                <img src="assets/images/studio-curry-prep.webp" alt="" width="120" height="120" loading="lazy">
                            </div>
                        </div>
                    <?php elseif ($bId === 'perf_tracking'): ?>
                        <div class="ph-bento-widget">
                            <div class="ph-mini-bars" aria-hidden="true">
                                <i style="height:42%"></i>
                                <i style="height:65%"></i>
                                <i style="height:54%"></i>
                                <i style="height:92%"></i>
                                <i style="height:78%"></i>
                            </div>
                        </div>
                    <?php elseif ($bId === 'earnings_dash'): ?>
                        <div class="ph-bento-widget">
                            <div class="ph-status-bar mb-1"><span class="bg-success" style="width:78%;"></span></div>
                            <div class="d-flex justify-content-between small text-muted fw-semibold" style="font-size:0.72rem;">
                                <span><?= e(t($app, 'dashboard.status_approved')) ?></span>
                                <span>78%</span>
                            </div>
                        </div>
                    <?php elseif ($bId === 'auto_tools'): ?>
                        <div class="ph-bento-widget">
                            <div class="ph-bento-snippet">
                                <span class="ph-snippet-chip"><?= e($defaultCoupon) ?></span>
                                <?= ph_icon('arrow-right', 'ph-icon text-warning flex-shrink-0', 14) ?>
                                <span class="small text-muted fw-semibold text-truncate"><?= e($domain . '/r/' . $defaultSlug) ?></span>
                            </div>
                        </div>
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
