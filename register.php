<?php
define('PH_APP_ENTRY', true);
require_once __DIR__ . '/includes/functions.php';

$app = ph_bootstrap('register');
$includeAuthScript = true;
$categories = $app['config']['partner_categories'];

$termsLink = '<a href="policy.php?section=terms#policy-terms" target="_blank" rel="noopener" class="fw-semibold" style="color:var(--ph-forest);">' . e(t($app, 'footer.policies.terms')) . '</a>';
$privacyLink = '<a href="policy.php?section=privacy#policy-privacy" target="_blank" rel="noopener" class="fw-semibold" style="color:var(--ph-forest);">' . e(t($app, 'footer.policies.privacy')) . '</a>';
$termsHtml = strtr(e(t($app, 'auth.register.terms_label')), [
    '{terms}'   => $termsLink,
    '{privacy}' => $privacyLink,
]);

require __DIR__ . '/includes/header.php';
?>

<main id="main-content" class="ph-auth-main">
    <div class="container">
        <div class="ph-auth-shell mx-auto" style="max-width: 1080px;">
            <div class="row g-0 align-items-stretch">
                <?php require __DIR__ . '/includes/auth_showcase.php'; ?>

                <div class="col-lg-7 order-1 order-lg-2">
                    <div class="ph-auth-form-pane">
                        <div class="ph-demo-alert mb-4" role="note">
                            <?= ph_icon('info', 'ph-icon text-warning flex-shrink-0 mt-1', 17) ?>
                            <span><?= e(t($app, 'auth.demo_notice')) ?></span>
                        </div>

                        <h1 class="h2 fw-bold mb-1"><?= e(t($app, 'auth.register.title')) ?></h1>
                        <p class="text-muted mb-4"><?= e(t($app, 'auth.register.subtitle')) ?></p>

                        <form id="phRegisterForm" class="ph-auth-form" novalidate data-demo-auth="register">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="regName" class="form-label fw-semibold">
                                        <?= e(t($app, 'auth.register.name_label')) ?> <span class="text-danger" aria-hidden="true">*</span>
                                    </label>
                                    <input type="text"
                                           class="form-control ph-form-control"
                                           id="regName"
                                           name="full_name"
                                           autocomplete="name"
                                           placeholder="<?= e(t($app, 'auth.register.name_placeholder')) ?>"
                                           required>
                                    <div class="invalid-feedback"></div>
                                </div>

                                <div class="col-md-6">
                                    <label for="regMobile" class="form-label fw-semibold">
                                        <?= e(t($app, 'auth.register.mobile_label')) ?> <span class="text-danger" aria-hidden="true">*</span>
                                    </label>
                                    <input type="tel"
                                           class="form-control ph-form-control"
                                           id="regMobile"
                                           name="mobile"
                                           inputmode="numeric"
                                           maxlength="14"
                                           placeholder="<?= e(t($app, 'auth.register.mobile_placeholder')) ?>"
                                           required>
                                    <div class="invalid-feedback"></div>
                                </div>

                                <div class="col-md-6">
                                    <label for="regEmail" class="form-label fw-semibold">
                                        <?= e(t($app, 'auth.email_label')) ?> <span class="text-danger" aria-hidden="true">*</span>
                                    </label>
                                    <input type="email"
                                           class="form-control ph-form-control"
                                           id="regEmail"
                                           name="email"
                                           autocomplete="email"
                                           placeholder="<?= e(t($app, 'auth.email_placeholder')) ?>"
                                           required>
                                    <div class="invalid-feedback"></div>
                                </div>

                                <div class="col-md-6">
                                    <label for="regCity" class="form-label fw-semibold">
                                        <?= e(t($app, 'auth.register.city_label')) ?> <span class="text-danger" aria-hidden="true">*</span>
                                    </label>
                                    <input type="text"
                                           class="form-control ph-form-control"
                                           id="regCity"
                                           name="city"
                                           placeholder="<?= e(t($app, 'auth.register.city_placeholder')) ?>"
                                           required>
                                    <div class="invalid-feedback"></div>
                                </div>

                                <div class="col-md-6">
                                    <label for="regCategory" class="form-label fw-semibold">
                                        <?= e(t($app, 'auth.register.category_label')) ?> <span class="text-danger" aria-hidden="true">*</span>
                                    </label>
                                    <select id="regCategory" name="category" class="form-select ph-form-control" required>
                                        <option value=""><?= e(t($app, 'auth.register.category_select')) ?></option>
                                        <?php foreach ($categories as $cat): ?>
                                            <option value="<?= e($cat['id']) ?>">
                                                <?= e(t($app, 'who_can_join.categories.' . $cat['id'] . '.title')) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <div class="invalid-feedback"></div>
                                </div>

                                <div class="col-md-6">
                                    <label for="regSocial" class="form-label fw-semibold">
                                        <?= e(t($app, 'auth.register.social_label')) ?>
                                        <span class="badge bg-light text-muted border ms-1"><?= e(t($app, 'auth.register.optional_badge')) ?></span>
                                    </label>
                                    <input type="text"
                                           class="form-control ph-form-control"
                                           id="regSocial"
                                           name="social"
                                           placeholder="<?= e(t($app, 'auth.register.social_placeholder')) ?>">
                                </div>

                                <div class="col-md-6">
                                    <label for="regPassword" class="form-label fw-semibold">
                                        <?= e(t($app, 'auth.password_label')) ?> <span class="text-danger" aria-hidden="true">*</span>
                                    </label>
                                    <div class="input-group">
                                        <input type="password"
                                               class="form-control ph-form-control"
                                               id="regPassword"
                                               name="password"
                                               autocomplete="new-password"
                                               placeholder="<?= e(t($app, 'auth.reset.new_pass_placeholder')) ?>"
                                               minlength="8"
                                               data-strength-target="#regStrengthWrap"
                                               required>
                                        <button class="btn ph-pass-toggle"
                                                type="button"
                                                data-toggle-password="#regPassword"
                                                aria-label="<?= e(t($app, 'auth.show_password')) ?>">
                                            <span data-eye-open><?= ph_icon('eye', 'ph-icon', 18) ?></span>
                                            <span data-eye-closed class="d-none"><?= ph_icon('eye-off', 'ph-icon', 18) ?></span>
                                        </button>
                                    </div>
                                    <div class="invalid-feedback d-block"></div>

                                    <div class="mt-2" id="regStrengthWrap">
                                        <div class="d-flex justify-content-between small text-muted mb-1">
                                            <span><?= e(t($app, 'auth.register.strength_label')) ?></span>
                                            <strong data-strength-text>—</strong>
                                        </div>
                                        <div class="ph-strength-meter">
                                            <div class="ph-strength-bar" data-strength-bar></div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <label for="regConfirmPassword" class="form-label fw-semibold">
                                        <?= e(t($app, 'auth.register.confirm_label')) ?> <span class="text-danger" aria-hidden="true">*</span>
                                    </label>
                                    <div class="input-group">
                                        <input type="password"
                                               class="form-control ph-form-control"
                                               id="regConfirmPassword"
                                               name="confirm_password"
                                               autocomplete="new-password"
                                               placeholder="<?= e(t($app, 'auth.register.confirm_placeholder')) ?>"
                                               required>
                                        <button class="btn ph-pass-toggle"
                                                type="button"
                                                data-toggle-password="#regConfirmPassword"
                                                aria-label="<?= e(t($app, 'auth.show_password')) ?>">
                                            <span data-eye-open><?= ph_icon('eye', 'ph-icon', 18) ?></span>
                                            <span data-eye-closed class="d-none"><?= ph_icon('eye-off', 'ph-icon', 18) ?></span>
                                        </button>
                                    </div>
                                    <div class="invalid-feedback d-block"></div>
                                </div>

                                <div class="col-12 mt-3">
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="checkbox" id="regTerms" required>
                                        <label class="form-check-label small" for="regTerms">
                                            <?= $termsHtml ?> <span class="text-danger" aria-hidden="true">*</span>
                                        </label>
                                        <div class="invalid-feedback"></div>
                                    </div>

                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="regMarketing">
                                        <label class="form-check-label small text-muted" for="regMarketing">
                                            <?= e(t($app, 'auth.register.marketing_label')) ?>
                                        </label>
                                    </div>
                                </div>

                                <div class="col-12 mt-3">
                                    <button type="submit" class="btn ph-btn-primary w-100 ph-btn-lg" data-submit-btn>
                                        <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true" data-spinner></span>
                                        <span data-btn-text><?= e(t($app, 'auth.register.submit')) ?></span>
                                    </button>
                                </div>
                            </div>

                            <p class="text-center small text-muted mt-4 mb-0">
                                <?= e(t($app, 'auth.register.has_account')) ?>
                                <a href="login.php" class="fw-bold text-decoration-none" style="color: var(--ph-forest);">
                                    <?= e(t($app, 'auth.register.login_link')) ?>
                                </a>
                            </p>
                        </form>

                        <!-- Demo Success State -->
                        <div class="ph-auth-success-box d-none" id="phAuthSuccessBox" role="status" aria-live="polite">
                            <div class="ph-step-icon mx-auto mb-3">
                                <?= ph_icon('badge-check', 'ph-icon', 24) ?>
                            </div>
                            <h2 class="h4 fw-bold"><?= e(t($app, 'auth.register.success_title')) ?></h2>
                            <p class="text-muted small mb-4"><?= e(t($app, 'auth.register.success_desc')) ?></p>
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
    'submitting_text' => t($app, 'auth.register.submitting'),
    'submit_text'     => t($app, 'auth.register.submit'),
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
</script>

<?php
require __DIR__ . '/includes/footer.php';
