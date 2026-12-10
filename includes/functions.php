<?php
/**
 * Core Helper Functions for Partner Hub (PHP 8.3+ compatible, procedural)
 */

declare(strict_types=1);

if (!defined('PH_APP_ENTRY')) {
    http_response_code(403);
    exit('Direct access is not permitted.');
}

/**
 * Start session safely if not already started and load configuration + language strings.
 */
function ph_bootstrap(string $pageKey = 'home'): array
{
    if (PHP_SAPI !== 'cli' && session_status() === PHP_SESSION_NONE && !headers_sent()) {
        $savePath = session_save_path() ?: '/var/lib/php/sessions';
        if (!is_dir($savePath) || !is_writable($savePath)) {
            $tmpDir = sys_get_temp_dir();
            if (is_dir($tmpDir) && is_writable($tmpDir)) {
                session_save_path($tmpDir);
            }
        }
        $activeSavePath = session_save_path() ?: sys_get_temp_dir();
        if (is_dir($activeSavePath) && is_writable($activeSavePath)) {
            session_start();
        }
    }

    $config = require __DIR__ . '/../config/platform.php';
    $supported = array_keys($config['platform']['supported_languages']);
    $defaultLang = $config['platform']['default_language'];

    // Determine active language from query parameter, session, or cookie
    $lang = $defaultLang;
    if (isset($_GET['lang']) && in_array($_GET['lang'], $supported, true)) {
        $lang = (string) $_GET['lang'];
        $_SESSION['ph_lang'] = $lang;
        if (!headers_sent()) {
            setcookie('ph_lang', $lang, [
                'expires'  => time() + (86400 * 90),
                'path'     => '/',
                'samesite' => 'Lax',
            ]);
        }
    } elseif (!empty($_SESSION['ph_lang']) && in_array($_SESSION['ph_lang'], $supported, true)) {
        $lang = (string) $_SESSION['ph_lang'];
    } elseif (!empty($_COOKIE['ph_lang']) && in_array($_COOKIE['ph_lang'], $supported, true)) {
        $lang = (string) $_COOKIE['ph_lang'];
        $_SESSION['ph_lang'] = $lang;
    }

    $enTranslations = require __DIR__ . '/../languages/en.php';
    $activeTranslations = $lang === 'hi'
        ? require __DIR__ . '/../languages/hi.php'
        : $enTranslations;

    return [
        'config'       => $config,
        'lang'         => $lang,
        'page'         => $pageKey,
        'translations' => $activeTranslations,
        'fallback'     => $enTranslations,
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
 * Retrieve a nested translation string using dot notation, replacing {platform} and custom placeholders.
 */
function t(array $app, string $key, array $replacements = []): string
{
    $value = ph_array_get($app['translations'], $key);
    if ($value === null) {
        $value = ph_array_get($app['fallback'], $key);
    }
    if (!is_string($value)) {
        return $key;
    }

    $defaults = [
        '{platform}' => $app['config']['platform']['name'],
        '{year}'     => date('Y'),
        '{currency}' => $app['config']['platform']['currency']['symbol'],
    ];

    $merged = array_merge($defaults, $replacements);
    return strtr($value, $merged);
}

/**
 * Retrieve a nested translation array (useful for lists like plan features or policy paragraphs).
 */
function t_array(array $app, string $key): array
{
    $value = ph_array_get($app['translations'], $key);
    if (!is_array($value)) {
        $value = ph_array_get($app['fallback'], $key);
    }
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
 * Build a language-switch URL preserving the current page and safe query parameters.
 */
function ph_lang_url(string $targetLang): string
{
    $script = basename($_SERVER['SCRIPT_NAME'] ?? 'index.php');
    $params = $_GET;
    $params['lang'] = $targetLang;
    return $script . '?' . http_build_query($params);
}

/**
 * Format INR currency nicely in Indian numbering style (e.g. ₹1,05,625) when needed.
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
 * Check if a section is enabled in centralized configuration.
 */
function ph_section_visible(array $app, string $sectionId): bool
{
    $vis = $app['config']['sections']['visibility'][$sectionId] ?? false;
    if ($sectionId === 'testimonials') {
        return $vis && !empty($app['config']['features']['testimonials']) && !empty($app['config']['testimonials']['enabled']);
    }
    if ($sectionId === 'calculator') {
        return $vis && !empty($app['config']['features']['earnings_calculator']);
    }
    if ($sectionId === 'marketing_studio') {
        return $vis && !empty($app['config']['features']['marketing_studio']);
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
 * Render crisp local inline SVG icons (Lucide-inspired 24x24 paths, zero network dependencies).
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
        'menu'          => '<line x1="4" x2="20" y1="12" y2="12"/><line x1="4" x2="20" y1="6" y2="6"/><line x1="4" x2="20" y1="18" y2="18"/>',
        'x'             => '<path d="M18 6 6 18"/><path d="m6 6 12 12"/>',
        'leaf'          => '<path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/><path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/>',
        'award'         => '<path d="m15.477 12.89 1.515 8.526a.5.5 0 0 1-.81.47l-3.58-2.687a1 1 0 0 0-1.197 0l-3.586 2.686a.5.5 0 0 1-.81-.469l1.514-8.526"/><circle cx="12" cy="8" r="6"/>',
        'trending-up'   => '<polyline points="22 7 13.5 15.5 8.5 10.5 2 17"/><polyline points="16 7 22 7 22 13"/>',
        'play'          => '<polygon points="6 3 20 12 6 21 6 3"/>',
        'zap'           => '<polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/>',
        'heart'         => '<path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/>',
        'pie-chart'     => '<path d="M21.21 15.89A10 10 0 1 1 8 2.83"/><path d="M22 12A10 10 0 0 0 12 2v10z"/>',
        'qr'            => '<rect width="5" height="5" x="3" y="3" rx="1"/><rect width="5" height="5" x="16" y="3" rx="1"/><rect width="5" height="5" x="3" y="16" rx="1"/><path d="M21 16h-3a2 2 0 0 0-2 2v3"/><path d="M21 21v.01"/><path d="M12 7v3a2 2 0 0 1-2 2H7"/><path d="M3 12h.01"/><path d="M12 3h.01"/><path d="M12 16v.01"/><path d="M16 12h1"/><path d="M21 12v.01"/><path d="M12 21v-1"/>',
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
 * Render the custom Partner Hub SVG brand logo.
 */
function ph_logo_svg(string $variant = 'dark'): string
{
    $textColor = $variant === 'light' ? '#FFFFFF' : '#174D32';
    $subColor = $variant === 'light' ? 'rgba(255,247,232,0.82)' : '#496154';
    return '<span class="ph-logo-wrap d-inline-flex align-items-center gap-2">'
        . '<svg width="36" height="36" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">'
        . '<rect width="40" height="40" rx="11" fill="#174D32"/>'
        . '<path d="M12 28C12 19.2 18.2 12 27.5 12C27.5 21.3 20.8 28 12 28Z" fill="#438C45"/>'
        . '<path d="M13.5 26.5C17.2 22.8 21.1 19.3 25.5 16.5" stroke="#FFF7E8" stroke-width="2.1" stroke-linecap="round"/>'
        . '<circle cx="28" cy="12" r="4" fill="#F59E32"/>'
        . '</svg>'
        . '<span class="ph-logo-text-group d-flex flex-column lh-1">'
        . '<span class="ph-logo-title" style="color:' . $textColor . ';">Partner Hub</span>'
        . '<span class="ph-logo-sub" style="color:' . $subColor . ';">CREATOR &amp; AFFILIATE</span>'
        . '</span>'
        . '</span>';
}
