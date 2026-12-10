<?php
if (!defined('PH_APP_ENTRY')) {
    http_response_code(403);
    exit('Direct access is not permitted.');
}
$faqIds = $app['config']['faqs'];
?>
<section class="ph-section ph-section-cream" id="faq" data-section="faq">
    <div class="container">
        <div class="row g-4 g-xl-5 align-items-start">
            <div class="col-lg-4">
                <div class="ph-sticky-editorial" data-reveal="up">
                    <span class="ph-section-eyebrow"><?= e(t($app, 'faq.eyebrow')) ?></span>
                    <h2 class="ph-section-title mt-2"><?= e(t($app, 'faq.title')) ?></h2>
                    <p class="ph-section-lead mt-3"><?= e(t($app, 'faq.lead')) ?></p>
                    <div class="mt-4 d-none d-lg-block">
                        <a href="policy.php" class="btn ph-btn-outline">
                            <span><?= e(t($app, 'footer.policies_title')) ?></span>
                            <?= ph_icon('arrow-right', 'ph-icon', 16) ?>
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="accordion ph-faq-accordion" id="phFaqAccordion" data-reveal="up">
                    <?php foreach ($faqIds as $idx => $faqKey): ?>
                        <?php
                        $collapseId = 'faqCollapse_' . $faqKey;
                        $headingId  = 'faqHeading_' . $faqKey;
                        $isFirst    = ($idx === 0);
                        ?>
                        <div class="accordion-item ph-faq-item">
                            <h3 class="accordion-header" id="<?= e($headingId) ?>">
                                <button class="accordion-button ph-faq-btn <?= $isFirst ? '' : 'collapsed' ?>"
                                        type="button"
                                        data-bs-toggle="collapse"
                                        data-bs-target="#<?= e($collapseId) ?>"
                                        aria-expanded="<?= $isFirst ? 'true' : 'false' ?>"
                                        aria-controls="<?= e($collapseId) ?>">
                                    <span><?= e(t($app, 'faq.items.' . $faqKey . '.q')) ?></span>
                                </button>
                            </h3>
                            <div id="<?= e($collapseId) ?>"
                                 class="accordion-collapse collapse <?= $isFirst ? 'show' : '' ?>"
                                 aria-labelledby="<?= e($headingId) ?>"
                                 data-bs-parent="#phFaqAccordion">
                                <div class="accordion-body ph-faq-body">
                                    <?= e(t($app, 'faq.items.' . $faqKey . '.a')) ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>
