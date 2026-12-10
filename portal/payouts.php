<?php
define('PH_APP_ENTRY', true);
require_once __DIR__ . '/../includes/portal/bootstrap.php';
require_once __DIR__ . '/../includes/portal/components.php';

$portalApp = ph_portal_bootstrap('payouts', 'Payouts & History');
require __DIR__ . '/../includes/portal/header.php';
?>

<section class="ph-portal-card">
    <?= ph_portal_empty_state('credit-card', 'Payouts are currently unavailable', 'Payout history will appear when withdrawals are available.') ?>
</section>

<?php require __DIR__ . '/../includes/portal/footer.php'; ?>
