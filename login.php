<?php
define('PH_APP_ENTRY', true);
require_once __DIR__ . '/includes/auth.php';

$app = ph_bootstrap('login');
$includeAuthScript = true;
$email = '';
$errors = [];

try {
    ph_start_session();
    $currentCreator = ph_current_creator();
    if ($currentCreator) {
        ph_redirect($currentCreator['status'] === 'active' ? 'portal/' : 'account-status.php');
    }
    if (ph_is_post()) {
        $email = trim(ph_input($_POST, 'email'));
        if (!ph_csrf_valid()) {
            http_response_code(403);
            $errors[] = 'This form expired. Please try again.';
        } else {
            $creator = ph_login(ph_database(), ph_normalize_email($email), ph_input($_POST, 'password'));
            if ($creator) {
                ph_sign_in($creator);
                ph_redirect($creator['status'] === 'active' ? 'portal/' : 'account-status.php');
            }
            $errors[] = 'Unable to sign in with those details. Check your email and password, or try again later.';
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
        <div class="ph-auth-shell mx-auto" style="max-width: 1020px;">
            <div class="row g-0 align-items-stretch">
                <?php require __DIR__ . '/includes/auth_showcase.php'; ?>

                <div class="col-lg-7 order-1 order-lg-2">
                    <div class="ph-auth-form-pane">
                        <h1 class="h2 fw-bold mb-1"><?= e(t($app, 'auth.login.title')) ?></h1>
                        <p class="ph-muted-text mb-4"><?= e(t($app, 'auth.login.subtitle')) ?></p>

                        <?php require __DIR__ . '/includes/auth_feedback.php'; ?>

                        <form id="phLoginForm" class="ph-auth-form" method="post" action="login.php" data-auth-form>
                            <?= ph_csrf_field() ?>
                            <div class="mb-3">
                                <label for="loginEmail" class="form-label fw-semibold">
                                    <?= e(t($app, 'auth.email_label')) ?> <span class="text-danger" aria-hidden="true">*</span>
                                </label>
                                <input type="email"
                                       class="form-control ph-form-control"
                                       id="loginEmail"
                                       name="email" maxlength="254" value="<?= e($email) ?>"
                                       autocomplete="email"
                                       placeholder="<?= e(t($app, 'auth.email_placeholder')) ?>"
                                       required>
                                <div class="invalid-feedback" id="loginEmailError"></div>
                            </div>

                            <div class="mb-3">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <label for="loginPassword" class="form-label fw-semibold mb-0">
                                        <?= e(t($app, 'auth.password_label')) ?> <span class="text-danger" aria-hidden="true">*</span>
                                    </label>
                                    <a href="forgot-password.php" class="small fw-bold text-decoration-none ph-violet-ink">
                                        <?= e(t($app, 'auth.login.forgot_link')) ?>
                                    </a>
                                </div>
                                <div class="input-group">
                                    <input type="password"
                                           class="form-control ph-form-control"
                                           id="loginPassword"
                                           name="password"
                                           autocomplete="current-password"
                                           placeholder="<?= e(t($app, 'auth.password_placeholder')) ?>"
                                           required>
                                    <button class="btn ph-pass-toggle"
                                            type="button"
                                            data-toggle-password="#loginPassword"
                                            aria-label="<?= e(t($app, 'auth.show_password')) ?>">
                                        <span data-eye-open><?= ph_icon('eye', 'ph-icon', 18) ?></span>
                                        <span data-eye-closed class="d-none"><?= ph_icon('eye-off', 'ph-icon', 18) ?></span>
                                    </button>
                                </div>
                                <div class="invalid-feedback d-block" id="loginPasswordError"></div>
                            </div>

                            <button type="submit" class="btn ph-btn-violet w-100 ph-btn-lg" data-submit-btn>
                                <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true" data-spinner></span>
                                <span data-btn-text><?= e(t($app, 'auth.login.submit')) ?></span>
                            </button>

                            <p class="text-center small ph-muted-text mt-4 mb-0">
                                <?= e(t($app, 'auth.login.no_account')) ?>
                                <a href="register.php" class="fw-bold text-decoration-none ph-violet-ink">
                                    <?= e(t($app, 'auth.login.register_link')) ?>
                                </a>
                            </p>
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
    'submitting_text' => t($app, 'auth.login.submitting'),
    'submit_text'     => t($app, 'auth.login.submit'),
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
</script>

<?php
require __DIR__ . '/includes/footer.php';
