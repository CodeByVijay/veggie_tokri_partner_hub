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
                    <span class="ph-section-eyebrow"><?= e(t($app, 'trust.eyebrow')) ?></span>
                    <h2 class="ph-section-title mt-2"><?= e(t($app, 'trust.title')) ?></h2>
                    <p class="ph-section-lead mt-3"><?= e(t($app, 'trust.lead')) ?></p>

                    <div class="ph-trust-manifesto-box mt-4">
                        <div class="d-flex align-items-center gap-2 mb-2 fw-bold" style="color:var(--ph-forest);">
                            <?= ph_icon('shield', 'ph-icon', 18) ?>
                            <span><?= e($app['config']['platform']['name']) ?></span>
                        </div>
                        <p class="small text-muted mb-3">
                            <?= e(t($app, 'who_can_join.note')) ?>
                        </p>
                        <a href="policy.php" class="btn ph-btn-outline btn-sm">
                            <span><?= e(t($app, 'footer.policies_title')) ?></span>
                            <?= ph_icon('arrow-right', 'ph-icon', 15) ?>
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="ph-clarity-ledger" data-stagger-group>
                    <?php foreach ($pillars as $item): ?>
                        <?php $tId = $item['id']; ?>
                        <div class="ph-ledger-row" data-stagger-item>
                            <span class="ph-ledger-icon">
                                <?= ph_icon($item['icon'], 'ph-icon', 20) ?>
                            </span>
                            <div>
                                <h3 class="h6 fw-bold mb-1">
                                    <?= e(t($app, 'trust.items.' . $tId . '.title')) ?>
                                </h3>
                                <p class="small text-muted mb-0">
                                    <?= e(t($app, 'trust.items.' . $tId . '.desc')) ?>
                                </p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>
