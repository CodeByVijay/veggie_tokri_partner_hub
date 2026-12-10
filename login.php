<?php
define('PH_APP_ENTRY', true);
require_once __DIR__ . '/includes/functions.php';

$app = ph_bootstrap('login');
$includeAuthScript = true;

require __DIR__ . '/includes/header.php';
?>

<main id="main-content" class="ph-auth-main">
    <div class="container">
        <div class="ph-auth-shell mx-auto" style="max-width: 1020px;">
            <div class="row g-0 align-items-stretch">
                <?php require __DIR__ . '/includes/auth_showcase.php'; ?>

                <div class="col-lg-7 order-1 order-lg-2">
                    <div class="ph-auth-form-pane">
                        <div class="ph-demo-alert mb-4" role="note">
                            <?= ph_icon('info', 'ph-icon text-warning flex-shrink-0 mt-1', 17) ?>
                            <span><?= e(t($app, 'auth.demo_notice')) ?></span>
                        </div>

                        <h1 class="h2 fw-bold mb-1"><?= e(t($app, 'auth.login.title')) ?></h1>
                        <p class="text-muted mb-4"><?= e(t($app, 'auth.login.subtitle')) ?></p>

                        <form id="phLoginForm" class="ph-auth-form" novalidate data-demo-auth="login">
                            <div class="mb-3">
                                <label for="loginEmail" class="form-label fw-semibold">
                                    <?= e(t($app, 'auth.email_label')) ?> <span class="text-danger" aria-hidden="true">*</span>
                                </label>
                                <input type="email"
                                       class="form-control ph-form-control"
                                       id="loginEmail"
                                       name="email"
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
                                    <a href="forgot-password.php" class="small fw-semibold text-decoration-none" style="color: var(--ph-forest);">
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
                                           minlength="8"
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

                            <div class="form-check mb-4">
                                <input class="form-check-input" type="checkbox" id="loginRemember">
                                <label class="form-check-label small" for="loginRemember">
                                    <?= e(t($app, 'auth.login.remember')) ?>
                                </label>
                            </div>

                            <button type="submit" class="btn ph-btn-primary w-100 ph-btn-lg" data-submit-btn>
                                <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true" data-spinner></span>
                                <span data-btn-text><?= e(t($app, 'auth.login.submit')) ?></span>
                            </button>

                            <p class="text-center small text-muted mt-4 mb-0">
                                <?= e(t($app, 'auth.login.no_account')) ?>
                                <a href="register.php" class="fw-bold text-decoration-none" style="color: var(--ph-forest);">
                                    <?= e(t($app, 'auth.login.register_link')) ?>
                                </a>
                            </p>
                        </form>

                        <!-- Demo Success State -->
                        <div class="ph-auth-success-box d-none" id="phAuthSuccessBox" role="status" aria-live="polite">
                            <div class="ph-step-icon mx-auto mb-3">
                                <?= ph_icon('check', 'ph-icon', 24) ?>
                            </div>
                            <h2 class="h4 fw-bold"><?= e(t($app, 'auth.login.success_title')) ?></h2>
                            <p class="text-muted small mb-4"><?= e(t($app, 'auth.login.success_desc')) ?></p>
                            <div class="d-flex flex-wrap justify-content-center gap-2">
                                <a href="index.php" class="btn ph-btn-primary"><?= e(t($app, 'auth.login.success_cta')) ?></a>
                                <button type="button" class="btn ph-btn-outline" data-demo-reset>
                                    <?= e(t($app, 'auth.register.success_reset')) ?>
                                </button>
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
    'submitting_text' => t($app, 'auth.login.submitting'),
    'submit_text'     => t($app, 'auth.login.submit'),
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
</script>

<?php
require __DIR__ . '/includes/footer.php';
