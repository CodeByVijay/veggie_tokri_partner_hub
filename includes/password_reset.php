<?php
declare(strict_types=1);

if (!defined('PH_APP_ENTRY')) {
    http_response_code(403);
    exit('Direct access is not permitted.');
}

require_once __DIR__ . '/creator_account.php';

function ph_reset_delivery(): ?callable
{
    $settings = ph_settings();
    $baseUrl = (string) ($settings['base_url'] ?? '');
    $url = parse_url($baseUrl);
    $file = __DIR__ . '/../config/reset-mailer.php';
    if (empty($settings['reset_delivery_enabled']) || !filter_var($baseUrl, FILTER_VALIDATE_URL)
        || ($url['scheme'] ?? '') !== 'https' || isset($url['user']) || isset($url['pass'])
        || isset($url['query']) || isset($url['fragment']) || !is_readable($file)) {
        return null;
    }
    $send = require $file;
    return is_callable($send) ? $send : null;
}

function ph_reset_eligible(array $creator): bool
{
    return in_array($creator['status'], ['pending', 'active'], true);
}

function ph_request_reset(PDO $pdo, string $email, callable $send): void
{
    if ($email === '') {
        return;
    }

    $lookup = $pdo->prepare("SELECT id FROM partner_creators WHERE email = ? AND status IN ('pending', 'active')");
    $lookup->execute([$email]);
    $id = $lookup->fetchColumn();
    if (!$id) {
        return;
    }

    $token = bin2hex(random_bytes(32));
    $digest = hash('sha256', $token);
    $ttl = max(300, min(7200, (int) (ph_settings()['reset_expiry_seconds'] ?? 1800)));
    $expiresAt = gmdate('Y-m-d H:i:s', time() + $ttl);
    $pdo->beginTransaction();
    try {
        $creator = ph_lock_creator($pdo, (string) $id);
        if (!$creator || $creator['email'] !== $email || !ph_reset_eligible($creator)) {
            $pdo->rollBack();
            return;
        }
        $stmt = $pdo->prepare(
            'INSERT INTO partner_password_resets (creator_id, token_hash, expires_at) VALUES (?, UNHEX(?), ?)
             ON DUPLICATE KEY UPDATE token_hash = UNHEX(?), expires_at = ?, created_at = CURRENT_TIMESTAMP'
        );
        $stmt->execute([$id, $digest, $expiresAt, $digest, $expiresAt]);
        $pdo->commit();
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $e;
    }

    $link = rtrim(ph_settings()['base_url'], '/') . '/reset-password.php#token=' . $token;
    try {
        if ($send($email, $link, $ttl) === true) {
            return;
        }
    } catch (Throwable $e) {
        // The transport may include the URL in its exception. Log only a fixed message.
    }
    error_log('Partner Hub: reset delivery failed.');
    $delete = $pdo->prepare('DELETE FROM partner_password_resets WHERE creator_id = ? AND token_hash = UNHEX(?)');
    $delete->execute([$id, $digest]);
}

function ph_complete_reset(PDO $pdo, string $digest, string $password): bool
{
    if (!ph_rate_limit($pdo, 'reset_complete', '', 20, 0, 900)) {
        return false;
    }

    $lookup = $pdo->prepare('SELECT creator_id FROM partner_password_resets WHERE token_hash = UNHEX(?) AND expires_at > CURRENT_TIMESTAMP');
    $lookup->execute([$digest]);
    $id = $lookup->fetchColumn();
    if (!$id) {
        return false;
    }

    $pdo->beginTransaction();
    try {
        $creator = ph_lock_creator($pdo, (string) $id);
        $check = $pdo->prepare(
            'SELECT creator_id FROM partner_password_resets
             WHERE creator_id = ? AND token_hash = UNHEX(?) AND expires_at > CURRENT_TIMESTAMP FOR UPDATE'
        );
        $check->execute([$id, $digest]);
        if (!$creator || !ph_reset_eligible($creator) || !$check->fetchColumn()) {
            $pdo->rollBack();
            return false;
        }

        ph_save_password($pdo, (string) $id, ph_password_hash($password));
        $pdo->commit();
        return true;
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $e;
    }
}
