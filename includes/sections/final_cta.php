<?php
if (!defined('PH_APP_ENTRY')) {
    http_response_code(403);
    exit('Direct access is not permitted.');
}
?>
<section class="ph-final-cta-section" id="final-cta" data-section="final-cta">
    <div class="container position-relative">
        <div class="text-center mx-auto ph-final-cta-inner" data-reveal="up">
            <span class="ph-cta-eyebrow"><?= e(t($app, 'final_cta.eyebrow')) ?></span>
            <h2 class="ph-cta-title mt-3"><?= e(t($app, 'final_cta.title')) ?></h2>
            <p class="ph-cta-subtitle mt-3 mb-4"><?= e(t($app, 'final_cta.subtitle')) ?></p>
            <div class="d-flex flex-wrap justify-content-center gap-3">
                <a href="register.php" class="btn ph-btn-orange ph-btn-lg ph-magnetic">
                    <span><?= e(t($app, 'final_cta.cta_primary')) ?></span>
                    <?= ph_icon('arrow-right', 'ph-icon', 18) ?>
                </a>
                <a href="#how-it-works" class="btn ph-btn-light-outline ph-btn-lg">
                    <span><?= e(t($app, 'final_cta.cta_secondary')) ?></span>
                </a>
            </div>
        </div>
    </div>
</section>
