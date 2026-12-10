<?php
define('PH_APP_ENTRY', true);
require_once __DIR__ . '/../includes/portal/bootstrap.php';
require_once __DIR__ . '/../includes/portal/components.php';

$portalApp = ph_portal_bootstrap('payouts', 'Payouts & History', 'Withdrawal eligibility, payment method preview, and payout records');
$zero      = $portalApp['portal']['zero_metrics'];

require __DIR__ . '/../includes/portal/header.php';
?>

<div class="mb-4">
    <?= ph_portal_demo_notice('No bank details, UPI IDs, or identity documents are collected or stored in Phase 2. Payout requests unlock once backend verification and available balance rules are met.') ?>
</div>

<div class="row g-4">
    <div class="col-lg-5">
        <section class="ph-portal-card mb-4">
            <span class="ph-badge-lavender-light mb-2">Withdrawal Balance</span>
            <div class="display-5 fw-bold my-1">₹<?= e(number_format($zero['earnings_available'], 2)) ?></div>
            <p class="small ph-muted-text mb-3">
                Payout requests are unavailable while your Available Balance is ₹0.00.
            </p>
            <button type="button" class="btn ph-btn-violet w-100" disabled aria-disabled="true" title="Requires eligible Available Balance above minimum threshold">
                <span>Request Payout (Unavailable at ₹0.00)</span>
            </button>
        </section>

        <section class="ph-portal-card">
            <h2 class="h5 fw-bold mb-2">Payment Method Preview</h2>
            <p class="small ph-muted-text mb-3">
                In the live authenticated portal, you will configure your verified UPI or bank payout method here.
            </p>
            <div class="ph-read-only-box d-flex align-items-center justify-content-between gap-2">
                <div>
                    <div class="fw-bold small">No Payout Method Configured</div>
                    <div class="small ph-muted-text">Collection disabled during Phase 2 frontend preview.</div>
                </div>
                <span class="ph-badge-coral-light flex-shrink-0">Backend Phase</span>
            </div>
        </section>
    </div>

    <div class="col-lg-7">
        <section class="ph-portal-card mb-4">
            <h2 class="h5 fw-bold mb-2">Payout Eligibility Rules</h2>
            <ul class="small ph-muted-text mb-0 ps-3 d-flex flex-column gap-1">
                <li>Only verified Available Balance from delivered, non-cancelled orders can be withdrawn.</li>
                <li>Minimum withdrawal thresholds and payout review cycles follow the <a href="../policy.php#policy-payout" class="ph-violet-ink fw-bold">Payout Policy</a>.</li>
                <li>Paid memberships are never required to earn or withdraw eligible commissions.</li>
            </ul>
        </section>

        <section class="ph-portal-card">
            <h2 class="h5 fw-bold mb-3">Payout History</h2>
            <?= ph_portal_empty_state(
                'credit-card',
                'No payout requests yet',
                'Your completed and pending payout transfers will appear here with reference IDs and timestamps.',
                'View My Earnings',
                'earnings.php'
            ) ?>
        </section>
    </div>
</div>

<?php require __DIR__ . '/../includes/portal/footer.php';
