<?php
define('PH_APP_ENTRY', true);
require_once __DIR__ . '/../includes/portal/bootstrap.php';
require_once __DIR__ . '/../includes/portal/components.php';

$portalApp = ph_portal_bootstrap('payouts', 'Payouts', 'Available balance, payout requests, and settlement history');
$creator = $portalApp['portal']['creator'];
$currency = $portalApp['config']['platform']['currency']['symbol'] ?? '₹';
$errors = [];
$notice = ph_take_flash();

if (ph_is_post()) {
    if (!ph_csrf_valid()) {
        http_response_code(403);
        $errors[] = 'This form expired. Please try again.';
    } else {
        $amtPaise = (int) round(((float) ph_input($_POST, 'amount_inr')) * 100);
        $method = ph_input($_POST, 'payment_method');
        $res = ph_request_payout(ph_database(), (string) $creator['id'], $amtPaise, $method);
        if ($res['ok']) {
            ph_flash($res['message']);
            ph_redirect('payouts.php');
        }
        $errors[] = $res['message'];
    }
}

$fin = ph_portal_financial_summary(ph_database(), (string) $creator['id']);
$details = ph_portal_payout_details(ph_database(), (string) $creator['id']);
$payouts = ph_portal_payout_history(ph_database(), (string) $creator['id'], 100);

require __DIR__ . '/../includes/portal/header.php';
require __DIR__ . '/../includes/auth_feedback.php';
?>

<div class="row g-4 mb-4">
    <div class="col-lg-5">
        <section class="ph-portal-card h-100">
            <h2 class="h5 fw-bold mb-2">Available Balance</h2>
            <div class="display-6 fw-bold mb-1"><?= e($currency) ?><?= e(ph_paise_to_inr($fin['available_paise'])) ?></div>
            <p class="small ph-muted-text mb-3">
                Reserved in pending/approved requests: <?= e($currency) ?><?= e(ph_paise_to_inr($fin['reserved_paise'])) ?>
                · Total paid: <?= e($currency) ?><?= e(ph_paise_to_inr($fin['paid_paise'])) ?>
            </p>

            <?php if (!$fin['payout_enabled']): ?>
                <p class="small ph-muted-text mb-3">Payout requests are currently disabled by the administrator.</p>
                <button type="button" class="btn ph-btn-outline" disabled aria-disabled="true">Request Payout (Disabled)</button>
            <?php elseif (!$details): ?>
                <p class="small ph-muted-text mb-3">Save your UPI or bank details in <a href="profile.php#payoutDetails" class="ph-violet-ink fw-semibold">My Profile</a> before requesting a withdrawal.</p>
            <?php elseif ($fin['available_paise'] < $fin['min_withdrawal_paise']): ?>
                <p class="small ph-muted-text mb-3">Minimum withdrawal is <?= e($currency) ?><?= e(ph_paise_to_inr($fin['min_withdrawal_paise'])) ?>.</p>
            <?php else: ?>
                <form method="post" action="payouts.php" class="d-flex flex-column gap-3">
                    <?= ph_csrf_field() ?>
                    <div>
                        <label for="payMethod" class="form-label small fw-bold">Payout Method</label>
                        <select id="payMethod" name="payment_method" class="form-select ph-form-control">
                            <?php if (!empty($details['upi_id'])): ?>
                                <option value="upi">UPI (<?= e((string) $details['upi_id']) ?>)</option>
                            <?php endif; ?>
                            <?php if (!empty($details['account_number_last4'])): ?>
                                <option value="bank_transfer">Bank Transfer (<?= e((string) $details['account_number_masked']) ?>)</option>
                            <?php endif; ?>
                        </select>
                    </div>
                    <div>
                        <label for="payAmt" class="form-label small fw-bold">Amount (<?= e($currency) ?>)</label>
                        <input id="payAmt" type="number" step="0.01" min="<?= e(ph_paise_to_inr($fin['min_withdrawal_paise'])) ?>" max="<?= e(ph_paise_to_inr($fin['available_paise'])) ?>"
                               name="amount_inr" class="form-control ph-form-control" value="<?= e(ph_paise_to_inr($fin['available_paise'])) ?>" required>
                    </div>
                    <button type="submit" class="btn ph-btn-violet">Request Withdrawal</button>
                </form>
            <?php endif; ?>
        </section>
    </div>

    <div class="col-lg-7">
        <section class="ph-portal-card h-100">
            <h2 class="h5 fw-bold mb-3">Payout History</h2>
            <?php if ($payouts !== []): ?>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr class="small ph-muted-text">
                                <th>Request #</th>
                                <th>Amount</th>
                                <th>Method</th>
                                <th>Status</th>
                                <th>Reference</th>
                            </tr>
                        </thead>
                        <tbody class="small">
                            <?php foreach ($payouts as $p): ?>
                                <tr>
                                    <td class="font-monospace fw-semibold"><?= e((string) $p['request_number']) ?></td>
                                    <td><?= e($currency) ?><?= e(ph_paise_to_inr((int) $p['amount_paise'])) ?></td>
                                    <td><?= e($p['payment_method'] === 'upi' ? 'UPI' : 'Bank') ?></td>
                                    <td><?= e(ucfirst((string) $p['status'])) ?></td>
                                    <td><?= e((string) ($p['transaction_reference'] ?? ($p['rejection_reason'] ?? '—'))) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <?= ph_portal_empty_state(
                    'credit-card',
                    'No payout history yet',
                    'Your completed and pending payout requests will appear here.'
                ) ?>
            <?php endif; ?>
        </section>
    </div>
</div>

<?php require __DIR__ . '/../includes/portal/footer.php'; ?>
