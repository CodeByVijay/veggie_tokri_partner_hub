<?php
if (!defined('PH_APP_ENTRY')) {
    http_response_code(403);
    exit('Direct access is not permitted.');
}

// Copy to config/local.php and enter the local database credentials.
return [
    'database' => [
        'host' => '127.0.0.1',
        'port' => 3306,
        'name' => '',
        'user' => '',
        'password' => '',
    ],
    'session_idle_seconds' => 1800,
    'session_absolute_seconds' => 43200,
    // Optional private, writable directory outside the document root.
    'session_save_path' => '',
    // Set true when TLS terminates at a trusted proxy and PHP sees HTTP.
    'force_secure_cookie' => false,
    'reset_expiry_seconds' => 1800,
    'base_url' => '', // Canonical HTTPS URL including the app path, used in reset emails.
    'reset_delivery_enabled' => false,
    // Optional override when the Website checkout is not the default ../veggie_tokri sibling.
    // 'meta_tracking_library' => '/absolute/path/to/veggie_tokri/includes/meta/partner.php',
    // Optional server-side lookup for previously verified Partner Hub Meta permission.
    // See README.md for the callable contract and the external withdrawal endpoint.
    // 'meta_signup_permission' => null,
    // 'meta_permission_webhook_secret' => '',
];
