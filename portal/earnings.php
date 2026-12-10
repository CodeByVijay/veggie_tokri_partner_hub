<?php
define('PH_APP_ENTRY', true);
require_once __DIR__ . '/../includes/portal/bootstrap.php';
require_once __DIR__ . '/../includes/portal/components.php';

$portalApp = ph_portal_bootstrap('earnings', 'My Earnings');
require __DIR__ . '/../includes/portal/header.php';
?>

<section class="ph-portal-card">
    <?= ph_portal_empty_state('wallet', 'Commission tracking is currently unavailable', 'Eligible earnings and commission activity will appear when tracking is available.') ?>
</section>

<?php require __DIR__ . '/../includes/portal/footer.php'; ?>
