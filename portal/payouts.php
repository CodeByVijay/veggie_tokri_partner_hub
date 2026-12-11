<?php
define('PH_APP_ENTRY', true);
require_once __DIR__ . '/../includes/portal/bootstrap.php';
require_once __DIR__ . '/../includes/portal/components.php';

$portalApp = ph_portal_bootstrap('payouts', 'Payouts', 'Available balance, payout requests, and settlement history');
$currency = $portalApp['config']['platform']['currency']['symbol'] ?? '₹';

require __DIR__ . '/../includes/portal/header.php';
?>

<div class="row g-4 mb-4">
    <div class="col-lg-5">
        <section class="ph-portal-card h-100">
            <h2 class="h5 fw-bold mb-2">Available Balance</h2>
            <div class="display-6 fw-bold mb-2"><?= e($currency) ?>0.00</div>
            <p class="small ph-muted-text mb-3">
                Payout requests are disabled until payout integration and settlement rules are enabled for live accounts.
            </p>
            <button type="button" class="btn ph-btn-outline" disabled aria-disabled="true">
                <?= ph_icon('credit-card', 'ph-icon', 16) ?>
                <span>Request Payout (Unavailable)</span>
            </button>
        </section>
    </div>

    <div class="col-lg-7">
        <section class="ph-portal-card h-100">
            <h2 class="h5 fw-bold mb-3">Payout History</h2>
            <?= ph_portal_empty_state(
                'credit-card',
                'No payout history yet',
                'Your completed and pending payout requests will appear here once payout processing is enabled.'
            ) ?>
        </section>
    </div>
</div>

<?php require __DIR__ . '/../includes/portal/footer.php'; ?>
