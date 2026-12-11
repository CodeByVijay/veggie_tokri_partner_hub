<?php
if (!defined('PH_APP_ENTRY')) {
    http_response_code(403);
    exit('Direct access is not permitted.');
}
$plansCfg      = $app['config']['plans'];
$currency      = $app['config']['platform']['currency']['symbol'];
$paidEnabled   = !empty($app['config']['features']['paid_plans_preview']);
$visiblePlans  = array_values(array_filter(
    $plansCfg['items'],
    static function ($p) {
        return !empty($p['visible']);
    }
));
?>
<section class="ph-section ph-section-lavender" id="plans" data-section="plans">
    <div class="container">
        <div class="ph-section-head text-center mx-auto" data-reveal="up">
            <span class="ph-eyebrow-light"><?= e(t($app, 'plans.eyebrow')) ?></span>
            <h2 class="ph-section-title mt-2"><?= e(t($app, 'plans.title')) ?></h2>
            <p class="ph-section-lead mt-3"><?= e(t($app, 'plans.lead')) ?></p>
        </div>

        <?php if (!$paidEnabled): ?>
            <?php $basicFeatures = t_array($app, 'plans.basic.features'); ?>
            <div class="row g-4 mt-4 align-items-stretch justify-content-center" data-stagger-group>
                <div class="col-md-6 col-lg-5" data-stagger-item>
                    <article class="ph-plan-card is-free h-100 d-flex flex-column">
                        <div class="ph-plan-top">
                            <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                                <h3 class="ph-plan-name mb-0"><?= e(t($app, 'plans.basic.name')) ?></h3>
                                <span class="ph-badge-lime-ink"><?= e(t($app, 'plans.free_label')) ?></span>
                            </div>

                            <p class="ph-plan-tagline"><?= e(t($app, 'plans.basic.tagline')) ?></p>

                            <div class="ph-plan-price-row mt-3">
                                <span class="ph-plan-price"><?= e(t($app, 'plans.free_label')) ?></span>
                            </div>
                        </div>

                        <ul class="list-unstyled ph-plan-features mt-4 mb-4 flex-grow-1">
                            <?php foreach ($basicFeatures as $feat): ?>
                                <li>
                                    <?= ph_icon('check', 'ph-icon ph-feat-check', 16) ?>
                                    <span><?= e($feat) ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ul>

                        <a href="register.php" class="btn w-100 ph-btn-lime">
                            <span><?= e(t($app, 'plans.basic.cta')) ?></span>
                            <?= ph_icon('arrow-right', 'ph-icon', 16) ?>
                        </a>
                    </article>
                </div>

                <div class="col-md-6 col-lg-5" data-stagger-item>
                    <article class="ph-plan-card h-100 d-flex flex-column justify-content-between" style="background: linear-gradient(155deg, rgba(117, 69, 255, 0.06) 0%, rgba(255, 119, 109, 0.05) 100%); border-style: dashed;">
                        <div>
                            <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                                <span class="ph-badge-lavender-light"><?= e(t($app, 'plans.coming_soon_badge')) ?></span>
                                <?= ph_icon('sparkles', 'ph-icon ph-violet-icon', 20) ?>
                            </div>
                            <h3 class="ph-plan-name mt-3 mb-2"><?= e(t($app, 'plans.coming_soon_title')) ?></h3>
                            <p class="ph-plan-tagline mb-0"><?= e(t($app, 'plans.coming_soon_desc')) ?></p>
                        </div>

                        <div class="mt-4 pt-3 border-top border-light-subtle">
                            <p class="small ph-muted-text mb-0">
                                Every partner starts free on the Basic Plan with no obligation to upgrade later.
                            </p>
                        </div>
                    </article>
                </div>
            </div>
        <?php else: ?>
        <!-- Illustrative Notice + Compact Billing Switch -->
        <div class="d-flex flex-column align-items-center gap-3 mt-4" data-reveal="up">
            <div class="ph-plans-notice">
                <?= ph_icon('info', 'ph-icon flex-shrink-0', 16) ?>
                <span><?= e(t($app, 'plans.illustrative_note')) ?></span>
            </div>

            <div class="ph-billing-toggle" role="group" aria-label="Billing interval toggle">
                <button type="button" class="ph-billing-btn is-active" data-billing="monthly" aria-pressed="true">
                    <?= e(t($app, 'plans.billing_monthly')) ?>
                </button>
                <button type="button" class="ph-billing-btn" data-billing="quarterly" aria-pressed="false">
                    <span><?= e(t($app, 'plans.billing_quarterly')) ?></span>
                    <span class="ph-billing-save"><?= e(t($app, 'plans.quarterly_badge')) ?></span>
                </button>
            </div>
        </div>

        <!-- Compact Tier Cards: Starter Free Welcoming, Plus/Pro Clearly Optional -->
        <div class="row g-4 mt-3 align-items-stretch justify-content-center" data-stagger-group>
            <?php foreach ($visiblePlans as $plan): ?>
                <?php
                $pId    = $plan['id'];
                $isPop  = !empty($plan['popular']);
                $isFree = !empty($plan['is_free']);
                $features = t_array($app, 'plans.items.' . $pId . '.features');
                ?>
                <div class="col-md-6 col-lg-4" data-stagger-item>
                    <article class="ph-plan-card <?= $isPop ? 'is-popular' : '' ?> <?= $isFree ? 'is-free' : '' ?> h-100 d-flex flex-column">
                        <div class="ph-plan-top">
                            <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                                <h3 class="ph-plan-name mb-0"><?= e(t($app, 'plans.items.' . $pId . '.name')) ?></h3>
                                <?php if ($isFree): ?>
                                    <span class="ph-badge-lime-ink"><?= e(t($app, 'plans.free_label')) ?></span>
                                <?php elseif ($isPop): ?>
                                    <span class="ph-badge-coral-light"><?= e(t($app, 'plans.popular_badge')) ?></span>
                                <?php endif; ?>
                            </div>

                            <p class="ph-plan-tagline"><?= e(t($app, 'plans.items.' . $pId . '.tagline')) ?></p>

                            <div class="ph-plan-price-row mt-3">
                                <?php if ($isFree): ?>
                                    <span class="ph-plan-price"><?= e($currency) ?>0</span>
                                    <span class="ph-plan-period"><?= e(t($app, 'plans.free_label')) ?></span>
                                <?php else: ?>
                                    <span class="ph-plan-price"
                                          data-price-monthly="<?= e($plan['monthly_price']) ?>"
                                          data-price-quarterly="<?= e($plan['quarterly_price']) ?>">
                                        <?= e(ph_format_inr($plan['monthly_price'], $currency)) ?>
                                    </span>
                                    <span class="ph-plan-period"
                                          data-period-monthly="<?= e(t($app, 'plans.per_month')) ?>"
                                          data-period-quarterly="<?= e(t($app, 'plans.per_quarter')) ?>">
                                        <?= e(t($app, 'plans.per_month')) ?>
                                    </span>
                                <?php endif; ?>
                            </div>

                            <div class="ph-plan-rate-pill mt-3">
                                <span><?= e(t($app, 'plans.commission_label')) ?>:</span>
                                <strong><?= e($plan['commission_rate']) ?></strong>
                            </div>
                        </div>

                        <div class="ph-plan-limits mt-3">
                            <div class="ph-limit-item">
                                <span><?= e(t($app, 'plans.limit_creatives')) ?></span>
                                <strong><?= e($plan['limits']['creatives']) ?></strong>
                            </div>
                            <div class="ph-limit-item">
                                <span><?= e(t($app, 'plans.limit_coupons')) ?></span>
                                <strong><?= e($plan['limits']['coupons']) ?></strong>
                            </div>
                            <div class="ph-limit-item">
                                <span><?= e(t($app, 'plans.limit_analytics')) ?></span>
                                <strong><?= e($plan['limits']['analytics']) ?></strong>
                            </div>
                        </div>

                        <ul class="list-unstyled ph-plan-features mt-3 mb-4 flex-grow-1">
                            <?php foreach ($features as $feat): ?>
                                <li>
                                    <?= ph_icon('check', 'ph-icon ph-feat-check', 16) ?>
                                    <span><?= e($feat) ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ul>

                        <a href="register.php?plan=<?= e($pId) ?>"
                           class="btn w-100 <?= $isFree ? 'ph-btn-lime' : ($isPop ? 'ph-btn-violet' : 'ph-btn-outline') ?>">
                            <span><?= e(t($app, 'plans.items.' . $pId . '.cta')) ?></span>
                            <?= ph_icon('arrow-right', 'ph-icon', 16) ?>
                        </a>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Expandable Commercial Comparison Table -->
        <div class="mt-4 pt-2 text-center" data-reveal="up">
            <button class="btn ph-btn-outline"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#phPlanComparePanel"
                    aria-expanded="false"
                    aria-controls="phPlanComparePanel">
                <span><?= e(t($app, 'plans.compare_toggle')) ?></span>
                <?= ph_icon('chevron-down', 'ph-icon ms-1', 16) ?>
            </button>
        </div>

        <div class="collapse mt-4" id="phPlanComparePanel">
            <div class="ph-compare-card">
                <h3 class="h5 fw-bold mb-3"><?= e(t($app, 'plans.compare_title')) ?></h3>
                <div class="table-responsive">
                    <table class="table ph-compare-table align-middle mb-0">
                        <thead>
                            <tr>
                                <?php foreach (t_array($app, 'plans.comparison.headers') as $head): ?>
                                    <th scope="col"><?= e($head) ?></th>
                                <?php endforeach; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($plansCfg['comparison_rows'] as $rowKey): ?>
                                <?php $cells = t_array($app, 'plans.comparison.rows.' . $rowKey); ?>
                                <?php if (!empty($cells)): ?>
                                    <tr>
                                        <th scope="row"><?= e($cells[0] ?? '') ?></th>
                                        <td><?= e($cells[1] ?? '') ?></td>
                                        <td><?= e($cells[2] ?? '') ?></td>
                                        <td><?= e($cells[3] ?? '') ?></td>
                                    </tr>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>
