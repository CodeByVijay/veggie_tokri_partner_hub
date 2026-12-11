<?php
define('PH_APP_ENTRY', true);
require_once __DIR__ . '/../includes/portal/bootstrap.php';
require_once __DIR__ . '/../includes/portal/components.php';

$portalApp = ph_portal_bootstrap('referral_link', 'Referral Link', 'Your personal sharing URL and attribution overview');
$creator = $portalApp['portal']['creator'];
$currency = $portalApp['config']['platform']['currency']['symbol'] ?? '₹';
$assignedLink = trim((string) ($creator['referral_link'] ?? ''));
$refEnabled = !empty($creator['referral_tracking_enabled']);
$shareMsg = ph_portal_build_share_message($creator, $currency, (string) ($portalApp['config']['platform']['name'] ?? 'Apni Tokri'));
$waHref = $shareMsg !== '' ? ('https://wa.me/?text=' . rawurlencode($shareMsg)) : '';

require __DIR__ . '/../includes/portal/header.php';
?>

<div class="row g-4">
    <div class="col-lg-7">
        <section class="ph-portal-card h-100">
            <h2 class="h5 fw-bold mb-3">Your Personal Referral Link</h2>
            <?php if ($assignedLink !== ''): ?>
                <div class="p-3 rounded-4 border bg-light mb-3">
                    <div class="small ph-muted-text mb-1">Assigned Referral URL</div>
                    <div class="fw-bold text-break" id="phAssignedReferralUrl"><?= e($assignedLink) ?></div>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <button type="button" class="btn ph-btn-violet btn-sm" data-copy-text="<?= e($assignedLink) ?>" data-copy-success="Referral link copied">
                        <?= ph_icon('copy', 'ph-icon', 15) ?>
                        <span>Copy Referral Link</span>
                    </button>
                    <?php if ($shareMsg !== ''): ?>
                        <button type="button" class="btn ph-btn-outline btn-sm" data-copy-text="<?= e($shareMsg) ?>" data-copy-success="Share message copied">
                            <?= ph_icon('copy', 'ph-icon', 15) ?>
                            <span>Copy Share Message</span>
                        </button>
                        <a href="<?= e($waHref) ?>" target="_blank" rel="noopener" class="btn ph-btn-outline btn-sm">
                            <span>Share on WhatsApp</span>
                        </a>
                    <?php endif; ?>
                </div>
            <?php elseif (!$refEnabled): ?>
                <?= ph_portal_empty_state(
                    'link',
                    'Referral link tracking is currently paused',
                    'Referral link tracking is not active right now. Share your personal coupon if active, or check back once referral tracking is enabled.'
                ) ?>
            <?php else: ?>
                <?= ph_portal_empty_state(
                    'link',
                    'Referral link not assigned yet',
                    'Your unique referral link will appear here once referral tracking is activated and assigned to your partner account.'
                ) ?>
            <?php endif; ?>
        </section>
    </div>

    <div class="col-lg-5">
        <section class="ph-portal-card h-100">
            <h2 class="h5 fw-bold mb-3">How to Use Your Referral Link</h2>
            <ul class="small ph-muted-text mb-0 ps-3 d-flex flex-column gap-2">
                <li>Add your assigned link to Instagram Stories, Reels captions, or your link-in-bio.</li>
                <li>Share it directly in WhatsApp messages, Facebook posts, or YouTube Shorts descriptions.</li>
                <li>Eligible purchases completed through your valid referral link are tracked in <strong>My Sales</strong>.</li>
                <li>Referral links are assigned centrally and cannot be edited manually.</li>
            </ul>
        </section>
    </div>
</div>

<?php require __DIR__ . '/../includes/portal/footer.php'; ?>
