<?php
if (!defined('PH_APP_ENTRY')) {
    http_response_code(403);
    exit('Direct access is not permitted.');
}
/**
 * Shared Document Head & Sticky Header — Partner Hub
 * Expects $app array from ph_bootstrap().
 */

$cfg = $app['config'];
$pageKey = $app['page'];
$seoCfg = $cfg['seo'][$pageKey] ?? $cfg['seo']['home'];
$pageTitle = t($app, $seoCfg['title_key']);
$pageDesc  = t($app, $seoCfg['desc_key']);
$colors    = $cfg['colors'];
$isAuthPage = in_array($pageKey, ['login', 'register', 'forgot_password', 'reset_password'], true);
?>
<!doctype html>
<html lang="<?= e($app['lang']) ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?></title>
    <meta name="description" content="<?= e($pageDesc) ?>">
    <meta name="theme-color" content="<?= e($colors['forest_green']) ?>">
    <link rel="icon" type="image/svg+xml" href="<?= e($cfg['platform']['favicon']) ?>">

    <link rel="stylesheet" href="assets/vendor/bootstrap/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/theme.css">
    <style>
        :root {
            --ph-forest: <?= e($colors['forest_green']) ?>;
            --ph-fresh: <?= e($colors['fresh_green']) ?>;
            --ph-orange: <?= e($colors['orange']) ?>;
            --ph-cream: <?= e($colors['warm_cream']) ?>;
            --ph-white: <?= e($colors['white']) ?>;
            --ph-ink: <?= e($colors['ink_dark']) ?>;
            --ph-muted: <?= e($colors['ink_muted']) ?>;
        }
    </style>
</head>
<body class="ph-body <?= $isAuthPage ? 'ph-body-auth' : '' ?> lang-<?= e($app['lang']) ?>" data-page="<?= e($pageKey) ?>">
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
            <a class="navbar-brand ph-brand-link" href="index.php#home" aria-label="<?= e($cfg['platform']['name']) ?>">
                <?= ph_logo_svg('dark') ?>
            </a>

            <div class="d-flex align-items-center gap-2 d-xl-none">
                <?php if (!empty($cfg['features']['language_switcher'])): ?>
                <div class="ph-lang-switch ph-lang-switch-sm" role="group" aria-label="Language switch">
                    <?php foreach ($cfg['platform']['supported_languages'] as $code => $langMeta): ?>
                        <a href="<?= e(ph_lang_url($code)) ?>"
                           class="ph-lang-btn <?= $app['lang'] === $code ? 'is-active' : '' ?>"
                           <?= $app['lang'] === $code ? 'aria-current="true"' : '' ?>>
                            <?= e($langMeta['label']) ?>
                        </a>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>

                <a href="login.php" class="btn ph-btn-outline-sm d-none d-md-inline-flex <?= $pageKey === 'login' ? 'is-active' : '' ?>">
                    <?= e(t($app, 'nav.login')) ?>
                </a>
                <a href="register.php" class="btn ph-btn-primary-sm d-none d-sm-inline-flex <?= $pageKey === 'register' ? 'is-active' : '' ?>">
                    <?= e(t($app, 'nav.join_free')) ?>
                </a>

                <button class="ph-menu-toggle" type="button"
                        data-bs-toggle="offcanvas" data-bs-target="#phMobileNav"
                        aria-controls="phMobileNav" aria-label="<?= e(t($app, 'nav.menu_open')) ?>">
                    <?= ph_icon('menu', 'ph-icon', 22) ?>
                </button>
            </div>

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
                    <?php if (!empty($cfg['features']['language_switcher'])): ?>
                    <div class="ph-lang-switch" role="group" aria-label="Language switch">
                        <?php foreach ($cfg['platform']['supported_languages'] as $code => $langMeta): ?>
                            <a href="<?= e(ph_lang_url($code)) ?>"
                               class="ph-lang-btn <?= $app['lang'] === $code ? 'is-active' : '' ?>"
                               <?= $app['lang'] === $code ? 'aria-current="true"' : '' ?>>
                                <?= e($langMeta['label']) ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>

                    <a href="login.php" class="btn ph-btn-outline-sm <?= $pageKey === 'login' ? 'is-active' : '' ?>">
                        <?= e(t($app, 'nav.login')) ?>
                    </a>
                    <a href="register.php" class="btn ph-btn-primary-sm <?= $pageKey === 'register' ? 'is-active' : '' ?>">
                        <?= e(t($app, 'nav.join_free')) ?>
                    </a>
                </div>
            </div>
        </div>
    </nav>
</header>

<!-- Mobile Offcanvas Drawer -->
<div class="offcanvas offcanvas-end ph-offcanvas" tabindex="-1" id="phMobileNav" aria-labelledby="phMobileNavLabel">
    <div class="offcanvas-header ph-offcanvas-header">
        <div id="phMobileNavLabel"><?= ph_logo_svg('dark') ?></div>
        <button type="button" class="ph-menu-close" data-bs-dismiss="offcanvas" aria-label="<?= e(t($app, 'nav.menu_close')) ?>">
            <?= ph_icon('x', 'ph-icon', 22) ?>
        </button>
    </div>
    <div class="offcanvas-body d-flex flex-column justify-content-between ph-offcanvas-body">
        <ul class="nav flex-column ph-mobile-nav-list">
            <?php foreach ($cfg['navigation'] as $item): ?>
                <li class="nav-item">
                    <a class="nav-link ph-mobile-nav-link" href="<?= e($item['href']) ?>" data-mobile-nav="true">
                        <span><?= e(t($app, $item['label_key'])) ?></span>
                        <?= ph_icon('arrow-up-right', 'ph-icon opacity-50', 16) ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>

        <div class="ph-mobile-nav-footer pt-4 mt-4 border-top">
            <div class="d-grid gap-2">
                <a href="register.php" class="btn ph-btn-primary w-100"><?= e(t($app, 'nav.join_free')) ?></a>
                <a href="login.php" class="btn ph-btn-outline w-100"><?= e(t($app, 'nav.login')) ?></a>
            </div>
            <?php if (!empty($cfg['features']['language_switcher'])): ?>
            <div class="d-flex justify-content-center mt-3">
                <div class="ph-lang-switch" role="group" aria-label="Language switch">
                    <?php foreach ($cfg['platform']['supported_languages'] as $code => $langMeta): ?>
                        <a href="<?= e(ph_lang_url($code)) ?>"
                           class="ph-lang-btn <?= $app['lang'] === $code ? 'is-active' : '' ?>"
                           <?= $app['lang'] === $code ? 'aria-current="true"' : '' ?>>
                            <?= e($langMeta['name']) ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>
