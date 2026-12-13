<?php

if (!defined('PH_APP_ENTRY')) {
    http_response_code(403);
    exit;
}

require_once __DIR__ . '/meta_tracking.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    return;
}

$consentPrefix = $prefix ?? '';
$trackingPath = (string) parse_url((string) ($_SERVER['REQUEST_URI'] ?? '/'), PHP_URL_PATH);
$claimLifecycle = ($pageKey ?? '') === 'account_status' || ($pageId ?? '') === 'dashboard';
$pageView = ($_SERVER['REQUEST_METHOD'] ?? '') === 'GET'
    && ($claimLifecycle || in_array($trackingPath, ['/', '/index.php', '/register.php'], true));
$trackingCreator = $claimLifecycle ? ($creator ?? null) : ($navCreator ?? $creator ?? null);
$cookieState = ph_meta_consent_state(null, null, null);
$events = [];
try {
    $pdo = ph_database();
    $decision = ph_consent_read($pdo);
    $creatorId = $trackingCreator && ph_meta_production_host() ? (int) $trackingCreator['id'] : null;
    $cookieState = ph_meta_consent_state($pdo, $decision, $creatorId);
    if ($pageView && $claimLifecycle && $trackingCreator && $decision && $cookieState['pixelAllowed']) {
        $events = ph_meta_browser_lifecycle($pdo, $trackingCreator, $decision);
    }
} catch (Throwable) {
    error_log('Partner Hub cookie preferences are unavailable.');
}

require __DIR__ . '/cookie_banner.php';
?>
<script src="<?= e(ph_asset_url('assets/js/cookie-consent.js', $consentPrefix)) ?>" defer></script>
<?php if ($pageView && ph_meta_production_host()): ?>
    <script src="<?= e(ph_asset_url('assets/js/meta-tracking.js', $consentPrefix)) ?>" defer
            data-meta-pixel="<?= PH_META_DATASET_ID ?>"
            data-meta-view="1"
            data-meta-registration="<?= e($events['CompleteRegistration'] ?? '') ?>"
            data-meta-approved="<?= e($events['PartnerApproved'] ?? '') ?>"
            data-meta-activated="<?= e($events['PartnerActivated'] ?? '') ?>"></script>
<?php endif; ?>
