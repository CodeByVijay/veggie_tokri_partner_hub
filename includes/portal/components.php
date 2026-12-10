<?php
if (!defined('PH_APP_ENTRY')) {
    http_response_code(403);
    exit('Direct access is not permitted.');
}
/**
 * Reusable Procedural UI Components for Creator Portal (Phase 2)
 */

function ph_portal_demo_notice(string $message): string
{
    return '<div class="ph-portal-demo-strip" role="note">'
        . ph_icon('info', 'ph-icon ph-violet-icon flex-shrink-0', 16)
        . '<span>' . e($message) . '</span>'
        . '</div>';
}

function ph_portal_empty_state(string $icon, string $title, string $desc, string $ctaLabel = '', string $ctaHref = ''): string
{
    $btn = '';
    if ($ctaLabel !== '' && $ctaHref !== '') {
        $btn = '<a href="' . e($ctaHref) . '" class="btn ph-btn-violet mt-3">'
            . '<span>' . e($ctaLabel) . '</span>'
            . ph_icon('arrow-right', 'ph-icon', 16)
            . '</a>';
    }

    return '<div class="ph-empty-state text-center">'
        . '<div class="ph-empty-icon mx-auto mb-3">' . ph_icon($icon, 'ph-icon', 26) . '</div>'
        . '<h3 class="h5 fw-bold mb-2">' . e($title) . '</h3>'
        . '<p class="ph-muted-text mb-0 mx-auto" style="max-width:440px;">' . e($desc) . '</p>'
        . $btn
        . '</div>';
}

function ph_portal_video_disabled_banner(array $portalApp): string
{
    $title = $portalApp['strings']['portal']['video_disabled_title'] ?? 'Video & Reels Rendering Disabled';
    $desc  = $portalApp['strings']['portal']['video_disabled_desc'] ?? '';

    return '<div class="ph-disabled-notice" role="note">'
        . '<span class="ph-disabled-icon flex-shrink-0">' . ph_icon('video-off', 'ph-icon', 18) . '</span>'
        . '<div class="min-w-0">'
        . '<div class="fw-bold small">' . e($title) . '</div>'
        . '<div class="small ph-muted-text">' . e($desc) . '</div>'
        . '</div>'
        . '</div>';
}
