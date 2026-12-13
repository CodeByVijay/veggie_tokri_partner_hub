<?php

declare(strict_types=1);

define('PH_APP_ENTRY', true);
require_once __DIR__ . '/includes/meta_tracking.php';

if (!ph_is_post() || !ph_meta_available()) {
    http_response_code(404);
    exit;
}

$secret = ph_settings()['meta_permission_webhook_secret'] ?? null;
$authorization = (string) ($_SERVER['HTTP_AUTHORIZATION'] ?? '');
if (!is_string($secret) || strlen($secret) < 32) {
    http_response_code(404);
    exit;
}
if (!preg_match('/^Bearer ([^\s]+)$/iD', $authorization, $match) || !hash_equals($secret, $match[1])) {
    http_response_code(401);
    exit;
}

$input = file_get_contents('php://input', false, null, 0, 1025);
$body = is_string($input) && strlen($input) <= 1024 ? json_decode($input, true) : null;
$email = is_array($body) ? ph_normalize_email(ph_input($body, 'email')) : '';
$grant = is_array($body) ? ph_input($body, 'grant_id') : '';
if ($email === '' || !preg_match('/^[a-f0-9]{32}$/D', $grant)) {
    http_response_code(422);
    exit;
}

try {
    $pdo = ph_database();
    $pdo->beginTransaction();
    // Look up by the same unique account field used during registration. If registration
    // is in flight, wait for its grant to commit before processing the withdrawal.
    $stmt = $pdo->prepare('SELECT id FROM partner_creators WHERE email = ? FOR UPDATE');
    $stmt->execute([$email]);
    $stmt->closeCursor();
    MetaPartnerEvents::revokeGrant($pdo, null, $grant);
    $pdo->commit();
    http_response_code(204);
} catch (Throwable $e) {
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log('Partner tracking permission withdrawal could not be recorded.');
    http_response_code(503);
}
