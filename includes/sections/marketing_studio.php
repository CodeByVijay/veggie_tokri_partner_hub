<?php
if (!defined('PH_APP_ENTRY')) {
    http_response_code(403);
    exit('Direct access is not permitted.');
}
$studio = $app['config']['marketing_studio'];
$domain = $app['config']['platform']['domain_placeholder'];
$defaultFormat   = $studio['default_format'];
$defaultCreative = $studio['default_creative'];
$defaultCoupon   = $studio['default_coupon'];
$defaultSlug     = $studio['default_slug'];
$defaultStyle    = $studio['default_caption_style'];

$creativesById = [];
foreach ($studio['creatives'] as $cr) {
    $creativesById[$cr['id']] = $cr;
}
$activeCr       = $creativesById[$defaultCreative] ?? $studio['creatives'][0];
$initLink       = 'https://' . $domain . '/r/' . $defaultSlug;
$initCaptionRaw = t($app, 'studio.creatives.' . $activeCr['id'] . '.captions.' . $defaultStyle);
$initCaption    = strtr($initCaptionRaw, ['{coupon}' => $defaultCoupon, '{link}' => $initLink]);
?>
<section class="ph-section ph-section-midnight" id="marketing-studio" data-section="marketing-studio">
    <div class="ph-studio-ambient" aria-hidden="true"></div>
    <div class="container position-relative">
        <div class="ph-section-head text-center mx-auto" data-reveal="up">
            <span class="ph-eyebrow-dark">
                <?= ph_icon('wand', 'ph-icon', 14) ?>
                <span><?= e(t($app, 'studio.eyebrow')) ?></span>
            </span>
            <h2 class="ph-section-title mt-2 text-white"><?= e(t($app, 'studio.title')) ?></h2>
            <p class="ph-section-lead mt-3 ph-text-soft-light"><?= e(t($app, 'studio.lead')) ?></p>
        </div>

        <div class="ph-studio-app mt-4 mt-lg-5" data-reveal="up">
            <div class="row g-4 align-items-stretch">
                <!-- Interactive Workbench Controls -->
                <div class="col-lg-5">
                    <div class="ph-studio-dock h-100">
                        <div class="d-flex align-items-center justify-content-between mb-3 pb-2 ph-studio-dock-head">
                            <h3 class="h6 fw-bold mb-0 text-uppercase ph-lime-text">
                                <?= e(t($app, 'studio.controls_title')) ?>
                            </h3>
                            <span class="ph-badge-lavender-dark"><?= e(t($app, 'brand.demo_badge')) ?></span>
                        </div>

                        <!-- Format Switcher -->
                        <div class="mb-4">
                            <span class="ph-studio-label-dark d-block"><?= e(t($app, 'studio.format_label')) ?></span>
                            <div class="ph-format-grid" role="group" aria-label="<?= e(t($app, 'studio.format_label')) ?>">
                                <?php foreach ($studio['formats'] as $fmt): ?>
                                    <button type="button"
                                            class="ph-format-btn <?= $fmt['id'] === $defaultFormat ? 'is-active' : '' ?>"
                                            data-studio-format="<?= e($fmt['id']) ?>"
                                            data-studio-aspect="<?= e($fmt['aspect']) ?>"
                                            aria-pressed="<?= $fmt['id'] === $defaultFormat ? 'true' : 'false' ?>">
                                        <?= ph_icon($fmt['icon'], 'ph-icon flex-shrink-0', 15) ?>
                                        <span class="text-truncate"><?= e(t($app, 'studio.formats.' . $fmt['id'])) ?></span>
                                    </button>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <!-- Product Campaign Switcher -->
                        <div class="mb-4">
                            <span class="ph-studio-label-dark d-block"><?= e(t($app, 'studio.creative_label')) ?></span>
                            <div class="ph-creative-grid" role="group" aria-label="<?= e(t($app, 'studio.creative_label')) ?>">
                                <?php foreach ($studio['creatives'] as $cr): ?>
                                    <button type="button"
                                            class="ph-creative-btn <?= $cr['id'] === $defaultCreative ? 'is-active' : '' ?>"
                                            data-studio-creative="<?= e($cr['id']) ?>"
                                            aria-pressed="<?= $cr['id'] === $defaultCreative ? 'true' : 'false' ?>">
                                        <img src="<?= e($cr['image']) ?>" alt="" width="38" height="38" loading="lazy" class="flex-shrink-0">
                                        <span><?= e(t($app, 'studio.creatives.' . $cr['id'] . '.name')) ?></span>
                                    </button>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <!-- Personalization Controls -->
                        <div class="row g-3 mb-4">
                            <div class="col-sm-6">
                                <label for="studioCouponInput" class="ph-studio-label-dark d-block">
                                    <?= e(t($app, 'studio.coupon_label')) ?>
                                </label>
                                <input type="text"
                                       id="studioCouponInput"
                                       class="form-control ph-studio-input-dark text-uppercase fw-bold"
                                       maxlength="16"
                                       value="<?= e($defaultCoupon) ?>">
                                <div class="d-flex flex-wrap gap-1 mt-2">
                                    <?php foreach (['KITCHEN10', 'FRESH10', 'MEERA10'] as $preset): ?>
                                        <button type="button" class="ph-chip-btn" data-coupon-preset="<?= e($preset) ?>">
                                            <?= e($preset) ?>
                                        </button>
                                    <?php endforeach; ?>
                                </div>
                            </div>

                            <div class="col-sm-6">
                                <label for="studioSlugInput" class="ph-studio-label-dark d-block">
                                    <?= e(t($app, 'studio.slug_label')) ?>
                                </label>
                                <input type="text"
                                       id="studioSlugInput"
                                       class="form-control ph-studio-input-dark"
                                       maxlength="24"
                                       value="<?= e($defaultSlug) ?>">
                                <div class="mt-2">
                                    <span class="ph-studio-label-dark d-block mb-1"><?= e(t($app, 'studio.caption_style_lbl')) ?></span>
                                    <div class="ph-style-pills" role="group" aria-label="<?= e(t($app, 'studio.caption_style_lbl')) ?>">
                                        <?php foreach ($studio['caption_styles'] as $styleKey): ?>
                                            <button type="button"
                                                    class="ph-style-btn <?= $styleKey === $defaultStyle ? 'is-active' : '' ?>"
                                                    data-caption-style="<?= e($styleKey) ?>"
                                                    aria-pressed="<?= $styleKey === $defaultStyle ? 'true' : 'false' ?>">
                                                <?= e(t($app, 'studio.styles.' . $styleKey)) ?>
                                            </button>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Live QR Pass -->
                        <div class="ph-studio-qr-dark">
                            <div id="phStudioQr" class="ph-qr-frame flex-shrink-0" aria-label="<?= e(t($app, 'studio.qr_label')) ?>">
                                <svg viewBox="0 0 21 21" width="72" height="72" aria-hidden="true">
                                    <rect width="21" height="21" fill="#FFFFFF"/>
                                    <rect x="1" y="1" width="5" height="5" fill="#161329"/>
                                    <rect x="15" y="1" width="5" height="5" fill="#7545FF"/>
                                    <rect x="1" y="15" width="5" height="5" fill="#161329"/>
                                </svg>
                            </div>
                            <div class="min-w-0 flex-grow-1">
                                <div class="fw-semibold small text-white"><?= e(t($app, 'studio.qr_label')) ?></div>
                                <div class="small ph-lime-text text-truncate" id="studioQrUrl"><?= e($initLink) ?></div>
                                <div class="small text-white-50" style="font-size:0.72rem;"><?= e(t($app, 'studio.qr_note')) ?></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Interactive Preview Stage -->
                <div class="col-lg-7">
                    <div class="ph-studio-canvas-pane h-100 d-flex flex-column justify-content-between">
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                            <div class="d-flex align-items-center gap-2">
                                <span class="ph-badge-coral-dark fw-bold" id="studioActiveFormatLabel">
                                    <?= e(t($app, 'studio.formats.' . $defaultFormat)) ?>
                                </span>
                                <span class="small ph-text-soft-light"><?= e(t($app, 'studio.preview_badge')) ?></span>
                            </div>
                            <div class="d-flex flex-wrap gap-2">
                                <button type="button" class="btn ph-btn-dark-soft" id="studioCopyCouponBtn">
                                    <?= ph_icon('copy', 'ph-icon', 14) ?>
                                    <span data-copy-label><?= e(t($app, 'studio.copy_coupon')) ?></span>
                                </button>
                                <button type="button" class="btn ph-btn-dark-soft" id="studioCopyLinkBtn">
                                    <?= ph_icon('link', 'ph-icon', 14) ?>
                                    <span data-copy-label><?= e(t($app, 'studio.copy_link')) ?></span>
                                </button>
                                <button type="button" class="btn ph-btn-dark-soft" id="studioDownloadBtn" data-saved-label="<?= e(t($app, 'studio.poster_saved')) ?>">
                                    <?= ph_icon('download', 'ph-icon', 14) ?>
                                    <span data-copy-label><?= e(t($app, 'studio.download_poster')) ?></span>
                                </button>
                            </div>
                        </div>

                        <div class="ph-creative-stage-wrap">
                            <article class="ph-creative-mockup aspect-square" id="studioMockupCard">
                                <div class="ph-story-bars" aria-hidden="true">
                                    <span></span><span></span><span></span>
                                </div>
                                <div class="ph-device-chrome">
                                    <span class="d-inline-flex align-items-center gap-1 min-w-0">
                                        <span class="ph-chrome-dot flex-shrink-0" aria-hidden="true"></span>
                                        <span id="studioDeviceHandle" class="text-truncate">@<?= e($defaultSlug) ?></span>
                                    </span>
                                    <span class="text-muted flex-shrink-0" id="studioDeviceFormatTag">
                                        <?= e(t($app, 'studio.formats.' . $defaultFormat)) ?>
                                    </span>
                                </div>
                                <div class="ph-creative-media">
                                    <img id="studioPreviewImg"
                                         src="<?= e($activeCr['image']) ?>"
                                         alt="<?= e(t($app, 'studio.creatives.' . $activeCr['id'] . '.name')) ?>"
                                         width="720" height="720"
                                         loading="lazy">
                                    <div class="ph-reel-play-badge" aria-hidden="true">
                                        <?= ph_icon('play', 'ph-icon', 22) ?>
                                    </div>
                                    <div class="ph-creative-overlay-top">
                                        <span class="ph-creative-brand-chip">
                                            <?= ph_icon('sparkles', 'ph-icon', 13) ?>
                                            <span><?= e($app['config']['platform']['name']) ?></span>
                                        </span>
                                        <span class="ph-creative-code-pill">
                                            <?= e(t($app, 'studio.use_coupon_cta')) ?>:
                                            <strong id="studioPreviewCoupon"><?= e($defaultCoupon) ?></strong>
                                        </span>
                                    </div>
                                </div>
                                <div class="ph-creative-poster-band">
                                    <h4 class="ph-creative-headline" id="studioPreviewHeadline">
                                        <?= e(t($app, 'studio.creatives.' . $activeCr['id'] . '.headline')) ?>
                                    </h4>
                                    <p class="ph-creative-subline mb-2" id="studioPreviewSubline">
                                        <?= e(t($app, 'studio.creatives.' . $activeCr['id'] . '.subline')) ?>
                                    </p>
                                    <div class="ph-creative-poster-foot">
                                        <div class="ph-creative-link-strip flex-grow-1 min-w-0">
                                            <span class="flex-shrink-0"><?= e(t($app, 'studio.shop_link_cta')) ?></span>
                                            <span class="ph-creative-url text-truncate" id="studioPreviewLink"><?= e($initLink) ?></span>
                                        </div>
                                        <div id="studioPosterQr" class="ph-poster-qr-mini flex-shrink-0" aria-hidden="true">
                                            <svg viewBox="0 0 21 21" width="38" height="38" aria-hidden="true">
                                                <rect width="21" height="21" fill="#FFFFFF"/>
                                                <rect x="1" y="1" width="5" height="5" fill="#161329"/>
                                                <rect x="15" y="1" width="5" height="5" fill="#7545FF"/>
                                                <rect x="1" y="15" width="5" height="5" fill="#161329"/>
                                            </svg>
                                        </div>
                                    </div>
                                </div>
                            </article>
                        </div>

                        <div class="ph-studio-caption-dark mt-3">
                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                                <span class="small fw-semibold text-uppercase ph-lime-text">
                                    <span id="studioCaptionFormatLabel"><?= e(t($app, 'studio.formats.' . $defaultFormat)) ?></span> &middot; Caption
                                </span>
                                <button type="button" class="btn ph-btn-lime-sm" id="studioCopyCaptionBtn">
                                    <?= ph_icon('copy', 'ph-icon', 14) ?>
                                    <span data-copy-label><?= e(t($app, 'studio.copy_caption')) ?></span>
                                </button>
                            </div>
                            <p class="small text-white opacity-90 mb-0" id="studioPreviewCaption"><?= e($initCaption) ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
