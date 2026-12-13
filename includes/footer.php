<?php
if (!defined('PH_APP_ENTRY')) {
    http_response_code(403);
    exit('Direct access is not permitted.');
}
/**
 * Shared Dark Midnight Footer & Deferred Local Scripts — Partner Hub V4
 */

/** @var array $app */
$cfg = $app['config'];
$contact = array_filter($cfg['contact'] ?? [], static function ($v) {
    return trim((string) $v) !== '';
});
$enabledSocials = array_values(array_filter(
    $cfg['social_links'] ?? [],
    static function ($item) {
        return !empty($item['enabled']) && !empty($item['url']);
    }
));
$startYear = (int) ($cfg['platform']['copyright_start_year'] ?? date('Y'));
$currentYear = (int) date('Y');
$yearDisplay = $currentYear > $startYear ? ($startYear . '–' . $currentYear) : (string) $currentYear;
?>

<footer class="ph-footer">
    <div class="container">
        <div class="row g-4 gy-5 pb-5">
            <div class="col-lg-4 col-md-6">
                <a href="index.php#home" class="d-inline-block text-decoration-none mb-3" aria-label="<?= e(ph_portal_brand_name($cfg['platform']['name'])) ?>">
                    <?= ph_logo_svg('light') ?>
                </a>
                <p class="ph-footer-desc mb-3">
                    <?= e(t($app, 'brand.description')) ?>
                </p>
                <span class="ph-footer-pill">
                    <?= ph_icon('sparkles', 'ph-icon', 14) ?>
                    <span><?= e(t($app, 'brand.tagline')) ?></span>
                </span>
            </div>

            <div class="col-lg-3 col-sm-6 col-md-3">
                <h2 class="ph-footer-heading"><?= e(t($app, 'footer.quick_links_title')) ?></h2>
                <ul class="list-unstyled ph-footer-links mb-0">
                    <?php foreach ($cfg['navigation'] as $item): ?>
                        <li>
                            <a href="<?= e($item['href']) ?>"><?= e(t($app, $item['label_key'])) ?></a>
                        </li>
                    <?php endforeach; ?>
                    <li><a href="login.php"><?= e(t($app, 'nav.login')) ?></a></li>
                    <li><a href="register.php"><?= e(t($app, 'nav.join_cta')) ?></a></li>
                </ul>
            </div>

            <div class="col-lg-3 col-sm-6 col-md-3">
                <h2 class="ph-footer-heading"><?= e(t($app, 'footer.policies_title')) ?></h2>
                <ul class="list-unstyled ph-footer-links mb-0">
                    <?php foreach ($cfg['policies'] as $policySlug): ?>
                        <li>
                            <a href="policy.php?section=<?= e($policySlug) ?>#policy-<?= e($policySlug) ?>">
                                <?= e(t($app, 'footer.policies.' . $policySlug)) ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                    <li><button type="button" class="ph-footer__consent-link" data-consent-manage>Cookie Preferences</button></li>
                </ul>
            </div>

            <?php if (!empty($contact) || !empty($enabledSocials)): ?>
            <div class="col-lg-2 col-md-12">
                <?php if (!empty($contact)): ?>
                    <h2 class="ph-footer-heading"><?= e(t($app, 'footer.contact_title')) ?></h2>
                    <ul class="list-unstyled ph-footer-contact mb-3">
                        <?php if (!empty($contact['email'])): ?>
                            <li><a href="mailto:<?= e($contact['email']) ?>"><?= e($contact['email']) ?></a></li>
                        <?php endif; ?>
                        <?php if (!empty($contact['phone'])): ?>
                            <li><a href="tel:<?= e(preg_replace('/\s+/', '', $contact['phone'])) ?>"><?= e($contact['phone']) ?></a></li>
                        <?php endif; ?>
                        <?php if (!empty($contact['address'])): ?>
                            <li><?= e($contact['address']) ?></li>
                        <?php endif; ?>
                    </ul>
                <?php endif; ?>

                <?php if (!empty($enabledSocials)): ?>
                    <h2 class="ph-footer-heading"><?= e(t($app, 'footer.social_title')) ?></h2>
                    <div class="d-flex flex-wrap gap-2">
                        <?php foreach ($enabledSocials as $soc): ?>
                            <a href="<?= e($soc['url']) ?>" target="_blank" rel="noopener noreferrer" class="ph-social-link">
                                <?= e($soc['label']) ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </div>

        <div class="ph-footer-bottom">
            <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2">
                <p class="mb-0">
                    &copy; <?= e($yearDisplay) ?> <?= e($cfg['platform']['name']) ?>. <?= e(t($app, 'footer.rights')) ?>
                </p>
                <p class="mb-0 ph-footer-preview-tag">
                    <?= e(t($app, 'footer.phase_note')) ?>
                </p>
            </div>
        </div>
    </div>
</footer>

<?php require __DIR__ . '/meta_pixel.php'; ?>
<script src="<?= e(ph_asset_url('assets/vendor/bootstrap/bootstrap.bundle.min.js')) ?>" defer></script>
<script src="<?= e(ph_asset_url('assets/vendor/jquery/jquery.min.js')) ?>" defer></script>
<script src="<?= e(ph_asset_url('assets/vendor/gsap/gsap.min.js')) ?>" defer></script>
<script src="<?= e(ph_asset_url('assets/vendor/gsap/ScrollTrigger.min.js')) ?>" defer></script>
<?php if (!empty($includeHomePlugins)): ?>
<script src="<?= e(ph_asset_url('assets/vendor/chartjs/chart.umd.min.js')) ?>" defer></script>
<?php endif; ?>
<script src="<?= e(ph_asset_url('assets/js/main.js')) ?>" defer></script>
<?php if (!empty($includeAuthScript)): ?>
<script src="<?= e(ph_asset_url('assets/js/auth.js')) ?>" defer></script>
<?php endif; ?>
</body>
</html>
