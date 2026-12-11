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
