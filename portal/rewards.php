<?php
define('PH_APP_ENTRY', true);
require_once __DIR__ . '/../includes/portal/bootstrap.php';
require_once __DIR__ . '/../includes/portal/components.php';

$portalApp = ph_portal_bootstrap('rewards', 'Rewards & Challenges');
require __DIR__ . '/../includes/portal/header.php';
?>

<section class="ph-portal-card">
    <?= ph_portal_empty_state('award', 'No challenges are available', 'Challenges and achievements will appear when the rewards program opens.') ?>
</section>

<?php require __DIR__ . '/../includes/portal/footer.php'; ?>
