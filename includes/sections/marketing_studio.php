<?php
if (!defined('PH_APP_ENTRY')) {
    http_response_code(403);
    exit('Direct access is not permitted.');
}
$studio = $app['config']['marketing_studio'];
$domain = $app['config']['platform']['domain_placeholder'];
$defaultFormat      = $studio['default_format'];
$defaultCreative    = $studio['default_creative'];
$defaultCoupon      = $studio['default_coupon'];
$defaultSlug        = $studio['default_slug'];
$defaultContentLang = $studio['default_content_lang'];

$creativesById = [];
foreach ($studio['creatives'] as $cr) {
    $creativesById[$cr['id']] = $cr;
}
$activeCr    = $creativesById[$defaultCreative] ?? $studio['creatives'][0];
$initLink    = 'https://' . $domain . '/r/' . $defaultSlug;
$initShort   = $domain . '/r/' . $defaultSlug;
$initContent = t_array($app, 'studio.creatives.' . $activeCr['id'] . '.content.' . $defaultContentLang);
$initCaption = strtr($initContent['caption'] ?? '', ['{coupon}' => $defaultCoupon, '{link}' => $initLink]);
$initTags    = $initContent['hashtags'] ?? '';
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
                <!-- Guided AI Command Center Controls -->
                <div class="col-lg-5">
                    <div class="ph-studio-dock h-100 d-flex flex-column justify-content-between">
                        <div>
                            <div class="d-flex align-items-center justify-content-between gap-2 mb-3 pb-2 ph-studio-dock-head">
                                <h3 class="h6 fw-bold mb-0 ph-lime-text">
                                    <?= e(t($app, 'studio.controls_title')) ?>
                                </h3>
                                <span class="ph-badge-lavender-dark flex-shrink-0"><?= e(t($app, 'brand.demo_badge')) ?></span>
                            </div>

                            <!-- Step 1: Choose Campaign -->
                            <div class="mb-4">
                                <span class="ph-studio-label-dark d-block"><?= e(t($app, 'studio.creative_label')) ?></span>
                                <div class="ph-creative-grid" role="group" aria-label="<?= e(t($app, 'studio.creative_label')) ?>">
                                    <?php foreach ($studio['creatives'] as $cr): ?>
                                        <button type="button"
                                                class="ph-creative-btn <?= $cr['id'] === $defaultCreative ? 'is-active' : '' ?>"
                                                data-studio-creative="<?= e($cr['id']) ?>"
                                                aria-pressed="<?= $cr['id'] === $defaultCreative ? 'true' : 'false' ?>">
                                            <img src="<?= e($cr['image']) ?>" alt="" width="40" height="40" loading="lazy" class="flex-shrink-0">
                                            <span class="min-w-0 d-flex flex-column">
                                                <span class="ph-creative-cat-tag"><?= e(t($app, 'studio.categories.' . $cr['category_key'])) ?></span>
                                                <span class="ph-creative-name-txt"><?= e(t($app, 'studio.creatives.' . $cr['id'] . '.name')) ?></span>
                                            </span>
                                        </button>
                                    <?php endforeach; ?>
                                </div>
                            </div>

                            <!-- Step 2: Select Format -->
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

                            <!-- Step 3: Select Marketing Content Language -->
                            <div class="mb-4">
                                <span class="ph-studio-label-dark d-block"><?= e(t($app, 'studio.content_lang_label')) ?></span>
                                <div class="ph-lang-pills" role="group" aria-label="<?= e(t($app, 'studio.content_lang_label')) ?>">
                                    <?php foreach ($studio['content_languages'] as $langKey): ?>
                                        <button type="button"
                                                class="ph-style-btn <?= $langKey === $defaultContentLang ? 'is-active' : '' ?>"
                                                data-content-lang="<?= e($langKey) ?>"
                                                aria-pressed="<?= $langKey === $defaultContentLang ? 'true' : 'false' ?>">
                                            <?= e(t($app, 'studio.content_languages.' . $langKey)) ?>
                                        </button>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>

                        <!-- Read-Only Auto-Assigned Creator Kit (Demo) -->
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
                                <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                    <span class="ph-studio-label-dark mb-0"><?= e(t($app, 'studio.assigned_kit_label')) ?></span>
                                </div>
                                <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                    <span class="ph-assigned-pill"><?= e(t($app, 'studio.coupon_label')) ?>: <strong><?= e($defaultCoupon) ?></strong></span>
                                    <span class="small text-white fw-semibold">@<?= e($defaultSlug) ?></span>
                                </div>
                                <div class="small ph-lime-text text-truncate" id="studioQrUrl"><?= e($initLink) ?></div>
                                <div class="small ph-text-soft-light mt-1" style="font-size:0.74rem;"><?= e(t($app, 'studio.qr_note')) ?></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Interactive Product Advertisement Preview & Share Actions -->
                <div class="col-lg-7">
                    <div class="ph-studio-canvas-pane h-100 d-flex flex-column justify-content-between">
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                            <div class="d-flex flex-wrap align-items-center gap-2">
                                <span class="ph-badge-coral-dark fw-bold" id="studioActiveFormatLabel">
                                    <?= e(t($app, 'studio.formats.' . $defaultFormat)) ?>
                                </span>
                                <span class="small ph-text-soft-light"><?= e(t($app, 'studio.preview_badge')) ?></span>
                            </div>
                            <div class="d-flex flex-wrap gap-2">
                                <button type="button" class="btn ph-btn-lime-sm" id="studioDownloadBtn" data-saved-label="<?= e(t($app, 'studio.poster_saved')) ?>">
                                    <?= ph_icon('download', 'ph-icon', 14) ?>
                                    <span data-copy-label><?= e(t($app, 'studio.download_poster')) ?></span>
                                </button>
                                <button type="button" class="btn ph-btn-dark-soft" id="studioCopyLinkBtn">
                                    <?= ph_icon('link', 'ph-icon', 14) ?>
                                    <span data-copy-label><?= e(t($app, 'studio.copy_link')) ?></span>
                                </button>
                                <button type="button" class="btn ph-btn-dark-soft" id="studioShareBtn">
                                    <?= ph_icon('share', 'ph-icon', 14) ?>
                                    <span data-copy-label><?= e(t($app, 'studio.share_btn')) ?></span>
                                </button>
                            </div>
                        </div>

                        <div class="ph-creative-stage-wrap">
                            <article class="ph-creative-mockup aspect-square" id="studioMockupCard">
                                <div class="ph-story-bars" aria-hidden="true">
                                    <span></span><span></span><span></span>
                                </div>
                                <div class="ph-creative-media">
                                    <img id="studioPreviewImg"
                                         src="<?= e($activeCr['image']) ?>"
                                         alt="<?= e(t($app, 'studio.creatives.' . $activeCr['id'] . '.name')) ?>"
                                         width="720" height="720"
                                         loading="lazy">
                                    <div class="ph-creative-overlay-top">
                                        <span class="ph-creative-brand-chip" id="studioPosterTag">
                                            <?= e($initContent['tag'] ?? '') ?>
                                        </span>
                                        <span class="ph-creative-code-pill">
                                            <?= e(t($app, 'studio.use_coupon_cta')) ?>:
                                            <strong id="studioPreviewCoupon"><?= e($defaultCoupon) ?></strong>
                                        </span>
                                    </div>
                                </div>
                                <div class="ph-creative-poster-band">
                                    <h4 class="ph-creative-headline" id="studioPreviewHeadline">
                                        <?= e($initContent['headline'] ?? '') ?>
                                    </h4>
                                    <p class="ph-creative-subline mb-2" id="studioPreviewSubline">
                                        <?= e($initContent['subline'] ?? '') ?>
                                    </p>
                                    <div class="ph-creative-poster-foot">
                                        <div class="ph-creative-link-strip flex-grow-1 min-w-0">
                                            <span class="flex-shrink-0 ph-poster-cta-pill" id="studioPosterCta">
                                                <?= e($initContent['cta'] ?? '') ?>
                                            </span>
                                            <span class="ph-creative-url text-truncate" id="studioPreviewLink"><?= e($initShort) ?></span>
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

                        <div class="ph-studio-caption-dark mt-3" id="studioCaptionBox">
                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                                <span class="small fw-semibold text-uppercase ph-lime-text">
                                    <span id="studioCaptionFormatLabel"><?= e(t($app, 'studio.formats.' . $defaultFormat)) ?></span> &middot;
                                    <span id="studioCaptionLangLabel"><?= e(t($app, 'studio.content_languages.' . $defaultContentLang)) ?></span> Caption
                                </span>
                                <button type="button" class="btn ph-btn-lime-sm" id="studioCopyCaptionBtn">
                                    <?= ph_icon('copy', 'ph-icon', 14) ?>
                                    <span data-copy-label><?= e(t($app, 'studio.copy_caption')) ?></span>
                                </button>
                            </div>
                            <p class="small text-white mb-2" id="studioPreviewCaption"><?= e($initCaption) ?></p>
                            <div class="ph-studio-hashtags-row">
                                <span class="ph-studio-hashtags-label"><?= e(t($app, 'studio.hashtags_label')) ?>:</span>
                                <span class="ph-studio-hashtags-text" id="studioPreviewHashtags"><?= e($initTags) ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
