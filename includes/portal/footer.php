<?php
if (!defined('PH_APP_ENTRY')) {
    http_response_code(403);
    exit('Direct access is not permitted.');
}
/**
 * Creator Portal Footer, Mobile Fixed Bottom Navigation, More Drawer & Local JS
 */
/** @var array $portalApp */
$portal  = $portalApp['portal'];
$pageId  = $portalApp['page_id'];
$prefix  = $portalApp['asset_prefix'];
$creator = $portal['creator'];
$allMoreItems = [
    ['id' => 'coupons',          'href' => 'coupons.php',          'icon' => 'ticket',      'label' => 'My Coupon'],
    ['id' => 'referral_link',    'href' => 'referral-link.php',    'icon' => 'link',        'label' => 'Referral Link'],
    ['id' => 'payouts',          'href' => 'payouts.php',          'icon' => 'credit-card', 'label' => 'Payouts'],
    ['id' => 'notifications',    'href' => 'notifications.php',    'icon' => 'bell',        'label' => 'Notifications'],
    ['id' => 'help',             'href' => 'help.php',             'icon' => 'help-circle', 'label' => 'Help & Support'],
    ['id' => 'profile',          'href' => 'profile.php',          'icon' => 'user',        'label' => 'My Profile'],
    ['id' => 'marketing_studio', 'href' => 'marketing-studio.php', 'icon' => 'wand',        'label' => 'Marketing Studio'],
    ['id' => 'ai_tools',         'href' => 'ai-tools.php',         'icon' => 'sparkles',    'label' => 'AI Marketing Tools'],
    ['id' => 'campaigns',        'href' => 'campaigns.php',        'icon' => 'megaphone',   'label' => 'Active Campaigns'],
    ['id' => 'analytics',        'href' => 'analytics.php',        'icon' => 'bar-chart',   'label' => 'Performance Analytics'],
    ['id' => 'rewards',          'href' => 'rewards.php',          'icon' => 'award',       'label' => 'Rewards & Challenges'],
    ['id' => 'membership',       'href' => 'membership.php',       'icon' => 'layers',      'label' => 'Membership & Billing'],
];
$modules = $portal['portal_modules'] ?? [];
$moreItems = array_values(array_filter(
    $allMoreItems,
    static function ($item) use ($modules) {
        return !array_key_exists($item['id'], $modules) || !empty($modules[$item['id']]);
    }
));
?>
            </div>
            <div class="ph-consent-portal-link">
                <button type="button" class="ph-footer__consent-link" data-consent-manage>Cookie Preferences</button>
            </div>
        </main>
    </div>
</div>

<!-- Mobile Fixed Bottom Navigation (Home, Sales, Promote, Earnings, More) -->
<nav class="ph-mobile-bottom-nav d-lg-none" aria-label="Mobile Creator Navigation">
    <?php foreach ($portal['mobile_bottom_nav'] as $navItem): ?>
        <?php
        $isMore = !empty($navItem['is_more']);
        $isFeatured = !empty($navItem['featured']);
        $isActive = ($navItem['id'] === $pageId);
        ?>
        <?php if ($isMore): ?>
            <button type="button"
                    class="ph-bottom-nav-item"
                    id="phPortalMoreBtn"
                    aria-expanded="false"
                    aria-controls="phPortalMoreDrawer">
                <span class="ph-bottom-nav-icon"><?= ph_icon($navItem['icon'], 'ph-icon', 20) ?></span>
                <span class="ph-bottom-nav-label"><?= e($navItem['label']) ?></span>
            </button>
        <?php else: ?>
            <a href="<?= e($navItem['href']) ?>"
               class="ph-bottom-nav-item <?= $isActive ? 'is-active' : '' ?> <?= $isFeatured ? 'is-featured' : '' ?>"
               <?= $isActive ? 'aria-current="page"' : '' ?>>
                <span class="ph-bottom-nav-icon"><?= ph_icon($navItem['icon'], 'ph-icon', 20) ?></span>
                <span class="ph-bottom-nav-label"><?= e($navItem['label']) ?></span>
            </a>
        <?php endif; ?>
    <?php endforeach; ?>
</nav>

<!-- Mobile More Drawer (Scroll-Safe Position Lock) -->
<div class="ph-drawer-backdrop d-lg-none" id="phPortalMoreBackdrop" hidden aria-hidden="true"></div>
<aside class="ph-drawer ph-portal-more-drawer d-lg-none"
       id="phPortalMoreDrawer"
       role="dialog"
       aria-modal="true"
       aria-labelledby="phPortalMoreTitle"
       aria-hidden="true"
       tabindex="-1">
    <div class="ph-drawer-header">
        <div class="min-w-0">
            <h2 class="h6 fw-bold mb-0 text-white" id="phPortalMoreTitle">Creator Workspace Menu</h2>
            <div class="small ph-lime-text text-truncate"><?= e($creator['full_name']) ?></div>
        </div>
        <button type="button" class="ph-drawer-close" id="phPortalMoreCloseBtn" aria-label="Close workspace menu">
            <?= ph_icon('x', 'ph-icon', 20) ?>
        </button>
    </div>
    <div class="ph-drawer-body">
        <div class="ph-more-grid">
            <?php foreach ($moreItems as $mi): ?>
                <?php $active = ($mi['id'] === $pageId); ?>
                <a href="<?= e($mi['href']) ?>" class="ph-more-tile <?= $active ? 'is-active' : '' ?>">
                    <span class="ph-more-tile-icon"><?= ph_icon($mi['icon'], 'ph-icon', 18) ?></span>
                    <span class="ph-more-tile-label"><?= e($mi['label']) ?></span>
                </a>
            <?php endforeach; ?>
        </div>
        <div class="pt-3 mt-3 border-top border-white border-opacity-10 d-grid gap-2">
            <?php if (!empty($modules['marketing_studio'])): ?>
                <a href="marketing-studio.php" class="btn ph-btn-lime w-100">
                    <?= ph_icon('wand', 'ph-icon', 16) ?>
                    <span>Open Marketing Studio</span>
                </a>
            <?php endif; ?>
            <?= ph_logout_form('../logout.php', 'btn ph-btn-dark-ghost w-100') ?>
            <a href="../index.php" class="btn ph-btn-dark-ghost w-100">
                <?= ph_icon('external-link', 'ph-icon', 15) ?>
                <span>Back to Public Website</span>
            </a>
        </div>
    </div>
</aside>

<?php if (!empty($portalClientPayload)): ?>
<script>
window.PH_PORTAL_DATA = <?= json_encode($portalClientPayload, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
</script>
<?php endif; ?>

<?php require __DIR__ . '/../meta_pixel.php'; ?>
<script src="<?= e(ph_asset_url('assets/vendor/bootstrap/bootstrap.bundle.min.js', $prefix)) ?>" defer></script>
<script src="<?= e(ph_asset_url('assets/vendor/jquery/jquery.min.js', $prefix)) ?>" defer></script>
<script src="<?= e(ph_asset_url('assets/vendor/gsap/gsap.min.js', $prefix)) ?>" defer></script>
<script src="<?= e(ph_asset_url('assets/vendor/gsap/ScrollTrigger.min.js', $prefix)) ?>" defer></script>
<script src="<?= e(ph_asset_url('assets/js/portal.js', $prefix)) ?>" defer></script>
</body>
</html>
