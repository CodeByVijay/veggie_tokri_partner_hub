<?php
if (!defined('PH_APP_ENTRY')) {
    http_response_code(403);
    exit('Direct access is not permitted.');
}
/**
 * Creator Portal Shell: Document Head, Collapsible Desktop Sidebar & Sticky Topbar
 */
/** @var array $portalApp */
$cfg       = $portalApp['config'];
$portal    = $portalApp['portal'];
$creator   = $portal['creator'];
$pageId    = $portalApp['page_id'];
$pageTitle = $portalApp['page_title'];
$prefix    = $portalApp['asset_prefix'];
$colors    = $cfg['colors'];
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title><?= e($pageTitle) ?> — <?= e(ph_portal_brand_name($cfg['platform']['name'])) ?> Creator Portal</title>
    <meta name="theme-color" content="<?= e($colors['midnight']) ?>">
    <link rel="icon" href="<?= e(ph_favicon_href($cfg['platform']['favicon'], $prefix)) ?>">
    <link rel="stylesheet" href="<?= e(ph_asset_url('assets/vendor/bootstrap/bootstrap.min.css', $prefix)) ?>">
    <link rel="stylesheet" href="<?= e(ph_asset_url('assets/css/theme.css', $prefix)) ?>">
    <link rel="stylesheet" href="<?= e(ph_asset_url('assets/css/portal.css', $prefix)) ?>">
    <link rel="stylesheet" href="<?= e(ph_asset_url('assets/css/consent.css', $prefix)) ?>">
</head>
<body class="ph-body ph-portal-body" data-portal-page="<?= e($pageId) ?>">
<a class="ph-skip-link" href="#portalMainContent">Skip to workspace content</a>

<div class="ph-portal-shell" id="phPortalShell">
    <!-- Desktop Collapsible Sidebar -->
    <aside class="ph-portal-sidebar d-none d-lg-flex flex-column" id="phPortalSidebar" aria-label="Creator Portal Navigation">
        <div class="ph-sidebar-head">
            <a href="dashboard.php" class="ph-sidebar-brand text-decoration-none">
                <?= ph_logo_svg('light', $prefix) ?>
            </a>
            <button type="button"
                    class="ph-sidebar-collapse-btn"
                    id="phSidebarToggle"
                    aria-label="Collapse sidebar"
                    aria-expanded="true"
                    title="Collapse or expand navigation">
                <?= ph_icon('chevron-left', 'ph-icon', 16) ?>
            </button>
        </div>

        <nav class="ph-sidebar-nav flex-grow-1" aria-label="Portal sections">
            <?php foreach ($portal['sidebar_groups'] as $group): ?>
                <div class="ph-sidebar-group">
                    <div class="ph-sidebar-group-title"><?= e($group['title']) ?></div>
                    <ul class="list-unstyled mb-0 d-flex flex-column gap-1">
                        <?php foreach ($group['items'] as $item): ?>
                            <?php $active = ($item['id'] === $pageId); ?>
                            <li>
                                <a href="<?= e($item['href']) ?>"
                                   class="ph-sidebar-link <?= $active ? 'is-active' : '' ?>"
                                   title="<?= e($item['label']) ?>"
                                   <?= $active ? 'aria-current="page"' : '' ?>>
                                    <span class="ph-sidebar-icon flex-shrink-0">
                                        <?= ph_icon($item['icon'], 'ph-icon', 18) ?>
                                    </span>
                                    <span class="ph-sidebar-text text-truncate"><?= e($item['label']) ?></span>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endforeach; ?>
        </nav>

        <div class="ph-sidebar-footer">
            <a href="profile.php" class="ph-sidebar-creator-card text-decoration-none">
                <span class="ph-avatar-badge flex-shrink-0"><?= e($creator['initials']) ?></span>
                <span class="ph-sidebar-text min-w-0">
                    <span class="d-block fw-bold text-white text-truncate small"><?= e($creator['full_name']) ?></span>
                    <span class="d-block ph-lime-text text-truncate" style="font-size:0.72rem;"><?= e($creator['category_label']) ?></span>
                </span>
            </a>
        </div>
    </aside>

    <!-- Main Portal Workspace Column -->
    <div class="ph-portal-workspace flex-grow-1 min-w-0 d-flex flex-column">
        <!-- Sticky Topbar (Desktop & Mobile) -->
        <header class="ph-portal-topbar sticky-top" id="phPortalTopbar">
            <div class="ph-topbar-inner">
                <div class="d-flex align-items-center gap-2 gap-lg-3 min-w-0">
                    <a href="dashboard.php" class="d-lg-none text-decoration-none flex-shrink-0" aria-label="<?= e(ph_portal_brand_name($cfg['platform']['name'])) ?> Home">
                        <?= ph_portal_mobile_brand($prefix) ?>
                    </a>
                    <div class="min-w-0">
                        <h1 class="ph-topbar-title mb-0"><?= e($pageTitle) ?></h1>
                        <?php if ($portalApp['page_subtitle'] !== ''): ?>
                            <p class="ph-topbar-sub mb-0 d-none d-md-block text-truncate"><?= e($portalApp['page_subtitle']) ?></p>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-2 flex-shrink-0">
                    <?php if (!empty($portal['portal_modules']['marketing_studio']) && $pageId !== 'marketing_studio'): ?>
                        <a href="marketing-studio.php" class="btn ph-btn-lime-sm d-none d-sm-inline-flex">
                            <?= ph_icon('wand', 'ph-icon', 14) ?>
                            <span><?= e($portalApp['strings']['portal']['open_studio']) ?></span>
                        </a>
                    <?php elseif ($pageId !== 'referral_link'): ?>
                        <a href="referral-link.php" class="btn ph-btn-lime-sm d-none d-sm-inline-flex">
                            <?= ph_icon('link', 'ph-icon', 14) ?>
                            <span>Referral Link</span>
                        </a>
                    <?php endif; ?>

                    <!-- Notification Dropdown -->
                    <div class="dropdown">
                        <button type="button"
                                class="ph-topbar-icon-btn position-relative"
                                data-bs-toggle="dropdown"
                                aria-expanded="false"
                                aria-label="Notifications">
                            <?= ph_icon('bell', 'ph-icon', 18) ?>
                        </button>
                        <div class="dropdown-menu dropdown-menu-end ph-topbar-dropdown shadow-lg p-0">
                            <div class="d-flex align-items-center justify-content-between px-3 py-2 border-bottom">
                                <span class="fw-bold small">Notifications</span>
                                <a href="notifications.php" class="small fw-semibold text-decoration-none ph-violet-ink">View all</a>
                            </div>
                            <p class="small ph-muted-text mb-0 p-3">No notifications to show.</p>
                        </div>
                    </div>

                    <!-- Profile Dropdown -->
                    <div class="dropdown">
                        <button type="button"
                                class="ph-topbar-profile-btn"
                                data-bs-toggle="dropdown"
                                aria-expanded="false"
                                aria-label="Creator account menu">
                            <span class="ph-avatar-badge-sm"><?= e($creator['initials']) ?></span>
                            <span class="d-none d-md-inline fw-bold small text-truncate" style="max-width:120px;"><?= e($creator['full_name']) ?></span>
                            <?= ph_icon('chevron-down', 'ph-icon d-none d-md-inline', 14) ?>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end ph-topbar-dropdown shadow-lg">
                            <li class="px-3 py-2 border-bottom">
                                <div class="fw-bold small"><?= e($creator['full_name']) ?></div>
                                <div class="small ph-muted-text"><?= e($creator['category_label']) ?></div>
                            </li>
                            <li><a class="dropdown-item py-2 small fw-semibold" href="profile.php">My Profile</a></li>
                            <?php if (!empty($portal['portal_modules']['membership'])): ?>
                                <li><a class="dropdown-item py-2 small fw-semibold" href="membership.php">Membership &amp; Billing</a></li>
                            <?php endif; ?>
                            <li><a class="dropdown-item py-2 small fw-semibold" href="help.php">Help &amp; Support</a></li>
                            <li><hr class="dropdown-divider my-1"></li>
                            <li><?= ph_logout_form('../logout.php', 'dropdown-item py-2 small fw-semibold text-danger') ?></li>
                        </ul>
                    </div>
                </div>
            </div>
        </header>

        <!-- Account status -->
        <div class="ph-portal-env-bar">
            <div class="container-fluid px-3 px-lg-4">
                <div class="d-flex align-items-center justify-content-between gap-2 flex-wrap">
                    <span class="small d-inline-flex align-items-center gap-2">
                        <span class="ph-announcement-dot" aria-hidden="true"></span>
                        <span>Creator account active</span>
                    </span>
                    <span class="ph-env-code-pill"><?= e($creator['category_label']) ?></span>
                </div>
            </div>
        </div>

        <main id="portalMainContent" class="ph-portal-main flex-grow-1">
            <div class="container-fluid px-3 px-lg-4 py-3 py-lg-4">
