<?php
define('PH_APP_ENTRY', true);
require_once __DIR__ . '/../includes/portal/bootstrap.php';
require_once __DIR__ . '/../includes/portal/components.php';

$portalApp = ph_portal_bootstrap('membership', 'Membership & Billing');
$creator = $portalApp['portal']['creator'];
require __DIR__ . '/../includes/portal/header.php';
?>

<section class="ph-portal-hero-card mb-4">
    <p class="small fw-bold ph-lime-text mb-2">Current Membership</p>
    <h2 class="h3 fw-bold text-white mb-2"><?= e($creator['plan_name'] ?? 'No plan assigned') ?></h2>
    <?php if ($creator['plan_name'] !== null && $creator['membership_ends_at'] !== null): ?>
        <p class="ph-text-soft-light mb-0">Ends <?= e($creator['membership_ends_at']) ?> UTC</p>
    <?php elseif ($creator['plan_name'] === null): ?>
        <p class="ph-text-soft-light mb-0">Your creator account can use the basic workspace.</p>
    <?php endif; ?>
</section>
<section class="ph-portal-card">
    <?= ph_portal_empty_state('layers', 'Membership billing is currently unavailable', 'Plan purchases and renewals will appear here when billing is available.') ?>
</section>
<?php require __DIR__ . '/../includes/portal/footer.php'; ?>
