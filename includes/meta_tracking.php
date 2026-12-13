<?php

declare(strict_types=1);

if (!defined('PH_APP_ENTRY')) {
    http_response_code(403);
    exit;
}

require_once __DIR__ . '/auth.php';

function ph_meta_available(): bool
{
    static $available;
    if ($available === null) {
        $available = false;
        if (strtolower((string) ($_SERVER['HTTP_HOST'] ?? '')) !== 'partner.veggietokri.com') {
            return false;
        }
        try {
            $settings = ph_settings();
            $https = (!empty($_SERVER['HTTPS']) && strtolower((string) $_SERVER['HTTPS']) !== 'off')
                || (string) ($_SERVER['SERVER_PORT'] ?? '') === '443' || !empty($settings['force_secure_cookie']);
            $library = $settings['meta_tracking_library']
                ?? dirname(__DIR__, 2) . '/veggie_tokri/includes/meta/partner.php';
            if ($https && is_string($library) && $library !== '' && is_readable($library)) {
                require_once $library;
                $available = class_exists('MetaPartnerEvents', false);
            }
        } catch (Throwable $e) {
            error_log('Partner Meta tracking library is unavailable.');
        }
    }
    return $available;
}

/**
 * Optional trusted Partner Hub permission source. The resolver must verify that
 * the applicant already granted this purpose and that the grant is still current.
 */
function ph_meta_registered(PDO $pdo, int $creatorId, string $email, string $mobile, bool $autoActivated): ?array
{
    if (!ph_meta_available()) {
        return null;
    }
    try {
        $lookup = ph_settings()['meta_signup_permission'] ?? null;
        $permission = is_callable($lookup) ? $lookup($email, $mobile) : null;
        $grant = is_array($permission) ? ($permission['grant_id'] ?? null) : null;
        $expires = is_array($permission) ? ($permission['expires_at'] ?? null) : null;
        if (!is_string($grant) || !preg_match('/^[a-f0-9]{32}$/D', $grant)
            || !is_int($expires) || $expires <= time()) {
            return null;
        }
    } catch (Throwable $e) {
        error_log('Partner signup tracking permission could not be verified.');
        return null;
    }
    $eventId = MetaPartnerEvents::registered($pdo, $creatorId, $grant, $expires, $autoActivated);
    return $eventId === null ? null : ['event_id' => $eventId, 'grant_id' => $grant];
}

/** Use the exact event identity already written by the approval transaction. */
function ph_meta_claim_lifecycle(PDO $pdo, int $creatorId, string $grant): array
{
    $stmt = $pdo->prepare(
        "UPDATE meta_capi_events SET browser_claimed_at = UTC_TIMESTAMP()
         WHERE event_id = ? AND event_name = ? AND partner_creator_id = ? AND consent_grant_id = ?
           AND dataset_id = ? AND tracking_mode = 'production' AND tracking_environment = 'production'
           AND browser_claimed_at IS NULL AND status NOT IN ('quarantined', 'suppressed')
           AND created_at > UTC_TIMESTAMP() - INTERVAL 47 HOUR"
    );
    $claimed = [];
    foreach (['PartnerApproved', 'PartnerActivated'] as $name) {
        $id = MetaPartnerEvents::eventId($name, $creatorId);
        $stmt->execute([$id, $name, $creatorId, $grant, MetaPartnerEvents::DATASET_ID]);
        if ($stmt->rowCount() === 1) {
            $claimed[$name] = $id;
        }
    }
    return $claimed;
}

function ph_meta_browser_event(bool $pageView, ?array $creator, bool $claimLifecycle, ?PDO $pdo = null): ?array
{
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'GET' || !$creator || (!$pageView && !$claimLifecycle)) {
        return null;
    }
    $creatorId = (int) $creator['id'];
    $registration = $_SESSION['ph_meta_registration'] ?? null;
    $claimRegistration = $claimLifecycle && ($registration['creator'] ?? null) === (string) $creatorId;
    if ($claimRegistration) {
        unset($_SESSION['ph_meta_registration']);
    }
    $grant = $creator['meta_consent_grant'] ?? '';
    if ($grant === '') {
        return null;
    }

    $events = [];
    try {
        $pdo ??= ph_database();
        if (!MetaPartnerEvents::enabled(MetaPartnerEvents::configuration($pdo), 'meta.pixel_enabled')
            || !MetaPartnerEvents::grantIsCurrent($pdo, $creatorId, $grant)) {
            return null;
        }
        if ($claimRegistration && ($registration['until'] ?? 0) >= time() && ($registration['grant_id'] ?? null) === $grant) {
            $id = MetaPartnerEvents::eventId(MetaPartnerEvents::REGISTRATION, $creatorId);
            if ($id === ($registration['event_id'] ?? null)) {
                $events[MetaPartnerEvents::REGISTRATION] = $id;
            }
        }
    } catch (Throwable $e) {
        error_log('Partner Meta browser tracking is unavailable.');
        return null;
    }
    if ($claimLifecycle && ($creator['status'] ?? '') === 'active') {
        try {
            $pdo->beginTransaction();
            if (!MetaPartnerEvents::grantIsCurrent($pdo, $creatorId, $grant, true)) {
                $pdo->rollBack();
                return null;
            }
            $lifecycle = ph_meta_claim_lifecycle($pdo, $creatorId, $grant);
            $pdo->commit();
            $events += $lifecycle;
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            error_log('Partner Meta browser lifecycle events could not be claimed.');
        }
    }
    return $pageView || $events !== [] ? ['view' => $pageView, 'events' => $events] : null;
}
