<?php
declare(strict_types=1);

if (!defined('PH_APP_ENTRY')) {
    http_response_code(403);
    exit('Direct access is not permitted.');
}

require_once __DIR__ . '/../auth.php';

function ph_portal_bootstrap(string $pageId, string $pageTitle, string $pageSubtitle = ''): array
{
    try {
        ph_start_session(true);
        $creator = ph_current_creator();
        if (!$creator) {
            ph_redirect('../login.php');
        }
        if ($creator['status'] !== 'active') {
            ph_redirect('../account-status.php');
        }

        $platform = require __DIR__ . '/../../config/platform.php';
        $portal = require __DIR__ . '/../../config/portal.php';
        $public = require __DIR__ . '/../../languages/en.php';
        $strings = require __DIR__ . '/../../languages/portal_en.php';
        $rules = ph_feature_rules(ph_database(), (string) $creator['id']);
        foreach ($portal['feature_permissions'] as $key => $feature) {
            $portal['feature_permissions'][$key]['status'] = ph_feature_mode($key, $rules[$key] ?? [], $creator['status']);
        }
    } catch (Throwable $e) {
        ph_unavailable(true);
    }

    if (array_key_exists($pageId, $portal['portal_modules'] ?? []) && empty($portal['portal_modules'][$pageId])) {
        ph_auth_problem(
            403,
            'Module Not Available in MVP',
            'This feature is currently disabled for the Partner Hub MVP launch and will be enabled in a future update.'
        );
    }

    $creator['initials'] = ph_creator_initials($creator['full_name']);
    $creator['category_label'] = $public['who_can_join']['categories'][$creator['category']]['title'] ?? 'Creator';
    $assets = ph_portal_partner_assets(ph_database(), (string) $creator['id']);
    $creator['coupon_code'] = $assets['coupon_code'];
    $creator['coupon_details'] = $assets['coupon_details'];
    $creator['referral_code'] = $assets['referral_code'];
    $creator['referral_link'] = $assets['referral_link'];
    $creator['sales_summary'] = $assets['sales_summary'];
    $portal['creator'] = $creator;

    return [
        'page_id' => $pageId,
        'page_title' => $pageTitle,
        'page_subtitle' => $pageSubtitle,
        'asset_prefix' => '../',
        'config' => $platform,
        'portal' => $portal,
        'public_str' => $public,
        'strings' => $strings,
    ];
}

function ph_creator_initials(string $name): string
{
    $words = preg_split('/\s+/u', $name, 2);
    $initials = '';
    foreach ($words ?: [] as $word) {
        if (preg_match('/^\X/u', $word, $first) === 1) {
            $initials .= $first[0];
        }
    }
    return $initials !== '' ? strtoupper($initials) : 'PH';
}

function ph_feature_rules(PDO $pdo, string $creatorId): array
{
    $stmt = $pdo->prepare(
        'SELECT f.feature_key, f.access_mode, pf.is_allowed AS plan_allowed, cf.is_allowed AS creator_allowed
         FROM partner_features f
         LEFT JOIN partner_creator_memberships m
           ON m.creator_id = ? AND m.starts_at <= CURRENT_TIMESTAMP
              AND (m.ends_at IS NULL OR m.ends_at > CURRENT_TIMESTAMP)
         LEFT JOIN partner_membership_plans plan ON plan.id = m.plan_id AND plan.is_enabled = 1
         LEFT JOIN partner_plan_features pf ON pf.feature_id = f.id AND pf.plan_id = plan.id
         LEFT JOIN partner_creator_features cf ON cf.feature_id = f.id AND cf.creator_id = ?'
    );
    $stmt->execute([$creatorId, $creatorId]);
    return $stmt->fetchAll(PDO::FETCH_UNIQUE | PDO::FETCH_ASSOC);
}

function ph_feature_mode(string $key, array $rule, string $status, bool $integrated = false): string
{
    $mode = $rule['access_mode'] ?? 'disabled';
    if ($status !== 'active' || $mode === 'disabled'
        || in_array($key, ['ai_video_generation', 'reels_video_render', 'ffmpeg_execution'], true)) {
        return 'disabled';
    }
    if ($key === 'ai_marketing_tools') {
        return in_array($mode, ['enabled', 'preview_only'], true) ? 'preview_only' : 'disabled';
    }
    if (!$integrated || $mode !== 'enabled') {
        return 'disabled';
    }

    $allowed = $rule['creator_allowed'] ?? $rule['plan_allowed'] ?? 0;
    return (string) $allowed === '1' ? 'enabled' : 'disabled';
}

function ph_step_b_tables_ready(PDO $pdo): bool
{
    static $ready = null;
    if ($ready !== null) {
        return $ready;
    }
    try {
        $stmt = $pdo->query(
            "SELECT COUNT(*) FROM information_schema.TABLES
             WHERE TABLE_SCHEMA = DATABASE()
               AND TABLE_NAME IN ('partner_coupon_assignments', 'partner_referral_links', 'partner_order_attributions')"
        );
        $ready = ((int) $stmt->fetchColumn()) === 3;
    } catch (Throwable $e) {
        $ready = false;
    }
    return $ready;
}

function ph_portal_partner_assets(PDO $pdo, string $creatorId): array
{
    $out = [
        'coupon_code' => '',
        'coupon_details' => null,
        'referral_code' => '',
        'referral_link' => '',
        'sales_summary' => ['total_orders' => 0, 'delivered_orders' => 0],
    ];
    if (!ph_step_b_tables_ready($pdo)) {
        return $out;
    }

    $cStmt = $pdo->prepare(
        'SELECT cp.code, cp.discount_type, cp.discount_value, cp.min_cart_value, cp.max_discount,
                cp.usage_limit, cp.used_count, cp.per_customer_limit, cp.starts_at, cp.ends_at,
                cp.is_active, cp.first_order_only
         FROM partner_coupon_assignments pca
         INNER JOIN coupons cp ON cp.id = pca.coupon_id
         WHERE pca.creator_id = ? AND pca.is_active = 1
         LIMIT 1'
    );
    $cStmt->execute([$creatorId]);
    $coupon = $cStmt->fetch(PDO::FETCH_ASSOC);
    if ($coupon) {
        $out['coupon_code'] = (string) $coupon['code'];
        $out['coupon_details'] = $coupon;
    }

    $rStmt = $pdo->prepare(
        'SELECT referral_code FROM partner_referral_links WHERE creator_id = ? AND is_active = 1 LIMIT 1'
    );
    $rStmt->execute([$creatorId]);
    $refCode = (string) ($rStmt->fetchColumn() ?: '');
    if ($refCode !== '') {
        $out['referral_code'] = $refCode;
        $urlStmt = $pdo->query(
            "SELECT setting_value FROM partner_settings WHERE setting_key = 'storefront_canonical_url' LIMIT 1"
        );
        $baseUrl = rtrim(trim((string) ($urlStmt->fetchColumn() ?: '')), '/');
        $out['referral_link'] = $baseUrl !== '' ? ($baseUrl . '/?ref=' . rawurlencode($refCode)) : ('/?ref=' . rawurlencode($refCode));
    }

    $sStmt = $pdo->prepare(
        "SELECT COUNT(*) AS total_orders,
                SUM(CASE WHEN LOWER(o.status) = 'delivered' THEN 1 ELSE 0 END) AS delivered_orders
         FROM partner_order_attributions poa
         INNER JOIN orders o ON o.id = poa.order_id
         WHERE poa.creator_id = ?"
    );
    $sStmt->execute([$creatorId]);
    $sRow = $sStmt->fetch(PDO::FETCH_ASSOC);
    if ($sRow) {
        $out['sales_summary'] = [
            'total_orders' => (int) ($sRow['total_orders'] ?? 0),
            'delivered_orders' => (int) ($sRow['delivered_orders'] ?? 0),
        ];
    }

    return $out;
}

/**
 * Strictly scoped to authenticated creator ID. Never selects customer PII.
 */
function ph_portal_attributed_orders(PDO $pdo, string $creatorId, int $limit = 50): array
{
    if (!ph_step_b_tables_ready($pdo)) {
        return [];
    }
    $stmt = $pdo->prepare(
        'SELECT poa.attribution_source, poa.coupon_code_snapshot, poa.referral_code_snapshot,
                poa.attributed_at,
                o.order_number, o.grand_total, o.payment_status, o.status AS order_status, o.placed_at
         FROM partner_order_attributions poa
         INNER JOIN orders o ON o.id = poa.order_id
         WHERE poa.creator_id = ?
         ORDER BY o.placed_at DESC, poa.order_id DESC
         LIMIT ?'
    );
    $stmt->bindValue(1, $creatorId);
    $stmt->bindValue(2, max(1, min(100, $limit)), PDO::PARAM_INT);
    $stmt->execute();
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    return is_array($rows) ? $rows : [];
}
