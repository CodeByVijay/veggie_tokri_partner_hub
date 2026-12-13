<?php
define('PH_APP_ENTRY', true);
require_once __DIR__ . '/includes/creator_account.php';

$app = ph_bootstrap('register');
$includeAuthScript = true;
$categories = $app['config']['partner_categories'];
$values = [];
$errors = [];

try {
    ph_start_session();
    if (ph_is_post()) {
        if (!ph_csrf_valid()) {
            http_response_code(403);
            $errors[] = 'This form expired. Please try again.';
        } else {
            // Consume this form token before any account write, including on a failed submission.
            unset($_SESSION['csrf']);
            $values = $_POST;
            $profile = ph_profile_input($_POST);
            $profile['social_details'] = trim(ph_input($_POST, 'social'));
            $profile['content_language'] = 'en';
            $errors = ph_profile_errors($profile, $app['config']);
            $email = ph_normalize_email(ph_input($_POST, 'email'));
            $mobile = ph_normalize_mobile(ph_input($_POST, 'mobile'));
            $password = ph_input($_POST, 'password');
            $passwordError = ph_new_password_error($password, ph_input($_POST, 'confirm_password'));
            if ($email === '') {
                $errors[] = 'Enter a valid email address.';
            }
            if ($mobile === '') {
                $errors[] = 'Enter a valid 10-digit Indian mobile number.';
            }
            if ($passwordError !== '') {
                $errors[] = $passwordError;
            }
            if (ph_input($_POST, 'terms') !== '1') {
                $errors[] = 'Accept the Terms and Conditions and Privacy Policy to continue.';
            }
            if (!$errors) {
                $pdo = ph_database();
                if (!ph_rate_limit($pdo, 'register', '', 8, 0, 1800)) {
                    $errors[] = 'Too many registration attempts. Please try again later.';
                } else {
                    $creator = ph_register_creator($pdo, $profile, $email, $mobile, $password, ph_input($_POST, 'marketing') === '1');
                    if ($creator) {
                        try {
                            $cid = (int) $creator['id'];
                            $ref = (string) ($creator['application_ref'] ?? '');
                            $qPayload = json_encode(['creator_id' => $cid, 'application_ref' => $ref, 'partner_name' => $profile['full_name']], JSON_UNESCAPED_UNICODE);
                            if ($qPayload !== false) {
                                $pdo->prepare(
                                    "INSERT IGNORE INTO notification_queue
                                     (event_type, channel, recipient, recipient_ref, template_key, payload_json, status, idempotency_key, max_attempts)
                                     VALUES ('partner.registration.confirmed', 'email', ?, ?, 'partner.registration.confirmed.email', ?, 'pending', ?, 5)"
                                )->execute([$email, 'partner_creator:' . $cid, $qPayload, 'partner_reg:' . $cid]);
                            }
                        } catch (Throwable $mailEx) {
                            // Email queueing must never interrupt registration
                        }
                        ph_sign_in($creator);
                        if ($creator['meta_registration_event'] !== null) {
                            $_SESSION['ph_meta_registration'] = [
                                'creator' => (string) $creator['id'],
                                'event_id' => $creator['meta_registration_event'],
                                'grant_id' => $creator['meta_registration_grant'],
                                'until' => time() + 1800,
                            ];
                        }
                        ph_redirect($creator['status'] === 'active' ? 'portal/' : 'account-status.php');
                    }
                    $errors[] = 'We could not create an account with those details. If you already have a Partner Hub account, please sign in or use Forgot Password to recover access.';
                }
            }
        }
    }
} catch (Throwable $e) {
    ph_unavailable();
}

$termsHtml = strtr(e(t($app, 'auth.register.terms_label')), [
    '{terms}' => '<a href="policy.php?section=terms#policy-terms" target="_blank" rel="noopener" class="fw-semibold ph-violet-ink">Terms and Conditions</a>',
    '{privacy}' => '<a href="policy.php?section=privacy#policy-privacy" target="_blank" rel="noopener" class="fw-semibold ph-violet-ink">Privacy Policy</a>',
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
                        <h1 class="h2 fw-bold mb-1"><?= e(t($app, 'auth.register.title')) ?></h1>
                        <p class="ph-muted-text mb-4"><?= e(t($app, 'auth.register.subtitle')) ?></p>

                        <?php require __DIR__ . '/includes/auth_feedback.php'; ?>

                        <form id="phRegisterForm" class="ph-auth-form" method="post" action="register.php" data-auth-form>
                            <?= ph_csrf_field() ?>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="regName" class="form-label fw-semibold">
                                        <?= e(t($app, 'auth.register.name_label')) ?> <span class="text-danger" aria-hidden="true">*</span>
                                    </label>
                                    <input type="text"
                                           class="form-control ph-form-control"
                                           id="regName"
                                           name="full_name" maxlength="120" value="<?= e(ph_input($values, 'full_name')) ?>"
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
                                           name="mobile" maxlength="24" value="<?= e(ph_input($values, 'mobile')) ?>"
                                           inputmode="numeric"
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
                                           name="email" maxlength="254" value="<?= e(ph_input($values, 'email')) ?>"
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
                                           name="city" maxlength="100" value="<?= e(ph_input($values, 'city')) ?>"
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
                                            <option value="<?= e($cat['id']) ?>" <?= ph_input($values, 'category') === $cat['id'] ? 'selected' : '' ?>>
                                                <?= e(t($app, 'who_can_join.categories.' . $cat['id'] . '.title')) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <div class="invalid-feedback"></div>
                                </div>

                                <div class="col-md-6">
                                    <label for="regSocial" class="form-label fw-semibold">
                                        <?= e(t($app, 'auth.register.social_label')) ?>
                                        <span class="ph-badge-lavender-light ms-1"><?= e(t($app, 'auth.register.optional_badge')) ?></span>
                                    </label>
                                    <input type="text"
                                           class="form-control ph-form-control"
                                           id="regSocial"
                                           name="social" maxlength="255" value="<?= e(ph_input($values, 'social')) ?>"
                                           aria-describedby="regSocialHelp"
                                           placeholder="<?= e(t($app, 'auth.register.social_placeholder')) ?>">
                                    <div id="regSocialHelp" class="form-text small ph-muted-text mt-1"><?= e(t($app, 'auth.register.social_helper')) ?></div>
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
                                        <div class="d-flex justify-content-between small ph-muted-text mb-1">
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
                                        <input class="form-check-input" type="checkbox" id="regTerms" name="terms" value="1" required <?= ph_input($values, 'terms') === '1' ? 'checked' : '' ?>>
                                        <label class="form-check-label small" for="regTerms">
                                            <?= $termsHtml ?> <span class="text-danger" aria-hidden="true">*</span>
                                        </label>
                                        <div class="invalid-feedback"></div>
                                    </div>

                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="regMarketing" name="marketing" value="1" <?= ph_input($values, 'marketing') === '1' ? 'checked' : '' ?>>
                                        <label class="form-check-label small ph-muted-text" for="regMarketing">
                                            <?= e(t($app, 'auth.register.marketing_label')) ?>
                                        </label>
                                    </div>
                                </div>

                                <div class="col-12 mt-3">
                                    <button type="submit" class="btn ph-btn-lime w-100 ph-btn-lg" data-submit-btn>
                                        <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true" data-spinner></span>
                                        <span data-btn-text><?= e(t($app, 'auth.register.submit')) ?></span>
                                    </button>
                                </div>
                            </div>

                            <p class="text-center small ph-muted-text mt-4 mb-0">
                                <?= e(t($app, 'auth.register.has_account')) ?>
                                <a href="login.php" class="fw-bold text-decoration-none ph-violet-ink">
                                    <?= e(t($app, 'auth.register.login_link')) ?>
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
    'submitting_text' => t($app, 'auth.register.submitting'),
    'submit_text'     => t($app, 'auth.register.submit'),
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
</script>

<?php
require __DIR__ . '/includes/footer.php';
