<?php
/**
 * Core Helper Functions for Partner Hub V4 (PHP 7.3+ & 8.3+ compatible, procedural)
 */

declare(strict_types=1);

if (!defined('PH_APP_ENTRY')) {
    http_response_code(403);
    exit('Direct access is not permitted.');
}

/**
 * Load centralized platform configuration and English UI copy.
 */
function ph_bootstrap(string $pageKey = 'home'): array
{
    $config  = require __DIR__ . '/../config/platform.php';
    $strings = require __DIR__ . '/../languages/en.php';

    $dynamicName = ph_portal_brand_name((string) ($config['platform']['name'] ?? 'Partner Hub'));
    $config['platform']['name'] = $dynamicName;
    $config['platform']['short_name'] = ph_portal_short_name($dynamicName);

    return [
        'config'       => $config,
        'lang'         => 'en',
        'page'         => $pageKey,
        'translations' => $strings,
    ];
}

/**
 * Escape HTML safely.
 *
 * @param string|int|float|null $value
 */
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Retrieve a nested copy string using dot notation, replacing placeholders.
 */
function t(array $app, string $key, array $replacements = []): string
{
    $value = ph_array_get($app['translations'], $key);
    if (!is_string($value)) {
        return $key;
    }

    $defaults = [
        '{platform}' => ph_portal_brand_name((string) ($app['config']['platform']['name'] ?? 'Partner Hub')),
        '{year}'     => date('Y'),
        '{currency}' => $app['config']['platform']['currency']['symbol'],
    ];

    return strtr($value, array_merge($defaults, $replacements));
}

/**
 * Retrieve a nested copy array.
 */
function t_array(array $app, string $key): array
{
    $value = ph_array_get($app['translations'], $key);
    return is_array($value) ? $value : [];
}

/**
 * Dot-notation array lookup helper.
 *
 * @param mixed $default
 * @return mixed
 */
function ph_array_get(array $array, string $key, $default = null)
{
    if (array_key_exists($key, $array)) {
        return $array[$key];
    }
    $current = $array;
    foreach (explode('.', $key) as $segment) {
        if (!is_array($current) || !array_key_exists($segment, $current)) {
            return $default;
        }
        $current = $current[$segment];
    }
    return $current;
}

/**
 * Format INR currency in Indian numbering style when needed for transparent plan tables.
 *
 * @param int|float $amount
 */
function ph_format_inr($amount, string $symbol = '₹'): string
{
    $isNegative = $amount < 0;
    $num = (int) round(abs($amount));
    $str = (string) $num;

    if (strlen($str) > 3) {
        $lastThree = substr($str, -3);
        $rest = substr($str, 0, -3);
        $rest = preg_replace('/\B(?=(\d{2})+(?!\d))/', ',', $rest);
        $formatted = $rest . ',' . $lastThree;
    } else {
        $formatted = $str;
    }

    return ($isNegative ? '-' : '') . $symbol . $formatted;
}

/**
 * Check if a landing page section is enabled in centralized configuration.
 */
function ph_section_visible(array $app, string $sectionId): bool
{
    $vis = $app['config']['sections']['visibility'][$sectionId] ?? false;
    if ($sectionId === 'testimonials') {
        return $vis && !empty($app['config']['features']['testimonials']) && !empty($app['config']['testimonials']['enabled']);
    }
    if ($sectionId === 'marketing_studio') {
        return $vis && !empty($app['config']['features']['marketing_studio']);
    }
    if ($sectionId === 'share_your_way') {
        return $vis && !empty($app['config']['features']['share_your_way']);
    }
    if ($sectionId === 'dashboard_preview') {
        return $vis && !empty($app['config']['features']['dashboard_preview']);
    }
    if ($sectionId === 'plans') {
        return $vis && !empty($app['config']['features']['membership_plans']);
    }
    return (bool) $vis;
}

/**
 * Render crisp local inline SVG icons (zero external dependencies).
 */
function ph_icon(string $name, string $class = 'ph-icon', int $size = 20): string
{
    $paths = [
        'sparkles'      => '<path d="M9.937 15.5A2 2 0 0 0 8.5 14.063l-6.135-1.582a.5.5 0 0 1 0-.962L8.5 9.936A2 2 0 0 0 9.937 8.5l1.582-6.135a.5.5 0 0 1 .963 0L14.063 8.5A2 2 0 0 0 15.5 9.937l6.135 1.581a.5.5 0 0 1 0 .964L15.5 14.063a2 2 0 0 0-1.437 1.437l-1.582 6.135a.5.5 0 0 1-.963 0z"/><path d="M20 3v4"/><path d="M22 5h-4"/>',
        'home'          => '<path d="M15 21v-8a1 1 0 0 0-1-1h-4a1 1 0 0 0-1 1v8"/><path d="M3 10a2 2 0 0 1 .709-1.528l7-5.999a2 2 0 0 1 2.582 0l7 5.999A2 2 0 0 1 21 10v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>',
        'graduation'    => '<path d="M21.42 10.922a1 1 0 0 0-.019-1.838L12.83 5.18a2 2 0 0 0-1.66 0L2.6 9.08a1 1 0 0 0 0 1.832l8.57 3.908a2 2 0 0 0 1.66 0z"/><path d="M22 10v6"/><path d="M6 12.5V16a6 3 0 0 0 12 0v-3.5"/>',
        'briefcase'     => '<path d="M16 20V4a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/><rect width="20" height="14" x="2" y="6" rx="2"/>',
        'utensils'      => '<path d="M3 2v7c0 1.1.9 2 2 2h4a2 2 0 0 0 2-2V2"/><path d="M7 2v20"/><path d="M21 15V2a5 5 0 0 0-5 5v6c0 1.1.9 2 2 2h3Zm0 0v7"/>',
        'flame'         => '<path d="M8.5 14.5A2.5 2.5 0 0 0 11 12c0-1.38-.5-2-1-3-1.072-2.143-.224-4.054 2-6 .5 2.5 2 4.9 4 6.5 2 1.6 3 3.5 3 5.5a7 7 0 1 1-14 0c0-1.153.433-2.294 1-3a2.5 2.5 0 0 0 2.5 2.5z"/>',
        'users'         => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
        'store'         => '<path d="m2 7 4.41-4.41A2 2 0 0 1 7.83 2h8.34a2 2 0 0 1 1.42.59L22 7"/><path d="M4 12v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8"/><path d="M15 22v-4a2 2 0 0 0-2-2h-2a2 2 0 0 0-2 2v4"/><path d="M2 7h20"/><path d="M22 7v3a2 2 0 0 1-2 2a2.7 2.7 0 0 1-1.59-.63.7.7 0 0 0-.82 0A2.7 2.7 0 0 1 16 12a2.7 2.7 0 0 1-1.59-.63.7.7 0 0 0-.82 0A2.7 2.7 0 0 1 12 12a2.7 2.7 0 0 1-1.59-.63.7.7 0 0 0-.82 0A2.7 2.7 0 0 1 8 12a2.7 2.7 0 0 1-1.59-.63.7.7 0 0 0-.82 0A2.7 2.7 0 0 1 4 12a2 2 0 0 1-2-2V7"/>',
        'user-plus'     => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="19" x2="19" y1="8" y2="14"/><line x1="22" x2="16" y1="11" y2="11"/>',
        'gift'          => '<rect x="3" y="8" width="18" height="4" rx="1"/><path d="M12 8v13"/><path d="M19 12v7a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2v-7"/><path d="M7.5 8a2.5 2.5 0 0 1 0-5A4.8 8 0 0 1 12 8a4.8 8 0 0 1 4.5-5 2.5 2.5 0 0 1 0 5"/>',
        'share'         => '<circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><line x1="8.59" x2="15.42" y1="13.51" y2="17.49"/><line x1="15.41" x2="8.59" y1="6.51" y2="10.49"/>',
        'wallet'        => '<path d="M19 7V4a1 1 0 0 0-1-1H5a2 2 0 0 0 0 4h15a1 1 0 0 1 1 1v4h-3a2 2 0 0 0 0 4h3a1 1 0 0 0 1-1v-2a1 1 0 0 0-1-1"/><path d="M3 5v14a2 2 0 0 0 2 2h15a1 1 0 0 0 1-1v-4"/>',
        'badge-check'   => '<path d="M3.85 8.62a4 4 0 0 1 4.78-4.77 4 4 0 0 1 6.74 0 4 4 0 0 1 4.78 4.78 4 4 0 0 1 0 6.74 4 4 0 0 1-4.77 4.78 4 4 0 0 1-6.75 0 4 4 0 0 1-4.78-4.77 4 4 0 0 1 0-6.76Z"/><path d="m9 12 2 2 4-4"/>',
        'ticket'        => '<path d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z"/><path d="M13 5v2"/><path d="M13 17v2"/><path d="M13 11v2"/>',
        'link'          => '<path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/>',
        'image'         => '<rect width="18" height="18" x="3" y="3" rx="2" ry="2"/><circle cx="9" cy="9" r="2"/><path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"/>',
        'bar-chart'     => '<line x1="12" x2="12" y1="20" y2="10"/><line x1="18" x2="18" y1="20" y2="4"/><line x1="6" x2="6" y1="20" y2="16"/>',
        'layout'        => '<rect width="18" height="18" x="3" y="3" rx="2"/><path d="M3 9h18"/><path d="M9 21V9"/>',
        'shield'        => '<path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/><path d="m9 12 2 2 4-4"/>',
        'smartphone'    => '<rect width="14" height="20" x="5" y="2" rx="2" ry="2"/><path d="M12 18h.01"/>',
        'layers'        => '<path d="m12.83 2.18a2 2 0 0 0-1.66 0L2.6 6.08a1 1 0 0 0 0 1.83l8.58 3.91a2 2 0 0 0 1.66 0l8.58-3.9a1 1 0 0 0 0-1.83Z"/><path d="m22 17.65-9.17 4.16a2 2 0 0 1-1.66 0L2 17.65"/><path d="m22 12.65-9.17 4.16a2 2 0 0 1-1.66 0L2 12.65"/>',
        'wand'          => '<path d="M15 4V2"/><path d="M15 16v-2"/><path d="M8 9h2"/><path d="M20 9h2"/><path d="M17.8 11.8 19 13"/><path d="M15 9h.01"/><path d="M17.8 6.2 19 5"/><path d="m3 21 9-9"/><path d="M12.2 6.2 11 5"/>',
        'instagram'     => '<rect width="20" height="20" x="2" y="2" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" x2="17.51" y1="6.5" y2="6.5"/>',
        'globe'         => '<circle cx="12" cy="12" r="10"/><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"/><path d="M2 12h20"/>',
        'message'       => '<path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/>',
        'video'         => '<path d="m16 13 5.223 3.482a.5.5 0 0 0 .777-.416V7.87a.5.5 0 0 0-.752-.432L16 10.5"/><rect x="2" y="6" width="14" height="12" rx="2"/>',
        'shopping-bag'  => '<path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/>',
        'sliders'       => '<line x1="4" x2="4" y1="21" y2="14"/><line x1="4" x2="4" y1="10" y2="3"/><line x1="12" x2="12" y1="21" y2="12"/><line x1="12" x2="12" y1="8" y2="3"/><line x1="20" x2="20" y1="21" y2="16"/><line x1="20" x2="20" y1="12" y2="3"/><line x1="2" x2="6" y1="14" y2="14"/><line x1="10" x2="14" y1="8" y2="8"/><line x1="18" x2="22" y1="16" y2="16"/>',
        'file-text'     => '<path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/><path d="M10 9H8"/><path d="M16 13H8"/><path d="M16 17H8"/>',
        'ban'           => '<circle cx="12" cy="12" r="10"/><path d="m4.9 4.9 14.2 14.2"/>',
        'info'          => '<circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/>',
        'lock'          => '<rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>',
        'copy'          => '<rect width="14" height="14" x="8" y="8" rx="2" ry="2"/><path d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2"/>',
        'check'         => '<path d="M20 6 9 17l-5-5"/>',
        'arrow-right'   => '<path d="M5 12h14"/><path d="m12 5 7 7-7 7"/>',
        'arrow-up-right'=> '<path d="M7 7h10v10"/><path d="M7 17 17 7"/>',
        'chevron-down'  => '<path d="m6 9 6 6 6-6"/>',
        'eye'           => '<path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"/><circle cx="12" cy="12" r="3"/>',
        'eye-off'       => '<path d="M10.733 5.076a10.744 10.744 0 0 1 11.205 6.575 1 1 0 0 1 0 .696 10.747 10.747 0 0 1-1.444 2.49"/><path d="M14.084 14.158a3 3 0 0 1-4.242-4.242"/><path d="M17.479 17.499a10.75 10.75 0 0 1-15.417-5.151 1 1 0 0 1 0-.696 10.75 10.75 0 0 1 4.446-5.143"/><path d="m2 2 20 20"/>',
        'award'         => '<path d="m15.477 12.89 1.515 8.526a.5.5 0 0 1-.81.47l-3.58-2.687a1 1 0 0 0-1.197 0l-3.586 2.686a.5.5 0 0 1-.81-.469l1.514-8.526"/><circle cx="12" cy="8" r="6"/>',
        'trending-up'   => '<polyline points="22 7 13.5 15.5 8.5 10.5 2 17"/><polyline points="16 7 22 7 22 13"/>',
        'play'          => '<polygon points="6 3 20 12 6 21 6 3"/>',
        'zap'           => '<polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/>',
        'heart'         => '<path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/>',
        'qr'            => '<rect width="5" height="5" x="3" y="3" rx="1"/><rect width="5" height="5" x="16" y="3" rx="1"/><rect width="5" height="5" x="3" y="16" rx="1"/><path d="M21 16h-3a2 2 0 0 0-2 2v3"/><path d="M21 21v.01"/><path d="M12 7v3a2 2 0 0 1-2 2H7"/><path d="M3 12h.01"/><path d="M12 3h.01"/><path d="M12 16v.01"/><path d="M16 12h1"/><path d="M21 12v.01"/><path d="M12 21v-1"/>',
        'package'       => '<path d="m7.5 4.27 9 5.15"/><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/><path d="m3.3 7 8.7 5 8.7-5"/><path d="M12 22V12"/>',
        'truck'         => '<path d="M14 18V6a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v11a1 1 0 0 0 1 1h2"/><path d="M15 18H9"/><path d="M19 18h2a1 1 0 0 0 1-1v-3.65a1 1 0 0 0-.22-.624l-3.48-4.35A1 1 0 0 0 17.52 8H14"/><circle cx="17" cy="18" r="2"/><circle cx="7" cy="18" r="2"/>',
        'clock'           => '<circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>',
        'bell'            => '<path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/>',
        'download'        => '<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" x2="12" y1="15" y2="3"/>',
        'megaphone'       => '<path d="m3 11 18-5v12L3 14v-3z"/><path d="M11.6 16.8a3 3 0 1 1-5.8-1.6"/>',
        'credit-card'     => '<rect width="20" height="14" x="2" y="5" rx="2"/><line x1="2" x2="22" y1="10" y2="10"/>',
        'help-circle'     => '<circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><path d="M12 17h.01"/>',
        'user'            => '<path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>',
        'menu'            => '<line x1="4" x2="20" y1="12" y2="12"/><line x1="4" x2="20" y1="6" y2="6"/><line x1="4" x2="20" y1="18" y2="18"/>',
        'x'               => '<path d="M18 6 6 18"/><path d="m6 6 12 12"/>',
        'search'          => '<circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>',
        'filter'          => '<polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"/>',
        'calendar'        => '<rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/>',
        'video-off'       => '<path d="M10.66 6H14a2 2 0 0 1 2 2v2.34l1 1L22 8v8"/><path d="M16 16a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h2l10 10Z"/><line x1="2" x2="22" y1="2" y2="22"/>',
        'more-horizontal' => '<circle cx="12" cy="12" r="1"/><circle cx="19" cy="12" r="1"/><circle cx="5" cy="12" r="1"/>',
        'chevron-right'   => '<path d="m9 18 6-6-6-6"/>',
        'chevron-left'    => '<path d="m15 18-6-6 6-6"/>',
        'list-checks'     => '<path d="m3 17 2 2 4-4"/><path d="m3 7 2 2 4-4"/><path d="M13 6h8"/><path d="M13 12h8"/><path d="M13 18h8"/>',
        'external-link'   => '<path d="M15 3h6v6"/><path d="M10 14 21 3"/><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/>',
    ];

    $inner = $paths[$name] ?? $paths['sparkles'];

    return sprintf(
        '<svg class="%s" width="%d" height="%d" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">%s</svg>',
        e($class),
        $size,
        $size,
        $inner
    );
}

/**
 * Render the custom Partner Hub V4 geometric emblem & wordmark.
 */
function ph_portal_branding(): array
{
    static $cached = null;
    if ($cached !== null) {
        return $cached;
    }
    $cached = [
        'brand_name' => 'Partner Hub',
        'logo_path' => '',
        'favicon_path' => '',
    ];
    try {
        if (!function_exists('ph_database') && is_file(__DIR__ . '/auth.php')) {
            require_once __DIR__ . '/auth.php';
        }
        if (function_exists('ph_database')) {
            $pdo = ph_database();
            $rows = $pdo->query(
                "SELECT setting_key, setting_value FROM partner_settings
                 WHERE setting_key IN ('portal_brand_name', 'portal_logo_path', 'portal_favicon_path')"
            )->fetchAll(PDO::FETCH_KEY_PAIR);
            if (is_array($rows)) {
                $bn = trim((string) ($rows['portal_brand_name'] ?? ''));
                if ($bn !== '') {
                    $cached['brand_name'] = $bn;
                }
                $cached['logo_path'] = trim((string) ($rows['portal_logo_path'] ?? ''));
                $cached['favicon_path'] = trim((string) ($rows['portal_favicon_path'] ?? ''));
            }
        }
    } catch (Throwable $e) {
        // Fallback to defaults if DB unavailable
    }

    return $cached;
}

function ph_portal_brand_name(string $fallback = 'Partner Hub'): string
{
    $b = ph_portal_branding();
    return $b['brand_name'] !== '' ? $b['brand_name'] : $fallback;
}

function ph_portal_short_name(string $brandName): string
{
    $words = preg_split('/\s+/', trim($brandName)) ?: [];
    $initials = '';
    foreach ($words as $w) {
        if ($w !== '') {
            $initials .= strtoupper(substr($w, 0, 1));
            if (strlen($initials) >= 2) {
                break;
            }
        }
    }
    return $initials !== '' ? $initials : 'PH';
}

function ph_portal_mobile_brand(string $prefix = ''): string
{
    $b = ph_portal_branding();
    $brandName = $b['brand_name'] !== '' ? $b['brand_name'] : 'Partner Hub';
    $logoRel = $b['logo_path'];
    if ($logoRel !== '' && is_file(dirname(__DIR__) . '/' . ltrim($logoRel, '/'))) {
        $src = ph_asset_url(ltrim($logoRel, '/'), $prefix);
        return '<img src="' . e($src) . '" alt="' . e($brandName) . '" style="max-height:28px;width:auto;object-fit:contain;border-radius:6px;">';
    }
    return '<span class="ph-mobile-mark">' . e(ph_portal_short_name($brandName)) . '</span>';
}

function ph_favicon_href(string $defaultRel, string $prefix = ''): string
{
    $b = ph_portal_branding();
    $rel = $b['favicon_path'];
    if ($rel !== '' && is_file(dirname(__DIR__) . '/' . ltrim($rel, '/'))) {
        return ph_asset_url(ltrim($rel, '/'), $prefix);
    }

    return ph_asset_url($defaultRel, $prefix);
}

function ph_logo_svg(string $variant = 'light', string $prefix = ''): string
{
    $isLight     = ($variant === 'light');
    $textColor   = $isLight ? '#FFFFFF' : '#161329';
    $subColor    = $isLight ? 'rgba(250,247,255,0.72)' : '#565078';
    $badgeBg     = $isLight ? '#231E44' : '#161329';
    $badgeStroke = $isLight ? 'rgba(213,250,98,0.34)' : 'rgba(117,69,255,0.24)';
    $gradId      = 'phLogoV4_' . ($isLight ? 'l' : 'd');
    $branding    = ph_portal_branding();
    $brandName   = $branding['brand_name'] !== '' ? $branding['brand_name'] : 'Partner Hub';
    $logoRel     = $branding['logo_path'];

    if ($logoRel !== '' && is_file(dirname(__DIR__) . '/' . ltrim($logoRel, '/'))) {
        $src = ph_asset_url(ltrim($logoRel, '/'), $prefix);
        return '<span class="ph-logo-wrap d-inline-flex align-items-center gap-2">'
            . '<img src="' . e($src) . '" alt="' . e($brandName) . '" style="max-height:38px;width:auto;object-fit:contain;border-radius:8px;">'
            . '<span class="ph-logo-text-group d-flex flex-column lh-1">'
            . '<span class="ph-logo-title" style="color:' . $textColor . ';">' . e($brandName) . '</span>'
            . '<span class="ph-logo-sub" style="color:' . $subColor . ';">CREATOR COMMUNITY</span>'
            . '</span>'
            . '</span>';
    }

    return '<span class="ph-logo-wrap d-inline-flex align-items-center gap-2">'
        . '<svg width="38" height="38" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">'
        . '<defs><linearGradient id="' . $gradId . '" x1="6" y1="6" x2="34" y2="34" gradientUnits="userSpaceOnUse">'
        . '<stop offset="0%" stop-color="#7545FF"/><stop offset="100%" stop-color="#FF776D"/></linearGradient></defs>'
        . '<rect x="0.75" y="0.75" width="38.5" height="38.5" rx="12" fill="' . $badgeBg . '" stroke="' . $badgeStroke . '" stroke-width="1.5"/>'
        . '<path d="M13 27.5V13.5C13 11.5 14.6 10 16.6 10H22.2C26.1 10 29 12.8 29 16.5C29 20.2 26.1 23 22.2 23H16.6" stroke="url(#' . $gradId . ')" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>'
        . '<circle cx="27.5" cy="27.5" r="3.6" fill="#D5FA62"/>'
        . '</svg>'
        . '<span class="ph-logo-text-group d-flex flex-column lh-1">'
        . '<span class="ph-logo-title" style="color:' . $textColor . ';">' . e($brandName) . '</span>'
        . '<span class="ph-logo-sub" style="color:' . $subColor . ';">CREATOR COMMUNITY</span>'
        . '</span>'
        . '</span>';
}

/**
 * Append a local file modification timestamp for cache-busting CSS, JS, and icon assets.
 * Preserves relative URLs so subdirectory and cPanel root deployments both work identically.
 */
function ph_asset_url(string $relativePath, string $prefix = ''): string
{
    $clean = ltrim($relativePath, '/');
    $fullPath = __DIR__ . '/../' . $clean;
    $url = $prefix . $clean;
    if (is_file($fullPath)) {
        $mtime = @filemtime($fullPath);
        if ($mtime !== false) {
            return $url . '?v=' . $mtime;
        }
    }
    return $url;
}
