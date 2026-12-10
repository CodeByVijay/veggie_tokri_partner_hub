<?php
define('PH_APP_ENTRY', true);
require_once __DIR__ . '/includes/auth.php';

try {
    ph_start_session();
    $creator = ph_current_creator();
} catch (Throwable $e) {
    ph_unavailable();
}
if (!$creator) {
    ph_redirect('login.php');
}
if ($creator['status'] === 'active') {
    ph_redirect('portal/');
}

$statuses = [
    'pending' => ['Application Under Review', 'We received your application. You can open the creator workspace once your account is approved.'],
    'rejected' => ['Application Not Approved', 'Your Partner Hub application was reviewed and closed.'],
    'suspended' => ['Account Suspended', 'Access to your creator workspace is temporarily suspended.'],
    'disabled' => ['Account Disabled', 'Access to your creator workspace is closed.'],
];
list($title, $message) = $statuses[$creator['status']] ?? $statuses['disabled'];
$app = ph_bootstrap('login');
require __DIR__ . '/includes/header.php';
?>
<main id="main-content" class="ph-auth-main">
    <div class="container">
        <div class="ph-auth-shell mx-auto" style="max-width: 690px;">
            <section class="ph-auth-form-pane">
                <span class="ph-step-orb mb-3"><?= ph_icon('shield', 'ph-icon', 24) ?></span>
                <h1 class="h2 fw-bold mb-2"><?= e($title) ?></h1>
                <p class="fw-semibold mb-2"><?= e($creator['full_name']) ?></p>
                <p class="ph-muted-text mb-4"><?= e($message) ?></p>
                <?= ph_logout_form('logout.php', 'btn ph-btn-outline') ?>
            </section>
        </div>
    </div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
