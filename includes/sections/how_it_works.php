<?php
if (!defined('PH_APP_ENTRY')) {
    http_response_code(403);
    exit('Direct access is not permitted.');
}
$steps      = $app['config']['how_it_works'];
$demoCoupon = $app['config']['hero']['demo_coupon'];
?>
<section class="ph-section ph-section-white" id="how-it-works" data-section="how-it-works">
    <div class="container">
        <div class="ph-section-head text-center mx-auto" data-reveal="up">
            <span class="ph-eyebrow-light"><?= e(t($app, 'how_it_works.eyebrow')) ?></span>
            <h2 class="ph-section-title mt-2"><?= e(t($app, 'how_it_works.title')) ?></h2>
            <p class="ph-section-lead mt-3"><?= e(t($app, 'how_it_works.lead')) ?></p>
        </div>

        <div class="ph-journey-stage mt-5">
            <!-- Animated Gradient Connector Ribbon (Desktop) -->
            <svg class="ph-journey-svg-line d-none d-lg-block" viewBox="0 0 900 32" fill="none" preserveAspectRatio="none" aria-hidden="true">
                <defs>
                    <linearGradient id="phJourneyGradV4" x1="0" y1="0" x2="900" y2="0" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#7545FF"/>
                        <stop offset="50%" stop-color="#FF776D"/>
                        <stop offset="100%" stop-color="#89B800"/>
                    </linearGradient>
                </defs>
                <path d="M12 16 C 160 3, 240 29, 360 16 C 480 3, 600 29, 720 16 C 800 7, 860 16, 888 16"
                      stroke="rgba(117,69,255,0.16)" stroke-width="3.5" stroke-linecap="round"/>
                <path id="phJourneyStroke"
                      d="M12 16 C 160 3, 240 29, 360 16 C 480 3, 600 29, 720 16 C 800 7, 860 16, 888 16"
                      stroke="url(#phJourneyGradV4)" stroke-width="3.5" stroke-linecap="round" stroke-dasharray="960" stroke-dashoffset="0"/>
            </svg>

            <div class="row g-3 g-lg-4 ph-journey-row" data-stagger-group>
                <?php foreach ($steps as $idx => $step): ?>
                    <?php $sId = $step['id']; ?>
                    <div class="col-md-6 col-lg-3" data-stagger-item>
                        <article class="ph-journey-node step-idx-<?= e($idx + 1) ?>">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <span class="ph-step-orb">
                                    <?= ph_icon($step['icon'], 'ph-icon flex-shrink-0', 22) ?>
                                </span>
                                <span class="ph-step-num"><?= e($step['step']) ?></span>
                            </div>

                            <h3 class="h5 fw-bold mb-2">
                                <?= e(t($app, 'how_it_works.steps.' . $sId . '.title')) ?>
                            </h3>
                            <p class="small ph-muted-text mb-3">
                                <?= e(t($app, 'how_it_works.steps.' . $sId . '.desc')) ?>
                            </p>

                            <div class="ph-step-artifact">
                                <span class="text-truncate"><?= e(t($app, 'how_it_works.steps.' . $sId . '.highlight')) ?></span>
                                <?php if ($sId === 'join'): ?>
                                    <span class="ph-badge-lime-ink flex-shrink-0">₹0</span>
                                <?php elseif ($sId === 'create'): ?>
                                    <span class="ph-coupon-code-light flex-shrink-0"><?= e($demoCoupon) ?></span>
                                <?php elseif ($sId === 'share'): ?>
                                    <span class="d-inline-flex gap-1 ph-violet-icon flex-shrink-0">
                                        <?= ph_icon('instagram', 'ph-icon', 14) ?>
                                        <?= ph_icon('message', 'ph-icon', 14) ?>
                                    </span>
                                <?php else: ?>
                                    <?= ph_icon('badge-check', 'ph-icon ph-violet-icon flex-shrink-0', 16) ?>
                                <?php endif; ?>
                            </div>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>
