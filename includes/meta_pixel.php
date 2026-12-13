<?php

if (!defined('PH_APP_ENTRY')) {
    http_response_code(403);
    exit;
}

require_once __DIR__ . '/meta_tracking.php';

if (session_status() !== PHP_SESSION_ACTIVE || !ph_meta_available()) {
    return;
}

$trackingPath = (string) parse_url((string) ($_SERVER['REQUEST_URI'] ?? '/'), PHP_URL_PATH);
$claimLifecycle = ($pageKey ?? '') === 'account_status' || ($pageId ?? '') === 'dashboard';
$pageView = $claimLifecycle || in_array($trackingPath, ['/', '/index.php', '/register.php'], true);
$trackingCreator = $claimLifecycle ? ($creator ?? null) : ($navCreator ?? null);
$browserEvent = ph_meta_browser_event($pageView, $trackingCreator, $claimLifecycle);
if ($browserEvent === null) {
    return;
}
$events = $browserEvent['events'];
?>
<script src="<?= e(ph_asset_url('assets/js/meta-tracking.js', $prefix ?? '')) ?>" defer
        data-meta-pixel="<?= MetaPartnerEvents::DATASET_ID ?>"
        data-meta-view="<?= $browserEvent['view'] ? '1' : '0' ?>"
        data-meta-registration="<?= e($events['CompleteRegistration'] ?? '') ?>"
        data-meta-approved="<?= e($events['PartnerApproved'] ?? '') ?>"
        data-meta-activated="<?= e($events['PartnerActivated'] ?? '') ?>"></script>
