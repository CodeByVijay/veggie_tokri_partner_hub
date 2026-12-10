<?php
define('PH_APP_ENTRY', true);
require_once __DIR__ . '/../includes/portal/bootstrap.php';
require_once __DIR__ . '/../includes/portal/components.php';

$portalApp = ph_portal_bootstrap('campaigns', 'Active Campaigns', 'Discover approved product, seasonal, and quick-meal sharing opportunities');
$portal    = $portalApp['portal'];
$campaigns = $portal['campaigns'];
$cats      = $portal['studio_categories'];

require __DIR__ . '/../includes/portal/header.php';
?>

<div class="mb-4">
    <?= ph_portal_demo_notice('Campaigns shown here are demonstration campaign briefs. Opening any campaign in Marketing Studio automatically embeds your assigned coupon and link.') ?>
</div>

<div class="row g-4">
    <?php foreach ($campaigns as $camp): ?>
        <?php
        $statusLabel = ucfirst($camp['status']);
        $badgeClass = $camp['status'] === 'featured' ? 'ph-badge-lime-ink' : ($camp['status'] === 'upcoming' ? 'ph-badge-coral-light' : 'ph-badge-lavender-light');
        ?>
        <div class="col-md-6 col-xl-4">
            <article class="ph-portal-card p-0 overflow-hidden h-100 d-flex flex-column">
                <img src="../<?= e($camp['image']) ?>" alt="<?= e($camp['title']) ?>" class="ph-campaign-card-img" loading="lazy">
                <div class="p-3 p-md-4 d-flex flex-column flex-grow-1">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                        <span class="<?= e($badgeClass) ?>"><?= e($statusLabel) ?></span>
                        <span class="small ph-muted-text"><?= e($camp['validity']) ?></span>
                    </div>
                    <h2 class="h5 fw-bold mb-2"><?= e($camp['title']) ?></h2>
                    <p class="small ph-muted-text mb-2"><?= e($camp['objective']) ?></p>
                    <div class="small mb-3">
                        <strong>Best for:</strong> <span class="ph-muted-text"><?= e($camp['audience']) ?></span>
                    </div>
                    <div class="d-flex flex-wrap gap-1 mb-3">
                        <?php foreach ($camp['categories'] as $cKey): ?>
                            <?php if (isset($cats[$cKey])): ?>
                                <span class="ph-badge-lavender-light"><?= e($cats[$cKey]) ?></span>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                    <div class="mt-auto pt-2 border-top d-flex gap-2">
                        <a href="marketing-studio.php?campaign=<?= e($camp['id']) ?>" class="btn ph-btn-violet w-100">
                            <?= ph_icon('wand', 'ph-icon', 15) ?>
                            <span>Open in Marketing Studio</span>
                        </a>
                    </div>
                </div>
            </article>
        </div>
    <?php endforeach; ?>
</div>

<?php require __DIR__ . '/../includes/portal/footer.php';
