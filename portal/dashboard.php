<?php
define('PH_APP_ENTRY', true);
require_once __DIR__ . '/../includes/portal/bootstrap.php';
require_once __DIR__ . '/../includes/portal/components.php';

$portalApp = ph_portal_bootstrap('dashboard', 'Partner Dashboard');
$creator = $portalApp['portal']['creator'];
$currency = $portalApp['config']['platform']['currency']['symbol'] ?? '₹';
$hasSocial = $creator['instagram'] !== '' || $creator['youtube'] !== '' || $creator['social_details'] !== '';
$assignedCoupon = trim((string) ($creator['coupon_code'] ?? ''));
$couponIsActive = !empty($creator['coupon_is_active']);
$couponStatusKey = (string) ($creator['coupon_status_key'] ?? 'none');
$assignedLink = trim((string) ($creator['referral_link'] ?? ''));
$shareMsg = ph_portal_build_share_message($creator, $currency, (string) ($portalApp['config']['platform']['name'] ?? 'Apni Tokri'));
$waHref = $shareMsg !== '' ? ('https://wa.me/?text=' . rawurlencode($shareMsg)) : '';
$membershipName = trim((string) ($creator['plan_name'] ?? '')) !== '' ? $creator['plan_name'] : 'Basic Plan (Free)';
$salesSummary = $creator['sales_summary'] ?? ['total_orders' => 0, 'delivered_orders' => 0];
$recentOrders = ph_portal_attributed_orders(ph_database(), (string) $creator['id'], 5);
$finSummary = ph_portal_financial_summary(ph_database(), (string) $creator['id']);
$relSchedule = ph_portal_release_schedule(ph_database(), (string) $creator['id']);

$onboarding = [
    ['title' => 'Partner application approved', 'done' => true, 'href' => 'profile.php', 'label' => 'View account'],
    ['title' => 'Partner profile saved', 'done' => true, 'href' => 'profile.php', 'label' => 'Review profile'],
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
            <h2 class="h2 fw-bold text-white mt-2 mb-2">Share Your Way with <?= e($portalApp['config']['platform']['name']) ?></h2>
            <p class="ph-text-soft-light mb-3">Create your own Reels, Stories, posts, and messages, and share your personal coupon and referral link with your audience.</p>
            <div class="d-flex flex-wrap gap-2">
                <a href="coupons.php" class="btn ph-btn-lime">
                    <?= ph_icon('ticket', 'ph-icon', 16) ?>
                    <span>My Coupon</span>
                </a>
                <a href="referral-link.php" class="btn ph-btn-dark-ghost">
                    <?= ph_icon('link', 'ph-icon', 16) ?>
                    <span>Referral Link</span>
                </a>
                <?php if ($shareMsg !== ''): ?>
                    <a href="<?= e($waHref) ?>" target="_blank" rel="noopener" class="btn ph-btn-dark-ghost">
                        <span>Share on WhatsApp</span>
                    </a>
                <?php endif; ?>
                <a href="help.php" class="btn ph-btn-dark-ghost">
                    <span>Need Help?</span>
                </a>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="p-3 rounded-4" style="background:rgba(255,255,255,0.08); border:1px solid rgba(250,247,255,0.16);">
                <div class="small ph-text-soft-light mb-2">Account Status <strong class="d-block text-white"><?= e(ucfirst($creator['status'])) ?></strong></div>
                <div class="small ph-text-soft-light mb-2">Membership <strong class="d-block text-white"><?= e($membershipName) ?></strong></div>
                <div class="small ph-text-soft-light mb-2">Partner Category <strong class="d-block text-white"><?= e($creator['category_label']) ?></strong></div>
                <a href="profile.php" class="small fw-bold ph-lime-text text-decoration-none">Manage profile &rarr;</a>
            </div>
        </div>
    </div>
</section>

<!-- Zero-State MVP Overview Metrics -->
<section class="mb-4">
    <h2 class="h5 fw-bold mb-3">Performance Overview</h2>
    <div class="row g-3">
        <div class="col-6 col-xl-3">
            <div class="ph-stat-card h-100">
                <span class="ph-stat-label">Total Referred Orders</span>
                <div class="ph-stat-value"><?= (int) ($salesSummary['total_orders'] ?? 0) ?></div>
                <span class="small ph-muted-text"><?= (int) ($salesSummary['total_orders'] ?? 0) > 0 ? 'Attributed via coupon or link' : 'No orders recorded yet' ?></span>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="ph-stat-card h-100">
                <span class="ph-stat-label">Successful Referrals</span>
                <div class="ph-stat-value"><?= (int) ($salesSummary['delivered_orders'] ?? 0) ?></div>
                <span class="small ph-muted-text">Delivered attributed orders</span>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="ph-stat-card h-100">
                <span class="ph-stat-label">Pending &amp; Hold Release</span>
                <div class="ph-stat-value"><?= e($currency) ?><?= e(ph_paise_to_inr((int) $finSummary['pending_paise'] + (int) $finSummary['on_hold_paise'])) ?></div>
                <span class="small ph-muted-text">
                    <?php if (!empty($relSchedule['next_release'])): ?>
                        Next release: <?= e($currency) ?><?= e(ph_paise_to_inr((int) $relSchedule['next_release']['amount_paise'])) ?> (<?= e((string) $relSchedule['next_release']['release_ist']) ?>)
                    <?php else: ?>
                        Awaiting delivery or holding period
                    <?php endif; ?>
                </span>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="ph-stat-card h-100">
                <span class="ph-stat-label">Available for Withdrawal</span>
                <div class="ph-stat-value"><?= e($currency) ?><?= e(ph_paise_to_inr((int) $finSummary['available_paise'])) ?></div>
                <span class="small ph-muted-text"><a href="earnings.php" class="ph-violet-ink text-decoration-none fw-semibold">Release schedule &amp; earnings &rarr;</a></span>
            </div>
        </div>
    </div>
</section>

<!-- Personal Coupon & Referral Link Cards -->
<div class="row g-4 mb-4">
    <div class="col-lg-6">
        <section class="ph-portal-card h-100">
            <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
                <h2 class="h5 fw-bold mb-0">Personal Coupon</h2>
                <a href="coupons.php" class="small fw-bold ph-violet-ink text-decoration-none">Details &rarr;</a>
            </div>
            <?php if ($assignedCoupon !== '' && $couponIsActive): ?>
                <div class="p-3 rounded-4 border bg-light mb-3 d-flex align-items-center justify-content-between gap-2">
                    <span class="fw-bold fs-5"><?= e($assignedCoupon) ?></span>
                    <button type="button" class="btn ph-btn-violet btn-sm" data-copy-text="<?= e($assignedCoupon) ?>" data-copy-success="Coupon code copied">
                        <?= ph_icon('copy', 'ph-icon', 14) ?>
                        <span>Copy</span>
                    </button>
                </div>
            <?php elseif ($assignedCoupon !== ''): ?>
                <div class="p-3 rounded-4 border bg-light mb-2 d-flex align-items-center justify-content-between gap-2">
                    <span class="fw-bold fs-5"><?= e($assignedCoupon) ?></span>
                    <span class="ph-badge-lavender-light"><?= e($couponStatusKey === 'expired' ? 'Expired' : ($couponStatusKey === 'limit_reached' ? 'Limit Reached' : 'Activation Pending')) ?></span>
                </div>
                <p class="small ph-muted-text mb-0">This coupon is not currently active for checkout.</p>
            <?php else: ?>
                <?= ph_portal_empty_state('ticket', 'Coupon not assigned yet', 'Your personal coupon code will appear here once assigned to your account.', 'Open My Coupon', 'coupons.php') ?>
            <?php endif; ?>
        </section>
    </div>

    <div class="col-lg-6">
        <section class="ph-portal-card h-100">
            <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
                <h2 class="h5 fw-bold mb-0">Personal Referral Link</h2>
                <a href="referral-link.php" class="small fw-bold ph-violet-ink text-decoration-none">Details &rarr;</a>
            </div>
            <?php if ($assignedLink !== ''): ?>
                <div class="p-3 rounded-4 border bg-light mb-3 d-flex align-items-center justify-content-between gap-2">
                    <span class="small fw-semibold text-truncate"><?= e($assignedLink) ?></span>
                    <button type="button" class="btn ph-btn-violet btn-sm flex-shrink-0" data-copy-text="<?= e($assignedLink) ?>" data-copy-success="Referral link copied">
                        <?= ph_icon('copy', 'ph-icon', 14) ?>
                        <span>Copy</span>
                    </button>
                </div>
            <?php else: ?>
                <?= ph_portal_empty_state('link', 'Referral link not assigned yet', 'Your unique referral URL will appear here once assigned to your account.', 'Open Referral Link', 'referral-link.php') ?>
            <?php endif; ?>
        </section>
    </div>
</div>

<!-- Recent Sales & Getting Started -->
<div class="row g-4 mb-4">
    <div class="col-lg-6">
        <section class="ph-portal-card h-100">
            <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
                <h2 class="h5 fw-bold mb-0">Recent Sales</h2>
                <a href="sales.php" class="small fw-bold ph-violet-ink text-decoration-none">View all &rarr;</a>
            </div>
            <?php if ($recentOrders !== []): ?>
                <div class="table-responsive">
                    <table class="table table-sm align-middle mb-0">
                        <thead>
                            <tr class="small ph-muted-text">
                                <th>Order #</th>
                                <th>Source</th>
                                <th>Net Sales</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody class="small">
                            <?php foreach ($recentOrders as $ord): ?>
                                <tr>
                                    <td class="fw-semibold"><?= e((string) $ord['order_number']) ?></td>
                                    <td><?= e(ucfirst((string) $ord['attribution_source'])) ?></td>
                                    <td><?= e($currency) ?><?= e(ph_paise_to_inr((int) ($ord['net_product_sales_paise'] ?? 0))) ?></td>
                                    <td><?= e(ucfirst((string) $ord['order_status'])) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <?= ph_portal_empty_state('shopping-bag', 'No referred sales yet', 'Eligible orders attributed to your coupon or referral link will appear here.', 'Go to My Sales', 'sales.php') ?>
            <?php endif; ?>
        </section>
    </div>

    <div class="col-lg-6">
        <section class="ph-portal-card h-100">
            <h2 class="h5 fw-bold mb-3">Getting Started &amp; Quick Sharing</h2>
            <div class="d-flex flex-column gap-2 mb-3">
                <?php foreach ($onboarding as $step): ?>
                    <div class="ph-onboard-step">
                        <span class="small fw-bold ph-violet-ink"><?= $step['done'] ? 'Complete' : 'Optional' ?></span>
                        <div class="min-w-0">
                            <div class="ph-onboard-title fw-bold small mb-1"><?= e($step['title']) ?></div>
                            <a href="<?= e($step['href']) ?>" class="small fw-bold ph-violet-ink text-decoration-none"><?= e($step['label']) ?> &rarr;</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <p class="small ph-muted-text mb-0">
                Create authentic posts on Instagram Reels, Stories, Facebook, WhatsApp, or YouTube Shorts and include your assigned coupon or referral link once active.
            </p>
        </section>
    </div>
</div>

<!-- Upcoming Features Announcement -->
<section class="ph-portal-card" style="background: linear-gradient(135deg, rgba(117, 69, 255, 0.06), rgba(213, 250, 98, 0.12));">
    <div class="d-flex align-items-start gap-3">
        <span class="ph-ledger-icon flex-shrink-0"><?= ph_icon('sparkles', 'ph-icon', 18) ?></span>
        <div>
            <h2 class="h6 fw-bold mb-1">More opportunities are on the way</h2>
            <p class="small ph-muted-text mb-0">
                Stay tuned for future updates including ready-to-share creative tools, campaign packs, and additional membership options.
            </p>
        </div>
    </div>
</section>
<?php require __DIR__ . '/../includes/portal/footer.php'; ?>
