<?php

declare(strict_types=1);

define('PH_APP_ENTRY', true);
require_once __DIR__ . '/includes/meta_tracking.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');

$method = $_SERVER['REQUEST_METHOD'] ?? '';
if ($method !== 'GET' && $method !== 'POST') {
    header('Allow: GET, POST');
    http_response_code(405);
    exit;
}

try {
    ph_start_session();
    if ($method === 'POST' && !ph_csrf_valid()) {
        http_response_code(403);
        echo json_encode(['error' => 'Your session expired. Reload the page and try again.']);
        exit;
    }
    $pdo = ph_database();
    if (!ph_consent_schema_ready($pdo)) {
        error_log('Partner Hub cookie consent schema is missing (007_partner_cookie_consent.sql).');
        http_response_code(503);
        echo json_encode(['error' => 'Cookie preference storage is not initialized. Apply migration 007_partner_cookie_consent.sql and try again.']);
        exit;
    }
    $creator = ph_current_creator();
    $creatorId = $creator && ph_meta_production_host() ? (int) $creator['id'] : null;
    if ($method === 'POST') {
        $analytics = $_POST['analytics'] ?? null;
        $marketing = $_POST['marketing'] ?? null;
        if (!in_array($analytics, ['0', '1'], true) || !in_array($marketing, ['0', '1'], true)) {
            http_response_code(422);
            echo json_encode(['error' => 'Choose a valid cookie preference.']);
            exit;
        }
        $decision = ph_consent_save($pdo, $creatorId, $analytics === '1', $marketing === '1');
    } else {
        $decision = ph_consent_read($pdo);
    }
    echo json_encode(ph_meta_consent_state($pdo, $decision, $creatorId), JSON_THROW_ON_ERROR);
} catch (Throwable $e) {
    error_log('Partner Hub could not process cookie preferences (' . get_class($e) . ': ' . (string) $e->getCode() . ').');
    http_response_code(503);
    echo json_encode(['error' => 'Your cookie preferences could not be saved or checked. Please try again.']);
}
