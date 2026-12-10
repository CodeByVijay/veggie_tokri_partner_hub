<?php
define('PH_APP_ENTRY', true);
require_once __DIR__ . '/../includes/portal/bootstrap.php';
require_once __DIR__ . '/../includes/portal/components.php';

$portalApp = ph_portal_bootstrap('notifications', 'Notifications', 'Campaign drops, coupon updates, order alerts, and platform notices');
$notifs    = $portalApp['portal']['notifications'];

require __DIR__ . '/../includes/portal/header.php';
?>

<div class="mb-3">
    <?= ph_portal_demo_notice('Notification items and preference toggles below are demonstration-only UI previews.') ?>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <section class="ph-portal-card">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                <div class="d-flex flex-wrap gap-2" role="group" aria-label="Notification category filters">
                    <button type="button" class="btn ph-btn-soft-sm is-active" data-notif-filter="all">All</button>
                    <button type="button" class="btn ph-btn-soft-sm" data-notif-filter="campaigns">Campaigns</button>
                    <button type="button" class="btn ph-btn-soft-sm" data-notif-filter="announcements">Announcements</button>
                    <button type="button" class="btn ph-btn-soft-sm" data-notif-filter="membership">Membership</button>
                    <button type="button" class="btn ph-btn-soft-sm" data-notif-filter="payouts">Payouts</button>
                </div>
                <button type="button" class="btn ph-btn-outline btn-sm" id="phMarkAllReadBtn">Mark All Read</button>
            </div>

            <div class="d-flex flex-column gap-2">
                <?php foreach ($notifs as $nf): ?>
                    <article class="p-3 rounded-4 border ph-notif-card <?= !empty($nf['unread']) ? 'is-unread bg-light' : 'bg-white' ?>"
                             data-notif-cat="<?= e($nf['category']) ?>">
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-1">
                            <div class="d-flex align-items-center gap-2">
                                <span class="ph-badge-lavender-light text-capitalize"><?= e($nf['category']) ?></span>
                                <?php if (!empty($nf['unread'])): ?>
                                    <span class="ph-badge-coral-light ph-unread-badge">Unread</span>
                                <?php endif; ?>
                            </div>
                            <span class="small ph-muted-text"><?= e($nf['time']) ?></span>
                        </div>
                        <h2 class="h6 fw-bold mb-1"><?= e($nf['title']) ?></h2>
                        <p class="small ph-muted-text mb-2"><?= e($nf['body']) ?></p>
                        <a href="<?= e($nf['href']) ?>" class="small fw-bold ph-violet-ink text-decoration-none">Open related page &rarr;</a>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>
    </div>

    <div class="col-lg-4">
        <section class="ph-portal-card">
            <h2 class="h5 fw-bold mb-3">Notification Preferences</h2>
            <div class="d-flex flex-column gap-3">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" id="prefCamp" checked>
                    <label class="form-check-label small fw-semibold" for="prefCamp">New Marketing Studio campaigns</label>
                </div>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" id="prefOrders" checked>
                    <label class="form-check-label small fw-semibold" for="prefOrders">Attributed order &amp; commission updates</label>
                </div>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" id="prefPayouts" checked>
                    <label class="form-check-label small fw-semibold" for="prefPayouts">Payout cycle announcements</label>
                </div>
            </div>
        </section>
    </div>
</div>

<?php require __DIR__ . '/../includes/portal/footer.php';
