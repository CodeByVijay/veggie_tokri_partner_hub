<?php
if (!defined('PH_APP_ENTRY')) {
    http_response_code(403);
    exit('Direct access is not permitted.');
}
$dash = $app['config']['dashboard_preview'];
$defaultPeriod = '30d';
$pData = $dash['periods'][$defaultPeriod];
$achCurr = (int) $dash['achievement']['current_shares'];
$achTarg = (int) $dash['achievement']['target_shares'];
$achPct  = min(100, (int) round(($achCurr / max(1, $achTarg)) * 100));
?>
<section class="ph-section ph-section-midnight" id="dashboard-preview" data-section="dashboard-preview">
    <div class="container">
        <div class="ph-section-head text-center mx-auto" data-reveal="up">
            <span class="ph-eyebrow-dark">
                <?= ph_icon('layout', 'ph-icon', 14) ?>
                <span><?= e(t($app, 'dashboard.eyebrow')) ?></span>
            </span>
            <h2 class="ph-section-title mt-2 text-white"><?= e(t($app, 'dashboard.title')) ?></h2>
            <p class="ph-section-lead mt-3 ph-text-soft-light"><?= e(t($app, 'dashboard.lead')) ?></p>
        </div>

        <div class="ph-dash-window mt-5" data-reveal="up">
            <div class="ph-dash-topbar">
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <span class="ph-window-dots" aria-hidden="true"><i></i><i></i><i></i></span>
                    <span class="ph-dash-mock-pill">
                        <?= ph_icon('info', 'ph-icon flex-shrink-0', 13) ?>
                        <span><?= e(t($app, 'dashboard.mock_banner')) ?></span>
                    </span>
                </div>

                <div class="ph-dash-period-group" role="group" aria-label="Workspace activity period selector">
                    <button type="button" class="ph-period-btn" data-dash-period="7d" aria-pressed="false">
                        <?= e(t($app, 'dashboard.period_7d')) ?>
                    </button>
                    <button type="button" class="ph-period-btn is-active" data-dash-period="30d" aria-pressed="true">
                        <?= e(t($app, 'dashboard.period_30d')) ?>
                    </button>
                    <button type="button" class="ph-period-btn" data-dash-period="season" aria-pressed="false">
                        <?= e(t($app, 'dashboard.period_season')) ?>
                    </button>
                </div>
            </div>

            <div class="ph-dash-body">
                <!-- 4 Non-Financial Content & Engagement Signals -->
                <div class="row g-3">
                    <div class="col-6 col-xl-3">
                        <div class="ph-kpi-card is-highlight">
                            <span class="ph-kpi-label"><?= e(t($app, 'dashboard.kpi_taps')) ?></span>
                            <strong class="ph-kpi-val" id="dashTapsVal"><?= e(number_format($pData['referral_taps'])) ?></strong>
                        </div>
                    </div>
                    <div class="col-6 col-xl-3">
                        <div class="ph-kpi-card">
                            <span class="ph-kpi-label"><?= e(t($app, 'dashboard.kpi_shares')) ?></span>
                            <strong class="ph-kpi-val" id="dashSharesVal"><?= e($pData['creative_shares']) ?></strong>
                        </div>
                    </div>
                    <div class="col-6 col-xl-3">
                        <div class="ph-kpi-card">
                            <span class="ph-kpi-label"><?= e(t($app, 'dashboard.kpi_campaigns')) ?></span>
                            <strong class="ph-kpi-val" id="dashCampaignsVal"><?= e($pData['campaign_joins']) ?></strong>
                        </div>
                    </div>
                    <div class="col-6 col-xl-3">
                        <div class="ph-kpi-card">
                            <span class="ph-kpi-label"><?= e(t($app, 'dashboard.kpi_streak')) ?></span>
                            <strong class="ph-kpi-val" id="dashStreakVal"><?= e($pData['active_streak']) ?></strong>
                        </div>
                    </div>
                </div>

                <!-- Engagement Insights Chart + Workspace Feed & Achievement -->
                <div class="row g-4 mt-1">
                    <div class="col-lg-7">
                        <div class="ph-dash-panel h-100">
                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                                <h3 class="h6 fw-bold mb-0"><?= e(t($app, 'dashboard.chart_title')) ?></h3>
                                <span class="ph-badge-lavender-light"><?= e(t($app, 'brand.demo_badge')) ?></span>
                            </div>
                            <div class="ph-dash-chart-box" id="dashChartWrap">
                                <canvas id="phDashboardChart" aria-label="<?= e(t($app, 'dashboard.chart_title')) ?>"></canvas>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-5">
                        <div class="ph-dash-panel h-100 d-flex flex-column justify-content-between">
                            <div>
                                <div class="d-flex align-items-center justify-content-between mb-3">
                                    <h3 class="h6 fw-bold mb-0"><?= e(t($app, 'dashboard.notif_title')) ?></h3>
                                    <?= ph_icon('bell', 'ph-icon ph-violet-icon flex-shrink-0', 16) ?>
                                </div>

                                <ul class="list-unstyled ph-notif-list mb-0">
                                    <?php foreach ($dash['notifications'] as $nKey): ?>
                                        <li>
                                            <span class="ph-notif-dot flex-shrink-0" aria-hidden="true"></span>
                                            <span><?= e(t($app, 'dashboard.notifications.' . $nKey)) ?></span>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>

                            <div class="ph-dash-milestone mt-4">
                                <div class="d-flex align-items-center justify-content-between mb-1">
                                    <span class="small fw-bold d-inline-flex align-items-center gap-1">
                                        <?= ph_icon('award', 'ph-icon ph-coral-text', 16) ?>
                                        <span><?= e(t($app, 'dashboard.achieve_title')) ?></span>
                                    </span>
                                    <span class="small fw-semibold"><?= e($achPct) ?>%</span>
                                </div>
                                <div class="ph-status-bar mb-2"><span class="ph-bar-violet" style="width: <?= e($achPct) ?>%;"></span></div>
                                <p class="small ph-muted-text mb-0">
                                    <?= e(t($app, 'dashboard.achieve_badge', [
                                        '{current}' => (string) $achCurr,
                                        '{target}'  => (string) $achTarg,
                                    ])) ?>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Referral Toolkit & Creative Library + Available Campaigns -->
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

                            <div class="ph-dash-library-strip mb-3">
                                <?= ph_icon('image', 'ph-icon ph-violet-icon flex-shrink-0', 18) ?>
                                <div class="min-w-0">
                                    <div class="small fw-bold"><?= e(t($app, 'dashboard.library_title')) ?></div>
                                    <div class="small ph-muted-text" style="font-size:0.78rem;">
                                        <?= e(t($app, 'dashboard.library_desc', ['{count}' => (string) $dash['creative_library_count']])) ?>
                                    </div>
                                </div>
                            </div>

                            <a href="#marketing-studio" class="btn ph-btn-violet w-100">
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
                                            <div class="small ph-muted-text">
                                                <?= e($camp['tag']) ?>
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
