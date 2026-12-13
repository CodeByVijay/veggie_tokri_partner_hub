<?php

declare(strict_types=1);

if (!defined('PH_APP_ENTRY')) {
    http_response_code(403);
    exit;
}

require_once __DIR__ . '/auth.php';

const PH_CONSENT_VERSION = 1;
const PH_CONSENT_TTL = 180 * 86400;

function ph_consent_cookie_name(): string
{
    return ph_meta_production_host() ? '__Host-ph_cookie_consent' : 'ph_cookie_consent';
}

function ph_consent_schema_ready(PDO $pdo): bool
{
    static $ready = null;
    if ($ready !== null) {
        return $ready;
    }
    try {
        $pdo->query(
            'SELECT browser_hash, policy_version, analytics_enabled, marketing_enabled, grant_id, creator_id, decided_at, expires_at
             FROM partner_cookie_consents LIMIT 0'
        );
        $pdo->query(
            'SELECT id, meta_consent_grant, meta_consent_expires_at
             FROM partner_creators LIMIT 0'
        );
        return $ready = true;
    } catch (Throwable) {
        return $ready = false;
    }
}

function ph_consent_read(PDO $pdo, bool $lock = false): ?array
{
    $id = $_COOKIE[ph_consent_cookie_name()] ?? null;
    if (!is_string($id) || !preg_match('/^[0-9a-f]{64}$/D', $id)) {
        return null;
    }
    $stmt = $pdo->prepare('SELECT *, UNIX_TIMESTAMP(expires_at) AS expires
        FROM partner_cookie_consents WHERE browser_hash = ? AND policy_version = ? AND expires_at > UTC_TIMESTAMP()'
        . ($lock ? ' FOR UPDATE' : ''));
    $stmt->execute([hash('sha256', $id), PH_CONSENT_VERSION]);
    return $stmt->fetch() ?: null;
}

function ph_consent_grant_is_current(PDO $pdo, int $creatorId, string $grant, bool $lock = false): bool
{
    $stmt = $pdo->prepare('SELECT meta_consent_grant FROM partner_creators
        WHERE id = ? AND meta_consent_expires_at > UTC_TIMESTAMP()' . ($lock ? ' FOR UPDATE' : ''));
    $stmt->execute([$creatorId]);
    $stored = $stmt->fetchColumn();
    return $grant !== '' && is_string($stored) && hash_equals($stored, $grant);
}

/** Authorize only the browser decision and, when bound, its current account grant. */
function ph_consent_marketing_allowed(PDO $pdo, ?array $decision, ?int $creatorId, bool $lock = false): bool
{
    if (empty($decision['marketing_enabled']) || empty($decision['grant_id'])) {
        return false;
    }
    $owner = isset($decision['creator_id']) ? (int) $decision['creator_id'] : null;
    if ($creatorId !== null && $creatorId !== $owner) {
        return false;
    }
    return $owner === null || ph_consent_grant_is_current($pdo, $owner, $decision['grant_id'], $lock);
}

/** Called only by the CSRF-validated preference endpoint. */
function ph_consent_save(PDO $pdo, ?int $creatorId, bool $analytics, bool $marketing): array
{
    $pdo->beginTransaction();
    try {
        $previous = ph_consent_read($pdo, true);
        $cookieName = ph_consent_cookie_name();
        $id = $previous ? $_COOKIE[$cookieName] : bin2hex(random_bytes(32));
        $previousOwner = isset($previous['creator_id']) ? (int) $previous['creator_id'] : null;
        $oldGrant = $previous['grant_id'] ?? null;
        $keepGrant = $marketing && $oldGrant !== null
            && ph_consent_marketing_allowed($pdo, $previous, $creatorId, true);
        $grant = $marketing ? ($keepGrant ? $oldGrant : bin2hex(random_bytes(16))) : null;
        $owner = !$marketing ? null : ($creatorId ?? ($keepGrant ? $previousOwner : null));
        $now = time();
        $expires = $now + PH_CONSENT_TTL;
        $expiry = gmdate('Y-m-d H:i:s', $expires);

        if ($previousOwner !== null && $oldGrant !== null && $grant !== $oldGrant) {
            $pdo->prepare('UPDATE partner_creators SET meta_consent_grant = NULL, meta_consent_expires_at = NULL
                WHERE id = ? AND meta_consent_grant = ?')->execute([$previousOwner, $oldGrant]);
        }
        if ($creatorId !== null) {
            $pdo->prepare('UPDATE partner_creators SET meta_consent_grant = ?, meta_consent_expires_at = ? WHERE id = ?')
                ->execute([$grant, $marketing ? $expiry : null, $creatorId]);
        } elseif ($owner !== null) {
            $pdo->prepare('UPDATE partner_creators SET meta_consent_expires_at = ? WHERE id = ? AND meta_consent_grant = ?')
                ->execute([$expiry, $owner, $grant]);
        }

        $pdo->prepare('INSERT INTO partner_cookie_consents
            (browser_hash, policy_version, analytics_enabled, marketing_enabled, grant_id, creator_id, decided_at, expires_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE policy_version = VALUES(policy_version), analytics_enabled = VALUES(analytics_enabled),
                marketing_enabled = VALUES(marketing_enabled), grant_id = VALUES(grant_id), creator_id = VALUES(creator_id),
                decided_at = VALUES(decided_at), expires_at = VALUES(expires_at)')
            ->execute([hash('sha256', $id), PH_CONSENT_VERSION, (int) $analytics, (int) $marketing, $grant, $owner,
                gmdate('Y-m-d H:i:s', $now), $expiry]);
        $pdo->commit();
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $e;
    }

    setcookie($cookieName, $id, [
        'expires' => $expires, 'path' => '/', 'secure' => ph_meta_production_host() || ph_is_https(),
        'httponly' => true, 'samesite' => 'Lax',
    ]);
    $_COOKIE[$cookieName] = $id;
    return [
        'browser_hash' => hash('sha256', $id), 'analytics_enabled' => $analytics, 'marketing_enabled' => $marketing,
        'grant_id' => $grant, 'creator_id' => $owner, 'expires' => $expires,
    ];
}
