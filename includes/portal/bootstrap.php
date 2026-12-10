<?php
if (!defined('PH_APP_ENTRY')) {
    http_response_code(403);
    exit('Direct access is not permitted.');
}
/**
 * Phase 2 Creator Portal Bootstrap (Core PHP 7.3+ & 8.3+ compatible)
 */

require_once __DIR__ . '/../functions.php';

function ph_portal_bootstrap(string $pageId, string $pageTitle, string $pageSubtitle = ''): array
{
    $platformCfg = require __DIR__ . '/../../config/platform.php';
    $portalCfg   = require __DIR__ . '/../../config/portal.php';
    $publicStr   = require __DIR__ . '/../../languages/en.php';
    $portalStr   = require __DIR__ . '/../../languages/portal_en.php';

    return [
        'page_id'       => $pageId,
        'page_title'    => $pageTitle,
        'page_subtitle' => $pageSubtitle,
        'asset_prefix'  => '../',
        'config'        => $platformCfg,
        'portal'        => $portalCfg,
        'public_str'    => $publicStr,
        'strings'       => $portalStr,
    ];
}
