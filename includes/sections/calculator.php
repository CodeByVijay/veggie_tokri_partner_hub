<?php
if (!defined('PH_APP_ENTRY')) {
    http_response_code(403);
    exit('Direct access is not permitted.');
}
$calc = $app['config']['calculator'];
$currency = $app['config']['platform']['currency']['symbol'];

$defOrders = (int) $calc['orders']['default'];
$defAov    = (int) $calc['order_value']['default'];
$defRate   = (int) $calc['commission_rate']['default'];

$initSales   = $defOrders * $defAov;
$initMonthly = (int) round($initSales * ($defRate / 100));
$initYearly  = $initMonthly * 12;
?>
<section class="ph-section ph-section-white" id="calculator" data-section="calculator">
    <div class="container">
        <div class="ph-section-head text-center mx-auto" data-reveal="up">
            <span class="ph-section-eyebrow"><?= e(t($app, 'calculator.eyebrow')) ?></span>
            <h2 class="ph-section-title mt-2"><?= e(t($app, 'calculator.title')) ?></h2>
            <p class="ph-section-lead mt-3"><?= e(t($app, 'calculator.lead')) ?></p>
        </div>

        <div class="ph-calc-shell mt-5" data-reveal="up">
            <div class="row g-4 align-items-stretch">
                <!-- Controls Column -->
                <div class="col-lg-7">
                    <div class="ph-calc-controls h-100">
                        <div>
                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                                <label for="calcOrdersRange" class="ph-calc-label mb-0">
                                    <?= e(t($app, 'calculator.orders_label')) ?>
                                </label>
                                <div class="ph-calc-num-wrap">
                                    <input type="number"
                                           id="calcOrdersInput"
                                           class="form-control ph-calc-num-input"
                                           min="<?= e($calc['orders']['min']) ?>"
                                           max="<?= e($calc['orders']['max']) ?>"
                                           step="<?= e($calc['orders']['step']) ?>"
                                           value="<?= e($defOrders) ?>"
                                           aria-label="<?= e(t($app, 'calculator.orders_label')) ?>">
                                    <span class="ph-calc-unit"><?= e(t($app, 'calculator.orders_unit')) ?></span>
                                </div>
                            </div>
                            <input type="range"
                                   id="calcOrdersRange"
                                   class="form-range ph-range"
                                   min="<?= e($calc['orders']['min']) ?>"
                                   max="<?= e($calc['orders']['max']) ?>"
                                   step="<?= e($calc['orders']['step']) ?>"
                                   value="<?= e($defOrders) ?>">
                            <div class="d-flex justify-content-between ph-range-limits">
                                <span><?= e($calc['orders']['min']) ?></span>
                                <span><?= e($calc['orders']['max']) ?></span>
                            </div>
                        </div>

                        <div>
                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                                <label for="calcAovRange" class="ph-calc-label mb-0">
                                    <?= e(t($app, 'calculator.aov_label')) ?>
                                </label>
                                <div class="ph-calc-num-wrap">
                                    <span class="ph-calc-unit"><?= e($currency) ?></span>
                                    <input type="number"
                                           id="calcAovInput"
                                           class="form-control ph-calc-num-input"
                                           min="<?= e($calc['order_value']['min']) ?>"
                                           max="<?= e($calc['order_value']['max']) ?>"
                                           step="<?= e($calc['order_value']['step']) ?>"
                                           value="<?= e($defAov) ?>"
                                           aria-label="<?= e(t($app, 'calculator.aov_label')) ?>">
                                </div>
                            </div>
                            <input type="range"
                                   id="calcAovRange"
                                   class="form-range ph-range"
                                   min="<?= e($calc['order_value']['min']) ?>"
                                   max="<?= e($calc['order_value']['max']) ?>"
                                   step="<?= e($calc['order_value']['step']) ?>"
                                   value="<?= e($defAov) ?>">
                            <div class="d-flex justify-content-between ph-range-limits">
                                <span><?= e(ph_format_inr($calc['order_value']['min'], $currency)) ?></span>
                                <span><?= e(ph_format_inr($calc['order_value']['max'], $currency)) ?></span>
                            </div>
                        </div>

                        <div>
                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                                <label for="calcRateRange" class="ph-calc-label mb-0">
                                    <?= e(t($app, 'calculator.rate_label')) ?>
                                </label>
                                <div class="ph-calc-num-wrap">
                                    <input type="number"
                                           id="calcRateInput"
                                           class="form-control ph-calc-num-input"
                                           min="<?= e($calc['commission_rate']['min']) ?>"
                                           max="<?= e($calc['commission_rate']['max']) ?>"
                                           step="<?= e($calc['commission_rate']['step']) ?>"
                                           value="<?= e($defRate) ?>"
                                           aria-label="<?= e(t($app, 'calculator.rate_label')) ?>">
                                    <span class="ph-calc-unit">%</span>
                                </div>
                            </div>
                            <input type="range"
                                   id="calcRateRange"
                                   class="form-range ph-range"
                                   min="<?= e($calc['commission_rate']['min']) ?>"
                                   max="<?= e($calc['commission_rate']['max']) ?>"
                                   step="<?= e($calc['commission_rate']['step']) ?>"
                                   value="<?= e($defRate) ?>">
                            <div class="d-flex justify-content-between ph-range-limits">
                                <span><?= e($calc['commission_rate']['min']) ?>%</span>
                                <span><?= e($calc['commission_rate']['max']) ?>%</span>
                            </div>
                        </div>

                        <div>
                            <label for="calcPlanSelect" class="ph-calc-label">
                                <?= e(t($app, 'calculator.plan_label')) ?>
                            </label>
                            <select id="calcPlanSelect" class="form-select ph-select mt-1">
                                <option value="none" data-fee="0" data-rate="<?= e($defRate) ?>">
                                    <?= e(t($app, 'calculator.plan_none')) ?>
                                </option>
                                <option value="starter" data-fee="<?= e($calc['plan_presets']['starter']['monthly_fee']) ?>" data-rate="<?= e($calc['plan_presets']['starter']['sample_rate']) ?>">
                                    <?= e(t($app, 'calculator.plan_starter')) ?>
                                </option>
                                <option value="plus" data-fee="<?= e($calc['plan_presets']['plus']['monthly_fee']) ?>" data-rate="<?= e($calc['plan_presets']['plus']['sample_rate']) ?>">
                                    <?= e(t($app, 'calculator.plan_plus')) ?>
                                </option>
                                <option value="pro" data-fee="<?= e($calc['plan_presets']['pro']['monthly_fee']) ?>" data-rate="<?= e($calc['plan_presets']['pro']['sample_rate']) ?>">
                                    <?= e(t($app, 'calculator.plan_pro')) ?>
                                </option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Results Column -->
                <div class="col-lg-5">
                    <div class="ph-calc-results h-100 d-flex flex-column justify-content-between">
                        <div>
                            <span class="ph-calc-badge">
                                <?= ph_icon('trending-up', 'ph-icon', 14) ?>
                                <span><?= e(t($app, 'calculator.result_badge')) ?></span>
                            </span>

                            <div class="mt-4">
                                <div class="small opacity-75"><?= e(t($app, 'calculator.monthly_comm_label')) ?></div>
                                <div class="ph-calc-metric-big" id="calcMonthlyCommission">
                                    <?= e(ph_format_inr($initMonthly, $currency)) ?>
                                </div>
                            </div>

                            <!-- Commission Share Ratio Bar -->
                            <div class="mt-3">
                                <div class="d-flex justify-content-between small opacity-75 mb-1">
                                    <span><?= e(t($app, 'calculator.rate_label')) ?></span>
                                    <strong id="calcRateHighlight"><?= e($defRate) ?>%</strong>
                                </div>
                                <div class="ph-calc-ratio-bar">
                                    <div class="ph-calc-ratio-fill" id="calcRatioFill" style="width: <?= e(min(100, $defRate * 4)) ?>%;"></div>
                                </div>
                            </div>

                            <div class="ph-calc-secondary-grid mt-4">
                                <div class="ph-calc-stat-box">
                                    <span class="ph-calc-stat-label"><?= e(t($app, 'calculator.monthly_sales_label')) ?></span>
                                    <strong class="ph-calc-stat-val" id="calcMonthlySales">
                                        <?= e(ph_format_inr($initSales, $currency)) ?>
                                    </strong>
                                </div>
                                <div class="ph-calc-stat-box">
                                    <span class="ph-calc-stat-label"><?= e(t($app, 'calculator.yearly_comm_label')) ?></span>
                                    <strong class="ph-calc-stat-val" id="calcYearlyCommission">
                                        <?= e(ph_format_inr($initYearly, $currency)) ?>
                                    </strong>
                                </div>
                            </div>

                            <div class="ph-calc-fee-box mt-3 d-none" id="calcFeeBreakdown">
                                <div class="d-flex justify-content-between align-items-center small mb-2">
                                    <span><?= e(t($app, 'calculator.plan_fee_label')) ?></span>
                                    <strong id="calcPlanFeeVal">-<?= e($currency) ?>0</strong>
                                </div>
                                <div class="d-flex justify-content-between align-items-center pt-2 border-top border-light border-opacity-25">
                                    <span class="small"><?= e(t($app, 'calculator.net_monthly_label')) ?></span>
                                    <strong class="fs-5 text-warning" id="calcNetMonthlyVal"><?= e(ph_format_inr($initMonthly, $currency)) ?></strong>
                                </div>
                                <div class="d-flex justify-content-between align-items-center mt-1 small opacity-75">
                                    <span><?= e(t($app, 'calculator.yearly_net_label')) ?></span>
                                    <strong id="calcNetYearlyVal"><?= e(ph_format_inr($initYearly, $currency)) ?></strong>
                                </div>
                            </div>

                            <div class="ph-calc-formula mt-4" id="calcFormulaText">
                                <?= e(t($app, 'calculator.formula_prefix')) ?>
                                <?= e($defOrders) ?> &times; <?= e(ph_format_inr($defAov, $currency)) ?> &times; <?= e($defRate) ?>%
                            </div>
                        </div>

                        <p class="ph-calc-disclaimer mt-4 mb-0">
                            <?= ph_icon('info', 'ph-icon flex-shrink-0', 15) ?>
                            <span><?= e(t($app, 'calculator.disclaimer')) ?></span>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
