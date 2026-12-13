<?php

declare(strict_types=1);

if (!defined('PH_APP_ENTRY')) {
    http_response_code(403);
    exit;
}

require_once __DIR__ . '/cookie_consent.php';

const PH_META_DATASET_ID = '1881998369507184';

function ph_is_https(): bool
{
    $https = strtolower((string) ($_SERVER['HTTPS'] ?? ''));
    return ($https !== '' && $https !== 'off' && $https !== '0')
        || (string) ($_SERVER['SERVER_PORT'] ?? '') === '443'
        || !empty(ph_settings()['force_secure_cookie']);
}

function ph_meta_production_host(): bool
{
    return strtolower((string) ($_SERVER['HTTP_HOST'] ?? '')) === 'partner.veggietokri.com' && ph_is_https();
}

/**
 * Resolve the shared Website worker library at runtime. This portal doesn't
 * declare its own copy of the class or boot the Website application.
 *
 * @return class-string|null
 */
function ph_meta_service(): ?string
{
    if (!ph_meta_production_host()) {
        return null;
    }
    $service = 'MetaPartnerEvents';
    try {
        if (!class_exists($service, false)) {
            $configured = ph_settings()['meta_tracking_library'] ?? null;
            $library = $configured ?? __DIR__ . '/../../veggie_tokri/includes/meta/partner.php';
            if (!is_string($library) || !is_readable($library)) {
                error_log(sprintf(
                    'Partner Meta tracking library is unreadable (custom_path=%s).',
                    $configured !== null ? '1' : '0'
                ));
                return null;
            }
            require_once $library;
        }
        if (!class_exists($service, false) || $service::DATASET_ID !== PH_META_DATASET_ID) {
            error_log('Partner Meta tracking library did not provide matching MetaPartnerEvents dataset.');
            return null;
        }
        return $service;
    } catch (Throwable) {
        error_log('Partner Meta tracking library is unavailable.');
        return null;
    }
}

function ph_meta_consent_state(?PDO $pdo, ?array $decision, ?int $creatorId): array
{
    $allowed = false;
    $pixelAllowed = false;
    try {
        if ($pdo !== null && !empty($decision['marketing_enabled'])) {
            $allowed = ph_consent_marketing_allowed($pdo, $decision, $creatorId);
            $meta = $allowed ? ph_meta_service() : null;
            if ($meta !== null) {
                $config = $meta::configuration($pdo);
                $pixelAllowed = $meta::enabled($config, 'meta.pixel_enabled');
                if (!$pixelAllowed) {
                    error_log(sprintf(
                        'Partner Meta Pixel disabled by settings (mode=%s, pixel=%s, test_code_set=%s).',
                        (string) ($config['meta.tracking_mode'] ?? 'unset'),
                        (string) ($config['meta.pixel_enabled'] ?? 'unset'),
                        (($config['meta.test_event_code'] ?? '') !== '' ? '1' : '0')
                    ));
                }
            }
        }
    } catch (Throwable) {
        error_log('Partner Hub could not verify marketing preferences.');
    }
    return [
        'set' => $decision !== null,
        'essential' => true,
        'analytics' => !empty($decision['analytics_enabled']),
        'marketing' => $allowed,
        'pixelAllowed' => $pixelAllowed,
        'needsDecision' => $creatorId !== null && !empty($decision['marketing_enabled']) && !$allowed,
    ];
}

function ph_meta_registered(PDO $pdo, int $creatorId, bool $autoActivated): ?array
{
    $meta = ph_meta_service();
    if ($meta === null) {
        return null;
    }
    try {
        $decision = ph_consent_read($pdo, true);
        if (empty($decision['marketing_enabled']) || empty($decision['grant_id']) || $decision['creator_id'] !== null) {
            return null;
        }
        $pdo->prepare('UPDATE partner_cookie_consents SET creator_id = ? WHERE browser_hash = ?')
            ->execute([$creatorId, $decision['browser_hash']]);
        $grant = $decision['grant_id'];
        $id = $meta::registered($pdo, $creatorId, $grant, (int) $decision['expires'], $autoActivated);
        return $id === null ? null : ['event_id' => $id, 'grant_id' => $grant];
    } catch (Throwable $e) {
        if (!$pdo->inTransaction()) {
            throw $e;
        }
        error_log('Partner Meta signup consent could not be linked.');
        return null;
    }
}

/** Claim lifecycle events backed by the committed Partner outbox record. */
function ph_meta_claim_lifecycle(PDO $pdo, string $meta, int $creatorId, string $grant): array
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
        $id = $meta::eventId($name, $creatorId);
        $stmt->execute([$id, $name, $creatorId, $grant, PH_META_DATASET_ID]);
        if ($stmt->rowCount() === 1) {
            $claimed[$name] = $id;
        }
    }
    return $claimed;
}

function ph_meta_browser_lifecycle(PDO $pdo, array $creator, array $decision): array
{
    $meta = ph_meta_service();
    $grant = $decision['grant_id'] ?? null;
    $creatorId = (int) $creator['id'];
    if ($meta === null || !is_string($grant) || (int) $decision['creator_id'] !== $creatorId) {
        return [];
    }
    $registration = $_SESSION['ph_meta_registration'] ?? null;
    if (($registration['creator'] ?? null) === (string) $creatorId) {
        unset($_SESSION['ph_meta_registration']);
    }
    try {
        $pdo->beginTransaction();
        if (!$meta::grantIsCurrent($pdo, $creatorId, $grant, true)) {
            $pdo->rollBack();
            return [];
        }
        $events = [];
        if (($registration['creator'] ?? null) === (string) $creatorId
            && ($registration['until'] ?? 0) >= time() && ($registration['grant_id'] ?? null) === $grant) {
            $id = $meta::eventId($meta::REGISTRATION, $creatorId);
            if ($id === ($registration['event_id'] ?? null)) {
                $events[$meta::REGISTRATION] = $id;
            }
        }
        if (($creator['status'] ?? '') === 'active') {
            $events += ph_meta_claim_lifecycle($pdo, $meta, $creatorId, $grant);
        }
        $pdo->commit();
        return $events;
    } catch (Throwable) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        error_log('Partner Meta browser lifecycle events could not be claimed.');
        return [];
    }
}
