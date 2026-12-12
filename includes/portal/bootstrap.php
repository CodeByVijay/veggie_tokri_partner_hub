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
        $dynamicName = ph_portal_brand_name((string) ($platform['name'] ?? 'Partner Hub'));
        $platform['name'] = $dynamicName;
        $platform['short_name'] = ph_portal_short_name($dynamicName);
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
            'Feature Coming Soon',
            'This feature is not enabled yet and will be available in a future update.'
        );
    }

    $creator['initials'] = ph_creator_initials($creator['full_name']);
    $creator['category_label'] = $public['who_can_join']['categories'][$creator['category']]['title'] ?? 'Creator';
    $assets = ph_portal_partner_assets(ph_database(), (string) $creator['id']);
    $creator['coupon_code'] = $assets['coupon_code'];
    $creator['coupon_is_active'] = $assets['coupon_is_active'];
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
        'coupon_is_active' => false,
        'coupon_status_key' => 'none',
        'coupon_details' => null,
        'referral_code' => '',
        'referral_link' => '',
        'referral_tracking_enabled' => false,
        'sales_summary' => ['total_orders' => 0, 'delivered_orders' => 0],
        'program_settings' => [
            'support_email' => '',
            'support_phone' => '',
            'commission_enabled' => false,
            'payout_enabled' => false,
            'holding_days' => 7,
        ],
    ];

    try {
        $sRows = $pdo->query(
            "SELECT setting_key, setting_value FROM partner_settings
             WHERE setting_key IN ('storefront_canonical_url', 'referral_validity_days', 'support_email', 'support_phone', 'commission_enabled', 'payout_enabled', 'commission_holding_days')"
        )->fetchAll(PDO::FETCH_KEY_PAIR);
    } catch (Throwable $e) {
        $sRows = [];
    }
    $refValidityDays = (int) ($sRows['referral_validity_days'] ?? 0);
    $out['referral_tracking_enabled'] = $refValidityDays > 0;
    $out['program_settings'] = [
        'support_email' => trim((string) ($sRows['support_email'] ?? '')),
        'support_phone' => trim((string) ($sRows['support_phone'] ?? '')),
        'commission_enabled' => ($sRows['commission_enabled'] ?? '0') === '1',
        'payout_enabled' => ($sRows['payout_enabled'] ?? '0') === '1',
        'holding_days' => max(0, (int) ($sRows['commission_holding_days'] ?? 7)),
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
        $nowTs = time();
        $isEnabled = !empty($coupon['is_active']);
        $startsOk = empty($coupon['starts_at']) || strtotime((string) $coupon['starts_at']) <= $nowTs;
        $endsOk = empty($coupon['ends_at']) || strtotime((string) $coupon['ends_at']) >= $nowTs;
        $limitOk = $coupon['usage_limit'] === null || (int) $coupon['used_count'] < (int) $coupon['usage_limit'];

        $statusKey = 'active';
        if (!$isEnabled) {
            $statusKey = 'pending_activation';
        } elseif (!$startsOk) {
            $statusKey = 'scheduled';
        } elseif (!$endsOk) {
            $statusKey = 'expired';
        } elseif (!$limitOk) {
            $statusKey = 'limit_reached';
        }

        $out['coupon_code'] = (string) $coupon['code'];
        $out['coupon_status_key'] = $statusKey;
        $out['coupon_is_active'] = ($statusKey === 'active');
        $out['coupon_details'] = $coupon;
    }

    if ($out['referral_tracking_enabled']) {
        $rStmt = $pdo->prepare(
            'SELECT referral_code FROM partner_referral_links WHERE creator_id = ? AND is_active = 1 LIMIT 1'
        );
        $rStmt->execute([$creatorId]);
        $refCode = (string) ($rStmt->fetchColumn() ?: '');
        if ($refCode !== '') {
            $out['referral_code'] = $refCode;
            $baseUrl = rtrim(trim((string) ($sRows['storefront_canonical_url'] ?? '')), '/');
            $out['referral_link'] = $baseUrl !== '' ? ($baseUrl . '/?ref=' . rawurlencode($refCode)) : ('/?ref=' . rawurlencode($refCode));
        }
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
    $hasRefundItems = false;
    try {
        $hasRefundItems = (bool) $pdo->query("SHOW TABLES LIKE 'refund_request_items'")->fetchColumn();
    } catch (Throwable $e) {
        $hasRefundItems = false;
    }
    $refundSub = $hasRefundItems
        ? ", COALESCE((SELECT SUM(ROUND(rri.amount_inr * 100)) FROM refund_request_items rri INNER JOIN refund_requests rr ON rr.id = rri.refund_request_id WHERE rr.order_id = o.id AND LOWER(rr.status) = 'refunded'), 0) AS confirmed_refund_paise"
        : ', 0 AS confirmed_refund_paise';

    $hasComm = ph_step_c_tables_ready($pdo);
    $commSelect = $hasComm
        ? ', pc.eligible_amount_paise, pc.rate_percent, pc.commission_paise, pc.reversed_paise, pc.status AS commission_status'
        : ', NULL AS eligible_amount_paise, NULL AS rate_percent, NULL AS commission_paise, NULL AS reversed_paise, NULL AS commission_status';
    $commJoin = $hasComm ? ' LEFT JOIN partner_commissions pc ON pc.order_id = poa.order_id AND pc.creator_id = poa.creator_id' : '';
    $stmt = $pdo->prepare(
        "SELECT poa.attribution_source, poa.coupon_code_snapshot, poa.referral_code_snapshot,
                poa.attributed_at,
                o.order_number, o.subtotal, o.discount_total, o.grand_total, o.payment_status, o.status AS order_status, o.placed_at{$refundSub}{$commSelect}
         FROM partner_order_attributions poa
         INNER JOIN orders o ON o.id = poa.order_id{$commJoin}
         WHERE poa.creator_id = ?
         ORDER BY o.placed_at DESC, poa.order_id DESC
         LIMIT ?"
    );
    $stmt->bindValue(1, $creatorId);
    $stmt->bindValue(2, max(1, min(100, $limit)), PDO::PARAM_INT);
    $stmt->execute();
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    if (!is_array($rows)) {
        return [];
    }
    foreach ($rows as &$r) {
        $ost = strtolower(trim((string) ($r['order_status'] ?? '')));
        $pst = strtolower(trim((string) ($r['payment_status'] ?? '')));
        if ($ost === 'cancelled' || $ost === 'refunded' || $pst === 'refunded') {
            $r['net_product_sales_paise'] = 0;
        } else {
            $basePaise = max(0, (int) round(((float) ($r['subtotal'] ?? 0) - (float) ($r['discount_total'] ?? 0)) * 100));
            $refPaise = max(0, (int) ($r['confirmed_refund_paise'] ?? 0));
            $r['net_product_sales_paise'] = max(0, $basePaise - $refPaise);
        }
    }
    unset($r);

    return $rows;
}

function ph_paise_to_inr(int $paise): string
{
    $neg = $paise < 0;
    $abs = abs($paise);
    return ($neg ? '-' : '') . intdiv($abs, 100) . '.' . str_pad((string) ($abs % 100), 2, '0', STR_PAD_LEFT);
}

function ph_step_c_tables_ready(PDO $pdo): bool
{
    static $ready = null;
    if ($ready !== null) {
        return $ready;
    }
    try {
        $stmt = $pdo->query(
            "SELECT COUNT(*) FROM information_schema.TABLES
             WHERE TABLE_SCHEMA = DATABASE()
               AND TABLE_NAME IN ('partner_commissions', 'partner_commission_ledger', 'partner_payout_details', 'partner_payout_requests')"
        );
        $ready = ((int) $stmt->fetchColumn()) === 4;
    } catch (Throwable $e) {
        $ready = false;
    }
    return $ready;
}

function ph_portal_financial_summary(PDO $pdo, string $creatorId, bool $forUpdate = false): array
{
    $out = [
        'pending_paise' => 0,
        'on_hold_paise' => 0,
        'available_paise' => 0,
        'reserved_paise' => 0,
        'paid_paise' => 0,
        'adjustments_paise' => 0,
        'reversed_total_paise' => 0,
        'commission_enabled' => false,
        'holding_days' => 7,
        'payout_enabled' => false,
        'min_withdrawal_paise' => 20000,
        'payout_processing_days' => '',
    ];
    if (!ph_step_c_tables_ready($pdo)) {
        return $out;
    }
    $lock = $forUpdate ? ' FOR UPDATE' : '';
    $cStmt = $pdo->prepare(
        "SELECT status, reversed_paise, GREATEST(0, commission_paise - reversed_paise) AS net_paise
         FROM partner_commissions WHERE creator_id = ?$lock"
    );
    $cStmt->execute([$creatorId]);
    $earnedAvail = 0;
    while ($row = $cStmt->fetch(PDO::FETCH_ASSOC)) {
        $st = (string) ($row['status'] ?? '');
        $net = (int) ($row['net_paise'] ?? 0);
        $out['reversed_total_paise'] += max(0, (int) ($row['reversed_paise'] ?? 0));
        if ($st === 'pending') {
            $out['pending_paise'] += $net;
        } elseif ($st === 'on_hold') {
            $out['on_hold_paise'] += $net;
        } elseif (in_array($st, ['available', 'reserved', 'paid'], true)) {
            $earnedAvail += $net;
        }
    }

    $adjStmt = $pdo->prepare(
        "SELECT COALESCE(SUM(ABS(amount_paise)), 0) FROM partner_commission_ledger
         WHERE creator_id = ? AND entry_type = 'negative_adjustment'"
    );
    $adjStmt->execute([$creatorId]);
    $out['adjustments_paise'] = (int) $adjStmt->fetchColumn();

    $pStmt = $pdo->prepare("SELECT status, amount_paise FROM partner_payout_requests WHERE creator_id = ?$lock");
    $pStmt->execute([$creatorId]);
    while ($pr = $pStmt->fetch(PDO::FETCH_ASSOC)) {
        $st = (string) ($pr['status'] ?? '');
        $amt = (int) ($pr['amount_paise'] ?? 0);
        if (in_array($st, ['pending', 'approved'], true)) {
            $out['reserved_paise'] += $amt;
        } elseif ($st === 'paid') {
            $out['paid_paise'] += $amt;
        }
    }
    $rawAvail = $earnedAvail - $out['reserved_paise'] - $out['paid_paise'];
    $out['available_paise'] = max(0, $rawAvail);
    $out['adjustments_paise'] = $rawAvail < 0 ? abs($rawAvail) : 0;

    $sRows = $pdo->query(
        "SELECT setting_key, setting_value FROM partner_settings
         WHERE setting_key IN ('commission_enabled', 'commission_holding_days', 'payout_enabled', 'min_withdrawal_inr', 'payout_processing_days')"
    )->fetchAll(PDO::FETCH_KEY_PAIR);
    $out['commission_enabled'] = trim((string) ($sRows['commission_enabled'] ?? '0')) === '1';
    $out['holding_days'] = max(0, (int) ($sRows['commission_holding_days'] ?? 7));
    $out['payout_enabled'] = trim((string) ($sRows['payout_enabled'] ?? '0')) === '1';
    $minInr = (float) ($sRows['min_withdrawal_inr'] ?? 200);
    $out['min_withdrawal_paise'] = max(100, (int) round($minInr * 100));
    $out['payout_processing_days'] = trim((string) ($sRows['payout_processing_days'] ?? ''));

    return $out;
}

function ph_utc_to_ist(?string $utc, string $format = 'd M Y, h:i A \I\S\T'): string
{
    if ($utc === null || trim($utc) === '') {
        return '—';
    }
    try {
        return (new DateTimeImmutable($utc, new DateTimeZone('UTC')))
            ->setTimezone(new DateTimeZone('Asia/Kolkata'))
            ->format($format);
    } catch (Throwable $e) {
        return $utc;
    }
}

/**
 * Upcoming commission release schedule strictly scoped to authenticated creatorId.
 *
 * @return array{
 *   next_release: ?array<string, mixed>,
 *   grouped_dates: list<array<string, mixed>>,
 *   order_rows: list<array<string, mixed>>
 * }
 */
function ph_portal_release_schedule(PDO $pdo, string $creatorId): array
{
    $out = ['next_release' => null, 'grouped_dates' => [], 'order_rows' => []];
    if (!ph_step_c_tables_ready($pdo)) {
        return $out;
    }
    $hasReviewCol = (int) $pdo->query(
        "SELECT COUNT(*) FROM information_schema.COLUMNS
         WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'partner_commissions' AND COLUMN_NAME = 'refund_review_required'"
    )->fetchColumn() > 0;
    $revCol = $hasReviewCol ? 'pc.refund_review_required' : '0 AS refund_review_required';

    $stmt = $pdo->prepare(
        "SELECT pc.id, pc.status, pc.commission_paise, pc.reversed_paise, pc.holding_ends_at,
                {$revCol}, o.order_number, o.status AS order_status
         FROM partner_commissions pc
         INNER JOIN orders o ON o.id = pc.order_id
         WHERE pc.creator_id = ?
           AND pc.status IN ('pending', 'on_hold')
           AND (pc.commission_paise - pc.reversed_paise) > 0
         ORDER BY (pc.holding_ends_at IS NULL) ASC, pc.holding_ends_at ASC, pc.id ASC"
    );
    $stmt->execute([$creatorId]);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];

    $nowTs = time();
    $grouped = [];
    $tzUtc = new DateTimeZone('UTC');
    $tzIst = new DateTimeZone('Asia/Kolkata');

    foreach ($rows as $r) {
        $netPaise = max(0, (int) $r['commission_paise'] - (int) $r['reversed_paise']);
        $st = (string) $r['status'];
        $reviewReq = !empty($r['refund_review_required']);
        $holdUtc = isset($r['holding_ends_at']) ? trim((string) $r['holding_ends_at']) : '';

        $releaseLabel = 'Pending delivery — eligible after delivery';
        $releaseEpoch = null;
        $awaitingCron = false;

        if ($reviewReq) {
            $releaseLabel = 'Held — Refund / Manual Review';
        } elseif ($st === 'on_hold' && $holdUtc !== '') {
            $epoch = (int) strtotime($holdUtc . ' UTC');
            $releaseEpoch = $epoch;
            if ($epoch <= $nowTs) {
                $awaitingCron = true;
                $releaseLabel = 'Awaiting Release Processing';
            } else {
                $releaseLabel = ph_utc_to_ist($holdUtc);
            }

            $istDateKey = (new DateTimeImmutable($holdUtc, $tzUtc))->setTimezone($tzIst)->format('Y-m-d');
            $istDateLabel = (new DateTimeImmutable($holdUtc, $tzUtc))->setTimezone($tzIst)->format('d M Y');
            if (!isset($grouped[$istDateKey])) {
                $grouped[$istDateKey] = [
                    'date_key' => $istDateKey,
                    'date_label' => $istDateLabel,
                    'orders_count' => 0,
                    'amount_paise' => 0,
                    'awaiting_processing' => $awaitingCron,
                ];
            }
            $grouped[$istDateKey]['orders_count']++;
            $grouped[$istDateKey]['amount_paise'] += $netPaise;
            if ($awaitingCron) {
                $grouped[$istDateKey]['awaiting_processing'] = true;
            }

            if ($out['next_release'] === null) {
                $out['next_release'] = [
                    'amount_paise' => $netPaise,
                    'release_ist' => $releaseLabel,
                    'release_epoch' => $epoch,
                    'awaiting_processing' => $awaitingCron,
                    'orders_count' => 1,
                ];
            } elseif ((int) $out['next_release']['release_epoch'] === $epoch) {
                $out['next_release']['amount_paise'] += $netPaise;
                $out['next_release']['orders_count']++;
            }
        }

        $out['order_rows'][] = [
            'order_number' => (string) $r['order_number'],
            'order_status' => ucwords(str_replace('_', ' ', (string) $r['order_status'])),
            'commission_status' => $reviewReq ? 'Under Review' : ($st === 'pending' ? 'Pending Delivery' : ($awaitingCron ? 'Awaiting Release Processing' : 'On Hold')),
            'net_commission_paise' => $netPaise,
            'release_label' => $releaseLabel,
        ];
    }

    $out['grouped_dates'] = array_values($grouped);

    return $out;
}

function ph_portal_commission_history(PDO $pdo, string $creatorId, int $limit = 50): array
{
    if (!ph_step_c_tables_ready($pdo)) {
        return [];
    }
    $stmt = $pdo->prepare(
        'SELECT pc.rate_percent, pc.eligible_amount_paise, pc.commission_paise, pc.reversed_paise,
                pc.status, pc.holding_ends_at, pc.created_at, o.order_number
         FROM partner_commissions pc
         INNER JOIN orders o ON o.id = pc.order_id
         WHERE pc.creator_id = ?
         ORDER BY pc.created_at DESC, pc.id DESC
         LIMIT ?'
    );
    $stmt->bindValue(1, $creatorId);
    $stmt->bindValue(2, max(1, min(100, $limit)), PDO::PARAM_INT);
    $stmt->execute();
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    return is_array($rows) ? $rows : [];
}

function ph_portal_payout_history(PDO $pdo, string $creatorId, int $limit = 50): array
{
    if (!ph_step_c_tables_ready($pdo)) {
        return [];
    }
    $stmt = $pdo->prepare(
        'SELECT request_number, amount_paise, payment_method, payout_snapshot_json, status,
                transaction_reference, paid_date, paid_at, reviewed_at, rejection_reason, requested_at
         FROM partner_payout_requests
         WHERE creator_id = ?
         ORDER BY requested_at DESC, id DESC
         LIMIT ?'
    );
    $stmt->bindValue(1, $creatorId);
    $stmt->bindValue(2, max(1, min(100, $limit)), PDO::PARAM_INT);
    $stmt->execute();
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    return is_array($rows) ? $rows : [];
}

function ph_portal_payout_details(PDO $pdo, string $creatorId): ?array
{
    if (!ph_step_c_tables_ready($pdo)) {
        return null;
    }
    $stmt = $pdo->prepare('SELECT * FROM partner_payout_details WHERE creator_id = ? LIMIT 1');
    $stmt->execute([$creatorId]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    return is_array($row) ? $row : null;
}

function ph_save_payout_details(PDO $pdo, string $creatorId, array $input): array
{
    if (!ph_step_c_tables_ready($pdo)) {
        return ['ok' => false, 'message' => 'Payout details storage is not available yet.'];
    }
    $method = trim((string) ($input['preferred_method'] ?? 'upi'));
    if (!in_array($method, ['upi', 'bank_transfer'], true)) {
        return ['ok' => false, 'message' => 'Choose UPI or Bank Transfer.'];
    }
    $upi = trim((string) ($input['upi_id'] ?? ''));
    $holder = trim((string) ($input['account_holder_name'] ?? ''));
    $bank = trim((string) ($input['bank_name'] ?? ''));
    $accNum = preg_replace('/\s+/', '', trim((string) ($input['account_number'] ?? '')));
    $ifsc = strtoupper(trim((string) ($input['ifsc_code'] ?? '')));

    if ($method === 'upi' && ($upi === '' || strlen($upi) > 120 || strpos($upi, '@') === false)) {
        return ['ok' => false, 'message' => 'Enter a valid UPI ID (e.g. name@bank).'];
    }
    $existing = ph_portal_payout_details($pdo, $creatorId);
    $last4 = $existing['account_number_last4'] ?? null;
    $masked = $existing['account_number_masked'] ?? null;
    $encrypted = $existing['account_number_encrypted'] ?? null;
    if ($accNum !== '') {
        if (!ctype_digit($accNum) || strlen($accNum) < 6 || strlen($accNum) > 20) {
            return ['ok' => false, 'message' => 'Enter a valid bank account number (6-20 digits).'];
        }
        $last4 = substr($accNum, -4);
        $masked = str_repeat('X', max(4, strlen($accNum) - 4)) . $last4;
        $keyPath = '/var/www/html/Apni_Tokri/storage/secrets/master.key';
        if (function_exists('sodium_crypto_secretbox') && is_readable($keyPath)) {
            $rawKey = @file_get_contents($keyPath);
            if (is_string($rawKey) && strlen($rawKey) >= SODIUM_CRYPTO_SECRETBOX_KEYBYTES) {
                $nonce = random_bytes(SODIUM_CRYPTO_SECRETBOX_NONCEBYTES);
                $encrypted = base64_encode($nonce . sodium_crypto_secretbox($accNum, $nonce, substr($rawKey, 0, SODIUM_CRYPTO_SECRETBOX_KEYBYTES)));
            }
        }
    }
    if ($method === 'bank_transfer') {
        if ($holder === '' || $bank === '' || !$last4 || preg_match('/^[A-Z]{4}0[A-Z0-9]{6}$/', $ifsc) !== 1) {
            return ['ok' => false, 'message' => 'Enter account holder name, bank name, account number, and valid IFSC code.'];
        }
    }

    $hasEncCol = false;
    try {
        $colChk = $pdo->query("SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'partner_payout_details' AND COLUMN_NAME = 'account_number_encrypted'");
        $hasEncCol = ((int) $colChk->fetchColumn()) > 0;
    } catch (Throwable $e) {
        $hasEncCol = false;
    }

    if ($hasEncCol) {
        $pdo->prepare(
            'INSERT INTO partner_payout_details
             (creator_id, preferred_method, upi_id, account_holder_name, bank_name, account_number_last4, account_number_masked, account_number_encrypted, ifsc_code)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
             ON DUPLICATE KEY UPDATE
               preferred_method = VALUES(preferred_method),
               upi_id = VALUES(upi_id),
               account_holder_name = VALUES(account_holder_name),
               bank_name = VALUES(bank_name),
               account_number_last4 = VALUES(account_number_last4),
               account_number_masked = VALUES(account_number_masked),
               account_number_encrypted = VALUES(account_number_encrypted),
               ifsc_code = VALUES(ifsc_code)'
        )->execute([$creatorId, $method, $upi ?: null, $holder ?: null, $bank ?: null, $last4, $masked, $encrypted, $ifsc ?: null]);
    } else {
        $pdo->prepare(
            'INSERT INTO partner_payout_details
             (creator_id, preferred_method, upi_id, account_holder_name, bank_name, account_number_last4, account_number_masked, ifsc_code)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)
             ON DUPLICATE KEY UPDATE
               preferred_method = VALUES(preferred_method),
               upi_id = VALUES(upi_id),
               account_holder_name = VALUES(account_holder_name),
               bank_name = VALUES(bank_name),
               account_number_last4 = VALUES(account_number_last4),
               account_number_masked = VALUES(account_number_masked),
               ifsc_code = VALUES(ifsc_code)'
        )->execute([$creatorId, $method, $upi ?: null, $holder ?: null, $bank ?: null, $last4, $masked, $ifsc ?: null]);
    }

    return ['ok' => true, 'message' => 'Payout details saved.'];
}

function ph_request_payout(PDO $pdo, string $creatorId, int $amountPaise, string $method): array
{
    if (!ph_step_c_tables_ready($pdo)) {
        return ['ok' => false, 'message' => 'Payouts are not enabled yet.'];
    }
    if (!in_array($method, ['upi', 'bank_transfer'], true)) {
        return ['ok' => false, 'message' => 'Select a valid payout method.'];
    }
    $pdo->beginTransaction();
    try {
        $cStmt = $pdo->prepare('SELECT status FROM partner_creators WHERE id = ? FOR UPDATE');
        $cStmt->execute([$creatorId]);
        if ((string) ($cStmt->fetchColumn() ?: '') !== 'active') {
            $pdo->rollBack();
            return ['ok' => false, 'message' => 'Only active partners can request payouts.'];
        }
        $fin = ph_portal_financial_summary($pdo, $creatorId, true);
        if (!$fin['payout_enabled']) {
            $pdo->rollBack();
            return ['ok' => false, 'message' => 'Payout requests are currently disabled.'];
        }
        $hasRevCol = (int) ($pdo->query("SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'partner_commissions' AND COLUMN_NAME = 'review_required'")->fetchColumn() ?: 0) > 0;
        if ($hasRevCol) {
            $revStmt = $pdo->prepare('SELECT 1 FROM partner_commissions WHERE creator_id = ? AND review_required = 1 LIMIT 1');
            $revStmt->execute([$creatorId]);
            if ($revStmt->fetchColumn()) {
                $pdo->rollBack();
                return ['ok' => false, 'message' => 'Withdrawals are paused while a pending refund commission review is resolved.'];
            }
        }
        if ($amountPaise < $fin['min_withdrawal_paise']) {
            $pdo->rollBack();
            return ['ok' => false, 'message' => 'Minimum withdrawal is ₹' . ph_paise_to_inr($fin['min_withdrawal_paise']) . '.'];
        }
        if ($amountPaise > $fin['available_paise']) {
            $pdo->rollBack();
            return ['ok' => false, 'message' => 'Requested amount exceeds available balance.'];
        }
        $details = ph_portal_payout_details($pdo, $creatorId);
        if (!$details || ($method === 'upi' && empty($details['upi_id'])) || ($method === 'bank_transfer' && empty($details['account_number_last4']))) {
            $pdo->rollBack();
            return ['ok' => false, 'message' => 'Configure your ' . ($method === 'upi' ? 'UPI ID' : 'bank details') . ' in My Profile first.'];
        }

        $reqNum = 'PAY-' . gmdate('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
        $snap = $method === 'upi'
            ? ['method' => 'upi', 'upi_id' => (string) $details['upi_id']]
            : ['method' => 'bank_transfer', 'account_holder_name' => (string) $details['account_holder_name'], 'bank_name' => (string) $details['bank_name'], 'account_number_masked' => (string) $details['account_number_masked'], 'ifsc_code' => (string) $details['ifsc_code']];

        $pdo->prepare(
            "INSERT INTO partner_payout_requests (request_number, creator_id, amount_paise, payment_method, payout_snapshot_json, status, requested_at)
             VALUES (?, ?, ?, ?, ?, 'pending', UTC_TIMESTAMP())"
        )->execute([$reqNum, $creatorId, $amountPaise, $method, json_encode($snap, JSON_UNESCAPED_UNICODE)]);
        $reqId = (int) $pdo->lastInsertId();

        $pdo->prepare(
            "INSERT INTO partner_commission_ledger (creator_id, payout_request_id, entry_type, amount_paise, idempotency_key, notes, created_at)
             VALUES (?, ?, 'payout_reserved', ?, ?, ?, UTC_TIMESTAMP())"
        )->execute([$creatorId, $reqId, -$amountPaise, 'payout_res:' . $reqId, 'Payout requested (' . $reqNum . ')']);

        $pdo->commit();
        return ['ok' => true, 'message' => 'Payout request ' . $reqNum . ' submitted.'];
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        return ['ok' => false, 'message' => 'Could not submit payout request.'];
    }
}
