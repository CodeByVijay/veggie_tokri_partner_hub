<?php
define('PH_APP_ENTRY', true);
require_once __DIR__ . '/../includes/portal/bootstrap.php';
require_once __DIR__ . '/../includes/portal/components.php';

$portalApp = ph_portal_bootstrap('coupons', 'My Coupons & Referral Links');
require __DIR__ . '/../includes/portal/header.php';
?>

<section class="ph-portal-card">
    <?= ph_portal_empty_state('ticket', 'Creator codes and links are unavailable', 'Your assigned coupon, referral link, and QR code will appear when the sharing kit is available.') ?>
</section>

<?php require __DIR__ . '/../includes/portal/footer.php'; ?>
