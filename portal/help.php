<?php
define('PH_APP_ENTRY', true);
require_once __DIR__ . '/../includes/portal/bootstrap.php';
require_once __DIR__ . '/../includes/portal/components.php';

$portalApp = ph_portal_bootstrap('help', 'Help & Support', 'Simple guides for new creators and demo support contact');
$guides    = $portalApp['strings']['help_guides'];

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
    <div class="row g-4 align-items-start">
        <div class="col-lg-5">
            <span class="ph-badge-lavender-light mb-2">Support Preview</span>
            <h2 class="h4 fw-bold mb-2">Contact Creator Support</h2>
            <p class="small ph-muted-text mb-3">
                Have a question about campaigns, coupons, or payouts? This frontend form validates your message locally — no live ticket is submitted in Phase 2.
            </p>
            <a href="../policy.php" class="btn ph-btn-outline btn-sm">Read All Program Policies &rarr;</a>
        </div>
        <div class="col-lg-7">
            <form class="row g-3" novalidate data-portal-demo-form>
                <div class="col-12 d-none" data-demo-feedback>
                    <div class="alert alert-success mb-0 small fw-semibold" role="status">
                        Demo validation passed! In the live backend portal, your support request will be routed to the team.
                    </div>
                </div>
                <div class="col-md-6">
                    <label for="supTopic" class="form-label small fw-bold">Topic</label>
                    <select id="supTopic" class="form-select ph-form-control" required>
                        <option value="studio">Marketing Studio &amp; Posters</option>
                        <option value="coupons">Coupons &amp; Attribution</option>
                        <option value="payouts">Earnings &amp; Payouts</option>
                        <option value="account">Account &amp; Profile</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label for="supSubject" class="form-label small fw-bold">Subject *</label>
                    <input type="text" id="supSubject" class="form-control ph-form-control" placeholder="Short summary" required>
                </div>
                <div class="col-12">
                    <label for="supMsg" class="form-label small fw-bold">Message *</label>
                    <textarea id="supMsg" class="form-control ph-form-control" rows="3" placeholder="Describe your question cleanly..." required></textarea>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn ph-btn-violet">Preview Submit (Demo)</button>
                </div>
            </form>
        </div>
    </div>
</section>

<?php require __DIR__ . '/../includes/portal/footer.php';
