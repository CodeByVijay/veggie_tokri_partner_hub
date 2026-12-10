<?php
if (!defined('PH_APP_ENTRY')) {
    http_response_code(403);
    exit('Direct access is not permitted.');
}
$categories = $app['config']['partner_categories'];
$firstCat   = $categories[0];
$firstId    = $firstCat['id'];
?>
<section class="ph-section ph-section-lavender" id="who-can-join" data-section="who-can-join">
    <div class="container">
        <div class="row align-items-end g-3 g-lg-5 mb-4">
            <div class="col-lg-7">
                <span class="ph-eyebrow-light" data-reveal="up"><?= e(t($app, 'who_can_join.eyebrow')) ?></span>
                <h2 class="ph-section-title mt-2" data-reveal="up"><?= e(t($app, 'who_can_join.title')) ?></h2>
            </div>
            <div class="col-lg-5">
                <p class="ph-section-lead" data-reveal="up"><?= e(t($app, 'who_can_join.lead')) ?></p>
            </div>
        </div>

        <!-- Creator Personality Selector Strip -->
        <div class="ph-persona-pills mb-4" role="tablist" aria-label="<?= e(t($app, 'who_can_join.title')) ?>" data-reveal="up">
            <?php foreach ($categories as $idx => $cat): ?>
                <?php $cId = $cat['id']; ?>
                <button type="button"
                        class="ph-persona-pill tone-<?= e($cat['tone']) ?> <?= $idx === 0 ? 'is-active' : '' ?>"
                        role="tab"
                        aria-selected="<?= $idx === 0 ? 'true' : 'false' ?>"
                        data-persona-btn="<?= e($cId) ?>">
                    <span class="ph-pill-icon" aria-hidden="true">
                        <?= ph_icon($cat['icon'], 'ph-icon flex-shrink-0', 16) ?>
                    </span>
                    <span><?= e(t($app, 'who_can_join.categories.' . $cId . '.title')) ?></span>
                </button>
            <?php endforeach; ?>
        </div>

        <!-- Transforming Interactive Creator Spotlight -->
        <div class="ph-persona-stage tone-<?= e($firstCat['tone']) ?>" id="personaShowcase" data-reveal="up">
            <div class="row align-items-center g-4">
                <div class="col-lg-6" id="personaStageCopy">
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                        <span class="ph-channel-pill" id="personaChannelBadge">
                            <?= ph_icon($firstCat['icon'], 'ph-icon flex-shrink-0', 14) ?>
                            <span id="personaChannelText"><?= e(t($app, 'who_can_join.categories.' . $firstId . '.channel')) ?></span>
                        </span>
                        <span class="ph-badge-lavender-light"><?= e(t($app, 'brand.demo_badge')) ?></span>
                    </div>

                    <h3 class="ph-persona-heading mb-2" id="personaTitle">
                        <?= e(t($app, 'who_can_join.categories.' . $firstId . '.title')) ?>
                    </h3>
                    <p class="ph-persona-desc mb-4" id="personaDesc">
                        <?= e(t($app, 'who_can_join.categories.' . $firstId . '.desc')) ?>
                    </p>

                    <div class="ph-persona-footer d-flex flex-wrap align-items-center justify-content-between gap-3 pt-3">
                        <div class="small fw-semibold ph-muted-text d-inline-flex align-items-center gap-2">
                            <?= ph_icon('globe', 'ph-icon ph-violet-icon flex-shrink-0', 17) ?>
                            <span><?= e(t($app, 'who_can_join.note')) ?></span>
                        </div>
                        <a href="register.php" class="btn ph-btn-violet">
                            <span><?= e(t($app, 'hero.cta_primary')) ?></span>
                            <?= ph_icon('arrow-right', 'ph-icon', 16) ?>
                        </a>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="ph-persona-share-card" id="personaShareCard">
                        <div class="ph-share-card-top mb-3">
                            <div class="d-flex align-items-center gap-2">
                                <span class="ph-avatar-ring" aria-hidden="true">
                                    <?= ph_icon('sparkles', 'ph-icon', 14) ?>
                                </span>
                                <span class="small fw-bold text-white" id="personaShareChannel">
                                    <?= e(t($app, 'who_can_join.categories.' . $firstId . '.channel')) ?>
                                </span>
                            </div>
                            <span class="ph-badge-lime-mini">Sample Share Post</span>
                        </div>

                        <div class="ph-persona-media-row">
                            <img src="<?= e($firstCat['image']) ?>"
                                 alt="<?= e(t($app, 'who_can_join.categories.' . $firstId . '.title')) ?>"
                                 width="112" height="112"
                                 class="ph-persona-thumb flex-shrink-0"
                                 id="personaImg"
                                 loading="lazy">
                            <div class="min-w-0 flex-grow-1">
                                <p class="ph-persona-quote mb-3" id="personaSamplePost">
                                    <?= e(t($app, 'who_can_join.categories.' . $firstId . '.sample_post')) ?>
                                </p>
                                <div class="d-flex flex-wrap align-items-center gap-2">
                                    <span class="ph-coupon-code" id="personaSampleCode"><?= e($firstCat['sample_code']) ?></span>
                                    <span class="ph-demo-url-text">partnerhub.demo/r/demo</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
