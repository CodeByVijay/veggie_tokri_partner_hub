<?php
if (!defined('PH_APP_ENTRY')) {
    http_response_code(403);
    exit('Direct access is not permitted.');
}
/**
 * Shared Document Head, Adaptive Sticky Header & Redesigned Mobile Drawer — Partner Hub V4
 */

/** @var array $app */
$cfg        = $app['config'];
$pageKey    = $app['page'];
$seoCfg     = $cfg['seo'][$pageKey] ?? $cfg['seo']['home'];
$pageTitle  = t($app, $seoCfg['title_key']);
$pageDesc   = t($app, $seoCfg['desc_key']);
$colors     = $cfg['colors'];
$isAuthPage = in_array($pageKey, ['login', 'register', 'forgot_password', 'reset_password'], true);
require_once __DIR__ . '/auth.php';
$navCreator = null;
try {
    if (session_status() === PHP_SESSION_NONE) {
        ph_start_session();
    }
    $navCreator = ph_current_creator();
} catch (Throwable) {
    $navCreator = null;
}
$navIsLoggedIn = is_array($navCreator);
$navDashHref = ($navIsLoggedIn && ($navCreator['status'] ?? '') === 'active') ? 'portal/' : 'account-status.php';
$navDashLabel = ($navIsLoggedIn && ($navCreator['status'] ?? '') === 'active') ? 'Go to Dashboard' : 'Application Status';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <?php if ($pageKey === 'reset_password'): ?>
        <meta name="referrer" content="no-referrer">
    <?php endif; ?>
    <title><?= e(str_replace('Partner Hub', ph_portal_brand_name($cfg['platform']['name']), $pageTitle)) ?></title>
    <meta name="description" content="<?= e($pageDesc) ?>">
    <meta name="theme-color" content="<?= e($colors['midnight']) ?>">
    <link rel="icon" href="<?= e(ph_favicon_href($cfg['platform']['favicon'])) ?>">

    <link rel="stylesheet" href="<?= e(ph_asset_url('assets/vendor/bootstrap/bootstrap.min.css')) ?>">
    <link rel="stylesheet" href="<?= e(ph_asset_url('assets/css/theme.css')) ?>">
    <link rel="stylesheet" href="<?= e(ph_asset_url('assets/css/consent.css')) ?>">
    <style>
        :root {
            --ph-midnight: <?= e($colors['midnight']) ?>;
            --ph-midnight-2: <?= e($colors['midnight_elevated']) ?>;
            --ph-midnight-card: <?= e($colors['midnight_card']) ?>;
            --ph-violet: <?= e($colors['electric_violet']) ?>;
            --ph-violet-ink: <?= e($colors['violet_accessible']) ?>;
            --ph-coral: <?= e($colors['coral']) ?>;
            --ph-coral-ink: <?= e($colors['coral_accessible']) ?>;
            --ph-lime: <?= e($colors['neon_lime']) ?>;
            --ph-lavender: <?= e($colors['soft_lavender']) ?>;
            --ph-lavender-tint: <?= e($colors['lavender_tint']) ?>;
            --ph-white: <?= e($colors['white']) ?>;
            --ph-ink: <?= e($colors['ink_dark']) ?>;
            --ph-muted: <?= e($colors['ink_muted']) ?>;
        }
    </style>
</head>
<body class="ph-body <?= $isAuthPage ? 'ph-body-auth' : '' ?>" data-page="<?= e($pageKey) ?>">
<a class="ph-skip-link" href="#main-content"><?= e(t($app, 'nav.skip_to_content')) ?></a>

<?php if (!$isAuthPage && !empty($cfg['features']['announcement_bar'])): ?>
<div class="ph-announcement-bar" role="region" aria-label="Preview notice">
    <div class="container">
        <div class="ph-announcement-inner">
            <span class="ph-announcement-dot" aria-hidden="true"></span>
            <span><?= e(t($app, 'brand.preview_bar')) ?></span>
        </div>
    </div>
</div>
<?php endif; ?>

<header class="ph-header sticky-top" id="siteHeader">
    <nav class="navbar navbar-expand-xl ph-navbar" aria-label="Primary navigation">
        <div class="container ph-nav-container">
            <a class="navbar-brand ph-brand-link" href="index.php#home" aria-label="<?= e(ph_portal_brand_name($cfg['platform']['name'])) ?>">
                <?= ph_logo_svg('dark') ?>
            </a>

            <!-- Mobile & Tablet Controls (< 1200px) -->
            <div class="d-flex align-items-center gap-2 d-xl-none">
                <?php if ($navIsLoggedIn): ?>
                    <a href="<?= e($navDashHref) ?>" class="btn ph-btn-midnight-sm d-none d-sm-inline-flex">
                        <span><?= e($navDashLabel) ?></span>
                    </a>
                <?php else: ?>
                    <a href="login.php" class="btn ph-btn-nav-ghost-light d-none d-md-inline-flex <?= $pageKey === 'login' ? 'is-active' : '' ?>">
                        <?= e(t($app, 'nav.login')) ?>
                    </a>
                    <a href="register.php" class="btn ph-btn-midnight-sm d-none d-sm-inline-flex <?= $pageKey === 'register' ? 'is-active' : '' ?>">
                        <span><?= e(t($app, 'nav.join_cta')) ?></span>
                    </a>
                <?php endif; ?>

                <button class="ph-burger-btn"
                        type="button"
                        id="phMenuBtn"
                        aria-expanded="false"
                        aria-controls="phMobileNav"
                        aria-label="<?= e(t($app, 'nav.menu_open')) ?>">
                    <span class="ph-burger-box" aria-hidden="true">
                        <span class="ph-burger-line ph-line-top"></span>
                        <span class="ph-burger-line ph-line-mid"></span>
                        <span class="ph-burger-line ph-line-bot"></span>
                    </span>
                </button>
            </div>

            <!-- Desktop Navigation (>= 1200px) -->
            <div class="collapse navbar-collapse justify-content-between" id="phDesktopNav">
                <ul class="navbar-nav mx-auto ph-nav-list">
                    <?php foreach ($cfg['navigation'] as $item): ?>
                        <li class="nav-item">
                            <a class="nav-link ph-nav-link <?= $pageKey === 'home' && $item['id'] === 'home' ? 'is-active' : '' ?>"
                               href="<?= e($item['href']) ?>"
                               data-nav-target="<?= e($item['id']) ?>">
                                <?= e(t($app, $item['label_key'])) ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>

                <div class="d-flex align-items-center gap-2 ph-nav-actions">
                    <?php if ($navIsLoggedIn): ?>
                        <a href="<?= e($navDashHref) ?>" class="btn ph-btn-midnight-sm">
                            <span><?= e($navDashLabel) ?></span>
                            <span class="ph-btn-dot" aria-hidden="true"></span>
                        </a>
                    <?php else: ?>
                        <a href="login.php" class="btn ph-btn-nav-ghost-light <?= $pageKey === 'login' ? 'is-active' : '' ?>">
                            <?= e(t($app, 'nav.login')) ?>
                        </a>
                        <a href="register.php" class="btn ph-btn-midnight-sm <?= $pageKey === 'register' ? 'is-active' : '' ?>">
                            <span><?= e(t($app, 'nav.join_cta')) ?></span>
                            <span class="ph-btn-dot" aria-hidden="true"></span>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>
</header>

<!-- Premium Full-Height Mobile Navigation Drawer -->
<div class="ph-drawer-backdrop" id="phMobileBackdrop" hidden aria-hidden="true"></div>
<aside class="ph-drawer"
       id="phMobileNav"
       role="dialog"
       aria-modal="true"
       aria-hidden="true"
       aria-labelledby="phMobileNavTitle"
       tabindex="-1">
    <div class="ph-drawer-header">
        <div id="phMobileNavTitle"><?= ph_logo_svg('light') ?></div>
        <button type="button"
                class="ph-burger-btn is-dark-surface is-open"
                id="phMenuCloseBtn"
                aria-label="<?= e(t($app, 'nav.menu_close')) ?>">
            <span class="ph-burger-box" aria-hidden="true">
                <span class="ph-burger-line ph-line-top"></span>
                <span class="ph-burger-line ph-line-mid"></span>
                <span class="ph-burger-line ph-line-bot"></span>
            </span>
        </button>
    </div>

    <div class="ph-drawer-body">
        <nav aria-label="Mobile navigation">
            <ul class="list-unstyled ph-drawer-nav mb-0">
                <?php foreach ($cfg['navigation'] as $idx => $item): ?>
                    <?php $isCurrent = ($pageKey === 'home' && $item['id'] === 'home'); ?>
                    <li class="ph-drawer-item">
                        <a class="ph-drawer-link <?= $isCurrent ? 'is-active' : '' ?>"
                           href="<?= e($item['href']) ?>"
                           data-mobile-nav="true"
                           data-nav-target="<?= e($item['id']) ?>">
                            <span class="d-flex align-items-center gap-3 min-w-0">
                                <span class="ph-drawer-index"><?= e(sprintf('%02d', $idx + 1)) ?></span>
                                <span class="ph-drawer-label text-truncate"><?= e(t($app, $item['label_key'])) ?></span>
                            </span>
                            <span class="ph-drawer-arrow" aria-hidden="true">
                                <?= ph_icon('arrow-up-right', 'ph-icon', 18) ?>
                            </span>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </nav>

        <div class="ph-drawer-footer">
            <p class="ph-drawer-tagline mb-3">
                <span class="ph-drawer-dot" aria-hidden="true"></span>
                <span><?= e(t($app, 'brand.tagline')) ?></span>
            </p>
            <div class="d-grid gap-2">
                <?php if ($navIsLoggedIn): ?>
                    <a href="<?= e($navDashHref) ?>" class="btn ph-btn-lime ph-btn-lg w-100" data-mobile-nav="true">
                        <span><?= e($navDashLabel) ?></span>
                        <?= ph_icon('arrow-right', 'ph-icon', 18) ?>
                    </a>
                <?php else: ?>
                    <a href="register.php" class="btn ph-btn-lime ph-btn-lg w-100" data-mobile-nav="true">
                        <span><?= e(t($app, 'nav.join_cta')) ?></span>
                        <?= ph_icon('arrow-right', 'ph-icon', 18) ?>
                    </a>
                    <a href="login.php" class="btn ph-btn-dark-ghost ph-btn-lg w-100" data-mobile-nav="true">
                        <?= e(t($app, 'nav.login')) ?>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</aside>
