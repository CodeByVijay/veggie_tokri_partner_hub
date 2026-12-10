<?php
define('PH_APP_ENTRY', true);
require_once __DIR__ . '/../includes/portal/bootstrap.php';
require_once __DIR__ . '/../includes/portal/components.php';

$portalApp = ph_portal_bootstrap('earnings', 'My Earnings', 'Transparent breakdown of pending, available, on-hold, and settled commissions');
$zero      = $portalApp['portal']['zero_metrics'];
$guide     = $portalApp['strings']['earnings_guide'];

require __DIR__ . '/../includes/portal/header.php';
?>

<div class="mb-4">
    <?= ph_portal_demo_notice('Earnings figures below reflect a genuine ₹0.00 new-creator starting state. Commissions are earned strictly on eligible delivered, non-cancelled product orders.') ?>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-md-4 col-xl-2">
        <div class="ph-stat-card is-dark">
            <span class="ph-stat-label">Total Earnings</span>
            <strong class="ph-stat-value">₹<?= e(number_format($zero['earnings_total'], 2)) ?></strong>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="ph-stat-card">
            <span class="ph-stat-label">Available Balance</span>
            <strong class="ph-stat-value">₹<?= e(number_format($zero['earnings_available'], 2)) ?></strong>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="ph-stat-card">
            <span class="ph-stat-label">Pending</span>
            <strong class="ph-stat-value">₹<?= e(number_format($zero['earnings_pending'], 2)) ?></strong>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="ph-stat-card">
            <span class="ph-stat-label">On-Hold</span>
            <strong class="ph-stat-value">₹<?= e(number_format($zero['earnings_on_hold'], 2)) ?></strong>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="ph-stat-card">
            <span class="ph-stat-label">Paid Earnings</span>
            <strong class="ph-stat-value">₹<?= e(number_format($zero['earnings_paid'], 2)) ?></strong>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="ph-stat-card">
            <span class="ph-stat-label">Adjustments</span>
            <strong class="ph-stat-value">₹<?= e(number_format($zero['earnings_adjusted'], 2)) ?></strong>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <section class="ph-portal-card h-100">
            <h2 class="h5 fw-bold mb-3">Commission Statuses Explained</h2>
            <div class="d-flex flex-column gap-2">
                <?php foreach ($guide as $g): ?>
                    <div class="p-3 rounded-3 border bg-light">
                        <div class="fw-bold small mb-1"><?= e($g['status']) ?></div>
                        <p class="small ph-muted-text mb-0"><?= e($g['desc']) ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    </div>

    <div class="col-lg-6">
        <section class="ph-portal-card h-100">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h2 class="h5 fw-bold mb-0">Earnings Transaction History</h2>
                <a href="payouts.php" class="small fw-bold ph-violet-ink text-decoration-none">Go to Payouts &rarr;</a>
            </div>
            <?= ph_portal_empty_state(
                'wallet',
                'No commission entries yet',
                'Once your shared orders complete delivery and the return window passes cleanly, individual commission credits and any adjustments will be listed here.',
                'Explore Campaigns',
                'campaigns.php'
            ) ?>
        </section>
    </div>
</div>

<?php require __DIR__ . '/../includes/portal/footer.php';
