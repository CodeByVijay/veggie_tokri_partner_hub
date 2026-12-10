<?php
if (!defined('PH_APP_ENTRY')) {
    http_response_code(403);
    exit('Direct access is not permitted.');
}
$categories = $app['config']['partner_categories'];
$firstCat = $categories[0];
$firstId  = $firstCat['id'];
?>
<section class="ph-section ph-section-cream" id="who-can-join" data-section="who-can-join">
    <div class="container">
        <div class="row align-items-end g-4 mb-4">
            <div class="col-lg-7">
                <span class="ph-section-eyebrow" data-reveal="up"><?= e(t($app, 'who_can_join.eyebrow')) ?></span>
                <h2 class="ph-section-title mt-2" data-reveal="up"><?= e(t($app, 'who_can_join.title')) ?></h2>
            </div>
            <div class="col-lg-5">
                <p class="ph-section-lead" data-reveal="up"><?= e(t($app, 'who_can_join.lead')) ?></p>
            </div>
        </div>

        <!-- Interactive Persona Pill Rail -->
        <div class="ph-persona-pills mb-4" role="tablist" aria-label="<?= e(t($app, 'who_can_join.title')) ?>" data-reveal="up">
            <?php foreach ($categories as $idx => $cat): ?>
                <?php $cId = $cat['id']; ?>
                <button type="button"
                        class="ph-persona-pill <?= $idx === 0 ? 'is-active' : '' ?>"
                        role="tab"
                        aria-selected="<?= $idx === 0 ? 'true' : 'false' ?>"
                        data-persona-btn="<?= e($cId) ?>">
                    <?= ph_icon($cat['icon'], 'ph-icon', 16) ?>
                    <span><?= e(t($app, 'who_can_join.categories.' . $cId . '.title')) ?></span>
                </button>
            <?php endforeach; ?>
        </div>

        <!-- Live Transforming Spotlight Stage -->
        <div class="ph-persona-stage" data-reveal="up">
            <div class="row align-items-center g-4">
                <div class="col-lg-6" id="personaStageCopy">
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                        <span class="ph-persona-channel" id="personaChannelBadge">
                            <?= ph_icon($firstCat['icon'], 'ph-icon', 14) ?>
                            <span id="personaChannelText"><?= e(t($app, 'who_can_join.categories.' . $firstId . '.channel')) ?></span>
                        </span>
                        <span class="ph-mini-pill-green"><?= e(t($app, 'brand.demo_badge')) ?></span>
                    </div>

                    <h3 class="h2 fw-bold mb-2" id="personaTitle">
                        <?= e(t($app, 'who_can_join.categories.' . $firstId . '.title')) ?>
                    </h3>
                    <p class="fs-5 text-muted mb-4" id="personaDesc">
                        <?= e(t($app, 'who_can_join.categories.' . $firstId . '.desc')) ?>
                    </p>

                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 pt-3 border-top">
                        <div class="small fw-semibold text-muted d-inline-flex align-items-center gap-2">
                            <?= ph_icon('globe', 'ph-icon text-success flex-shrink-0', 16) ?>
                            <span><?= e(t($app, 'who_can_join.note')) ?></span>
                        </div>
                        <a href="register.php" class="btn ph-btn-primary">
                            <span><?= e(t($app, 'hero.cta_primary')) ?></span>
                            <?= ph_icon('arrow-right', 'ph-icon', 16) ?>
                        </a>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="ph-persona-share-card" id="personaShareCard">
                        <img src="<?= e($firstCat['image']) ?>"
                             alt="<?= e(t($app, 'who_can_join.categories.' . $firstId . '.title')) ?>"
                             width="112" height="112"
                             class="ph-persona-thumb"
                             id="personaImg"
                             loading="lazy">
                        <div class="min-w-0">
                            <div class="small text-warning fw-bold text-uppercase mb-1" id="personaShareChannel">
                                <?= e(t($app, 'who_can_join.categories.' . $firstId . '.channel')) ?>
                            </div>
                            <p class="ph-persona-quote" id="personaSamplePost">
                                <?= e(t($app, 'who_can_join.categories.' . $firstId . '.sample_post')) ?>
                            </p>
                            <div class="d-flex flex-wrap align-items-center gap-2">
                                <span class="ph-coupon-code" id="personaSampleCode"><?= e($firstCat['sample_code']) ?></span>
                                <span class="small opacity-75">partnerhub.demo/r/demo</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
