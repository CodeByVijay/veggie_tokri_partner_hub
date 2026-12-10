<?php
declare(strict_types=1);

if (!defined('PH_APP_ENTRY')) {
    http_response_code(403);
    exit('Direct access is not permitted.');
}

require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/../config/database.php';

function ph_settings(): array
{
    static $settings;
    if ($settings === null) {
        $file = __DIR__ . '/../config/local.php';
        $settings = is_readable($file) ? require $file : [];
        if (!is_array($settings)) {
            throw new RuntimeException('Invalid local configuration.');
        }
    }
    return $settings;
}

function ph_start_session(bool $portal = false): void
{
    ini_set('display_errors', '0');
    header('Cache-Control: no-store');
    header('Referrer-Policy: no-referrer');

    if (session_status() === PHP_SESSION_ACTIVE) {
        throw new RuntimeException('A session has already been started.');
    }
    $settings = ph_settings();
    $path = (string) ($settings['session_save_path'] ?? '');
    if ($path === '') {
        $path = sys_get_temp_dir() . '/partner-hub-' . hash('sha256', __DIR__);
        if (!is_dir($path) && !@mkdir($path, 0700) && !is_dir($path)) {
            throw new RuntimeException('Session directory unavailable.');
        }
    }
    $permissions = @fileperms($path);
    if (is_link($path) || !is_dir($path) || !is_writable($path)
        || $permissions === false || ($permissions & 0077) !== 0) {
        throw new RuntimeException('Session directory must be private and writable.');
    }

    $scriptDir = dirname($_SERVER['SCRIPT_NAME'] ?? '/index.php');
    $appDir = $portal ? dirname($scriptDir) : $scriptDir;
    $cookiePath = rtrim($appDir, '/') . '/';
    $https = strtolower((string) ($_SERVER['HTTPS'] ?? ''));
    $secure = ($https !== '' && $https !== 'off' && $https !== '0')
        || (string) ($_SERVER['SERVER_PORT'] ?? '') === '443'
        || !empty($settings['force_secure_cookie']);

    ini_set('session.save_handler', 'files');
    session_save_path($path);
    ini_set('session.use_cookies', '1');
    ini_set('session.use_only_cookies', '1');
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_trans_sid', '0');
    ini_set('session.gc_maxlifetime', (string) ph_session_lifetime());
    ini_set('session.gc_probability', '1');
    ini_set('session.gc_divisor', '100');
    session_name('PARTNER_HUB_SESSID');
    session_cache_limiter('');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => $cookiePath,
        'domain' => '',
        'secure' => $secure,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    if (!session_start()) {
        throw new RuntimeException('Session unavailable.');
    }
}

function ph_session_lifetime(): int
{
    return max(300, min(86400, (int) (ph_settings()['session_absolute_seconds'] ?? 43200)));
}

function ph_rotate_session(): void
{
    if (!session_regenerate_id(true)) {
        throw new RuntimeException('Session could not be renewed.');
    }
    unset($_SESSION['csrf']);
}

function ph_sign_in(array $creator): void
{
    $_SESSION = [];
    ph_rotate_session();
    $_SESSION['creator'] = [
        'id' => (string) $creator['id'],
        'version' => (string) $creator['auth_version'],
        'started' => time(),
        'seen' => time(),
    ];
}

function ph_sign_out(): void
{
    $_SESSION = [];
    $cookie = session_get_cookie_params();
    setcookie(session_name(), '', [
        'expires' => time() - 3600,
        'path' => $cookie['path'],
        'domain' => '',
        'secure' => $cookie['secure'],
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_destroy();
}

function ph_current_creator(): ?array
{
    $session = $_SESSION['creator'] ?? null;
    if ($session === null) {
        return null;
    }
    $idle = max(60, min(ph_session_lifetime(), (int) (ph_settings()['session_idle_seconds'] ?? 1800)));
    $now = time();
    if ($now - $session['seen'] >= $idle || $now - $session['started'] >= ph_session_lifetime()) {
        unset($_SESSION['creator']);
        ph_rotate_session();
        return null;
    }

    $stmt = ph_database()->prepare(
        'SELECT c.id, c.email, c.mobile, c.status, c.auth_version, c.marketing_consent_at,
                p.full_name, p.category, p.city, p.instagram, p.youtube, p.social_details,
                p.content_language, p.email_notifications, plan.id AS plan_id, plan.name AS plan_name,
                plan.plan_type, m.ends_at AS membership_ends_at
         FROM partner_creators c
         JOIN partner_creator_profiles p ON p.creator_id = c.id
         LEFT JOIN partner_creator_memberships m
           ON m.creator_id = c.id AND m.starts_at <= CURRENT_TIMESTAMP
              AND (m.ends_at IS NULL OR m.ends_at > CURRENT_TIMESTAMP)
         LEFT JOIN partner_membership_plans plan ON plan.id = m.plan_id AND plan.is_enabled = 1
         WHERE c.id = ?'
    );
    $stmt->execute([$session['id']]);
    $creator = $stmt->fetch();
    if (!$creator || (string) $creator['auth_version'] !== $session['version']) {
        unset($_SESSION['creator']);
        ph_rotate_session();
        return null;
    }

    $_SESSION['creator']['seen'] = $now;
    return $creator;
}

function ph_csrf_token(): string
{
    if (!isset($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function ph_csrf_valid(): bool
{
    return isset($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], ph_input($_POST, 'csrf'));
}

function ph_csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . e(ph_csrf_token()) . '">';
}

function ph_input(array $source, string $name): string
{
    $value = $source[$name] ?? '';
    return is_string($value) ? $value : '';
}

function ph_is_post(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST';
}

function ph_redirect(string $path): void
{
    // Callers supply fixed local routes only.
    header('Location: ' . $path, true, ph_is_post() ? 303 : 302);
    exit;
}

function ph_unavailable(bool $portal = false): void
{
    error_log('Partner Hub: account service unavailable.');
    ph_auth_problem(503, 'Partner Hub is temporarily unavailable', 'Please try again in a few minutes.', $portal);
}

function ph_auth_problem(int $status, string $title, string $message, bool $portal = false): void
{
    http_response_code($status);
    $prefix = $portal ? '../' : '';
    require __DIR__ . '/auth_problem.php';
    exit;
}

function ph_flash(string $message): void
{
    $_SESSION['flash'] = $message;
}

function ph_take_flash(): string
{
    $message = $_SESSION['flash'] ?? '';
    unset($_SESSION['flash']);
    return $message;
}

function ph_normalize_email(string $email): string
{
    $email = strtolower(trim($email));
    return strlen($email) <= 254 && filter_var($email, FILTER_VALIDATE_EMAIL) ? $email : '';
}

function ph_normalize_mobile(string $mobile): string
{
    $digits = preg_replace('/[ ().-]/', '', trim($mobile));
    if (preg_match('/^(?:\+91|91|0)?([6-9][0-9]{9})$/D', $digits, $matches) !== 1) {
        return '';
    }
    return '+91' . $matches[1];
}

function ph_valid_text(string $value, int $maxLength): bool
{
    return preg_match('/^[^\p{Cc}]{1,' . $maxLength . '}$/uD', $value) === 1;
}

function ph_valid_password(string $password): bool
{
    // PHP 7.3 and 8.3 use bcrypt for PASSWORD_DEFAULT, with a 72-byte input limit.
    return strlen($password) <= 72 && strpos($password, "\0") === false
        && preg_match('/^.{8,}$/usD', $password) === 1;
}

function ph_new_password_error(string $password, string $confirmation): string
{
    if (!ph_valid_password($password)) {
        return 'Use at least 8 characters and at most 72 bytes for your password.';
    }
    return $password === $confirmation ? '' : 'Passwords do not match.';
}

function ph_password_hash(string $password): string
{
    $hash = password_hash($password, PASSWORD_DEFAULT);
    if (!is_string($hash)) {
        throw new RuntimeException('Password hash could not be created.');
    }
    return $hash;
}

function ph_rate_limit(PDO $pdo, string $scope, string $identity, int $ipLimit, int $identityLimit, int $window): bool
{
    $now = time();
    $expires = (intdiv($now, $window) + 1) * $window;
    $ip = (string) ($_SERVER['REMOTE_ADDR'] ?? 'unknown');
    $subjects = ['ip:' . $ip => $ipLimit];
    if ($identity !== '') {
        $subjects['account:' . $identity] = $identityLimit;
    }
    $increment = $pdo->prepare(
        'INSERT INTO partner_auth_limits (scope, subject_hash, expires_at, attempts)
         VALUES (?, UNHEX(?), ?, 1)
         ON DUPLICATE KEY UPDATE attempts = LEAST(attempts + 1, ?)'
    );
    $read = $pdo->prepare(
        'SELECT attempts FROM partner_auth_limits WHERE scope = ? AND subject_hash = UNHEX(?) AND expires_at = ?'
    );

    $allowed = true;
    $pdo->beginTransaction();
    try {
        foreach ($subjects as $subject => $limit) {
            $key = [$scope, hash('sha256', $subject), $expires];
            $increment->execute(array_merge($key, [$limit + 1]));
            $read->execute($key);
            if ((int) $read->fetchColumn() > $limit) {
                $allowed = false;
                break;
            }
        }
        $pdo->commit();
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $e;
    }

    if (random_int(1, 32) === 1) {
        $cleanup = $pdo->prepare('DELETE FROM partner_auth_limits WHERE expires_at <= ? LIMIT 100');
        $cleanup->execute([$now]);
    }
    return $allowed;
}

function ph_login(PDO $pdo, string $email, string $password): ?array
{
    if (!ph_rate_limit($pdo, 'login', $email, 30, 8, 900)) {
        return null;
    }

    $stmt = $pdo->prepare('SELECT id, password_hash, auth_version, status FROM partner_creators WHERE email = ?');
    $stmt->execute([$email]);
    $creator = $stmt->fetch();
    // Keep one password verification for unknown addresses too.
    $dummyHash = '$2y$10$G9TrBoNFSbKLHaSkWxNzdeQ6chE8nJ0oPT0fT6QP9RIi5spp2YbqC';
    $acceptable = $password !== '' && strlen($password) <= 72 && strpos($password, "\0") === false;
    $verified = password_verify($acceptable ? $password : '', $creator['password_hash'] ?? $dummyHash);
    return $creator && $acceptable && $verified ? $creator : null;
}

function ph_logout_form(string $action, string $buttonClass): string
{
    return '<form method="post" action="' . e($action) . '" class="m-0">'
        . ph_csrf_field() . '<button type="submit" class="' . e($buttonClass) . '">Sign Out</button></form>';
}
