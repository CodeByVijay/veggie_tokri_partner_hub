<?php
define('PH_APP_ENTRY', true);
require_once __DIR__ . '/includes/creator_account.php';

$app = ph_bootstrap('account_status');
$errors = [];
$notice = '';
$reconsState = null;

try {
    ph_start_session();
    $creator = ph_current_creator();
    if (!$creator) {
        ph_redirect('login.php');
    }
    if ($creator['status'] === 'active') {
        ph_redirect('portal/');
    }

    if (ph_is_post() && ph_input($_POST, 'action') === 'submit_reconsideration') {
        if (!ph_csrf_valid()) {
            http_response_code(403);
            $errors[] = 'This form expired. Please try again.';
        } else {
            $res = ph_submit_reconsideration(ph_database(), $creator, $_POST, $app['config']);
            if ($res['ok']) {
                ph_flash($res['message']);
                ph_redirect('account-status.php');
            }
            $errors[] = $res['message'];
        }
    }

    $notice = ph_take_flash();
    if ($creator['status'] === 'rejected') {
        $reconsState = ph_reconsideration_state(ph_database(), $creator);
    }
} catch (Throwable $e) {
    ph_unavailable();
}

$statuses = [
    'pending' => ['Application Under Review', 'We received your application. You can open the creator workspace once your account is approved.'],
    'rejected' => ['Application Not Approved', 'Your ' . ph_portal_brand_name() . ' application was reviewed and not approved at this time.'],
    'suspended' => ['Account Suspended', 'Access to your creator workspace is temporarily suspended.'],
    'disabled' => ['Account Disabled', 'Access to your creator workspace is closed.'],
];
[$title, $message] = $statuses[$creator['status']] ?? ['Account Status', 'Your creator workspace is currently unavailable.'];
$appRef = trim((string) ($creator['application_ref'] ?? ''));
if ($appRef === '') {
    $appRef = 'PH-APP-' . strtoupper(substr(hash('sha256', (string) $creator['id']), 0, 8));
}

require __DIR__ . '/includes/header.php';
?>

<main id="main-content" class="ph-auth-main">
    <div class="container">
        <div class="ph-auth-shell ph-status-card mx-auto" style="max-width: 720px;">
            <span class="ph-eyebrow mb-3">Partner Account</span>
            <h1 class="h2 fw-bold mb-2"><?= e($title) ?></h1>
            <p class="ph-muted-text mb-3"><?= e($message) ?></p>

            <?php require __DIR__ . '/includes/auth_feedback.php'; ?>

            <div class="p-3 rounded-3 border bg-light mb-3 small">
                <div><strong>Application Reference:</strong> <code class="fs-6"><?= e($appRef) ?></code></div>
                <?php if ($reconsState && $reconsState['rejected_at_ist'] !== '—'): ?>
                    <div class="mt-1"><strong>Reviewed On:</strong> <?= e($reconsState['rejected_at_ist']) ?></div>
                <?php endif; ?>
                <?php if ($reconsState && $reconsState['rejection_feedback'] !== ''): ?>
                    <div class="mt-2 pt-2 border-top">
                        <strong>Reviewer Feedback:</strong>
                        <div class="mt-1"><?= nl2br(e($reconsState['rejection_feedback'])) ?></div>
                    </div>
                <?php endif; ?>
            </div>

            <?php if ($creator['status'] === 'rejected' && $reconsState && $reconsState['has_schema']): ?>
                <?php if ($reconsState['pending_request']): ?>
                    <div class="alert alert-info mb-3 small">
                        <strong>Status: Under Review</strong><br>
                        Your reconsideration request has been submitted and is currently under review. You will be notified once a decision is made.
                    </div>
                <?php elseif ($reconsState['blocked']): ?>
                    <div class="alert alert-secondary mb-3 small">
                        Further reconsideration requests are not permitted for this application.
                    </div>
                <?php else: ?>
                    <?php if ($reconsState['seconds_remaining'] > 0): ?>
                        <div class="p-3 rounded-3 border mb-3 bg-white small" id="phReconsCountdownBox"
                             data-eligible-epoch="<?= (int) $reconsState['eligible_epoch'] ?>">
                            <div class="fw-bold mb-1">Reconsideration Eligible On (IST)</div>
                            <div class="mb-2"><?= e($reconsState['eligible_at_ist']) ?></div>
                            <div class="fw-semibold text-primary" id="phReconsCountdownText">Calculating remaining time...</div>
                        </div>
                    <?php endif; ?>

                    <div class="mb-3">
                        <button type="button" id="phOpenReconsBtn" class="btn ph-btn-violet"
                                <?= $reconsState['can_request_now'] ? '' : 'disabled' ?>>
                            Request Reconsideration
                        </button>
                    </div>

                    <form id="phReconsForm" method="post" action="account-status.php"
                          class="p-3 rounded-3 border bg-white mb-4 <?= $errors ? '' : 'd-none' ?>">
                        <?= ph_csrf_field() ?>
                        <input type="hidden" name="action" value="submit_reconsideration">
                        <h2 class="h6 fw-bold mb-3">Request Application Reconsideration</h2>
                        <div class="mb-3">
                            <label for="rcClarification" class="form-label small fw-bold">What has changed &amp; why should we reconsider? *</label>
                            <textarea id="rcClarification" name="clarification_message" rows="3" minlength="20" maxlength="2000"
                                      class="form-control ph-form-control" required><?= e(ph_input($_POST, 'clarification_message')) ?></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="rcSupporting" class="form-label small fw-bold">Supporting Information / Links (Optional)</label>
                            <textarea id="rcSupporting" name="supporting_details" rows="2" maxlength="1500"
                                      class="form-control ph-form-control"><?= e(ph_input($_POST, 'supporting_details')) ?></textarea>
                        </div>
                        <div class="row g-2 mb-3">
                            <div class="col-md-6">
                                <label for="rcName" class="form-label small fw-bold">Update Full Name (Optional)</label>
                                <input type="text" id="rcName" name="full_name" class="form-control form-control-sm ph-form-control"
                                       value="<?= e($creator['full_name']) ?>" maxlength="120">
                            </div>
                            <div class="col-md-6">
                                <label for="rcCity" class="form-label small fw-bold">Update City (Optional)</label>
                                <input type="text" id="rcCity" name="city" class="form-control form-control-sm ph-form-control"
                                       value="<?= e($creator['city']) ?>" maxlength="100">
                            </div>
                            <div class="col-12">
                                <label for="rcSocial" class="form-label small fw-bold">Update Social Media Profile (Optional)</label>
                                <input type="text" id="rcSocial" name="social_details" class="form-control form-control-sm ph-form-control"
                                       value="<?= e($creator['social_details'] ?? '') ?>" maxlength="255">
                            </div>
                        </div>
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" id="rcConfirm" name="confirm_accurate" value="1" required>
                            <label class="form-check-label small" for="rcConfirm">
                                I confirm that the submitted information and profile details are accurate.
                            </label>
                        </div>
                        <button type="submit" class="btn ph-btn-violet">Submit Reconsideration Request</button>
                    </form>

                    <script>
                    (function () {
                        var btn = document.getElementById('phOpenReconsBtn');
                        var form = document.getElementById('phReconsForm');
                        var box = document.getElementById('phReconsCountdownBox');
                        var txt = document.getElementById('phReconsCountdownText');
                        if (btn && form) {
                            btn.addEventListener('click', function () {
                                if (!btn.disabled) {
                                    form.classList.remove('d-none');
                                    btn.classList.add('d-none');
                                }
                            });
                        }
                        if (box && txt) {
                            var targetEpoch = parseInt(box.getAttribute('data-eligible-epoch') || '0', 10);
                            function tick() {
                                var now = Math.floor(Date.now() / 1000);
                                var diff = Math.max(0, targetEpoch - now);
                                if (diff <= 0) {
                                    txt.textContent = 'You can now request reconsideration.';
                                    if (btn) { btn.disabled = false; }
                                    return;
                                }
                                var d = Math.floor(diff / 86400);
                                var h = Math.floor((diff % 86400) / 3600);
                                var m = Math.floor((diff % 3600) / 60);
                                var s = diff % 60;
                                txt.textContent = 'Available in: ' + d + 'd ' + h + 'h ' + m + 'm ' + s + 's';
                                setTimeout(tick, 1000);
                            }
                            tick();
                        }
                    })();
                    </script>
                <?php endif; ?>
            <?php endif; ?>

            <div class="mt-3">
                <?= ph_logout_form('btn ph-btn-outline', 'logout.php') ?>
            </div>
        </div>
    </div>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
