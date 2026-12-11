<?php
define('PH_APP_ENTRY', true);
require_once __DIR__ . '/../includes/portal/bootstrap.php';
require_once __DIR__ . '/../includes/portal/components.php';

$portalApp = ph_portal_bootstrap('earnings', 'Earnings', 'Summary of pending, available, paid, and adjusted earnings');
$currency = $portalApp['config']['platform']['currency']['symbol'] ?? '₹';

require __DIR__ . '/../includes/portal/header.php';
?>

<section class="mb-4">
    <div class="row g-3">
        <div class="col-6 col-lg-3">
            <div class="ph-stat-card h-100">
                <span class="ph-stat-label">Pending Earnings</span>
                <div class="ph-stat-value"><?= e($currency) ?>0.00</div>
                <span class="small ph-muted-text">Awaiting verification</span>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="ph-stat-card h-100">
                <span class="ph-stat-label">Available Earnings</span>
                <div class="ph-stat-value"><?= e($currency) ?>0.00</div>
                <span class="small ph-muted-text">Eligible for payout</span>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="ph-stat-card h-100">
                <span class="ph-stat-label">Paid Earnings</span>
                <div class="ph-stat-value"><?= e($currency) ?>0.00</div>
                <span class="small ph-muted-text">Settled payouts</span>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="ph-stat-card h-100">
                <span class="ph-stat-label">Adjusted Earnings</span>
                <div class="ph-stat-value"><?= e($currency) ?>0.00</div>
                <span class="small ph-muted-text">Cancelled or returned</span>
            </div>
        </div>
    </div>
</section>

<section class="ph-portal-card">
    <h2 class="h5 fw-bold mb-3">Earnings Transaction History</h2>
    <?= ph_portal_empty_state(
        'wallet',
        'No earnings transactions yet',
        'Commission entries and status updates will appear here once commission tracking is active.'
    ) ?>
</section>

<?php require __DIR__ . '/../includes/portal/footer.php'; ?>
