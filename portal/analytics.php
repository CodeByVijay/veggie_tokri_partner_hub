<?php
define('PH_APP_ENTRY', true);
require_once __DIR__ . '/../includes/portal/bootstrap.php';
require_once __DIR__ . '/../includes/portal/components.php';

$portalApp = ph_portal_bootstrap('analytics', 'Performance Analytics', 'Understand referral link clicks, coupon usage, and conversion clearly');
$zero      = $portalApp['portal']['zero_metrics'];
$includePortalChart = true;

require __DIR__ . '/../includes/portal/header.php';
?>

<div class="mb-4">
    <?= ph_portal_demo_notice('Zero-Data Analytics State: No fabricated growth percentages or fake performance curves are displayed. You can optionally preview the chart layout below.') ?>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="ph-stat-card">
            <span class="ph-stat-label">Referral Clicks</span>
            <strong class="ph-stat-value"><?= e($zero['clicks_count']) ?></strong>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="ph-stat-card">
            <span class="ph-stat-label">Coupon Usage</span>
            <strong class="ph-stat-value"><?= e($zero['coupon_uses']) ?></strong>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="ph-stat-card">
            <span class="ph-stat-label">Attributed Orders</span>
            <strong class="ph-stat-value"><?= e($zero['orders_count']) ?></strong>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="ph-stat-card">
            <span class="ph-stat-label">Conversion Rate</span>
            <strong class="ph-stat-value"><?= e($zero['conversion_rate']) ?></strong>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <section class="ph-portal-card h-100">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                <div>
                    <h2 class="h5 fw-bold mb-0">Performance by Date</h2>
                    <p class="small ph-muted-text mb-0" id="phAnalyticsModeNote">
                        Zero-data state: real clicks appear here after your account goes live and shares are tracked.
                    </p>
                </div>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" id="phToggleSampleAnalytics">
                    <label class="form-check-label small fw-semibold" for="phToggleSampleAnalytics">Preview sample chart</label>
                </div>
            </div>
            <div style="height: 245px; position: relative;">
                <canvas id="phAnalyticsChart" aria-label="Referral click performance chart"></canvas>
            </div>
        </section>
    </div>

    <div class="col-lg-4">
        <section class="ph-portal-card h-100">
            <h2 class="h5 fw-bold mb-3">Traffic &amp; Campaign Breakdown</h2>
            <?= ph_portal_empty_state(
                'bar-chart',
                'No traffic sources yet',
                'Once you share links across Instagram, WhatsApp, or Facebook, source-level click activity will appear here.',
                'Open Marketing Studio',
                'marketing-studio.php'
            ) ?>
        </section>
    </div>
</div>

<?php require __DIR__ . '/../includes/portal/footer.php';
