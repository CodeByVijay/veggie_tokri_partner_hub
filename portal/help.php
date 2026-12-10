<?php
define('PH_APP_ENTRY', true);
require_once __DIR__ . '/../includes/portal/bootstrap.php';
require_once __DIR__ . '/../includes/portal/components.php';

$portalApp = ph_portal_bootstrap('help', 'Help & Support', 'Guides for your creator account and workspace');
$guides = $portalApp['strings']['help_guides'];

require __DIR__ . '/../includes/portal/header.php';
?>
<div class="row g-4 mb-4">
    <?php foreach ($guides as $guide): ?>
        <div class="col-md-6" id="<?= e($guide['id']) ?>">
            <section class="ph-portal-card h-100">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <span class="ph-ledger-icon flex-shrink-0"><?= ph_icon($guide['icon'], 'ph-icon', 18) ?></span>
                    <h2 class="h5 fw-bold mb-0"><?= e($guide['title']) ?></h2>
                </div>
                <ul class="small ph-muted-text mb-0 ps-3 d-flex flex-column gap-2">
                    <?php foreach ($guide['items'] as $line): ?>
                        <li><?= e($line) ?></li>
                    <?php endforeach; ?>
                </ul>
            </section>
        </div>
    <?php endforeach; ?>
</div>

<section class="ph-portal-card">
    <h2 class="h5 fw-bold mb-2">Creator Support</h2>
    <p class="small ph-muted-text mb-3">Support requests are currently unavailable through the portal.</p>
    <a href="../policy.php" class="btn ph-btn-outline btn-sm">Read Program Policies &rarr;</a>
</section>
<?php require __DIR__ . '/../includes/portal/footer.php'; ?>
