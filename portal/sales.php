<?php
define('PH_APP_ENTRY', true);
require_once __DIR__ . '/../includes/portal/bootstrap.php';
require_once __DIR__ . '/../includes/portal/components.php';

$portalApp = ph_portal_bootstrap('sales', 'My Sales & Orders');
require __DIR__ . '/../includes/portal/header.php';
?>

<section class="ph-portal-card">
    <?= ph_portal_empty_state('shopping-bag', 'Order attribution is currently unavailable', 'Eligible order activity will appear when attribution is available.') ?>
</section>

<?php require __DIR__ . '/../includes/portal/footer.php'; ?>
