<?php
if (!defined('PH_APP_ENTRY')) {
    http_response_code(403);
    exit('Direct access is not permitted.');
}
$channels   = $app['config']['share_channels'];
$principles = t_array($app, 'share_your_way.principles');
?>
<section class="ph-section ph-section-lavender" id="share-your-way" data-section="share-your-way">
    <div class="container">
        <div class="row g-4 g-xl-5 align-items-center">
            <div class="col-lg-5">
                <div class="ph-share-intro" data-reveal="up">
                    <span class="ph-eyebrow-light"><?= e(t($app, 'share_your_way.eyebrow')) ?></span>
                    <h2 class="ph-section-title mt-2"><?= e(t($app, 'share_your_way.title')) ?></h2>
                    <p class="ph-section-lead mt-3"><?= e(t($app, 'share_your_way.lead')) ?></p>

                    <ul class="list-unstyled ph-principle-pills mt-4 mb-0">
                        <?php foreach ($principles as $pill): ?>
                            <li>
                                <?= ph_icon('check', 'ph-icon ph-violet-icon flex-shrink-0', 15) ?>
                                <span><?= e($pill) ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="row g-3" data-stagger-group>
                    <?php foreach ($channels as $ch): ?>
                        <?php $chId = $ch['id']; ?>
                        <div class="col-sm-6" data-stagger-item>
                            <article class="ph-channel-card tone-<?= e($ch['tone']) ?> h-100">
                                <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
                                    <span class="ph-channel-card-icon flex-shrink-0">
                                        <?= ph_icon($ch['icon'], 'ph-icon', 20) ?>
                                    </span>
                                    <span class="ph-channel-format-tag text-truncate">
                                        <?= e(t($app, 'share_your_way.channels.' . $chId . '.format')) ?>
                                    </span>
                                </div>
                                <h3 class="h5 fw-bold mb-2">
                                    <?= e(t($app, 'share_your_way.channels.' . $chId . '.name')) ?>
                                </h3>
                                <p class="small ph-muted-text mb-3">
                                    <?= e(t($app, 'share_your_way.channels.' . $chId . '.example')) ?>
                                </p>
                                <div class="ph-channel-handle mt-auto">
                                    <span class="ph-channel-dot" aria-hidden="true"></span>
                                    <span class="text-truncate"><?= e(t($app, 'share_your_way.channels.' . $chId . '.handle')) ?></span>
                                </div>
                            </article>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>
