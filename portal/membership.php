<?php
define('PH_APP_ENTRY', true);
require_once __DIR__ . '/../includes/portal/bootstrap.php';
require_once __DIR__ . '/../includes/portal/components.php';

$portalApp = ph_portal_bootstrap('membership', 'Membership & Billing', 'Your current tier, optional upgrade previews, and billing records');
$cfg       = $portalApp['config'];
$pubStr    = $portalApp['public_str'];
$plansCfg  = $cfg['plans'];
$currency  = $cfg['platform']['currency']['symbol'];
$creator   = $portalApp['portal']['creator'];

require __DIR__ . '/../includes/portal/header.php';
?>

<div class="mb-4">
    <?= ph_portal_demo_notice('Illustrative Membership Preview: Starter is ₹0 forever. Optional paid plan prices and commission rates match Phase 1 preview configuration; no payment gateway is connected.') ?>
</div>

<!-- Current Membership Banner -->
<section class="ph-portal-hero-card mb-4">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div>
            <span class="ph-badge-lime-ink mb-2">Current Active Tier (Demo)</span>
            <h2 class="h3 fw-bold text-white mb-1"><?= e($creator['plan_label']) ?></h2>
            <p class="ph-text-soft-light mb-0 small">
                Status: Active · Commission Tier: <?= e($creator['commission_rate']) ?> on eligible delivered orders · Renewal: Zero renewal charges
            </p>
        </div>
        <div class="ph-billing-toggle" role="group" aria-label="Billing interval toggle">
            <button type="button" class="ph-billing-btn is-active" data-billing="monthly" aria-pressed="true">Monthly</button>
            <button type="button" class="ph-billing-btn" data-billing="quarterly" aria-pressed="false">
                <span>Quarterly</span>
                <span class="ph-billing-save">Save ~16%</span>
            </button>
        </div>
    </div>
</section>

<!-- Plans Grid (Reusing exact Phase 1 prices, rates & structure) -->
<div class="row g-4 mb-4 align-items-stretch">
    <?php foreach ($plansCfg['items'] as $plan): ?>
        <?php
        $pId    = $plan['id'];
        $isFree = !empty($plan['is_free']);
        $isPop  = !empty($plan['popular']);
        $isCurr = ($pId === $creator['plan_id']);
        $pInfo  = $pubStr['plans']['items'][$pId];
        ?>
        <div class="col-md-6 col-lg-4">
            <article class="ph-plan-card <?= $isFree ? 'is-free' : '' ?> <?= $isPop ? 'is-popular' : '' ?> h-100 d-flex flex-column">
                <div class="ph-plan-top">
                    <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                        <h3 class="ph-plan-name mb-0"><?= e($pInfo['name']) ?></h3>
                        <?php if ($isCurr): ?>
                            <span class="ph-badge-lime-ink">Current Plan</span>
                        <?php elseif ($isPop): ?>
                            <span class="ph-badge-coral-light">Optional Growth Tier</span>
                        <?php endif; ?>
                    </div>
                    <p class="ph-plan-tagline"><?= e($pInfo['tagline']) ?></p>

                    <div class="ph-plan-price-row mt-3">
                        <?php if ($isFree): ?>
                            <span class="ph-plan-price"><?= e($currency) ?>0</span>
                            <span class="ph-plan-period">Free Forever</span>
                        <?php else: ?>
                            <span class="ph-plan-price"
                                  data-price-monthly="<?= e($plan['monthly_price']) ?>"
                                  data-price-quarterly="<?= e($plan['quarterly_price']) ?>">
                                <?= e(ph_format_inr($plan['monthly_price'], $currency)) ?>
                            </span>
                            <span class="ph-plan-period"
                                  data-period-monthly="/ month"
                                  data-period-quarterly="/ quarter">
                                / month
                            </span>
                        <?php endif; ?>
                    </div>

                    <div class="ph-plan-rate-pill mt-3">
                        <span>Eligible Commission Rate:</span>
                        <strong><?= e($plan['commission_rate']) ?></strong>
                    </div>
                </div>

                <ul class="list-unstyled ph-plan-features mt-3 mb-4 flex-grow-1">
                    <?php foreach ($pInfo['features'] as $feat): ?>
                        <li>
                            <?= ph_icon('check', 'ph-icon ph-feat-check', 16) ?>
                            <span><?= e($feat) ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>

                <?php if ($isCurr): ?>
                    <button type="button" class="btn ph-btn-lime w-100" disabled>Active Tier (Demo)</button>
                <?php else: ?>
                    <button type="button" class="btn ph-btn-outline w-100" disabled title="Payment integration belongs to backend phase">
                        Upgrade Unavailable in Phase 2 Demo
                    </button>
                <?php endif; ?>
            </article>
        </div>
    <?php endforeach; ?>
</div>

<section class="ph-portal-card">
    <h2 class="h5 fw-bold mb-3">Billing &amp; Renewal History</h2>
    <?= ph_portal_empty_state(
        'layers',
        'No billing transactions on Starter (₹0)',
        'Because your active tier is Starter Free Forever, there are zero subscription invoices or renewal charges.',
        'Read Membership & Refund Policy',
        '../policy.php#policy-membership'
    ) ?>
</section>

<?php require __DIR__ . '/../includes/portal/footer.php';
