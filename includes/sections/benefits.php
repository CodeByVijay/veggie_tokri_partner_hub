<?php
if (!defined('PH_APP_ENTRY')) {
    http_response_code(403);
    exit('Direct access is not permitted.');
}
$benefits = $app['config']['benefits'];
?>
<section class="ph-section ph-section-white" id="benefits" data-section="benefits">
    <div class="container">
        <div class="ph-section-head text-center mx-auto" data-reveal="up">
            <span class="ph-eyebrow-light"><?= e(t($app, 'benefits.eyebrow')) ?></span>
            <h2 class="ph-section-title mt-2"><?= e(t($app, 'benefits.title')) ?></h2>
            <p class="ph-section-lead mt-3"><?= e(t($app, 'benefits.lead')) ?></p>
        </div>

        <div class="ph-bento-grid mt-4 mt-md-5" data-stagger-group>
            <?php
            $primaryBenefits = ['free_to_join', 'personal_coupon', 'unique_link', 'original_content'];
            $secondaryItems = [];
            foreach ($benefits as $benefit):
                $bId = $benefit['id'];
                if (!in_array($bId, $primaryBenefits, true)) {
                    $secondaryItems[] = $benefit;
                    continue;
                }
                $sizeClass = 'bento-' . $benefit['size'];
                $variantClass = '';
                if ($bId === 'free_to_join') {
                    $variantClass = 'is-bento-midnight';
                } elseif ($bId === 'personal_coupon') {
                    $variantClass = 'is-bento-violet';
                } elseif ($bId === 'original_content') {
                    $variantClass = 'is-bento-lavender';
                }
                ?>
                <article class="ph-bento-card <?= e($sizeClass) ?> <?= e($variantClass) ?>" data-stagger-item>
                    <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
                        <span class="ph-bento-icon flex-shrink-0">
                            <?= ph_icon($benefit['icon'], 'ph-icon', 20) ?>
                        </span>
                        <span class="ph-bento-tag">
                            <?= e(t($app, 'benefits.items.' . $bId . '.tag')) ?>
                        </span>
                    </div>

                    <h3 class="ph-bento-title">
                        <?= e(t($app, 'benefits.items.' . $bId . '.title')) ?>
                    </h3>
                    <p class="ph-bento-desc mb-0">
                        <?= e(t($app, 'benefits.items.' . $bId . '.desc')) ?>
                    </p>

                    <?php if ($bId === 'free_to_join'): ?>
                        <div class="ph-bento-widget">
                            <div class="ph-bento-snippet justify-content-between">
                                <span class="small fw-bold text-white">Zero Registration Fee</span>
                                <span class="ph-badge-lime-ink flex-shrink-0">₹0</span>
                            </div>
                        </div>
                    <?php elseif ($bId === 'personal_coupon'): ?>
                        <div class="ph-bento-widget">
                            <div class="ph-bento-snippet justify-content-between">
                                <span class="small fw-semibold text-white">Personal Partner Code</span>
                                <span class="ph-badge-lime-ink flex-shrink-0">Ready to Share</span>
                            </div>
                        </div>
                    <?php elseif ($bId === 'unique_link'): ?>
                        <div class="ph-bento-widget">
                            <div class="ph-bento-snippet justify-content-between">
                                <span class="small ph-muted-text fw-semibold">Your Referral Link</span>
                                <span class="ph-badge-lavender-light flex-shrink-0">Tracked</span>
                            </div>
                        </div>
                    <?php elseif ($bId === 'original_content'): ?>
                        <div class="ph-bento-widget">
                            <div class="ph-bento-mini-gallery" aria-hidden="true">
                                <img src="assets/images/studio-veggie-box.webp" alt="" width="120" height="120" loading="lazy">
                                <img src="assets/images/studio-stirfry-kit.webp" alt="" width="120" height="120" loading="lazy">
                                <img src="assets/images/studio-curry-prep.webp" alt="" width="120" height="120" loading="lazy">
                            </div>
                        </div>
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>

            <div class="collapse ph-mobile-extra-benefits" id="phBenefitsMore">
                <?php foreach ($secondaryItems as $benefit): ?>
                    <?php
                    $bId       = $benefit['id'];
                    $sizeClass = 'bento-' . $benefit['size'];
                    ?>
                    <article class="ph-bento-card <?= e($sizeClass) ?>" data-stagger-item>
                        <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
                            <span class="ph-bento-icon flex-shrink-0">
                                <?= ph_icon($benefit['icon'], 'ph-icon', 20) ?>
                            </span>
                            <span class="ph-bento-tag">
                                <?= e(t($app, 'benefits.items.' . $bId . '.tag')) ?>
                            </span>
                        </div>
                        <h3 class="ph-bento-title">
                            <?= e(t($app, 'benefits.items.' . $bId . '.title')) ?>
                        </h3>
                        <p class="ph-bento-desc mb-0">
                            <?= e(t($app, 'benefits.items.' . $bId . '.desc')) ?>
                        </p>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="text-center mt-3 d-md-none">
            <button type="button"
                    class="btn ph-btn-outline btn-sm"
                    data-bs-toggle="collapse"
                    data-bs-target="#phBenefitsMore"
                    aria-expanded="false"
                    aria-controls="phBenefitsMore">
                <span>See More Partner Benefits</span>
                <?= ph_icon('chevron-down', 'ph-icon ms-1', 15) ?>
            </button>
        </div>
    </div>
</section>
