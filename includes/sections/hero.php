<?php
if (!defined('PH_APP_ENTRY')) {
    http_response_code(403);
    exit('Direct access is not permitted.');
}
$heroCfg = $app['config']['hero'];
$domain  = $app['config']['platform']['domain_placeholder'];
?>
<section class="ph-hero" id="home" data-section="home">
    <div class="ph-hero-backdrop" aria-hidden="true">
        <div class="ph-hero-grid-pattern"></div>
        <div class="ph-hero-glow ph-hero-glow-violet" data-parallax="0.16"></div>
        <div class="ph-hero-glow ph-hero-glow-coral" data-parallax="-0.12"></div>
        <div class="ph-hero-glow ph-hero-glow-lime" data-parallax="0.08"></div>
        <svg class="ph-hero-orbit-svg" viewBox="0 0 600 600" fill="none">
            <circle cx="300" cy="300" r="228" stroke="url(#phHeroOrbit)" stroke-width="1.25" stroke-dasharray="7 11"/>
            <circle cx="300" cy="300" r="154" stroke="rgba(255,119,109,0.24)" stroke-width="1"/>
            <defs>
                <linearGradient id="phHeroOrbit" x1="70" y1="70" x2="530" y2="530" gradientUnits="userSpaceOnUse">
                    <stop offset="0%" stop-color="#7545FF" stop-opacity="0.55"/>
                    <stop offset="50%" stop-color="#FF776D" stop-opacity="0.4"/>
                    <stop offset="100%" stop-color="#D5FA62" stop-opacity="0.45"/>
                </linearGradient>
            </defs>
        </svg>
    </div>

    <div class="container position-relative">
        <div class="row align-items-center g-4 g-xl-5">
            <!-- Story Copy Column -->
            <div class="col-lg-6">
                <div class="ph-hero-copy">
                    <span class="ph-hero-eyebrow" data-hero-fade>
                        <span class="ph-eyebrow-spark" aria-hidden="true"></span>
                        <span><?= e(t($app, 'hero.eyebrow')) ?></span>
                    </span>

                    <h1 class="ph-hero-title mt-3" aria-label="<?= e(t($app, 'hero.headline_line1') . ' ' . t($app, 'hero.headline_line2') . ' ' . t($app, 'hero.headline_line3')) ?>">
                        <span class="ph-line-clip"><span class="ph-line-inner" data-hero-line><?= e(t($app, 'hero.headline_line1')) ?></span></span>
                        <span class="ph-line-clip"><span class="ph-line-inner" data-hero-line><?= e(t($app, 'hero.headline_line2')) ?></span></span>
                        <span class="ph-line-clip"><span class="ph-line-inner ph-grad-text" data-hero-line><?= e(t($app, 'hero.headline_line3')) ?></span></span>
                    </h1>

                    <p class="ph-hero-subtitle mt-3" data-hero-fade>
                        <?= e(t($app, 'hero.subtitle')) ?>
                    </p>

                    <div class="ph-hero-actions d-flex flex-wrap align-items-center gap-3 mt-4" data-hero-fade>
                        <a href="register.php" class="btn ph-btn-lime ph-btn-lg ph-magnetic">
                            <span><?= e(t($app, 'hero.cta_primary')) ?></span>
                            <?= ph_icon('arrow-right', 'ph-icon', 18) ?>
                        </a>
                        <a href="#who-can-join" class="btn ph-btn-dark-ghost ph-btn-lg">
                            <span><?= e(t($app, 'hero.cta_secondary')) ?></span>
                        </a>
                    </div>

                    <ul class="list-unstyled ph-hero-pillars mt-4 mb-0" data-hero-fade aria-label="Core participation benefits">
                        <?php foreach (t_array($app, 'hero.trust') as $point): ?>
                            <li>
                                <span class="ph-pillar-dot" aria-hidden="true"></span>
                                <span><?= e($point) ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>

            <!-- Interactive Creator Kit Composition (Zero Financial Figures) -->
            <div class="col-lg-6">
                <div class="ph-hero-stage" data-hero-stage>
                    <div class="ph-hero-frame" data-parallax="-0.06">
                        <img src="<?= e($heroCfg['image']) ?>"
                             alt="<?= e(t($app, 'hero.visual.image_alt')) ?>"
                             width="1152" height="864"
                             class="ph-hero-plate-img"
                             fetchpriority="high">
                        <div class="ph-hero-frame-scrim" aria-hidden="true"></div>
                        <span class="ph-hero-demo-chip">
                            <span class="ph-pulse-dot" aria-hidden="true"></span>
                            <span><?= e(t($app, 'hero.visual.demo_pill')) ?></span>
                        </span>
                        <span class="ph-hero-creator-chip">
                            <?= ph_icon('video', 'ph-icon flex-shrink-0', 14) ?>
                            <span>@<?= e($heroCfg['demo_referral_slug']) ?> &middot; <?= e($heroCfg['demo_preview_theme']) ?></span>
                        </span>
                    </div>

                    <!-- Layered Social Reel Creative + Coupon & Referral Tool Deck -->
                    <div class="ph-hero-deck">
                        <div class="ph-hero-card ph-hero-card-reel" data-hero-float>
                            <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                                <span class="ph-badge-lavender-dark"><?= e(t($app, 'hero.visual.studio_tag')) ?></span>
                                <?= ph_icon('instagram', 'ph-icon opacity-75 flex-shrink-0', 15) ?>
                            </div>
                            <div class="ph-hero-reel-mini">
                                <img src="assets/images/studio-stirfry-kit.webp" alt="" width="72" height="72" class="ph-hero-reel-thumb flex-shrink-0">
                                <div class="min-w-0">
                                    <div class="ph-hero-card-title text-truncate">Reel Story Kit</div>
                                    <div class="ph-hero-card-sub"><?= e(t($app, 'hero.visual.creative_caption')) ?></div>
                                </div>
                            </div>
                            <div class="ph-hero-mini-bars mt-2" aria-hidden="true">
                                <i style="width:68%;"></i>
                            </div>
                        </div>

                        <div class="ph-hero-card ph-hero-card-kit" data-hero-float>
                            <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                                <span class="ph-badge-coral-dark"><?= e(t($app, 'hero.visual.coupon_badge')) ?></span>
                                <?= ph_icon('ticket', 'ph-icon opacity-75 flex-shrink-0', 15) ?>
                            </div>
                            <div class="ph-hero-card-label"><?= e(t($app, 'hero.visual.coupon_label')) ?></div>
                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mt-1">
                                <span class="ph-coupon-code"><?= e($heroCfg['demo_coupon']) ?></span>
                                <span class="ph-hero-qr-chip">
                                    <?= ph_icon('qr', 'ph-icon flex-shrink-0', 13) ?>
                                    <span>QR Ready</span>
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
