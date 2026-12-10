<?php
define('PH_APP_ENTRY', true);
require_once __DIR__ . '/includes/password_reset.php';

$app = ph_bootstrap('reset_password');
$includeAuthScript = true;
$errors = [];

try {
    ph_start_session();
    if (ph_is_post()) {
        if (!ph_csrf_valid()) {
            http_response_code(403);
            $errors[] = 'This form expired. Reopen the link from your email and try again.';
        } else {
            $token = ph_input($_POST, 'reset_token');
            if (preg_match('/^[a-f0-9]{64}$/D', $token) === 1) {
                $_SESSION['reset_digest'] = hash('sha256', $token);
            }
            $digest = $_SESSION['reset_digest'] ?? '';
            $password = ph_input($_POST, 'password');
            $passwordError = ph_new_password_error($password, ph_input($_POST, 'confirm_password'));
            if ($digest === '') {
                $errors[] = 'Open the reset link from your email or request a new link.';
            } elseif ($passwordError !== '') {
                $errors[] = $passwordError;
            } elseif (ph_complete_reset(ph_database(), $digest, $password)) {
                $_SESSION = [];
                ph_rotate_session();
                ph_flash('Your password was updated. Sign in with your new password.');
                ph_redirect('login.php');
            } else {
                unset($_SESSION['reset_digest']);
                $errors[] = 'This reset link could not be used. Request a new link or try again later.';
            }
        }
    }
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
                        <h1 class="h2 fw-bold mb-1"><?= e(t($app, 'auth.reset.title')) ?></h1>
                        <p class="ph-muted-text mb-4"><?= e(t($app, 'auth.reset.subtitle')) ?></p>

                        <?php require __DIR__ . '/includes/auth_feedback.php'; ?>

                        <form id="phResetForm" class="ph-auth-form" method="post" action="reset-password.php" data-auth-form>
                            <?= ph_csrf_field() ?>
                            <input type="hidden" name="reset_token" id="phResetToken" value="">
                            <noscript><p class="alert alert-warning">Enable JavaScript to use the link from your reset email.</p></noscript>
                            <div class="mb-3">
                                <label for="resetPassword" class="form-label fw-semibold">
                                    <?= e(t($app, 'auth.reset.new_pass_label')) ?> <span class="text-danger" aria-hidden="true">*</span>
                                </label>
                                <div class="input-group">
                                    <input type="password"
                                           class="form-control ph-form-control"
                                           id="resetPassword"
                                           name="password"
                                           autocomplete="new-password"
                                           placeholder="<?= e(t($app, 'auth.reset.new_pass_placeholder')) ?>"
                                           minlength="8"
                                           data-strength-target="#resetStrengthWrap"
                                           required>
                                    <button class="btn ph-pass-toggle"
                                            type="button"
                                            data-toggle-password="#resetPassword"
                                            aria-label="<?= e(t($app, 'auth.show_password')) ?>">
                                        <span data-eye-open><?= ph_icon('eye', 'ph-icon', 18) ?></span>
                                        <span data-eye-closed class="d-none"><?= ph_icon('eye-off', 'ph-icon', 18) ?></span>
                                    </button>
                                </div>
                                <div class="invalid-feedback d-block"></div>

                                <div class="mt-2" id="resetStrengthWrap">
                                    <div class="d-flex justify-content-between small ph-muted-text mb-1">
                                        <span><?= e(t($app, 'auth.register.strength_label')) ?></span>
                                        <strong data-strength-text>—</strong>
                                    </div>
                                    <div class="ph-strength-meter">
                                        <div class="ph-strength-bar" data-strength-bar></div>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label for="resetConfirmPassword" class="form-label fw-semibold">
                                    <?= e(t($app, 'auth.register.confirm_label')) ?> <span class="text-danger" aria-hidden="true">*</span>
                                </label>
                                <div class="input-group">
                                    <input type="password"
                                           class="form-control ph-form-control"
                                           id="resetConfirmPassword"
                                           name="confirm_password"
                                           autocomplete="new-password"
                                           placeholder="<?= e(t($app, 'auth.register.confirm_placeholder')) ?>"
                                           required>
                                    <button class="btn ph-pass-toggle"
                                            type="button"
                                            data-toggle-password="#resetConfirmPassword"
                                            aria-label="<?= e(t($app, 'auth.show_password')) ?>">
                                        <span data-eye-open><?= ph_icon('eye', 'ph-icon', 18) ?></span>
                                        <span data-eye-closed class="d-none"><?= ph_icon('eye-off', 'ph-icon', 18) ?></span>
                                    </button>
                                </div>
                                <div class="invalid-feedback d-block"></div>
                            </div>

                            <button type="submit" class="btn ph-btn-violet w-100 ph-btn-lg" data-submit-btn>
                                <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true" data-spinner></span>
                                <span data-btn-text><?= e(t($app, 'auth.reset.submit')) ?></span>
                            </button>

                            <div class="text-center mt-4">
                                <a href="login.php" class="small fw-bold text-decoration-none ph-violet-ink">
                                    &larr; <?= e(t($app, 'auth.reset.back_login')) ?>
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
    'submitting_text' => t($app, 'auth.reset.submitting'),
    'submit_text'     => t($app, 'auth.reset.submit'),
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
</script>

<?php
require __DIR__ . '/includes/footer.php';
