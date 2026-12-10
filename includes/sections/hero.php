<?php
if (!defined('PH_APP_ENTRY')) {
    http_response_code(403);
    exit('Direct access is not permitted.');
}
$heroCfg = $app['config']['hero'];
$currency = $app['config']['platform']['currency']['symbol'];
$domain = $app['config']['platform']['domain_placeholder'];
?>
<section class="ph-hero" id="home" data-section="home">
    <div class="ph-hero-backdrop" aria-hidden="true">
        <div class="ph-hero-glow ph-hero-glow-1" data-parallax="0.18"></div>
        <div class="ph-hero-glow ph-hero-glow-2" data-parallax="-0.12"></div>
    </div>

    <div class="container position-relative">
        <div class="row align-items-center g-4 g-xl-5">
            <div class="col-lg-6">
                <div class="ph-hero-copy">
                    <span class="ph-hero-eyebrow" data-hero-stagger>
                        <?= ph_icon('leaf', 'ph-icon', 15) ?>
                        <span><?= e(t($app, 'hero.eyebrow')) ?></span>
                    </span>

                    <h1 class="ph-hero-title mt-3" data-hero-stagger>
                        <span class="d-block"><?= e(t($app, 'hero.headline_line1')) ?></span>
                        <span class="d-block ph-hero-gradient-word"><?= e(t($app, 'hero.headline_line2')) ?></span>
                    </h1>

                    <p class="ph-hero-subtitle mt-3" data-hero-stagger>
                        <?= e(t($app, 'hero.subtitle')) ?>
                    </p>

                    <div class="ph-hero-tagline mb-4" data-hero-stagger>
                        <?= ph_icon('zap', 'ph-icon', 14) ?>
                        <span><?= e(t($app, 'hero.tagline')) ?></span>
                    </div>

                    <div class="d-flex flex-wrap align-items-center gap-3" data-hero-stagger>
                        <a href="register.php" class="btn ph-btn-orange ph-btn-lg ph-magnetic">
                            <span><?= e(t($app, 'hero.cta_primary')) ?></span>
                            <?= ph_icon('arrow-right', 'ph-icon', 18) ?>
                        </a>
                        <a href="#how-it-works" class="btn ph-btn-light-outline ph-btn-lg">
                            <span><?= e(t($app, 'hero.cta_secondary')) ?></span>
                        </a>
                    </div>

                    <ul class="list-unstyled ph-hero-trust-row mt-4 mb-0" data-hero-stagger aria-label="Key program highlights">
                        <li>
                            <?= ph_icon('badge-check', 'ph-icon', 17) ?>
                            <span><?= e(t($app, 'hero.trust.free_join')) ?></span>
                        </li>
                        <li>
                            <?= ph_icon('shield', 'ph-icon', 17) ?>
                            <span><?= e(t($app, 'hero.trust.no_investment')) ?></span>
                        </li>
                        <li>
                            <?= ph_icon('shopping-bag', 'ph-icon', 17) ?>
                            <span><?= e(t($app, 'hero.trust.eligible_sales')) ?></span>
                        </li>
                        <li>
                            <?= ph_icon('smartphone', 'ph-icon', 17) ?>
                            <span><?= e(t($app, 'hero.trust.digital_only')) ?></span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="ph-hero-composition" data-hero-stage>
                    <div class="ph-hero-plate" data-parallax="-0.08">
                        <img src="<?= e($heroCfg['image']) ?>"
                             alt="<?= e(t($app, 'hero.visual.image_alt')) ?>"
                             width="1080" height="900"
                             class="ph-hero-plate-img"
                             fetchpriority="high">
                        <span class="ph-hero-demo-chip">
                            <?= ph_icon('info', 'ph-icon', 13) ?>
                            <span><?= e(t($app, 'hero.visual.demo_pill')) ?></span>
                        </span>
                    </div>

                    <div class="ph-hero-float-grid">
                        <div class="ph-hero-ui-card ph-hero-ui-earnings" data-hero-float>
                            <div class="d-flex align-items-center justify-content-between gap-2 mb-1">
                                <span class="ph-hero-ui-label"><?= e(t($app, 'hero.visual.earnings_label')) ?></span>
                                <span class="ph-mini-pill-green"><?= e(t($app, 'brand.demo_badge')) ?></span>
                            </div>
                            <div class="ph-hero-ui-amount">
                                <?= e(ph_format_inr($heroCfg['demo_earnings_value'], $currency)) ?>
                            </div>
                            <div class="ph-hero-ui-sub">
                                <?= e(t($app, 'hero.visual.earnings_note', ['{orders}' => (string) $heroCfg['demo_orders_count']])) ?>
                            </div>
                        </div>

                        <div class="ph-hero-ui-card ph-hero-ui-kit" data-hero-float>
                            <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                                <span class="small fw-semibold opacity-75"><?= e(t($app, 'hero.visual.coupon_label')) ?></span>
                                <span class="ph-mini-pill-dark"><?= e(t($app, 'hero.visual.coupon_badge')) ?></span>
                            </div>
                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                                <span class="ph-coupon-code"><?= e($heroCfg['demo_coupon']) ?></span>
                                <span class="small fw-semibold text-warning d-inline-flex align-items-center gap-1">
                                    <?= ph_icon('sparkles', 'ph-icon', 13) ?>
                                    <span><?= e(t($app, 'hero.visual.creative_caption')) ?></span>
                                </span>
                            </div>
                            <div class="ph-hero-ref-pill mt-2">
                                <?= ph_icon('link', 'ph-icon flex-shrink-0', 13) ?>
                                <span class="text-truncate"><?= e($domain . '/r/' . $heroCfg['demo_referral_slug']) ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
