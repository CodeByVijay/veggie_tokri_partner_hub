<?php
define('PH_APP_ENTRY', true);
require_once __DIR__ . '/../includes/portal/bootstrap.php';
require_once __DIR__ . '/../includes/portal/components.php';

$portalApp  = ph_portal_bootstrap('rewards', 'Rewards & Challenges', 'Configurable milestone challenges and recognition badges');
$challenges = $portalApp['portal']['challenges'];

require __DIR__ . '/../includes/portal/header.php';
?>

<div class="mb-4">
    <?= ph_portal_demo_notice('Challenges shown below are configurable preview milestones. No fabricated reward amounts or artificial progress are displayed.') ?>
</div>

<div class="row g-4 mb-4">
    <?php foreach ($challenges as $ch): ?>
        <?php
        $pct = (int) round(($ch['progress'] / max(1, $ch['target'])) * 100);
        $isUpcoming = ($ch['status'] === 'upcoming');
        ?>
        <div class="col-md-6 col-xl-4">
            <article class="ph-portal-card h-100 d-flex flex-column">
                <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                    <span class="ph-badge-lavender-light"><?= e($ch['category']) ?></span>
                    <span class="<?= $isUpcoming ? 'ph-badge-coral-light' : 'ph-badge-lime-ink' ?>">
                        <?= e($isUpcoming ? 'Upcoming' : 'Available') ?>
                    </span>
                </div>
                <h2 class="h5 fw-bold mb-2"><?= e($ch['title']) ?></h2>
                <p class="small ph-muted-text mb-3 flex-grow-1"><?= e($ch['desc']) ?></p>
                <div class="d-flex justify-content-between small fw-bold mb-1">
                    <span>Progress</span>
                    <span><?= e($ch['progress']) ?> / <?= e($ch['target']) ?></span>
                </div>
                <div class="progress mb-3" style="height:8px; background:var(--ph-lavender-tint);">
                    <div class="progress-bar" role="progressbar" style="width:<?= e($pct) ?>%; background:var(--ph-violet);"></div>
                </div>
                <?php if (!$isUpcoming): ?>
                    <a href="marketing-studio.php" class="btn ph-btn-outline btn-sm w-100">Go to Marketing Studio</a>
                <?php else: ?>
                    <button type="button" class="btn ph-btn-outline btn-sm w-100" disabled>Opens Soon (Configurable)</button>
                <?php endif; ?>
            </article>
        </div>
    <?php endforeach; ?>
</div>

<section class="ph-portal-card">
    <h2 class="h5 fw-bold mb-3">Completed Challenges &amp; Eligibility</h2>
    <?= ph_portal_empty_state(
        'award',
        'No completed challenges yet',
        'Challenge milestones and recognition badges are managed centrally by the platform and unlock as verified sharing milestones are met.',
        'Browse Active Campaigns',
        'campaigns.php'
    ) ?>
</section>

<?php require __DIR__ . '/../includes/portal/footer.php';
