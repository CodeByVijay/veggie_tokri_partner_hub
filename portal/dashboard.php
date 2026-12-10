<?php
define('PH_APP_ENTRY', true);
require_once __DIR__ . '/../includes/portal/bootstrap.php';
require_once __DIR__ . '/../includes/portal/components.php';

$portalApp = ph_portal_bootstrap('dashboard', 'Creator Dashboard');
$creator = $portalApp['portal']['creator'];
$hasSocial = $creator['instagram'] !== '' || $creator['youtube'] !== '' || $creator['social_details'] !== '';
$onboarding = [
    ['title' => 'Creator account approved', 'done' => true, 'href' => 'profile.php', 'label' => 'View account'],
    ['title' => 'Creator profile saved', 'done' => true, 'href' => 'profile.php', 'label' => 'Review profile'],
    ['title' => 'Add a social link or handle (optional)', 'done' => $hasSocial, 'href' => 'profile.php#profIg', 'label' => 'Edit social details'],
];

require __DIR__ . '/../includes/portal/header.php';
?>
<section class="ph-portal-hero-card mb-4">
    <div class="row g-4 align-items-center">
        <div class="col-lg-8">
            <span class="ph-eyebrow-dark mb-2">
                <?= ph_icon('sparkles', 'ph-icon', 14) ?>
                <span>Welcome back, <?= e($creator['full_name']) ?></span>
            </span>
            <h2 class="h2 fw-bold text-white mt-2 mb-2">Ready to Share Something Fresh Today?</h2>
            <p class="ph-text-soft-light mb-3">Explore sample creative layouts and try different formats and languages in Marketing Studio.</p>
            <a href="marketing-studio.php" class="btn ph-btn-lime">
                <?= ph_icon('wand', 'ph-icon', 16) ?>
                <span>Open Marketing Studio</span>
            </a>
        </div>
        <div class="col-lg-4">
            <div class="p-3 rounded-4" style="background:rgba(255,255,255,0.08); border:1px solid rgba(250,247,255,0.16);">
                <div class="small ph-text-soft-light mb-2">Creator category <strong class="d-block text-white"><?= e($creator['category_label']) ?></strong></div>
                <div class="small ph-text-soft-light mb-2">Membership <strong class="d-block text-white"><?= e($creator['plan_name'] ?? 'No plan assigned') ?></strong></div>
                <a href="profile.php" class="small fw-bold ph-lime-text text-decoration-none">View your profile &rarr;</a>
            </div>
        </div>
    </div>
</section>

<section class="ph-portal-card mb-4">
    <h2 class="h5 fw-bold mb-3">Getting Started Checklist</h2>
    <div class="row g-2">
        <?php foreach ($onboarding as $step): ?>
            <div class="col-md-6">
                <div class="ph-onboard-step h-100">
                    <span class="small fw-bold ph-violet-ink"><?= $step['done'] ? 'Complete' : 'Optional' ?></span>
                    <div class="min-w-0">
                        <div class="ph-onboard-title fw-bold small mb-1"><?= e($step['title']) ?></div>
                        <a href="<?= e($step['href']) ?>" class="small fw-bold ph-violet-ink text-decoration-none"><?= e($step['label']) ?> &rarr;</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<div class="row g-4 mb-4">
    <div class="col-lg-5">
        <section class="ph-portal-card h-100">
            <?= ph_portal_empty_state('ticket', 'Your Sharing Kit', 'Creator codes and referral links are currently unavailable.', 'View Coupons & Links', 'coupons.php') ?>
        </section>
    </div>
    <div class="col-lg-7">
        <section class="ph-portal-card h-100">
            <?= ph_portal_empty_state('megaphone', 'Active Campaigns', 'Campaigns will appear here when approved assets are available.', 'View Campaigns', 'campaigns.php') ?>
        </section>
    </div>
</div>

<section class="mb-4">
    <h2 class="h5 fw-bold mb-3">Your Activity &amp; Earnings</h2>
    <div class="row g-3">
        <?php foreach (['My Earnings' => 'earnings.php', 'Eligible Orders' => 'sales.php', 'Referral Activity' => 'analytics.php'] as $label => $href): ?>
            <div class="col-6 col-md-4">
                <div class="ph-stat-card">
                    <span class="ph-stat-label"><?= e($label) ?></span>
                    <a class="small fw-semibold ph-violet-ink" href="<?= e($href) ?>">Currently unavailable</a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>
<?php require __DIR__ . '/../includes/portal/footer.php'; ?>
