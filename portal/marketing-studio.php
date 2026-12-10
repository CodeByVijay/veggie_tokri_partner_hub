<?php
define('PH_APP_ENTRY', true);
require_once __DIR__ . '/../includes/portal/bootstrap.php';
require_once __DIR__ . '/../includes/portal/components.php';

$portalApp = ph_portal_bootstrap('marketing_studio', 'Marketing Studio', 'Choose Campaign → Creative → Format & Language → Preview → Download or Share');
$portal    = $portalApp['portal'];
$creator   = $portal['creator'];
$domain    = $portalApp['config']['platform']['domain_placeholder'];

$campaigns     = $portal['campaigns'];
$requestedCamp = isset($_GET['campaign']) ? (string) $_GET['campaign'] : '';
$defaultCampId = $campaigns[0]['id'];
foreach ($campaigns as $c) {
    if ($c['id'] === $requestedCamp) {
        $defaultCampId = $c['id'];
        break;
    }
}

$studioCampaignsPayload = array_map(
    static function ($c) use ($portalApp) {
        $c['image'] = $portalApp['asset_prefix'] . ltrim($c['image'], '/');
        return $c;
    },
    $campaigns
);

$defaultFormat = 'ig_post';
$defaultLang   = 'en';
$refLink       = 'https://' . $domain . '/r/' . $creator['referral_slug'];
$shortLink     = $domain . '/r/' . $creator['referral_slug'];

$portalClientPayload = [
    'studio' => [
        'default_campaign' => $defaultCampId,
        'default_format'   => $defaultFormat,
        'default_lang'     => $defaultLang,
        'coupon_code'      => $creator['coupon_code'],
        'referral_link'    => $refLink,
        'short_link'       => $shortLink,
        'campaigns'        => $studioCampaignsPayload,
        'formats'          => $portal['studio_formats'],
    ],
];

require __DIR__ . '/../includes/portal/header.php';
?>

<div class="mb-3">
    <?= ph_portal_demo_notice('Marketing Studio Demo: Campaigns, posters, captions, hashtags, and QR previews simulate centrally approved Command Center content. Demo QR codes and referral links are non-functional.') ?>
</div>

<section class="ph-studio-app">
    <div class="row g-4 align-items-stretch">
        <!-- Left Command Dock -->
        <div class="col-lg-5">
            <div class="ph-studio-dock h-100 d-flex flex-column justify-content-between">
                <div>
                    <!-- 1. Category Filter & Choose Campaign -->
                    <div class="mb-4">
                        <span class="ph-studio-label-dark d-block">1. Filter by Campaign Category</span>
                        <div class="ph-cat-strip mb-3" role="group" aria-label="Campaign category filter">
                            <?php foreach ($portal['studio_categories'] as $catKey => $catLabel): ?>
                                <button type="button"
                                        class="ph-cat-chip <?= $catKey === 'all' ? 'is-active' : '' ?>"
                                        data-studio-cat="<?= e($catKey) ?>"
                                        aria-pressed="<?= $catKey === 'all' ? 'true' : 'false' ?>">
                                    <?= e($catLabel) ?>
                                </button>
                            <?php endforeach; ?>
                        </div>

                        <span class="ph-studio-label-dark d-block">Choose Campaign</span>
                        <div class="ph-creative-grid" role="group" aria-label="Choose campaign">
                            <?php foreach ($campaigns as $camp): ?>
                                <button type="button"
                                        class="ph-creative-btn <?= $camp['id'] === $defaultCampId ? 'is-active' : '' ?>"
                                        data-studio-campaign="<?= e($camp['id']) ?>"
                                        data-campaign-cats="<?= e(implode(',', $camp['categories'])) ?>"
                                        aria-pressed="<?= $camp['id'] === $defaultCampId ? 'true' : 'false' ?>">
                                    <img src="../<?= e($camp['image']) ?>" alt="" width="40" height="40" loading="lazy" class="flex-shrink-0">
                                    <span class="min-w-0 d-flex flex-column">
                                        <span class="ph-creative-cat-tag"><?= e($camp['content']['en']['tag']) ?></span>
                                        <span class="ph-creative-name-txt"><?= e($camp['title']) ?></span>
                                    </span>
                                </button>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- 2. Choose Creative Variation -->
                    <div class="mb-4">
                        <span class="ph-studio-label-dark d-block">2. Choose Creative Style</span>
                        <div class="d-flex flex-column gap-2" role="group" aria-label="Creative style variation">
                            <?php foreach ($portal['studio_variations'] as $idx => $var): ?>
                                <button type="button"
                                        class="ph-var-btn <?= $idx === 0 ? 'is-active' : '' ?>"
                                        data-studio-variation="<?= e($var['id']) ?>"
                                        aria-pressed="<?= $idx === 0 ? 'true' : 'false' ?>">
                                    <div class="fw-bold small"><?= e($var['label']) ?></div>
                                    <div class="small ph-text-soft-light" style="font-size:0.74rem;"><?= e($var['desc']) ?></div>
                                </button>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- 3. Select Format & Content Language -->
                    <div class="mb-4">
                        <span class="ph-studio-label-dark d-block">3. Select Format</span>
                        <div class="ph-format-grid" role="group" aria-label="Select social format">
                            <?php foreach ($portal['studio_formats'] as $fmt): ?>
                                <button type="button"
                                        class="ph-format-btn <?= $fmt['id'] === $defaultFormat ? 'is-active' : '' ?>"
                                        data-studio-format="<?= e($fmt['id']) ?>"
                                        aria-pressed="<?= $fmt['id'] === $defaultFormat ? 'true' : 'false' ?>">
                                    <?= ph_icon($fmt['icon'], 'ph-icon flex-shrink-0', 15) ?>
                                    <span class="min-w-0 text-start">
                                        <span class="d-block text-truncate"><?= e($fmt['label']) ?></span>
                                        <span class="d-block opacity-75" style="font-size:0.65rem;"><?= e($fmt['spec']) ?></span>
                                    </span>
                                </button>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="mb-4">
                        <span class="ph-studio-label-dark d-block">Marketing Content Language</span>
                        <div class="ph-lang-pills" role="group" aria-label="Marketing content language">
                            <?php foreach ($portal['studio_languages'] as $lKey => $lName): ?>
                                <button type="button"
                                        class="ph-style-btn <?= $lKey === $defaultLang ? 'is-active' : '' ?>"
                                        data-content-lang="<?= e($lKey) ?>"
                                        aria-pressed="<?= $lKey === $defaultLang ? 'true' : 'false' ?>">
                                    <?= e($lName) ?>
                                </button>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <!-- Read-Only Creator Assignment -->
                <div class="ph-studio-qr-dark">
                    <div class="min-w-0 flex-grow-1">
                        <div class="ph-studio-label-dark mb-1">Auto-Embedded Creator Kit (Read-Only)</div>
                        <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                            <span class="ph-assigned-pill">Code: <strong><?= e($creator['coupon_code']) ?></strong></span>
                            <span class="small text-white">@<?= e($creator['handle']) ?></span>
                        </div>
                        <div class="small ph-lime-text text-truncate"><?= e($refLink) ?></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Ad Preview & Download/Share Stage -->
        <div class="col-lg-7">
            <div class="ph-studio-canvas-pane h-100 d-flex flex-column justify-content-between">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <span class="ph-badge-coral-dark fw-bold" id="studioActiveFormatLabel">Instagram Post</span>
                        <span class="ph-badge-lavender-dark" id="studioActiveFormatSpec">1080 × 1080</span>
                        <span class="small ph-text-soft-light">Sample Product Ad Preview</span>
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        <button type="button" class="btn ph-btn-lime-sm" id="studioDownloadBtn">
                            <?= ph_icon('download', 'ph-icon', 14) ?>
                            <span data-copy-label>Download Poster</span>
                        </button>
                        <button type="button" class="btn ph-btn-dark-soft" id="studioCopyLinkBtn">
                            <?= ph_icon('link', 'ph-icon', 14) ?>
                            <span data-copy-label>Copy Referral Link</span>
                        </button>
                        <button type="button" class="btn ph-btn-dark-soft" id="studioShareBtn">
                            <?= ph_icon('share', 'ph-icon', 14) ?>
                            <span data-copy-label>Share</span>
                        </button>
                    </div>
                </div>

                <div class="ph-creative-stage-wrap">
                    <article class="ph-creative-mockup aspect-square var-editorial" id="studioMockupCard">
                        <div class="ph-story-bars" aria-hidden="true">
                            <span></span><span></span><span></span>
                        </div>
                        <div class="ph-creative-media">
                            <img id="studioPreviewImg"
                                 src="../<?= e($campaigns[0]['image']) ?>"
                                 alt="<?= e($campaigns[0]['title']) ?>"
                                 width="720" height="720">
                            <div class="ph-creative-overlay-top">
                                <span class="ph-creative-brand-chip" id="studioPosterTag"></span>
                                <span class="ph-creative-code-pill">
                                    Code: <strong id="studioPreviewCoupon"><?= e($creator['coupon_code']) ?></strong>
                                </span>
                            </div>
                        </div>
                        <div class="ph-creative-poster-band">
                            <h4 class="ph-creative-headline" id="studioPreviewHeadline"></h4>
                            <p class="ph-creative-subline mb-2" id="studioPreviewSubline"></p>
                            <div class="ph-creative-poster-foot">
                                <div class="ph-creative-link-strip flex-grow-1 min-w-0">
                                    <span class="flex-shrink-0 ph-poster-cta-pill" id="studioPosterCta"></span>
                                    <span class="ph-creative-url text-truncate" id="studioPreviewLink"><?= e($shortLink) ?></span>
                                </div>
                                <div id="studioPosterQr" class="ph-poster-qr-mini flex-shrink-0" aria-hidden="true"></div>
                            </div>
                        </div>
                    </article>
                </div>

                <!-- Caption, Hashtags & Campaign Meta -->
                <div class="ph-studio-caption-dark mt-3">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                        <span class="small fw-semibold text-uppercase ph-lime-text" id="studioCaptionMeta">
                            Instagram Post · English
                        </span>
                        <div class="d-flex flex-wrap gap-2">
                            <button type="button" class="btn ph-btn-lime-sm" id="studioCopyCaptionBtn">
                                <?= ph_icon('copy', 'ph-icon', 14) ?>
                                <span data-copy-label>Copy Caption</span>
                            </button>
                            <button type="button" class="btn ph-btn-dark-soft" id="studioCopyTagsBtn">
                                <?= ph_icon('copy', 'ph-icon', 14) ?>
                                <span data-copy-label>Copy Hashtags</span>
                            </button>
                        </div>
                    </div>
                    <p class="small text-white mb-2" id="studioPreviewCaption"></p>
                    <div class="ph-studio-hashtags-row">
                        <span class="ph-studio-hashtags-label">Hashtags:</span>
                        <span class="ph-studio-hashtags-text" id="studioPreviewHashtags"></span>
                    </div>
                    <div class="d-flex flex-wrap gap-3 mt-2 pt-2 border-top border-white border-opacity-10 small ph-text-soft-light">
                        <span><strong>Audience:</strong> <span id="studioCampaignAudience"></span></span>
                        <span><strong>Validity:</strong> <span id="studioCampaignValidity"></span></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="mt-4">
    <?= ph_portal_video_disabled_banner($portalApp) ?>
</div>

<?php require __DIR__ . '/../includes/portal/footer.php';
