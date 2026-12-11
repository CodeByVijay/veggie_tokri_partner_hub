<?php
define('PH_APP_ENTRY', true);
require_once __DIR__ . '/../includes/portal/bootstrap.php';
require_once __DIR__ . '/../includes/portal/components.php';

$portalApp = ph_portal_bootstrap('sales', 'My Sales', 'Attributed orders and order status overview');
$creator = $portalApp['portal']['creator'];
$currency = $portalApp['config']['platform']['currency']['symbol'] ?? '₹';
$orders = ph_portal_attributed_orders(ph_database(), (string) $creator['id'], 100);

require __DIR__ . '/../includes/portal/header.php';
?>

<section class="ph-portal-card">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <div>
            <h2 class="h5 fw-bold mb-1">Attributed Orders</h2>
            <p class="small ph-muted-text mb-0">Customer personal details are never displayed. Only order numbers, dates, amounts, and order/payment statuses are shown. Commission details are available in the Earnings section.</p>
        </div>
    </div>

    <?php if ($orders !== []): ?>
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr class="small ph-muted-text">
                        <th>Order #</th>
                        <th>Date</th>
                        <th>Source</th>
                        <th>Code / Link</th>
                        <th>Amount</th>
                        <th>Payment</th>
                        <th>Order Status</th>
                    </tr>
                </thead>
                <tbody class="small">
                    <?php foreach ($orders as $ord):
                        $codeUsed = $ord['attribution_source'] === 'coupon'
                            ? (string) ($ord['coupon_code_snapshot'] ?? '—')
                            : (string) ($ord['referral_code_snapshot'] ?? '—');
                    ?>
                        <tr>
                            <td class="fw-bold"><?= e((string) $ord['order_number']) ?></td>
                            <td><?= e((string) ($ord['placed_at'] ?? $ord['attributed_at'])) ?></td>
                            <td><?= e(ucfirst((string) $ord['attribution_source'])) ?></td>
                            <td class="font-monospace"><?= e($codeUsed) ?></td>
                            <td><?= e($currency) ?><?= e(number_format((float) $ord['grand_total'], 2)) ?></td>
                            <td><?= e(ucfirst((string) $ord['payment_status'])) ?></td>
                            <td><?= e(ucfirst((string) $ord['order_status'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <?= ph_portal_empty_state(
            'shopping-bag',
            'No attributed orders yet',
            'Eligible orders attributed to your personal coupon or referral link will appear here once order tracking is active.'
        ) ?>
    <?php endif; ?>
</section>

<?php require __DIR__ . '/../includes/portal/footer.php'; ?>
