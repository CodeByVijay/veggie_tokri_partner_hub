<?php
define('PH_APP_ENTRY', true);
require_once __DIR__ . '/../includes/portal/bootstrap.php';
require_once __DIR__ . '/../includes/portal/components.php';

$portalApp = ph_portal_bootstrap('dashboard', 'Creator Dashboard', 'Discover → Create → Share → Grow');
$portal    = $portalApp['portal'];
$creator   = $portal['creator'];
$zero      = $portal['zero_metrics'];
$domain    = $portalApp['config']['platform']['domain_placeholder'];
$refLink   = 'https://' . $domain . '/r/' . $creator['referral_slug'];

require __DIR__ . '/../includes/portal/header.php';
?>

<!-- Priority Welcome + Quick Marketing Studio Launch -->
<section class="ph-portal-hero-card mb-4">
    <div class="row g-4 align-items-center">
        <div class="col-lg-8">
            <span class="ph-eyebrow-dark mb-2">
                <?= ph_icon('sparkles', 'ph-icon', 14) ?>
                <span>Welcome back, <?= e($creator['name']) ?></span>
            </span>
            <h2 class="h2 fw-bold text-white mt-2 mb-2">
                Ready to Share Something Fresh Today?
            </h2>
            <p class="ph-text-soft-light mb-3" style="max-width: 600px;">
                Pick a ready-made campaign in Marketing Studio, choose your format and language, and download or share with your personal code already included — no design experience needed.
            </p>
            <div class="d-flex flex-wrap gap-2">
                <a href="marketing-studio.php" class="btn ph-btn-lime">
                    <?= ph_icon('wand', 'ph-icon', 16) ?>
                    <span>Create in Marketing Studio</span>
                </a>
                <a href="campaigns.php" class="btn ph-btn-dark-ghost">
                    <span>Browse Campaigns</span>
                </a>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="p-3 rounded-4" style="background:rgba(255,255,255,0.08); border:1px solid rgba(250,247,255,0.16);">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="small fw-bold ph-lime-text">Profile Completion</span>
                    <span class="small fw-bold text-white"><?= e($creator['profile_completion']) ?>%</span>
                </div>
                <div class="progress mb-2" style="height:8px; background:rgba(255,255,255,0.14);">
                    <div class="progress-bar" role="progressbar" style="width:<?= e($creator['profile_completion']) ?>%; background:var(--ph-lime);" aria-valuenow="<?= e($creator['profile_completion']) ?>" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
                <div class="small ph-text-soft-light mb-2">Tier: <strong class="text-white"><?= e($creator['plan_label']) ?></strong></div>
                <a href="profile.php" class="small fw-bold ph-lime-text text-decoration-none d-inline-flex align-items-center gap-1">
                    <span>Complete your profile</span>
                    <?= ph_icon('arrow-right', 'ph-icon', 14) ?>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Dismissible 6-Step Creator Onboarding Checklist -->
<div class="mb-3 d-flex justify-content-end">
    <button type="button" class="btn ph-btn-soft-sm d-none" id="phRestoreOnboardingBtn">
        <?= ph_icon('list-checks', 'ph-icon', 15) ?>
        <span>Show Onboarding Checklist</span>
    </button>
</div>

<section class="ph-portal-card mb-4" id="phOnboardingCard">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <div>
            <span class="ph-badge-lavender-light mb-1">First-Time Creator Guide</span>
            <h2 class="h5 fw-bold mb-0">Getting Started Checklist</h2>
        </div>
        <div class="d-flex align-items-center gap-3">
            <span class="small fw-bold ph-violet-ink" id="phOnboardProgressText">0 of 6 completed</span>
            <button type="button" class="btn ph-btn-outline btn-sm" id="phDismissOnboardingBtn">Dismiss</button>
        </div>
    </div>
    <div class="progress mb-3" style="height:7px; background:var(--ph-lavender-tint);">
        <div class="progress-bar" id="phOnboardProgressBar" role="progressbar" style="width:0%; background:var(--ph-violet);"></div>
    </div>
    <div class="row g-2">
        <?php foreach ($portal['onboarding_steps'] as $step): ?>
            <div class="col-md-6">
                <div class="ph-onboard-step h-100">
                    <input class="form-check-input flex-shrink-0"
                           type="checkbox"
                           id="onboard_<?= e($step['id']) ?>"
                           data-onboard-check="<?= e($step['id']) ?>">
                    <div class="min-w-0 flex-grow-1">
                        <label for="onboard_<?= e($step['id']) ?>" class="ph-onboard-title fw-bold small d-block mb-1">
                            <?= e($step['title']) ?>
                        </label>
                        <p class="small ph-muted-text mb-1"><?= e($step['desc']) ?></p>
                        <a href="<?= e($step['href']) ?>" class="small fw-bold ph-violet-ink text-decoration-none">
                            <?= e($step['cta']) ?> &rarr;
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- Assigned Promotional Kit & Active Campaigns -->
<div class="row g-4 mb-4">
    <div class="col-lg-5">
        <section class="ph-portal-card h-100">
            <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
                <h2 class="h5 fw-bold mb-0">Your Sharing Kit</h2>
                <span class="ph-badge-lavender-light">Read-Only Demo</span>
            </div>
            <div class="ph-read-only-box mb-3">
                <div class="small ph-muted-text fw-semibold">Assigned Coupon Code</div>
                <div class="d-flex align-items-center justify-content-between gap-2 mt-1">
                    <span class="ph-coupon-code-light fs-5"><?= e($creator['coupon_code']) ?></span>
                    <button type="button" class="btn ph-btn-soft-sm" data-copy-value="<?= e($creator['coupon_code']) ?>">
                        <?= ph_icon('copy', 'ph-icon', 14) ?>
                        <span data-copy-label>Copy Code</span>
                    </button>
                </div>
                <div class="small ph-muted-text mt-2"><?= e($creator['coupon_offer']) ?></div>
            </div>

            <div class="ph-read-only-box mb-3">
                <div class="small ph-muted-text fw-semibold">Personal Referral Link</div>
                <div class="d-flex align-items-center justify-content-between gap-2 mt-1">
                    <span class="small fw-bold ph-violet-ink text-truncate"><?= e($refLink) ?></span>
                    <button type="button" class="btn ph-btn-soft-sm flex-shrink-0" data-copy-value="<?= e($refLink) ?>">
                        <?= ph_icon('link', 'ph-icon', 14) ?>
                        <span data-copy-label>Copy Link</span>
                    </button>
                </div>
            </div>

            <a href="coupons.php" class="btn ph-btn-outline w-100">
                <span>View Full Coupon &amp; QR Pass</span>
                <?= ph_icon('arrow-right', 'ph-icon', 15) ?>
            </a>
        </section>
    </div>

    <div class="col-lg-7">
        <section class="ph-portal-card h-100">
            <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
                <h2 class="h5 fw-bold mb-0">Active Campaigns Ready to Share</h2>
                <a href="campaigns.php" class="small fw-bold ph-violet-ink text-decoration-none">See all &rarr;</a>
            </div>
            <div class="row g-3">
                <?php foreach (array_slice($portal['campaigns'], 0, 2) as $camp): ?>
                    <div class="col-sm-6">
                        <article class="border rounded-4 overflow-hidden h-100 d-flex flex-column bg-white">
                            <img src="../<?= e($camp['image']) ?>" alt="<?= e($camp['title']) ?>" class="ph-campaign-card-img" loading="lazy">
                            <div class="p-3 d-flex flex-column flex-grow-1">
                                <span class="ph-badge-lavender-light align-self-start mb-2"><?= e($camp['content']['en']['tag']) ?></span>
                                <h3 class="h6 fw-bold mb-1"><?= e($camp['title']) ?></h3>
                                <p class="small ph-muted-text mb-3 flex-grow-1"><?= e($camp['objective']) ?></p>
                                <a href="marketing-studio.php?campaign=<?= e($camp['id']) ?>" class="btn ph-btn-violet btn-sm w-100">
                                    <span>Open in Studio</span>
                                </a>
                            </div>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    </div>
</div>

<!-- Zero-State Performance Summary (No Fabricated Figures) -->
<section class="mb-4">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <div>
            <h2 class="h5 fw-bold mb-0">Your Activity &amp; Earnings Summary</h2>
            <p class="small ph-muted-text mb-0">New creator zero-state: real numbers appear only after live tracking begins.</p>
        </div>
        <a href="earnings.php" class="small fw-bold ph-violet-ink text-decoration-none">Earnings details &rarr;</a>
    </div>
    <div class="row g-3">
        <div class="col-6 col-md-4">
            <div class="ph-stat-card is-dark">
                <span class="ph-stat-label">Actual Earnings</span>
                <strong class="ph-stat-value">₹<?= e(number_format($zero['earnings_total'], 2)) ?></strong>
                <span class="small ph-text-soft-light">Pending &amp; Available</span>
            </div>
        </div>
        <div class="col-6 col-md-4">
            <div class="ph-stat-card">
                <span class="ph-stat-label">Eligible Orders</span>
                <strong class="ph-stat-value"><?= e($zero['orders_count']) ?></strong>
                <span class="small ph-muted-text">Delivered attributed orders</span>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="ph-stat-card">
                <span class="ph-stat-label">Referral Clicks</span>
                <strong class="ph-stat-value"><?= e($zero['clicks_count']) ?></strong>
                <span class="small ph-muted-text">Link visits tracked</span>
            </div>
        </div>
    </div>
</section>

<!-- Notifications & Next Steps -->
<div class="row g-4">
    <div class="col-lg-6">
        <section class="ph-portal-card h-100">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h2 class="h5 fw-bold mb-0">Recent Notifications (Demo)</h2>
                <a href="notifications.php" class="small fw-bold ph-violet-ink text-decoration-none">View all</a>
            </div>
            <div class="d-flex flex-column gap-2">
                <?php foreach (array_slice($portal['notifications'], 0, 3) as $nf): ?>
                    <a href="<?= e($nf['href']) ?>" class="p-3 rounded-3 border text-decoration-none text-reset bg-light">
                        <div class="d-flex justify-content-between gap-2">
                            <strong class="small"><?= e($nf['title']) ?></strong>
                            <span class="small ph-muted-text flex-shrink-0"><?= e($nf['time']) ?></span>
                        </div>
                        <div class="small ph-muted-text mt-1"><?= e($nf['body']) ?></div>
                    </a>
                <?php endforeach; ?>
            </div>
        </section>
    </div>

    <div class="col-lg-6">
        <section class="ph-portal-card h-100">
            <h2 class="h5 fw-bold mb-3">Helpful Next Steps</h2>
            <?= ph_portal_empty_state(
                'share',
                'No attributed orders yet — start with one share',
                'Download a ready-to-share poster in Marketing Studio or grab a friendly WhatsApp message in AI Marketing Tools.',
                'Open Marketing Studio',
                'marketing-studio.php'
            ) ?>
        </section>
    </div>
</div>

<?php require __DIR__ . '/../includes/portal/footer.php';
