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

/**
 * Build a shareable promotional message using only active, valid coupon and referral assets.
 */
function ph_portal_build_share_message(array $creator, string $currency, string $brandName): string
{
    $couponCode = trim((string) ($creator['coupon_code'] ?? ''));
    $couponActive = !empty($creator['coupon_is_active']);
    $details = is_array($creator['coupon_details'] ?? null) ? $creator['coupon_details'] : null;
    $refLink = trim((string) ($creator['referral_link'] ?? ''));
    $refEnabled = !empty($creator['referral_tracking_enabled']);

    $parts = [];
    if ($couponActive && $couponCode !== '' && $details !== null) {
        $disc = ($details['discount_type'] ?? '') === 'percent'
            ? ((float) $details['discount_value'] . '% OFF')
            : ($currency . number_format((float) $details['discount_value'], 0) . ' OFF');
        $minPart = ($details['min_cart_value'] !== null && (float) $details['min_cart_value'] > 0)
            ? (' on orders above ' . $currency . number_format((float) $details['min_cart_value'], 0))
            : '';
        $parts[] = "Use my code {$couponCode} for {$disc}{$minPart} on {$brandName}!";
    }
    if ($refEnabled && $refLink !== '') {
        $parts[] = ($parts !== [] ? 'Shop here: ' : "Shop {$brandName} using my link: ") . $refLink;
    }

    return implode(' ', $parts);
}
