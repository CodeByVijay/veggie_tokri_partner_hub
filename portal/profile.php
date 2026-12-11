<?php
define('PH_APP_ENTRY', true);
require_once __DIR__ . '/../includes/portal/bootstrap.php';
require_once __DIR__ . '/../includes/creator_account.php';

$portalApp = ph_portal_bootstrap('profile', 'My Profile & Settings', 'Manage your creator profile, preferences, and password');
$creator = $portalApp['portal']['creator'];
$permissions = $portalApp['portal']['feature_permissions'];
$categories = $portalApp['config']['partner_categories'];
$languages = $portalApp['portal']['studio_languages'];
$profile = $creator;
$notifications = (bool) $creator['email_notifications'];
$marketing = $creator['marketing_consent_at'] !== null;
$errors = [];
$notice = ph_take_flash();

if (ph_is_post()) {
    try {
        if (!ph_csrf_valid()) {
            http_response_code(403);
            $errors[] = 'This form expired. Please try again.';
        } elseif (ph_input($_POST, 'action') === 'profile') {
            $profile = ph_profile_input($_POST);
            $notifications = ph_input($_POST, 'email_notifications') === '1';
            $marketing = ph_input($_POST, 'marketing') === '1';
            $errors = ph_profile_errors($profile, $portalApp['config']);
            if (!$errors) {
                if (!ph_save_profile(ph_database(), (string) $creator['id'], $profile, $notifications, $marketing)) {
                    ph_redirect('profile.php');
                }
                ph_flash('Your profile was updated.');
                ph_redirect('profile.php');
            }
        } elseif (ph_input($_POST, 'action') === 'password') {
            $password = ph_input($_POST, 'new_password');
            $error = ph_new_password_error($password, ph_input($_POST, 'confirm_password'));
            if ($error === '') {
                $error = ph_change_password(ph_database(), (string) $creator['id'], ph_input($_POST, 'current_password'), $password);
            }
            if ($error === '') {
                ph_flash('Your password was updated. Other Partner Hub sessions have been signed out.');
                ph_redirect('profile.php');
            }
            $errors[] = $error;
        } elseif (ph_input($_POST, 'action') === 'payout_details') {
            $res = ph_save_payout_details(ph_database(), (string) $creator['id'], $_POST);
            if ($res['ok']) {
                ph_flash($res['message']);
                ph_redirect('profile.php#payoutDetails');
            }
            $errors[] = $res['message'];
        } elseif (ph_input($_POST, 'action') === 'request_contact_change') {
            $channel = ph_input($_POST, 'channel');
            $res = ph_request_contact_change(
                ph_database(),
                (string) $creator['id'],
                $channel,
                ph_input($_POST, 'new_value'),
                ph_input($_POST, 'current_password')
            );
            if ($res['ok']) {
                ph_flash($res['message']);
                ph_redirect('profile.php#contactSecurity');
            }
            $errors[] = $res['message'];
        } elseif (ph_input($_POST, 'action') === 'verify_contact_change') {
            $channel = ph_input($_POST, 'channel');
            $res = ph_verify_contact_change(
                ph_database(),
                (string) $creator['id'],
                $channel,
                ph_input($_POST, 'otp_code')
            );
            if ($res['ok']) {
                ph_flash($res['message']);
                ph_redirect('../login.php');
            }
            $errors[] = $res['message'];
        } else {
            $errors[] = 'Choose a profile, payout details, contact verification, or password action.';
        }
    } catch (Throwable $e) {
        ph_unavailable(true);
    }
}
$payoutDetails = ph_portal_payout_details(ph_database(), (string) $creator['id']) ?? [];

require __DIR__ . '/../includes/portal/header.php';
require __DIR__ . '/../includes/auth_feedback.php';
?>

<div class="row g-4">
    <div class="col-lg-7">
        <section class="ph-portal-card mb-4">
            <h2 class="h5 fw-bold mb-3">Creator Profile Details</h2>
            <form class="row g-3" method="post" action="profile.php">
                <?= ph_csrf_field() ?>
                <input type="hidden" name="action" value="profile">
                <div class="col-md-6">
                    <label for="profName" class="form-label small fw-bold">Full Name *</label>
                    <input type="text" id="profName" name="full_name" class="form-control ph-form-control" value="<?= e($profile['full_name']) ?>" maxlength="120" autocomplete="name" required>
                </div>
                <div class="col-md-6">
                    <label for="profCity" class="form-label small fw-bold">City / Audience Area *</label>
                    <input type="text" id="profCity" name="city" class="form-control ph-form-control" value="<?= e($profile['city']) ?>" maxlength="100" required>
                </div>
                <div class="col-md-6">
                    <label for="profCategory" class="form-label small fw-bold">Creator Category</label>
                    <select id="profCategory" name="category" class="form-select ph-form-control" required>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?= e($category['id']) ?>" <?= $category['id'] === $profile['category'] ? 'selected' : '' ?>>
                                <?= e($portalApp['public_str']['who_can_join']['categories'][$category['id']]['title']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label for="profLang" class="form-label small fw-bold">Default Content Language</label>
                    <select id="profLang" name="content_language" class="form-select ph-form-control" required>
                        <?php foreach ($languages as $key => $label): ?>
                            <option value="<?= e($key) ?>" <?= $key === $profile['content_language'] ? 'selected' : '' ?>><?= e($label) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label for="profIg" class="form-label small fw-bold">Instagram Handle or Link</label>
                    <input type="text" id="profIg" name="instagram" class="form-control ph-form-control" value="<?= e($profile['instagram']) ?>" maxlength="255">
                </div>
                <div class="col-md-6">
                    <label for="profYt" class="form-label small fw-bold">YouTube Channel</label>
                    <input type="url" id="profYt" name="youtube" class="form-control ph-form-control" value="<?= e($profile['youtube']) ?>" maxlength="255" placeholder="https://youtube.com/@yourchannel">
                </div>
                <div class="col-12">
                    <label for="profSocial" class="form-label small fw-bold">Other Social Links or Handles</label>
                    <input type="text" id="profSocial" name="social_details" class="form-control ph-form-control" value="<?= e($profile['social_details']) ?>" maxlength="255">
                </div>
                <fieldset class="col-12">
                    <legend class="small fw-bold mb-2">Notification Preferences</legend>
                    <div class="form-check">
                        <input type="checkbox" id="profNotifications" name="email_notifications" value="1" class="form-check-input" <?= $notifications ? 'checked' : '' ?>>
                        <label for="profNotifications" class="form-check-label small">Email me about creator activity</label>
                    </div>
                    <div class="form-check">
                        <input type="checkbox" id="profMarketing" name="marketing" value="1" class="form-check-input" <?= $marketing ? 'checked' : '' ?>>
                        <label for="profMarketing" class="form-check-label small">Send me optional marketing updates</label>
                    </div>
                </fieldset>
                <div class="col-12">
                    <button type="submit" class="btn ph-btn-violet">Save Profile</button>
                </div>
            </form>
        </section>

        <section class="ph-portal-card mb-4" id="payoutDetails">
            <h2 class="h5 fw-bold mb-3">Payout Details (UPI / Bank Transfer)</h2>
            <form class="row g-3" method="post" action="profile.php">
                <?= ph_csrf_field() ?>
                <input type="hidden" name="action" value="payout_details">
                <div class="col-md-6">
                    <label for="payPrefMethod" class="form-label small fw-bold">Preferred Method</label>
                    <select id="payPrefMethod" name="preferred_method" class="form-select ph-form-control">
                        <option value="upi"<?= ($payoutDetails['preferred_method'] ?? 'upi') === 'upi' ? ' selected' : '' ?>>UPI</option>
                        <option value="bank_transfer"<?= ($payoutDetails['preferred_method'] ?? '') === 'bank_transfer' ? ' selected' : '' ?>>Bank Transfer</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label for="payUpi" class="form-label small fw-bold">UPI ID</label>
                    <input type="text" id="payUpi" name="upi_id" class="form-control ph-form-control" maxlength="120" value="<?= e((string) ($payoutDetails['upi_id'] ?? '')) ?>" placeholder="name@bank">
                </div>
                <div class="col-md-6">
                    <label for="payHolder" class="form-label small fw-bold">Account Holder Name</label>
                    <input type="text" id="payHolder" name="account_holder_name" class="form-control ph-form-control" maxlength="120" value="<?= e((string) ($payoutDetails['account_holder_name'] ?? '')) ?>">
                </div>
                <div class="col-md-6">
                    <label for="payBank" class="form-label small fw-bold">Bank Name</label>
                    <input type="text" id="payBank" name="bank_name" class="form-control ph-form-control" maxlength="120" value="<?= e((string) ($payoutDetails['bank_name'] ?? '')) ?>">
                </div>
                <div class="col-md-6">
                    <label for="payAcc" class="form-label small fw-bold">Account Number <?= !empty($payoutDetails['account_number_masked']) ? '(Saved: ' . e((string) $payoutDetails['account_number_masked']) . ')' : '' ?></label>
                    <input type="text" id="payAcc" name="account_number" class="form-control ph-form-control" maxlength="20" placeholder="Enter to set or update">
                </div>
                <div class="col-md-6">
                    <label for="payIfsc" class="form-label small fw-bold">IFSC Code</label>
                    <input type="text" id="payIfsc" name="ifsc_code" class="form-control ph-form-control" maxlength="16" value="<?= e((string) ($payoutDetails['ifsc_code'] ?? '')) ?>" placeholder="HDFC0001234">
                </div>
                <div class="col-12">
                    <button type="submit" class="btn ph-btn-violet">Save Payout Details</button>
                </div>
            </form>
        </section>

        <section class="ph-portal-card mb-4" id="contactSecurity">
            <h2 class="h5 fw-bold mb-2">Email &amp; Mobile Verification</h2>
            <p class="small ph-muted-text mb-3">Changing your registered email or mobile requires your current password and ownership verification of the new contact. Active sessions are signed out after any change.</p>
            <?php
            $pendingContact = [];
            try {
                if (ph_has_contact_verifications_table(ph_database())) {
                    $pcStmt = ph_database()->prepare(
                        'SELECT channel, new_value, expires_at FROM partner_contact_verifications
                         WHERE creator_id = ? AND consumed_at IS NULL AND expires_at >= UTC_TIMESTAMP()
                         ORDER BY id DESC'
                    );
                    $pcStmt->execute([(string) $creator['id']]);
                    foreach ($pcStmt->fetchAll(PDO::FETCH_ASSOC) as $pcRow) {
                        if (!isset($pendingContact[$pcRow['channel']])) {
                            $pendingContact[$pcRow['channel']] = $pcRow;
                        }
                    }
                }
            } catch (Throwable $e) {
                $pendingContact = [];
            }
            ?>
            <div class="row g-3">
                <div class="col-md-6">
                    <form class="p-3 rounded-3 border bg-light h-100" method="post" action="profile.php">
                        <?= ph_csrf_field() ?>
                        <input type="hidden" name="action" value="request_contact_change">
                        <input type="hidden" name="channel" value="email">
                        <div class="fw-bold small mb-2">Change Registered Email</div>
                        <div class="mb-2">
                            <label for="newEmailVal" class="form-label small mb-1">New Email *</label>
                            <input type="email" id="newEmailVal" name="new_value" class="form-control form-control-sm ph-form-control" maxlength="254" required>
                        </div>
                        <div class="mb-2">
                            <label for="emailCurPass" class="form-label small mb-1">Current Password *</label>
                            <input type="password" id="emailCurPass" name="current_password" class="form-control form-control-sm ph-form-control" autocomplete="current-password" required>
                        </div>
                        <button type="submit" class="btn btn-sm ph-btn-outline w-100">Send Verification Code</button>
                    </form>
                </div>
                <div class="col-md-6">
                    <form class="p-3 rounded-3 border bg-light h-100" method="post" action="profile.php">
                        <?= ph_csrf_field() ?>
                        <input type="hidden" name="action" value="request_contact_change">
                        <input type="hidden" name="channel" value="mobile">
                        <div class="fw-bold small mb-2">Change Registered Mobile</div>
                        <div class="mb-2">
                            <label for="newMobileVal" class="form-label small mb-1">New Mobile (+91) *</label>
                            <input type="tel" id="newMobileVal" name="new_value" class="form-control form-control-sm ph-form-control" maxlength="16" placeholder="10-digit mobile" required>
                        </div>
                        <div class="mb-2">
                            <label for="mobileCurPass" class="form-label small mb-1">Current Password *</label>
                            <input type="password" id="mobileCurPass" name="current_password" class="form-control form-control-sm ph-form-control" autocomplete="current-password" required>
                        </div>
                        <button type="submit" class="btn btn-sm ph-btn-outline w-100">Send OTP Code</button>
                    </form>
                </div>
            </div>
            <?php foreach ($pendingContact as $ch => $pRow): ?>
                <form class="mt-3 p-3 rounded-3 border border-primary-subtle bg-white" method="post" action="profile.php">
                    <?= ph_csrf_field() ?>
                    <input type="hidden" name="action" value="verify_contact_change">
                    <input type="hidden" name="channel" value="<?= e($ch) ?>">
                    <div class="small fw-bold mb-2">Verify Pending <?= e(ucfirst($ch)) ?>: <code><?= e($pRow['new_value']) ?></code></div>
                    <div class="d-flex flex-wrap gap-2 align-items-center">
                        <input type="text" name="otp_code" class="form-control form-control-sm ph-form-control" style="max-width:180px;" pattern="\d{6}" maxlength="6" placeholder="6-digit code" required>
                        <button type="submit" class="btn btn-sm ph-btn-violet">Confirm &amp; Update <?= e(ucfirst($ch)) ?></button>
                    </div>
                </form>
            <?php endforeach; ?>
        </section>

        <section class="ph-portal-card">
            <h2 class="h5 fw-bold mb-3">Password &amp; Security</h2>
            <form class="row g-3" method="post" action="profile.php">
                <?= ph_csrf_field() ?>
                <input type="hidden" name="action" value="password">
                <div class="col-12">
                    <label for="profCurrentPass" class="form-label small fw-bold">Current Password *</label>
                    <input type="password" id="profCurrentPass" name="current_password" class="form-control ph-form-control" autocomplete="current-password" required>
                </div>
                <div class="col-md-6">
                    <label for="profNewPass" class="form-label small fw-bold">New Password *</label>
                    <input type="password" id="profNewPass" name="new_password" class="form-control ph-form-control" autocomplete="new-password" minlength="8" required>
                </div>
                <div class="col-md-6">
                    <label for="profConfirmPass" class="form-label small fw-bold">Confirm New Password *</label>
                    <input type="password" id="profConfirmPass" name="confirm_password" class="form-control ph-form-control" autocomplete="new-password" minlength="8" required>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn ph-btn-outline">Update Password</button>
                </div>
            </form>
        </section>
    </div>

    <div class="col-lg-5">
        <section class="ph-portal-card mb-4">
            <h2 class="h5 fw-bold mb-3">Account Details</h2>
            <dl class="small mb-0">
                <dt>Email</dt>
                <dd class="text-break"><?= e($creator['email']) ?></dd>
                <dt>Mobile</dt>
                <dd><?= e($creator['mobile']) ?></dd>
                <dt>Membership</dt>
                <dd><?= e(trim((string) ($creator['plan_name'] ?? '')) !== '' ? $creator['plan_name'] : 'Basic Plan (Free)') ?></dd>
                <dt>Status</dt>
                <dd class="mb-0"><?= e(ucfirst($creator['status'])) ?></dd>
            </dl>
        </section>
        <section class="ph-portal-card mb-4">
            <h2 class="h5 fw-bold mb-3">Platform Feature Availability</h2>
            <div class="d-flex flex-column gap-2">
                <?php foreach ($permissions as $feature): ?>
                    <?php
                    $preview = $feature['status'] === 'preview_only';
                    $enabled = $feature['status'] === 'enabled';
                    $badge = $enabled ? 'ph-badge-lime-ink' : ($preview ? 'ph-badge-lavender-light' : 'ph-badge-coral-light');
                    $label = $enabled ? 'Enabled' : ($preview ? 'Preview Only' : 'Unavailable');
                    ?>
                    <div class="p-2 px-3 rounded-3 border bg-light">
                        <div class="d-flex align-items-center justify-content-between gap-2">
                            <strong class="small"><?= e($feature['label']) ?></strong>
                            <span class="<?= e($badge) ?> flex-shrink-0"><?= e($label) ?></span>
                        </div>
                        <div class="small ph-muted-text mt-1"><?= e($feature['note']) ?></div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="ph-portal-card mb-4" id="payoutDetails">
            <h2 class="h5 fw-bold mb-3">Payout Details (UPI / Bank Transfer)</h2>
            <form class="row g-3" method="post" action="profile.php">
                <?= ph_csrf_field() ?>
                <input type="hidden" name="action" value="payout_details">
                <div class="col-md-6">
                    <label for="payPrefMethod" class="form-label small fw-bold">Preferred Method</label>
                    <select id="payPrefMethod" name="preferred_method" class="form-select ph-form-control">
                        <option value="upi"<?= ($payoutDetails['preferred_method'] ?? 'upi') === 'upi' ? ' selected' : '' ?>>UPI</option>
                        <option value="bank_transfer"<?= ($payoutDetails['preferred_method'] ?? '') === 'bank_transfer' ? ' selected' : '' ?>>Bank Transfer</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label for="payUpi" class="form-label small fw-bold">UPI ID</label>
                    <input type="text" id="payUpi" name="upi_id" class="form-control ph-form-control" maxlength="120" value="<?= e((string) ($payoutDetails['upi_id'] ?? '')) ?>" placeholder="name@bank">
                </div>
                <div class="col-md-6">
                    <label for="payHolder" class="form-label small fw-bold">Account Holder Name</label>
                    <input type="text" id="payHolder" name="account_holder_name" class="form-control ph-form-control" maxlength="120" value="<?= e((string) ($payoutDetails['account_holder_name'] ?? '')) ?>">
                </div>
                <div class="col-md-6">
                    <label for="payBank" class="form-label small fw-bold">Bank Name</label>
                    <input type="text" id="payBank" name="bank_name" class="form-control ph-form-control" maxlength="120" value="<?= e((string) ($payoutDetails['bank_name'] ?? '')) ?>">
                </div>
                <div class="col-md-6">
                    <label for="payAcc" class="form-label small fw-bold">Account Number <?= !empty($payoutDetails['account_number_masked']) ? '(Saved: ' . e((string) $payoutDetails['account_number_masked']) . ')' : '' ?></label>
                    <input type="text" id="payAcc" name="account_number" class="form-control ph-form-control" maxlength="20" placeholder="Enter to set or update">
                </div>
                <div class="col-md-6">
                    <label for="payIfsc" class="form-label small fw-bold">IFSC Code</label>
                    <input type="text" id="payIfsc" name="ifsc_code" class="form-control ph-form-control" maxlength="16" value="<?= e((string) ($payoutDetails['ifsc_code'] ?? '')) ?>" placeholder="HDFC0001234">
                </div>
                <div class="col-12">
                    <button type="submit" class="btn ph-btn-violet">Save Payout Details</button>
                </div>
            </form>
        </section>

        <section class="ph-portal-card mb-4" id="contactSecurity">
            <h2 class="h5 fw-bold mb-2">Email &amp; Mobile Verification</h2>
            <p class="small ph-muted-text mb-3">Changing your registered email or mobile requires your current password and ownership verification of the new contact. Active sessions are signed out after any change.</p>
            <?php
            $pendingContact = [];
            try {
                if (ph_has_contact_verifications_table(ph_database())) {
                    $pcStmt = ph_database()->prepare(
                        'SELECT channel, new_value, expires_at FROM partner_contact_verifications
                         WHERE creator_id = ? AND consumed_at IS NULL AND expires_at >= UTC_TIMESTAMP()
                         ORDER BY id DESC'
                    );
                    $pcStmt->execute([(string) $creator['id']]);
                    foreach ($pcStmt->fetchAll(PDO::FETCH_ASSOC) as $pcRow) {
                        if (!isset($pendingContact[$pcRow['channel']])) {
                            $pendingContact[$pcRow['channel']] = $pcRow;
                        }
                    }
                }
            } catch (Throwable $e) {
                $pendingContact = [];
            }
            ?>
            <div class="row g-3">
                <div class="col-md-6">
                    <form class="p-3 rounded-3 border bg-light h-100" method="post" action="profile.php">
                        <?= ph_csrf_field() ?>
                        <input type="hidden" name="action" value="request_contact_change">
                        <input type="hidden" name="channel" value="email">
                        <div class="fw-bold small mb-2">Change Registered Email</div>
                        <div class="mb-2">
                            <label for="newEmailVal" class="form-label small mb-1">New Email *</label>
                            <input type="email" id="newEmailVal" name="new_value" class="form-control form-control-sm ph-form-control" maxlength="254" required>
                        </div>
                        <div class="mb-2">
                            <label for="emailCurPass" class="form-label small mb-1">Current Password *</label>
                            <input type="password" id="emailCurPass" name="current_password" class="form-control form-control-sm ph-form-control" autocomplete="current-password" required>
                        </div>
                        <button type="submit" class="btn btn-sm ph-btn-outline w-100">Send Verification Code</button>
                    </form>
                </div>
                <div class="col-md-6">
                    <form class="p-3 rounded-3 border bg-light h-100" method="post" action="profile.php">
                        <?= ph_csrf_field() ?>
                        <input type="hidden" name="action" value="request_contact_change">
                        <input type="hidden" name="channel" value="mobile">
                        <div class="fw-bold small mb-2">Change Registered Mobile</div>
                        <div class="mb-2">
                            <label for="newMobileVal" class="form-label small mb-1">New Mobile (+91) *</label>
                            <input type="tel" id="newMobileVal" name="new_value" class="form-control form-control-sm ph-form-control" maxlength="16" placeholder="10-digit mobile" required>
                        </div>
                        <div class="mb-2">
                            <label for="mobileCurPass" class="form-label small mb-1">Current Password *</label>
                            <input type="password" id="mobileCurPass" name="current_password" class="form-control form-control-sm ph-form-control" autocomplete="current-password" required>
                        </div>
                        <button type="submit" class="btn btn-sm ph-btn-outline w-100">Send OTP Code</button>
                    </form>
                </div>
            </div>
            <?php foreach ($pendingContact as $ch => $pRow): ?>
                <form class="mt-3 p-3 rounded-3 border border-primary-subtle bg-white" method="post" action="profile.php">
                    <?= ph_csrf_field() ?>
                    <input type="hidden" name="action" value="verify_contact_change">
                    <input type="hidden" name="channel" value="<?= e($ch) ?>">
                    <div class="small fw-bold mb-2">Verify Pending <?= e(ucfirst($ch)) ?>: <code><?= e($pRow['new_value']) ?></code></div>
                    <div class="d-flex flex-wrap gap-2 align-items-center">
                        <input type="text" name="otp_code" class="form-control form-control-sm ph-form-control" style="max-width:180px;" pattern="\d{6}" maxlength="6" placeholder="6-digit code" required>
                        <button type="submit" class="btn btn-sm ph-btn-violet">Confirm &amp; Update <?= e(ucfirst($ch)) ?></button>
                    </div>
                </form>
            <?php endforeach; ?>
        </section>

        <section class="ph-portal-card">
            <h2 class="h6 fw-bold mb-2">Policies &amp; Privacy</h2>
            <div class="d-flex flex-wrap gap-2">
                <a href="../policy.php#policy-terms" class="btn ph-btn-soft-sm">Terms</a>
                <a href="../policy.php#policy-privacy" class="btn ph-btn-soft-sm">Privacy</a>
                <a href="../policy.php#policy-commission" class="btn ph-btn-soft-sm">Commission Rules</a>
                <a href="../policy.php#policy-payout" class="btn ph-btn-soft-sm">Payout Policy</a>
            </div>
        </section>
    </div>
</div>

<?php require __DIR__ . '/../includes/portal/footer.php'; ?>
