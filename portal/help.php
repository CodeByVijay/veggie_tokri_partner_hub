<?php
define('PH_APP_ENTRY', true);
require_once __DIR__ . '/../includes/portal/bootstrap.php';
require_once __DIR__ . '/../includes/portal/components.php';

$portalApp = ph_portal_bootstrap('help', 'Help & Support', 'Guides for your creator account and workspace');
$guides = $portalApp['strings']['help_guides'];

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
    <h2 class="h5 fw-bold mb-2">Partner Support</h2>
    <?php
    $progSettings = $portalApp['portal']['creator']['program_settings'] ?? [];
    $contactCfg = $portalApp['config']['platform']['contact'] ?? [];
    $supportEmail = trim((string) ($progSettings['support_email'] ?? '')) !== ''
        ? trim((string) $progSettings['support_email'])
        : trim((string) ($contactCfg['email'] ?? ''));
    $supportPhone = trim((string) ($progSettings['support_phone'] ?? '')) !== ''
        ? trim((string) $progSettings['support_phone'])
        : trim((string) ($contactCfg['whatsapp_display'] ?? ''));
    ?>
    <?php if ($supportEmail !== '' || $supportPhone !== ''): ?>
        <p class="small ph-muted-text mb-2">Need help with your partner account? Reach out using the configured support details below:</p>
        <ul class="small mb-3 ps-3">
            <?php if ($supportEmail !== ''): ?>
                <li>Email: <a href="mailto:<?= e($supportEmail) ?>" class="ph-violet-ink fw-semibold"><?= e($supportEmail) ?></a></li>
            <?php endif; ?>
            <?php if ($supportPhone !== ''): ?>
                <li>Support Contact: <span class="fw-semibold"><?= e($supportPhone) ?></span></li>
            <?php endif; ?>
        </ul>
    <?php else: ?>
        <p class="small ph-muted-text mb-3">Support requests are currently unavailable through the portal.</p>
    <?php endif; ?>
    <a href="../policy.php" class="btn ph-btn-outline btn-sm">Read Program Policies &rarr;</a>
</section>
<?php require __DIR__ . '/../includes/portal/footer.php'; ?>
