<?php
if (!defined('PH_APP_ENTRY')) {
    http_response_code(403);
    exit('Direct access is not permitted.');
}
/**
 * Configurable Testimonials Section (Hidden by default in Phase 1).
 * Only renders when enabled in config/platform.php and items are supplied.
 */
$testCfg = $app['config']['testimonials'];
if (empty($testCfg['enabled']) || empty($testCfg['items'])) {
    return;
}
?>
<section class="ph-section ph-section-lavender" id="testimonials" data-section="testimonials">
    <div class="container">
        <div class="ph-section-head text-center mx-auto" data-reveal="up">
            <span class="ph-eyebrow-light"><?= e(t($app, 'testimonials.eyebrow')) ?></span>
            <h2 class="ph-section-title mt-2"><?= e(t($app, 'testimonials.title')) ?></h2>
        </div>

        <div class="row g-4 mt-4">
            <?php foreach ($testCfg['items'] as $item): ?>
                <div class="col-md-6 col-lg-4">
                    <article class="ph-channel-card h-100">
                        <p class="mb-3"><?= e($item['quote'] ?? '') ?></p>
                        <div class="fw-bold small"><?= e($item['author'] ?? '') ?></div>
                        <div class="small ph-muted-text"><?= e($item['role'] ?? '') ?></div>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
