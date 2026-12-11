<?php
define('PH_APP_ENTRY', true);
require_once __DIR__ . '/../includes/portal/bootstrap.php';
require_once __DIR__ . '/../includes/portal/components.php';

$portalApp = ph_portal_bootstrap('earnings', 'Earnings', 'Summary of pending, on-hold, available, paid, and adjusted earnings');
$creator = $portalApp['portal']['creator'];
$currency = $portalApp['config']['platform']['currency']['symbol'] ?? '₹';
$fin = ph_portal_financial_summary(ph_database(), (string) $creator['id']);
$schedule = ph_portal_release_schedule(ph_database(), (string) $creator['id']);
$history = ph_portal_commission_history(ph_database(), (string) $creator['id'], 100);

require __DIR__ . '/../includes/portal/header.php';
?>

<section class="mb-4">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <div class="small ph-muted-text">
            Holding period: <strong><?= (int) $fin['holding_days'] ?> day(s)</strong> after delivery
            &middot; Minimum withdrawal: <strong><?= e($currency) ?><?= e(ph_paise_to_inr($fin['min_withdrawal_paise'])) ?></strong>
        </div>
        <?php if ($fin['payout_enabled'] && $fin['available_paise'] >= $fin['min_withdrawal_paise']): ?>
            <a href="payouts.php" class="btn ph-btn-violet btn-sm">Request Withdrawal &rarr;</a>
        <?php endif; ?>
    </div>
    <div class="row g-3">
        <div class="col-6 col-lg-4">
            <div class="ph-stat-card h-100">
                <span class="ph-stat-label">Available for Withdrawal</span>
                <div class="ph-stat-value"><?= e($currency) ?><?= e(ph_paise_to_inr($fin['available_paise'])) ?></div>
                <span class="small ph-muted-text"><?= $fin['payout_enabled'] ? 'Eligible once min withdrawal is met' : 'Payouts currently disabled' ?></span>
            </div>
        </div>
        <div class="col-6 col-lg-4">
            <div class="ph-stat-card h-100">
                <span class="ph-stat-label">Pending Commission Release</span>
                <div class="ph-stat-value"><?= e($currency) ?><?= e(ph_paise_to_inr($fin['on_hold_paise'])) ?></div>
                <span class="small ph-muted-text">Delivered orders in <?= (int) $fin['holding_days'] ?>-day hold</span>
            </div>
        </div>
        <div class="col-6 col-lg-4">
            <div class="ph-stat-card h-100">
                <span class="ph-stat-label">Pending Delivery Commission</span>
                <div class="ph-stat-value"><?= e($currency) ?><?= e(ph_paise_to_inr($fin['pending_paise'])) ?></div>
                <span class="small ph-muted-text">Hold starts after order delivery</span>
            </div>
        </div>
        <div class="col-6 col-lg-4">
            <div class="ph-stat-card h-100">
                <span class="ph-stat-label">Withdrawal in Progress</span>
                <div class="ph-stat-value"><?= e($currency) ?><?= e(ph_paise_to_inr($fin['reserved_paise'])) ?></div>
                <span class="small ph-muted-text">Reserved in pending/approved requests</span>
            </div>
        </div>
        <div class="col-6 col-lg-4">
            <div class="ph-stat-card h-100">
                <span class="ph-stat-label">Total Successfully Withdrawn</span>
                <div class="ph-stat-value"><?= e($currency) ?><?= e(ph_paise_to_inr($fin['paid_paise'])) ?></div>
                <span class="small ph-muted-text">Settled payouts</span>
            </div>
        </div>
        <div class="col-6 col-lg-4">
            <div class="ph-stat-card h-100">
                <span class="ph-stat-label">Reversed &amp; Adjustments</span>
                <div class="ph-stat-value"><?= e($currency) ?><?= e(ph_paise_to_inr($fin['reversed_total_paise'])) ?></div>
                <span class="small ph-muted-text">Outstanding adjustment: <?= e($currency) ?><?= e(ph_paise_to_inr($fin['adjustments_paise'])) ?></span>
            </div>
        </div>
    </div>
</section>

<section class="ph-portal-card mb-4">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <h2 class="h5 fw-bold mb-0">Upcoming Commission Release Schedule</h2>
        <?php if ($schedule['next_release']):
            $nr = $schedule['next_release'];
        ?>
            <div class="small text-end">
                <strong>Next Expected Release:</strong>
                <?= e($currency) ?><?= e(ph_paise_to_inr((int) $nr['amount_paise'])) ?>
                <?php if (!empty($nr['awaiting_processing'])): ?>
                    &middot; <span class="badge bg-warning text-dark">Awaiting Release Processing</span>
                <?php else: ?>
                    &middot; <?= e((string) $nr['release_ist']) ?>
                    <span class="fw-semibold ph-violet-ink ms-1" id="phNextReleaseCountdown" data-release-epoch="<?= (int) $nr['release_epoch'] ?>"></span>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>

    <?php if ($schedule['grouped_dates'] !== [] || $schedule['order_rows'] !== []): ?>
        <?php if ($schedule['grouped_dates'] !== []): ?>
            <div class="table-responsive mb-3">
                <table class="table table-sm align-middle mb-0">
                    <thead>
                        <tr class="small ph-muted-text">
                            <th>Release Date (IST)</th>
                            <th>Orders</th>
                            <th>Commission Amount</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody class="small">
                        <?php foreach ($schedule['grouped_dates'] as $gd): ?>
                            <tr>
                                <td class="fw-semibold"><?= e((string) $gd['date_label']) ?></td>
                                <td><?= (int) $gd['orders_count'] ?></td>
                                <td class="fw-bold"><?= e($currency) ?><?= e(ph_paise_to_inr((int) $gd['amount_paise'])) ?></td>
                                <td><?= !empty($gd['awaiting_processing']) ? 'Awaiting Release Processing' : 'Scheduled' ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>

        <div class="table-responsive">
            <table class="table table-sm align-middle mb-0">
                <thead>
                    <tr class="small ph-muted-text">
                        <th>Order #</th>
                        <th>Order Status</th>
                        <th>Commission Status</th>
                        <th>Commission</th>
                        <th>Release Eligibility (IST)</th>
                    </tr>
                </thead>
                <tbody class="small">
                    <?php foreach ($schedule['order_rows'] as $or): ?>
                        <tr>
                            <td class="fw-bold"><?= e((string) $or['order_number']) ?></td>
                            <td><?= e((string) $or['order_status']) ?></td>
                            <td><?= e((string) $or['commission_status']) ?></td>
                            <td class="fw-semibold"><?= e($currency) ?><?= e(ph_paise_to_inr((int) $or['net_commission_paise'])) ?></td>
                            <td><?= e((string) $or['release_label']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <p class="small ph-muted-text mb-0">No pending or on-hold commissions awaiting release.</p>
    <?php endif; ?>
</section>

<script>
(function () {
    var el = document.getElementById('phNextReleaseCountdown');
    if (!el) return;
    var epoch = parseInt(el.getAttribute('data-release-epoch') || '0', 10);
    if (!epoch) return;
    function tick() {
        var diff = Math.max(0, epoch - Math.floor(Date.now() / 1000));
        if (diff <= 0) {
            el.textContent = '(Awaiting Release Processing)';
            return;
        }
        var d = Math.floor(diff / 86400);
        var h = Math.floor((diff % 86400) / 3600);
        var m = Math.floor((diff % 3600) / 60);
        var s = diff % 60;
        el.textContent = '(' + d + 'd ' + h + 'h ' + m + 'm ' + s + 's)';
        setTimeout(tick, 1000);
    }
    tick();
})();
</script>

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
                            <td><?= e(ph_utc_to_ist(isset($h['holding_ends_at']) ? (string) $h['holding_ends_at'] : null)) ?></td>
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
