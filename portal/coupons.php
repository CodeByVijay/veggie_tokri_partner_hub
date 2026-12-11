<?php
define('PH_APP_ENTRY', true);
require_once __DIR__ . '/../includes/portal/bootstrap.php';
require_once __DIR__ . '/../includes/portal/components.php';

$portalApp = ph_portal_bootstrap('coupons', 'My Coupon', 'Your assigned promotional coupon code and usage conditions');
$creator = $portalApp['portal']['creator'];
$currency = $portalApp['config']['platform']['currency']['symbol'] ?? '₹';
$assignedCoupon = trim((string) ($creator['coupon_code'] ?? ''));
$couponIsActive = !empty($creator['coupon_is_active']);
$details = is_array($creator['coupon_details'] ?? null) ? $creator['coupon_details'] : null;

require __DIR__ . '/../includes/portal/header.php';
?>

<div class="row g-4">
    <div class="col-lg-7">
        <section class="ph-portal-card h-100">
            <h2 class="h5 fw-bold mb-3">Assigned Promotional Coupon</h2>
            <?php if ($assignedCoupon !== '' && $details !== null && $couponIsActive):
                $discText = ($details['discount_type'] ?? '') === 'percent'
                    ? ((float) $details['discount_value'] . '% OFF')
                    : ($currency . number_format((float) $details['discount_value'], 0) . ' OFF');
            ?>
                <div class="p-4 rounded-4 border bg-light mb-3 text-center">
                    <div class="small ph-muted-text mb-1">Personal Coupon Code</div>
                    <div class="display-6 fw-bold mb-2"><?= e($assignedCoupon) ?></div>
                    <div class="fw-semibold mb-2"><?= e($discText) ?></div>
                    <span class="ph-badge-lime-ink">Active</span>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <button type="button" class="btn ph-btn-violet btn-sm" data-copy-text="<?= e($assignedCoupon) ?>">
                        <?= ph_icon('copy', 'ph-icon', 15) ?>
                        <span>Copy Coupon Code</span>
                    </button>
                </div>
            <?php elseif ($assignedCoupon !== ''): ?>
                <div class="p-4 rounded-4 border bg-light mb-3 text-center">
                    <div class="small ph-muted-text mb-1">Reserved Coupon Code</div>
                    <div class="display-6 fw-bold mb-2"><?= e($assignedCoupon) ?></div>
                    <span class="ph-badge-lavender-light">Activation Pending</span>
                    <p class="small ph-muted-text mt-3 mb-0">Your personal coupon is reserved and awaiting final activation by our team. It cannot be shared or redeemed at checkout until activated.</p>
                </div>
                <button type="button" class="btn ph-btn-outline btn-sm" disabled aria-disabled="true">
                    <span>Copy Coupon Code (Activation Pending)</span>
                </button>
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
            <?php if ($details !== null && $couponIsActive): ?>
                <ul class="small mb-3 ps-3 d-flex flex-column gap-2">
                    <li><strong>Discount:</strong> <?= ($details['discount_type'] ?? '') === 'percent' ? e((float) $details['discount_value'] . '%') : e($currency . number_format((float) $details['discount_value'], 2)) ?></li>
                    <li><strong>Minimum Cart:</strong> <?= $details['min_cart_value'] !== null ? e($currency . number_format((float) $details['min_cart_value'], 0)) : 'No minimum' ?></li>
                    <?php if ($details['max_discount'] !== null): ?>
                        <li><strong>Maximum Discount:</strong> <?= e($currency . number_format((float) $details['max_discount'], 0)) ?></li>
                    <?php endif; ?>
                    <li><strong>Validity:</strong>
                        <?= !empty($details['starts_at']) ? e((string) $details['starts_at']) : 'Immediate' ?>
                        to
                        <?= !empty($details['ends_at']) ? e((string) $details['ends_at']) : 'No expiry' ?>
                    </li>
                    <?php if (!empty($details['first_order_only'])): ?>
                        <li><strong>Eligibility:</strong> Customer first order only</li>
                    <?php endif; ?>
                </ul>
            <?php endif; ?>
            <ul class="small ph-muted-text mb-0 ps-3 d-flex flex-column gap-2">
                <li>Coupon codes are assigned centrally and cannot be edited by partners.</li>
                <li>Share your coupon in your own Reels, Stories, WhatsApp messages, and posts once assigned.</li>
                <li>Partners cannot use their own coupon for self-purchases.</li>
            </ul>
        </section>
    </div>
</div>

<?php require __DIR__ . '/../includes/portal/footer.php'; ?>
