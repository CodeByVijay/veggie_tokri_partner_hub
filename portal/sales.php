<?php
define('PH_APP_ENTRY', true);
require_once __DIR__ . '/../includes/portal/bootstrap.php';
require_once __DIR__ . '/../includes/portal/components.php';

$portalApp    = ph_portal_bootstrap('sales', 'My Sales & Orders', 'Track eligible attributed orders without exposing buyer personal details');
$portal       = $portalApp['portal'];
$sampleOrders = $portal['sample_orders_preview'];

require __DIR__ . '/../includes/portal/header.php';
?>

<div class="mb-3">
    <?= ph_portal_demo_notice('Privacy-First Attribution: Customer names, phone numbers, and delivery addresses are never exposed. Default view reflects a new creator zero-state (0 orders).') ?>
</div>

<!-- Filters & Sample Layout Toggle -->
<section class="ph-portal-card mb-4">
    <div class="row g-3 align-items-end">
        <div class="col-md-4">
            <label for="phSalesSearch" class="form-label small fw-bold">Search Order Reference</label>
            <input type="search" id="phSalesSearch" class="form-control ph-form-control" placeholder="e.g. ORD-DEMO-1042">
        </div>
        <div class="col-sm-6 col-md-3">
            <label for="phSalesStatusFilter" class="form-label small fw-bold">Order Status</label>
            <select id="phSalesStatusFilter" class="form-select ph-form-control">
                <option value="all">All Statuses</option>
                <option value="delivered">Delivered</option>
                <option value="cancelled">Cancelled</option>
            </select>
        </div>
        <div class="col-sm-6 col-md-2">
            <label for="phSalesDateFilter" class="form-label small fw-bold">Date Range</label>
            <select id="phSalesDateFilter" class="form-select ph-form-control">
                <option value="30d">Last 30 Days</option>
                <option value="7d">Last 7 Days</option>
                <option value="all">All Time</option>
            </select>
        </div>
        <div class="col-md-3">
            <div class="form-check form-switch p-2 rounded-3 border bg-light d-flex align-items-center gap-2">
                <input class="form-check-input ms-0" type="checkbox" id="phToggleSampleOrders">
                <label class="form-check-label small fw-semibold" for="phToggleSampleOrders">
                    Preview sample order layout
                </label>
            </div>
        </div>
    </div>
</section>

<!-- Honest Zero-State Default -->
<section id="phSalesEmptyState">
    <?= ph_portal_empty_state(
        'shopping-bag',
        'No attributed orders recorded yet (0 Orders)',
        'When a buyer uses your coupon code or orders through your referral link, the order reference, attribution source, and commission status will appear here cleanly.',
        'Share a Campaign from Studio',
        'marketing-studio.php'
    ) ?>
</section>

<!-- Illustrative Layout Preview (Hidden by Default) -->
<section id="phSalesDataWrap" class="d-none">
    <div class="ph-portal-card">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
            <h2 class="h5 fw-bold mb-0">Illustrative Order Attribution Layout</h2>
            <span class="ph-badge-coral-light">Sample Preview Data Only</span>
        </div>

        <!-- Desktop Table -->
        <div class="table-responsive d-none d-md-block">
            <table class="table ph-portal-table align-middle mb-0">
                <thead>
                    <tr>
                        <th scope="col">Order Reference</th>
                        <th scope="col">Order Date</th>
                        <th scope="col">Order Status</th>
                        <th scope="col">Attribution Source</th>
                        <th scope="col">Eligible Commission</th>
                        <th scope="col">Commission Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($sampleOrders as $row): ?>
                        <tr data-sale-row data-sale-ref="<?= e($row['ref']) ?>" data-sale-status="<?= e(strtolower($row['status'])) ?>">
                            <td class="fw-bold font-monospace"><?= e($row['ref']) ?></td>
                            <td><?= e($row['date']) ?></td>
                            <td><span class="ph-badge-lavender-light"><?= e($row['status']) ?></span></td>
                            <td><?= e($row['source']) ?></td>
                            <td class="fw-bold"><?= e($row['commission']) ?></td>
                            <td><?= e($row['comm_status']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Mobile Cards -->
        <div class="d-md-none d-flex flex-column gap-3">
            <?php foreach ($sampleOrders as $row): ?>
                <article class="p-3 rounded-4 border bg-light" data-sale-row data-sale-ref="<?= e($row['ref']) ?>" data-sale-status="<?= e(strtolower($row['status'])) ?>">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <strong class="font-monospace small"><?= e($row['ref']) ?></strong>
                        <span class="ph-badge-lavender-light"><?= e($row['status']) ?></span>
                    </div>
                    <div class="small ph-muted-text mb-1">Date: <?= e($row['date']) ?> · <?= e($row['source']) ?></div>
                    <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                        <span class="small fw-bold"><?= e($row['comm_status']) ?></span>
                        <span class="fw-bold ph-violet-ink"><?= e($row['commission']) ?></span>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require __DIR__ . '/../includes/portal/footer.php';
