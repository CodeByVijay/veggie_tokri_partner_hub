<?php
define('PH_APP_ENTRY', true);
require_once __DIR__ . '/includes/functions.php';

$app = ph_bootstrap('reset_password');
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

                        <h1 class="h2 fw-bold mb-1"><?= e(t($app, 'auth.reset.title')) ?></h1>
                        <p class="text-muted mb-4"><?= e(t($app, 'auth.reset.subtitle')) ?></p>

                        <form id="phResetForm" class="ph-auth-form" novalidate data-demo-auth="reset">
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
                                    <div class="d-flex justify-content-between small text-muted mb-1">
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

                            <button type="submit" class="btn ph-btn-primary w-100 ph-btn-lg" data-submit-btn>
                                <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true" data-spinner></span>
                                <span data-btn-text><?= e(t($app, 'auth.reset.submit')) ?></span>
                            </button>

                            <div class="text-center mt-4">
                                <a href="login.php" class="small fw-bold text-decoration-none" style="color: var(--ph-forest);">
                                    &larr; <?= e(t($app, 'auth.reset.back_login')) ?>
                                </a>
                            </div>
                        </form>

                        <div class="ph-auth-success-box d-none" id="phAuthSuccessBox" role="status" aria-live="polite">
                            <div class="ph-step-icon mx-auto mb-3">
                                <?= ph_icon('check', 'ph-icon', 24) ?>
                            </div>
                            <h2 class="h4 fw-bold"><?= e(t($app, 'auth.reset.success_title')) ?></h2>
                            <p class="text-muted small mb-4"><?= e(t($app, 'auth.reset.success_desc')) ?></p>
                            <a href="login.php" class="btn ph-btn-primary"><?= e(t($app, 'auth.reset.back_login')) ?></a>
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
    'submitting_text' => t($app, 'auth.reset.submitting'),
    'submit_text'     => t($app, 'auth.reset.submit'),
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
</script>

<?php
require __DIR__ . '/includes/footer.php';
