<?php
if (!defined('PH_APP_ENTRY')) {
    http_response_code(403);
    exit('Direct access is not permitted.');
}
$steps = $app['config']['how_it_works'];
$demoCoupon = $app['config']['hero']['demo_coupon'];
?>
<section class="ph-section ph-section-white" id="how-it-works" data-section="how-it-works">
    <div class="container">
        <div class="ph-section-head text-center mx-auto" data-reveal="up">
            <span class="ph-section-eyebrow"><?= e(t($app, 'how_it_works.eyebrow')) ?></span>
            <h2 class="ph-section-title mt-2"><?= e(t($app, 'how_it_works.title')) ?></h2>
            <p class="ph-section-lead mt-3"><?= e(t($app, 'how_it_works.lead')) ?></p>
        </div>

        <div class="ph-journey-stage mt-5">
            <!-- Animated SVG Stroke Path (desktop) -->
            <svg class="ph-journey-svg-line d-none d-lg-block" viewBox="0 0 900 28" fill="none" preserveAspectRatio="none" aria-hidden="true">
                <path d="M10 14 C 160 2, 240 26, 360 14 C 480 2, 600 26, 720 14 C 800 6, 860 14, 890 14"
                      stroke="rgba(67,140,69,0.22)" stroke-width="3" stroke-linecap="round"/>
                <path id="phJourneyStroke"
                      d="M10 14 C 160 2, 240 26, 360 14 C 480 2, 600 26, 720 14 C 800 6, 860 14, 890 14"
                      stroke="#438C45" stroke-width="3" stroke-linecap="round" stroke-dasharray="960" stroke-dashoffset="0"/>
            </svg>

            <div class="row g-4" data-stagger-group>
                <?php foreach ($steps as $idx => $step): ?>
                    <?php $sId = $step['id']; ?>
                    <div class="col-md-6 col-lg-3" data-stagger-item>
                        <article class="ph-journey-node">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <span class="ph-step-orb">
                                    <?= ph_icon($step['icon'], 'ph-icon', 22) ?>
                                </span>
                                <span class="ph-step-num"><?= e($step['step']) ?></span>
                            </div>

                            <h3 class="h5 fw-bold mb-2">
                                <?= e(t($app, 'how_it_works.steps.' . $sId . '.title')) ?>
                            </h3>
                            <p class="small text-muted mb-3">
                                <?= e(t($app, 'how_it_works.steps.' . $sId . '.desc')) ?>
                            </p>

                            <div class="ph-step-artifact">
                                <span><?= e(t($app, 'how_it_works.steps.' . $sId . '.highlight')) ?></span>
                                <?php if ($sId === 'join'): ?>
                                    <span class="ph-mini-pill-green">₹0</span>
                                <?php elseif ($sId === 'marketing_kit'): ?>
                                    <span class="ph-coupon-code-light" style="font-size:0.72rem;padding:0.12rem 0.42rem;"><?= e($demoCoupon) ?></span>
                                <?php elseif ($sId === 'promote'): ?>
                                    <span class="d-inline-flex gap-1 text-success">
                                        <?= ph_icon('instagram', 'ph-icon', 14) ?>
                                        <?= ph_icon('message', 'ph-icon', 14) ?>
                                    </span>
                                <?php else: ?>
                                    <?= ph_icon('check', 'ph-icon text-success', 16) ?>
                                <?php endif; ?>
                            </div>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>
