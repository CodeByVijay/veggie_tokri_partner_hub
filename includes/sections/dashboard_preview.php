<?php
if (!defined('PH_APP_ENTRY')) {
    http_response_code(403);
    exit('Direct access is not permitted.');
}
$dash = $app['config']['dashboard_preview'];
$currency = $app['config']['platform']['currency']['symbol'];
$defaultPeriod = '30d';
$pData = $dash['periods'][$defaultPeriod];
$rewardCurrent = (int) $dash['rewards']['current_orders'];
$rewardTarget  = (int) $dash['rewards']['target_orders'];
$rewardPct     = min(100, (int) round(($rewardCurrent / max(1, $rewardTarget)) * 100));
?>
<section class="ph-section ph-section-emerald" id="dashboard-preview" data-section="dashboard-preview">
    <div class="container">
        <div class="ph-section-head text-center mx-auto" data-reveal="up">
            <span class="ph-section-eyebrow">
                <?= ph_icon('layout', 'ph-icon', 14) ?>
                <span><?= e(t($app, 'dashboard.eyebrow')) ?></span>
            </span>
            <h2 class="ph-section-title mt-2"><?= e(t($app, 'dashboard.title')) ?></h2>
            <p class="ph-section-lead mt-3"><?= e(t($app, 'dashboard.lead')) ?></p>
        </div>

        <div class="ph-dash-window mt-5" data-reveal="up">
            <div class="ph-dash-topbar">
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <span class="ph-window-dots" aria-hidden="true"><i></i><i></i><i></i></span>
                    <span class="ph-dash-mock-pill">
                        <?= ph_icon('info', 'ph-icon', 13) ?>
                        <span><?= e(t($app, 'dashboard.mock_banner')) ?></span>
                    </span>
                </div>

                <div class="ph-dash-period-group" role="group" aria-label="Dashboard timeframe selector">
                    <button type="button" class="ph-period-btn" data-dash-period="7d" aria-pressed="false">
                        <?= e(t($app, 'dashboard.period_7d')) ?>
                    </button>
                    <button type="button" class="ph-period-btn is-active" data-dash-period="30d" aria-pressed="true">
                        <?= e(t($app, 'dashboard.period_30d')) ?>
                    </button>
                    <button type="button" class="ph-period-btn" data-dash-period="90d" aria-pressed="false">
                        <?= e(t($app, 'dashboard.period_90d')) ?>
                    </button>
                </div>
            </div>

            <div class="ph-dash-body">
                <!-- 4 KPI Cards -->
                <div class="row g-3">
                    <div class="col-6 col-xl-3">
                        <div class="ph-kpi-card is-highlight">
                            <span class="ph-kpi-label"><?= e(t($app, 'dashboard.kpi_earnings')) ?></span>
                            <strong class="ph-kpi-val" id="dashEarningsVal">
                                <?= e(ph_format_inr($pData['estimated_earnings'], $currency)) ?>
                            </strong>
                        </div>
                    </div>
                    <div class="col-6 col-xl-3">
                        <div class="ph-kpi-card">
                            <span class="ph-kpi-label"><?= e(t($app, 'dashboard.kpi_sales')) ?></span>
                            <strong class="ph-kpi-val" id="dashSalesVal">
                                <?= e(ph_format_inr($pData['generated_sales'], $currency)) ?>
                            </strong>
                        </div>
                    </div>
                    <div class="col-6 col-xl-3">
                        <div class="ph-kpi-card">
                            <span class="ph-kpi-label"><?= e(t($app, 'dashboard.kpi_orders')) ?></span>
                            <strong class="ph-kpi-val" id="dashOrdersVal"><?= e($pData['eligible_orders']) ?></strong>
                        </div>
                    </div>
                    <div class="col-6 col-xl-3">
                        <div class="ph-kpi-card">
                            <span class="ph-kpi-label"><?= e(t($app, 'dashboard.kpi_clicks')) ?></span>
                            <strong class="ph-kpi-val" id="dashClicksVal"><?= e(number_format($pData['referral_clicks'])) ?></strong>
                        </div>
                    </div>
                </div>

                <!-- Chart.js Analytics & Commission Status -->
                <div class="row g-4 mt-1">
                    <div class="col-lg-7">
                        <div class="ph-dash-panel h-100">
                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                                <h3 class="h6 fw-bold mb-0"><?= e(t($app, 'dashboard.chart_title')) ?></h3>
                                <span class="ph-mini-pill-green"><?= e(t($app, 'brand.demo_badge')) ?></span>
                            </div>
                            <div class="ph-dash-chart-box" id="dashChartWrap">
                                <canvas id="phDashboardChart" aria-label="<?= e(t($app, 'dashboard.chart_title')) ?>"></canvas>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-5">
                        <div class="ph-dash-panel h-100 d-flex flex-column justify-content-between">
                            <div>
                                <h3 class="h6 fw-bold mb-3"><?= e(t($app, 'dashboard.status_title')) ?></h3>

                                <div class="ph-status-row">
                                    <div class="d-flex justify-content-between small mb-1">
                                        <span><?= e(t($app, 'dashboard.status_pending')) ?></span>
                                        <strong id="dashPendingVal"><?= e(ph_format_inr($pData['pending_amount'], $currency)) ?></strong>
                                    </div>
                                    <div class="ph-status-bar"><span class="bg-warning" id="dashPendingBar" style="width: 24%;"></span></div>
                                </div>

                                <div class="ph-status-row mt-3">
                                    <div class="d-flex justify-content-between small mb-1">
                                        <span><?= e(t($app, 'dashboard.status_approved')) ?></span>
                                        <strong id="dashApprovedVal"><?= e(ph_format_inr($pData['approved_amount'], $currency)) ?></strong>
                                    </div>
                                    <div class="ph-status-bar"><span class="bg-success" id="dashApprovedBar" style="width: 76%;"></span></div>
                                </div>

                                <div class="ph-status-row mt-3">
                                    <div class="d-flex justify-content-between small mb-1">
                                        <span><?= e(t($app, 'dashboard.status_payout')) ?></span>
                                        <strong id="dashPayoutVal"><?= e(ph_format_inr($pData['payout_ready'], $currency)) ?></strong>
                                    </div>
                                    <div class="ph-status-bar"><span class="ph-bar-forest" id="dashPayoutBar" style="width: 76%;"></span></div>
                                </div>
                            </div>

                            <div class="ph-dash-milestone mt-4">
                                <div class="d-flex align-items-center justify-content-between mb-1">
                                    <span class="small fw-bold d-inline-flex align-items-center gap-1">
                                        <?= ph_icon('award', 'ph-icon text-warning', 16) ?>
                                        <span><?= e(t($app, 'dashboard.rewards_title')) ?></span>
                                    </span>
                                    <span class="small fw-semibold"><?= e($rewardPct) ?>%</span>
                                </div>
                                <div class="ph-status-bar mb-2"><span class="bg-warning" style="width: <?= e($rewardPct) ?>%;"></span></div>
                                <p class="small text-muted mb-0">
                                    <?= e(t($app, 'dashboard.rewards_desc', [
                                        '{current}' => (string) $rewardCurrent,
                                        '{target}'  => (string) $rewardTarget,
                                    ])) ?>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Kit & Sample Campaigns -->
                <div class="row g-4 mt-1">
                    <div class="col-lg-5">
                        <div class="ph-dash-panel h-100">
                            <h3 class="h6 fw-bold mb-3"><?= e(t($app, 'dashboard.share_title')) ?></h3>
                            <div class="ph-dash-copy-row mb-3">
                                <div class="min-w-0 flex-grow-1">
                                    <div class="ph-dash-copy-label"><?= e(t($app, 'dashboard.coupon_label')) ?></div>
                                    <div class="ph-coupon-code-light" id="dashDemoCoupon"><?= e($dash['demo_coupon']) ?></div>
                                </div>
                                <button type="button" class="btn ph-btn-soft-sm flex-shrink-0" data-copy-text="<?= e($dash['demo_coupon']) ?>">
                                    <?= ph_icon('copy', 'ph-icon', 14) ?>
                                    <span data-copy-label><?= e(t($app, 'studio.copy_coupon')) ?></span>
                                </button>
                            </div>

                            <div class="ph-dash-copy-row mb-3">
                                <div class="min-w-0 flex-grow-1">
                                    <div class="ph-dash-copy-label"><?= e(t($app, 'dashboard.link_label')) ?></div>
                                    <div class="small fw-medium text-truncate" id="dashDemoLink"><?= e($dash['demo_referral_link']) ?></div>
                                </div>
                                <button type="button" class="btn ph-btn-soft-sm flex-shrink-0" data-copy-text="<?= e($dash['demo_referral_link']) ?>">
                                    <?= ph_icon('copy', 'ph-icon', 14) ?>
                                    <span data-copy-label><?= e(t($app, 'studio.copy_link')) ?></span>
                                </button>
                            </div>

                            <a href="#marketing-studio" class="btn ph-btn-outline w-100 mt-1">
                                <?= ph_icon('wand', 'ph-icon', 16) ?>
                                <span><?= e(t($app, 'dashboard.studio_shortcut')) ?></span>
                            </a>
                        </div>
                    </div>

                    <div class="col-lg-7">
                        <div class="ph-dash-panel h-100">
                            <h3 class="h6 fw-bold mb-3"><?= e(t($app, 'dashboard.campaigns_title')) ?></h3>
                            <div class="ph-campaign-list">
                                <?php foreach ($dash['campaigns'] as $camp): ?>
                                    <div class="ph-campaign-item">
                                        <div class="min-w-0">
                                            <div class="fw-semibold small text-truncate">
                                                <?= e(t($app, 'dashboard.campaigns.' . $camp['id'] . '.title')) ?>
                                            </div>
                                            <div class="small text-muted">
                                                <?= e(t($app, 'plans.commission_label')) ?>: <strong><?= e($camp['rate']) ?></strong>
                                            </div>
                                        </div>
                                        <span class="ph-camp-status <?= $camp['status'] === 'active' ? 'is-active' : 'is-upcoming' ?>">
                                            <?= e(t($app, 'dashboard.campaigns.' . $camp['id'] . '.status')) ?>
                                        </span>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
