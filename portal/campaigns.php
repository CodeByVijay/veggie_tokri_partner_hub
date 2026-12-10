<?php
define('PH_APP_ENTRY', true);
require_once __DIR__ . '/../includes/portal/bootstrap.php';
require_once __DIR__ . '/../includes/portal/components.php';

$portalApp = ph_portal_bootstrap('campaigns', 'Active Campaigns');
require __DIR__ . '/../includes/portal/header.php';
?>

<section class="ph-portal-card">
    <?= ph_portal_empty_state('megaphone', 'No campaigns are available', 'Explore the sample creative layouts in Marketing Studio.', 'Open Marketing Studio', 'marketing-studio.php') ?>
</section>

<?php require __DIR__ . '/../includes/portal/footer.php'; ?>
