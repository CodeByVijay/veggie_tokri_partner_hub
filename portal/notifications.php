<?php
define('PH_APP_ENTRY', true);
require_once __DIR__ . '/../includes/portal/bootstrap.php';
require_once __DIR__ . '/../includes/portal/components.php';

$portalApp = ph_portal_bootstrap('notifications', 'Notifications');
require __DIR__ . '/../includes/portal/header.php';
?>

<section class="ph-portal-card">
    <?= ph_portal_empty_state('bell', 'No notifications to show', 'You can manage your email preferences in your profile.', 'Notification Preferences', 'profile.php#profNotifications') ?>
</section>

<?php require __DIR__ . '/../includes/portal/footer.php'; ?>
