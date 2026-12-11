<?php
define('PH_APP_ENTRY', true);
require_once __DIR__ . '/../includes/portal/bootstrap.php';
require_once __DIR__ . '/../includes/portal/components.php';

$portalApp = ph_portal_bootstrap('coupons', 'My Coupon', 'Your assigned promotional coupon code and usage conditions');
$creator = $portalApp['portal']['creator'];
$assignedCoupon = trim((string) ($creator['coupon_code'] ?? ''));

require __DIR__ . '/../includes/portal/header.php';
?>

<div class="row g-4">
    <div class="col-lg-7">
        <section class="ph-portal-card h-100">
            <h2 class="h5 fw-bold mb-3">Assigned Promotional Coupon</h2>
            <?php if ($assignedCoupon !== ''): ?>
                <div class="p-4 rounded-4 border bg-light mb-3 text-center">
                    <div class="small ph-muted-text mb-1">Personal Coupon Code</div>
                    <div class="display-6 fw-bold mb-2"><?= e($assignedCoupon) ?></div>
                    <span class="ph-badge-lime-ink">Active</span>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <button type="button" class="btn ph-btn-violet btn-sm" data-copy-text="<?= e($assignedCoupon) ?>">
                        <?= ph_icon('copy', 'ph-icon', 15) ?>
                        <span>Copy Coupon Code</span>
                    </button>
                </div>
            <?php else: ?>
                <?= ph_portal_empty_state(
                    'ticket',
                    'Coupon code not assigned yet',
                    'Your personal promotional coupon will appear here once coupon assignment is activated for your account.'
                ) ?>
            <?php endif; ?>
        </section>
    </div>

    <div class="col-lg-5">
        <section class="ph-portal-card h-100">
            <h2 class="h5 fw-bold mb-3">Coupon Conditions &amp; Availability</h2>
            <ul class="small ph-muted-text mb-0 ps-3 d-flex flex-column gap-2">
                <li>Coupon codes are assigned centrally and cannot be edited by partners.</li>
                <li>Share your coupon in your own Reels, Stories, WhatsApp messages, and posts once assigned.</li>
                <li>Only eligible, delivered, non-cancelled orders using your valid coupon qualify for attribution.</li>
            </ul>
        </section>
    </div>
</div>

<?php require __DIR__ . '/../includes/portal/footer.php'; ?>
