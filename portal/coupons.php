<?php
define('PH_APP_ENTRY', true);
require_once __DIR__ . '/../includes/portal/bootstrap.php';
require_once __DIR__ . '/../includes/portal/components.php';

$portalApp = ph_portal_bootstrap('coupons', 'My Coupons & Referral Links', 'Your read-only creator identifiers ready for sharing');
$portal    = $portalApp['portal'];
$creator   = $portal['creator'];
$domain    = $portalApp['config']['platform']['domain_placeholder'];
$refLink   = 'https://' . $domain . '/r/' . $creator['referral_slug'];

require __DIR__ . '/../includes/portal/header.php';
?>

<?= ph_portal_demo_notice('Your coupon code, offer percentage, and referral identifier are platform-assigned and read-only. Values shown here are demonstration identifiers for Phase 2.') ?>

<div class="row g-4 mt-1">
    <div class="col-lg-7">
        <section class="ph-portal-card h-100">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                <h2 class="h5 fw-bold mb-0">Assigned Coupon &amp; Link</h2>
                <span class="ph-badge-lime-ink"><?= e($creator['coupon_status']) ?></span>
            </div>

            <div class="ph-read-only-box mb-3">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                    <div>
                        <div class="small ph-muted-text fw-semibold">Personal Coupon Code (Read-Only)</div>
                        <div class="ph-coupon-code-light fs-3 mt-1"><?= e($creator['coupon_code']) ?></div>
                    </div>
                    <button type="button" class="btn ph-btn-violet" data-copy-value="<?= e($creator['coupon_code']) ?>">
                        <?= ph_icon('copy', 'ph-icon', 16) ?>
                        <span data-copy-label>Copy Coupon</span>
                    </button>
                </div>
            </div>

            <div class="ph-read-only-box mb-3">
                <div class="small ph-muted-text fw-semibold">Personal Referral Link (Read-Only)</div>
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mt-1">
                    <code class="ph-violet-ink fw-bold text-break"><?= e($refLink) ?></code>
                    <button type="button" class="btn ph-btn-outline btn-sm" data-copy-value="<?= e($refLink) ?>">
                        <?= ph_icon('link', 'ph-icon', 15) ?>
                        <span data-copy-label>Copy Referral Link</span>
                    </button>
                </div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-sm-6">
                    <div class="p-3 rounded-3 border bg-light h-100">
                        <div class="small ph-muted-text">Applicable Offer</div>
                        <div class="fw-bold small mt-1"><?= e($creator['coupon_offer']) ?></div>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="p-3 rounded-3 border bg-light h-100">
                        <div class="small ph-muted-text">Validity</div>
                        <div class="fw-bold small mt-1"><?= e($creator['coupon_validity']) ?></div>
                    </div>
                </div>
            </div>

            <h3 class="h6 fw-bold mb-2">How Sharing Attribution Works</h3>
            <ul class="small ph-muted-text mb-0 ps-3 d-flex flex-column gap-1">
                <li>Buyers can either tap your referral link or apply <strong><?= e($creator['coupon_code']) ?></strong> at checkout.</li>
                <li>Discount percentages, commission rates, and expiry dates are managed centrally by the platform.</li>
                <li>All posters inside <a href="marketing-studio.php" class="ph-violet-ink fw-bold">Marketing Studio</a> embed this code automatically.</li>
            </ul>
        </section>
    </div>

    <div class="col-lg-5">
        <section class="ph-portal-card h-100 text-center d-flex flex-column justify-content-between">
            <div>
                <span class="ph-badge-lavender-light mb-2">Demo QR Pass</span>
                <h2 class="h5 fw-bold mb-1">Personal QR Code</h2>
                <p class="small ph-muted-text mb-3">Non-functional preview QR linked to your demonstration referral URL.</p>

                <div class="d-inline-flex p-3 rounded-4 border bg-white shadow-sm mb-3"
                     data-qr-seed="<?= e($creator['coupon_code'] . '|' . $refLink) ?>"
                     data-qr-size="168"
                     aria-label="Sample Creator QR Code"></div>
                <div class="small font-monospace ph-violet-ink text-break mb-3"><?= e($refLink) ?></div>
            </div>

            <div class="d-grid gap-2">
                <button type="button"
                        class="btn ph-btn-lime w-100"
                        id="phDownloadQrBtn"
                        data-qr-seed="<?= e($refLink) ?>">
                    <?= ph_icon('download', 'ph-icon', 16) ?>
                    <span data-copy-label>Download Demo QR</span>
                </button>
                <a href="marketing-studio.php" class="btn ph-btn-outline w-100">
                    <span>Use in Marketing Studio</span>
                </a>
            </div>
        </section>
    </div>
</div>

<?php require __DIR__ . '/../includes/portal/footer.php';
