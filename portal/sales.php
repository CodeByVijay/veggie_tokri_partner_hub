<?php
define('PH_APP_ENTRY', true);
require_once __DIR__ . '/../includes/portal/bootstrap.php';
require_once __DIR__ . '/../includes/portal/components.php';

$portalApp = ph_portal_bootstrap('sales', 'My Sales', 'Attributed orders and commission status overview');
require __DIR__ . '/../includes/portal/header.php';
?>

<section class="ph-portal-card">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <div>
            <h2 class="h5 fw-bold mb-1">Attributed Orders</h2>
            <p class="small ph-muted-text mb-0">Customer personal details are never displayed. Only order dates, eligible amounts, order status, and commission status are shown.</p>
        </div>
    </div>

    <?= ph_portal_empty_state(
        'shopping-bag',
        'No attributed orders yet',
        'Eligible orders attributed to your personal coupon or referral link will appear here once order tracking is active.'
    ) ?>
</section>

<?php require __DIR__ . '/../includes/portal/footer.php'; ?>
