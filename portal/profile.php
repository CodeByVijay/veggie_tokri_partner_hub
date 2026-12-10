<?php
define('PH_APP_ENTRY', true);
require_once __DIR__ . '/../includes/portal/bootstrap.php';
require_once __DIR__ . '/../includes/portal/components.php';

$portalApp   = ph_portal_bootstrap('profile', 'My Profile & Settings', 'Manage creator details, content preferences, and feature permissions');
$portal      = $portalApp['portal'];
$creator     = $portal['creator'];
$categories  = $portalApp['config']['partner_categories'];
$pubStr      = $portalApp['public_str'];
$permissions = $portal['feature_permissions'];

require __DIR__ . '/../includes/portal/header.php';
?>

<div class="mb-4">
    <?= ph_portal_demo_notice('Frontend Demo Mode: Profile and password changes are validated in your browser only and are not saved or transmitted to any server.') ?>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <section class="ph-portal-card mb-4">
            <h2 class="h5 fw-bold mb-3">Creator Profile Details</h2>
            <form class="row g-3" novalidate data-portal-demo-form>
                <div class="col-12 d-none" data-demo-feedback>
                    <div class="alert alert-success mb-0 small fw-semibold" role="status">
                        Profile changes validated in browser preview (not persisted).
                    </div>
                </div>
                <div class="col-md-6">
                    <label for="profName" class="form-label small fw-bold">Full Name *</label>
                    <input type="text" id="profName" class="form-control ph-form-control" value="<?= e($creator['name']) ?>" required>
                </div>
                <div class="col-md-6">
                    <label for="profCity" class="form-label small fw-bold">City / Audience Area *</label>
                    <input type="text" id="profCity" class="form-control ph-form-control" value="<?= e($creator['city']) ?>" required>
                </div>
                <div class="col-md-6">
                    <label for="profCategory" class="form-label small fw-bold">Creator Category</label>
                    <select id="profCategory" class="form-select ph-form-control">
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= e($cat['id']) ?>" <?= $cat['id'] === $creator['category'] ? 'selected' : '' ?>>
                                <?= e($pubStr['who_can_join']['categories'][$cat['id']]['title']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label for="profLang" class="form-label small fw-bold">Default Content Language</label>
                    <select id="profLang" class="form-select ph-form-control">
                        <option value="en" <?= $creator['content_lang_pref'] === 'en' ? 'selected' : '' ?>>English</option>
                        <option value="hi" <?= $creator['content_lang_pref'] === 'hi' ? 'selected' : '' ?>>Hindi</option>
                        <option value="hinglish" <?= $creator['content_lang_pref'] === 'hinglish' ? 'selected' : '' ?>>Hinglish</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label for="profIg" class="form-label small fw-bold">Instagram Handle</label>
                    <input type="text" id="profIg" class="form-control ph-form-control" value="<?= e($creator['social_instagram']) ?>">
                </div>
                <div class="col-md-6">
                    <label for="profYt" class="form-label small fw-bold">YouTube Channel (Optional)</label>
                    <input type="url" id="profYt" class="form-control ph-form-control" placeholder="https://youtube.com/@yourchannel">
                </div>
                <div class="col-12">
                    <button type="submit" class="btn ph-btn-violet">Save Profile Preview (Demo)</button>
                </div>
            </form>
        </section>

        <section class="ph-portal-card">
            <h2 class="h5 fw-bold mb-3">Password &amp; Security</h2>
            <form class="row g-3" novalidate data-portal-demo-form>
                <div class="col-12 d-none" data-demo-feedback>
                    <div class="alert alert-success mb-0 small fw-semibold" role="status">
                        Password format validated in browser preview only.
                    </div>
                </div>
                <div class="col-md-6">
                    <label for="profNewPass" class="form-label small fw-bold">New Password *</label>
                    <input type="password" id="profNewPass" class="form-control ph-form-control" minlength="8" placeholder="Minimum 8 characters" required>
                </div>
                <div class="col-md-6">
                    <label for="profConfirmPass" class="form-label small fw-bold">Confirm New Password *</label>
                    <input type="password" id="profConfirmPass" class="form-control ph-form-control" minlength="8" placeholder="Re-enter password" required>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn ph-btn-outline">Update Password (Demo)</button>
                </div>
            </form>
        </section>
    </div>

    <div class="col-lg-5">
        <section class="ph-portal-card mb-4">
            <h2 class="h5 fw-bold mb-3">Platform Feature Availability</h2>
            <p class="small ph-muted-text mb-3">
                Feature access is controlled centrally by platform configuration. Video generation is disabled by default.
            </p>
            <div class="d-flex flex-column gap-2">
                <?php foreach ($permissions as $perm): ?>
                    <?php
                    $st = $perm['status'];
                    $badge = $st === 'enabled' ? 'ph-badge-lime-ink' : ($st === 'preview_only' ? 'ph-badge-lavender-light' : 'ph-badge-coral-light');
                    $label = $st === 'enabled' ? 'Enabled' : ($st === 'preview_only' ? 'Preview Only' : 'Disabled');
                    ?>
                    <div class="p-2 px-3 rounded-3 border bg-light">
                        <div class="d-flex align-items-center justify-content-between gap-2">
                            <strong class="small"><?= e($perm['label']) ?></strong>
                            <span class="<?= e($badge) ?> flex-shrink-0"><?= e($label) ?></span>
                        </div>
                        <div class="small ph-muted-text mt-1" style="font-size:0.75rem;"><?= e($perm['note']) ?></div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="ph-portal-card">
            <h2 class="h6 fw-bold mb-2">Policies &amp; Privacy</h2>
            <div class="d-flex flex-wrap gap-2">
                <a href="../policy.php#policy-terms" class="btn ph-btn-soft-sm">Terms</a>
                <a href="../policy.php#policy-privacy" class="btn ph-btn-soft-sm">Privacy</a>
                <a href="../policy.php#policy-commission" class="btn ph-btn-soft-sm">Commission Rules</a>
                <a href="../policy.php#policy-payout" class="btn ph-btn-soft-sm">Payout Policy</a>
            </div>
        </section>
    </div>
</div>

<?php require __DIR__ . '/../includes/portal/footer.php';
