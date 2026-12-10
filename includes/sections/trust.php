<?php
if (!defined('PH_APP_ENTRY')) {
    http_response_code(403);
    exit('Direct access is not permitted.');
}
$pillars = $app['config']['trust_pillars'];
?>
<section class="ph-section ph-section-white" id="trust" data-section="trust">
    <div class="container">
        <div class="row g-4 g-xl-5 align-items-start">
            <div class="col-lg-5">
                <div class="ph-sticky-editorial" data-reveal="up">
                    <span class="ph-eyebrow-light"><?= e(t($app, 'trust.eyebrow')) ?></span>
                    <h2 class="ph-section-title mt-2"><?= e(t($app, 'trust.title')) ?></h2>
                    <p class="ph-section-lead mt-3"><?= e(t($app, 'trust.lead')) ?></p>

                    <div class="ph-trust-manifesto-box mt-4">
                        <div class="d-flex align-items-center gap-2 mb-2 fw-bold ph-violet-ink">
                            <?= ph_icon('shield', 'ph-icon', 18) ?>
                            <span><?= e($app['config']['platform']['name']) ?></span>
                        </div>
                        <p class="small ph-muted-text mb-3">
                            <?= e(t($app, 'who_can_join.note')) ?>
                        </p>
                        <a href="policy.php" class="btn ph-btn-outline btn-sm">
                            <span><?= e(t($app, 'trust.policy_cta')) ?></span>
                            <?= ph_icon('arrow-right', 'ph-icon', 15) ?>
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="ph-clarity-ledger" data-stagger-group>
                    <?php foreach (array_slice($pillars, 0, 3) as $idx => $item): ?>
                        <?php $tId = $item['id']; ?>
                        <div class="ph-ledger-row" data-stagger-item>
                            <span class="ph-ledger-icon flex-shrink-0">
                                <?= ph_icon($item['icon'], 'ph-icon', 20) ?>
                            </span>
                            <div class="min-w-0">
                                <div class="d-flex align-items-center gap-2 mb-1">
                                    <span class="ph-ledger-num"><?= e(sprintf('%02d', $idx + 1)) ?></span>
                                    <h3 class="h6 fw-bold mb-0">
                                        <?= e(t($app, 'trust.items.' . $tId . '.title')) ?>
                                    </h3>
                                </div>
                                <p class="small ph-muted-text mb-0">
                                    <?= e(t($app, 'trust.items.' . $tId . '.desc')) ?>
                                </p>
                            </div>
                        </div>
                    <?php endforeach; ?>

                    <div class="collapse ph-mobile-extra-trust" id="phTrustMore">
                        <?php foreach (array_slice($pillars, 3) as $idx => $item): ?>
                            <?php $tId = $item['id']; ?>
                            <div class="ph-ledger-row" data-stagger-item>
                                <span class="ph-ledger-icon flex-shrink-0">
                                    <?= ph_icon($item['icon'], 'ph-icon', 20) ?>
                                </span>
                                <div class="min-w-0">
                                    <div class="d-flex align-items-center gap-2 mb-1">
                                        <span class="ph-ledger-num"><?= e(sprintf('%02d', $idx + 4)) ?></span>
                                        <h3 class="h6 fw-bold mb-0">
                                            <?= e(t($app, 'trust.items.' . $tId . '.title')) ?>
                                        </h3>
                                    </div>
                                    <p class="small ph-muted-text mb-0">
                                        <?= e(t($app, 'trust.items.' . $tId . '.desc')) ?>
                                    </p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="text-center mt-3 d-md-none">
                    <button type="button"
                            class="btn ph-btn-outline btn-sm"
                            data-bs-toggle="collapse"
                            data-bs-target="#phTrustMore"
                            aria-expanded="false"
                            aria-controls="phTrustMore">
                        <span>Read 3 More Ground Rules</span>
                        <?= ph_icon('chevron-down', 'ph-icon ms-1', 15) ?>
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>
