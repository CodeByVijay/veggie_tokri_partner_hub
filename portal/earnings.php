<?php
define('PH_APP_ENTRY', true);
require_once __DIR__ . '/../includes/portal/bootstrap.php';
require_once __DIR__ . '/../includes/portal/components.php';

$portalApp = ph_portal_bootstrap('earnings', 'Earnings', 'Summary of pending, on-hold, available, paid, and adjusted earnings');
$creator = $portalApp['portal']['creator'];
$currency = $portalApp['config']['platform']['currency']['symbol'] ?? '₹';
$fin = ph_portal_financial_summary(ph_database(), (string) $creator['id']);
$history = ph_portal_commission_history(ph_database(), (string) $creator['id'], 100);

require __DIR__ . '/../includes/portal/header.php';
?>

<section class="mb-4">
    <div class="row g-3">
        <div class="col-6 col-lg-3">
            <div class="ph-stat-card h-100">
                <span class="ph-stat-label">Pending &amp; On-Hold</span>
                <div class="ph-stat-value"><?= e($currency) ?><?= e(ph_paise_to_inr($fin['pending_paise'] + $fin['on_hold_paise'])) ?></div>
                <span class="small ph-muted-text">Pending: <?= e($currency) ?><?= e(ph_paise_to_inr($fin['pending_paise'])) ?> · Hold: <?= e($currency) ?><?= e(ph_paise_to_inr($fin['on_hold_paise'])) ?></span>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="ph-stat-card h-100">
                <span class="ph-stat-label">Available Earnings</span>
                <div class="ph-stat-value"><?= e($currency) ?><?= e(ph_paise_to_inr($fin['available_paise'])) ?></div>
                <span class="small ph-muted-text">Eligible for withdrawal</span>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="ph-stat-card h-100">
                <span class="ph-stat-label">Paid Earnings</span>
                <div class="ph-stat-value"><?= e($currency) ?><?= e(ph_paise_to_inr($fin['paid_paise'])) ?></div>
                <span class="small ph-muted-text">Settled payouts</span>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="ph-stat-card h-100">
                <span class="ph-stat-label">Refund Adjustments</span>
                <div class="ph-stat-value"><?= e($currency) ?><?= e(ph_paise_to_inr($fin['adjustments_paise'])) ?></div>
                <span class="small ph-muted-text">Post-payout reversals</span>
            </div>
        </div>
    </div>
</section>

<section class="ph-portal-card">
    <h2 class="h5 fw-bold mb-3">Commission History</h2>
    <?php if ($history !== []): ?>
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr class="small ph-muted-text">
                        <th>Order #</th>
                        <th>Eligible</th>
                        <th>Rate</th>
                        <th>Commission</th>
                        <th>Reversed</th>
                        <th>Status</th>
                        <th>Holding Ends</th>
                    </tr>
                </thead>
                <tbody class="small">
                    <?php foreach ($history as $h): ?>
                        <tr>
                            <td class="fw-bold"><?= e((string) $h['order_number']) ?></td>
                            <td><?= e($currency) ?><?= e(ph_paise_to_inr((int) $h['eligible_amount_paise'])) ?></td>
                            <td><?= e(number_format((float) $h['rate_percent'], 2)) ?>%</td>
                            <td class="fw-semibold"><?= e($currency) ?><?= e(ph_paise_to_inr((int) $h['commission_paise'])) ?></td>
                            <td><?= e($currency) ?><?= e(ph_paise_to_inr((int) $h['reversed_paise'])) ?></td>
                            <td><?= e(ucwords(str_replace('_', ' ', (string) $h['status']))) ?></td>
                            <td><?= e((string) ($h['holding_ends_at'] ?? '—')) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <?= ph_portal_empty_state(
            'wallet',
            'No earnings transactions yet',
            'Commission entries and status updates will appear here once commission tracking is active.'
        ) ?>
    <?php endif; ?>
</section>

<?php require __DIR__ . '/../includes/portal/footer.php'; ?>
