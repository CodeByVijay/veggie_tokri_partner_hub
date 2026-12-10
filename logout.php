<?php
define('PH_APP_ENTRY', true);
require_once __DIR__ . '/includes/auth.php';

if (!ph_is_post()) {
    header('Allow: POST');
    ph_auth_problem(405, 'Sign Out', 'Use the Sign Out button in your account menu.');
}
try {
    ph_start_session();
    if (!ph_csrf_valid()) {
        ph_auth_problem(403, 'Sign Out', 'This request expired. Open your account menu and try again.');
    }
    ph_sign_out();
    ph_redirect('login.php');
} catch (Throwable $e) {
    ph_unavailable();
}
