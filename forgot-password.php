<?php
define('PH_APP_ENTRY', true);
require_once __DIR__ . '/includes/password_reset.php';

$app = ph_bootstrap('forgot_password');
$includeAuthScript = true;
$errors = [];

try {
    ph_start_session();
    $send = ph_reset_delivery();
    if (ph_is_post()) {
        if (!ph_csrf_valid()) {
            http_response_code(403);
            $errors[] = 'This form expired. Please try again.';
        } else {
            $email = ph_normalize_email(ph_input($_POST, 'email'));
            $pdo = ph_database();
            $allowed = ph_rate_limit($pdo, 'reset_request', $email, 20, 3, 1800);
            if ($allowed && $send && $email !== '') {
                try {
                    ph_request_reset($pdo, $email, $send);
                } catch (Throwable $e) {
                    error_log('Partner Hub: reset request could not be completed.');
                }
            }
            ph_flash('If the address is eligible and email delivery is available, you will receive password reset instructions.');
            ph_redirect('forgot-password.php');
        }
    }
    $notice = ph_take_flash();
} catch (Throwable $e) {
    ph_unavailable();
}

require __DIR__ . '/includes/header.php';
?>

<main id="main-content" class="ph-auth-main">
    <div class="container">
        <div class="ph-auth-shell mx-auto" style="max-width: 980px;">
            <div class="row g-0 align-items-stretch">
                <?php require __DIR__ . '/includes/auth_showcase.php'; ?>

                <div class="col-lg-7 order-1 order-lg-2">
                    <div class="ph-auth-form-pane d-flex flex-column justify-content-center h-100">
                        <h1 class="h2 fw-bold mb-1"><?= e(t($app, 'auth.forgot.title')) ?></h1>
                        <p class="ph-muted-text mb-4"><?= e(t($app, 'auth.forgot.subtitle')) ?></p>

                        <?php if (!$send): ?>
                            <p class="ph-demo-alert mb-3" role="status">Password reset email delivery is currently unavailable.</p>
                        <?php endif; ?>
                        <?php require __DIR__ . '/includes/auth_feedback.php'; ?>

                        <form id="phForgotForm" class="ph-auth-form" method="post" action="forgot-password.php" data-auth-form>
                            <?= ph_csrf_field() ?>
                            <div class="mb-4">
                                <label for="forgotEmail" class="form-label fw-semibold">
                                    <?= e(t($app, 'auth.email_label')) ?> <span class="text-danger" aria-hidden="true">*</span>
                                </label>
                                <input type="email"
                                       class="form-control ph-form-control"
                                       id="forgotEmail"
                                       name="email" maxlength="254"
                                       autocomplete="email"
                                       placeholder="<?= e(t($app, 'auth.email_placeholder')) ?>"
                                       required>
                                <div class="invalid-feedback"></div>
                            </div>

                            <button type="submit" class="btn ph-btn-violet w-100 ph-btn-lg" data-submit-btn>
                                <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true" data-spinner></span>
                                <span data-btn-text><?= e(t($app, 'auth.forgot.submit')) ?></span>
                            </button>

                            <div class="text-center mt-4">
                                <a href="login.php" class="small fw-bold text-decoration-none ph-violet-ink">
                                    &larr; <?= e(t($app, 'auth.forgot.back_login')) ?>
                                </a>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
window.PH_AUTH_MESSAGES = <?= json_encode([
    'strength_levels' => t_array($app, 'auth.register.strength_levels'),
    'show_password'   => t($app, 'auth.show_password'),
    'hide_password'   => t($app, 'auth.hide_password'),
    'submitting_text' => t($app, 'auth.forgot.submitting'),
    'submit_text'     => t($app, 'auth.forgot.submit'),
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
</script>

<?php
require __DIR__ . '/includes/footer.php';
