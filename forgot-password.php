<?php
define('PH_APP_ENTRY', true);
require_once __DIR__ . '/includes/functions.php';

$app = ph_bootstrap('forgot_password');
$includeAuthScript = true;

require __DIR__ . '/includes/header.php';
?>

<main id="main-content" class="ph-auth-main">
    <div class="container">
        <div class="ph-auth-shell mx-auto" style="max-width: 980px;">
            <div class="row g-0 align-items-stretch">
                <?php require __DIR__ . '/includes/auth_showcase.php'; ?>

                <div class="col-lg-7 order-1 order-lg-2">
                    <div class="ph-auth-form-pane d-flex flex-column justify-content-center h-100">
                        <div class="ph-demo-alert mb-4" role="note">
                            <?= ph_icon('info', 'ph-icon text-warning flex-shrink-0 mt-1', 17) ?>
                            <span><?= e(t($app, 'auth.demo_notice')) ?></span>
                        </div>

                        <h1 class="h2 fw-bold mb-1"><?= e(t($app, 'auth.forgot.title')) ?></h1>
                        <p class="text-muted mb-4"><?= e(t($app, 'auth.forgot.subtitle')) ?></p>

                        <form id="phForgotForm" class="ph-auth-form" novalidate data-demo-auth="forgot">
                            <div class="mb-4">
                                <label for="forgotEmail" class="form-label fw-semibold">
                                    <?= e(t($app, 'auth.email_label')) ?> <span class="text-danger" aria-hidden="true">*</span>
                                </label>
                                <input type="email"
                                       class="form-control ph-form-control"
                                       id="forgotEmail"
                                       name="email"
                                       autocomplete="email"
                                       placeholder="<?= e(t($app, 'auth.email_placeholder')) ?>"
                                       required>
                                <div class="invalid-feedback"></div>
                            </div>

                            <button type="submit" class="btn ph-btn-primary w-100 ph-btn-lg" data-submit-btn>
                                <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true" data-spinner></span>
                                <span data-btn-text><?= e(t($app, 'auth.forgot.submit')) ?></span>
                            </button>

                            <div class="text-center mt-4">
                                <a href="login.php" class="small fw-bold text-decoration-none" style="color: var(--ph-forest);">
                                    &larr; <?= e(t($app, 'auth.forgot.back_login')) ?>
                                </a>
                            </div>
                        </form>

                        <div class="ph-auth-success-box d-none" id="phAuthSuccessBox" role="status" aria-live="polite">
                            <div class="ph-step-icon mx-auto mb-3">
                                <?= ph_icon('check', 'ph-icon', 24) ?>
                            </div>
                            <h2 class="h4 fw-bold"><?= e(t($app, 'auth.forgot.success_title')) ?></h2>
                            <p class="text-muted small mb-4"><?= e(t($app, 'auth.forgot.success_desc')) ?></p>
                            <div class="d-flex flex-wrap justify-content-center gap-2">
                                <a href="reset-password.php" class="btn ph-btn-primary"><?= e(t($app, 'auth.forgot.preview_reset')) ?></a>
                                <a href="login.php" class="btn ph-btn-outline"><?= e(t($app, 'auth.forgot.back_login')) ?></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
window.PH_AUTH_MESSAGES = <?= json_encode([
    'validation'      => t_array($app, 'auth.validation'),
    'strength_levels' => t_array($app, 'auth.register.strength_levels'),
    'show_password'   => t($app, 'auth.show_password'),
    'hide_password'   => t($app, 'auth.hide_password'),
    'submitting_text' => t($app, 'auth.forgot.submitting'),
    'submit_text'     => t($app, 'auth.forgot.submit'),
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
</script>

<?php
require __DIR__ . '/includes/footer.php';
