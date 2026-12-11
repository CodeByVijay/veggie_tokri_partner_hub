<?php
declare(strict_types=1);

if (!defined('PH_APP_ENTRY')) {
    http_response_code(403);
    exit('Direct access is not permitted.');
}

require_once __DIR__ . '/auth.php';

function ph_profile_input(array $source): array
{
    $profile = [];
    foreach (['full_name', 'category', 'city', 'instagram', 'youtube', 'social_details', 'content_language'] as $field) {
        $profile[$field] = trim(ph_input($source, $field));
    }
    return $profile;
}

function ph_profile_errors(array $profile, array $platform): array
{
    $errors = [];
    if (!ph_valid_text($profile['full_name'], 120)) {
        $errors[] = 'Enter your full name (up to 120 characters).';
    }
    if (!ph_valid_text($profile['city'], 100)) {
        $errors[] = 'Enter your city or community (up to 100 characters).';
    }
    if (!in_array($profile['category'], array_column($platform['partner_categories'], 'id'), true)) {
        $errors[] = 'Choose a creator category.';
    }
    if (!in_array($profile['content_language'], $platform['marketing_studio']['content_languages'], true)) {
        $errors[] = 'Choose a supported content language.';
    }
    if ($profile['social_details'] !== '' && !ph_valid_text($profile['social_details'], 255)) {
        $errors[] = 'Keep your optional social details to 255 characters.';
    }
    if ($profile['instagram'] !== '' && !preg_match('/^@?[a-z0-9_.]{1,30}$/iD', $profile['instagram'])
        && !ph_social_url($profile['instagram'], ['instagram.com', 'www.instagram.com'])) {
        $errors[] = 'Enter an Instagram handle or HTTPS Instagram link.';
    }
    if ($profile['youtube'] !== '' && !ph_social_url($profile['youtube'], ['youtube.com', 'www.youtube.com', 'm.youtube.com', 'youtu.be'])) {
        $errors[] = 'Enter an HTTPS YouTube link.';
    }
    return $errors;
}

function ph_social_url(string $url, array $hosts): bool
{
    if (strlen($url) > 255 || !filter_var($url, FILTER_VALIDATE_URL)) {
        return false;
    }
    $parts = parse_url($url);
    return ($parts['scheme'] ?? '') === 'https' && !isset($parts['user']) && !isset($parts['pass'])
        && !isset($parts['port']) && in_array(strtolower($parts['host'] ?? ''), $hosts, true);
}

function ph_has_application_ref_column(PDO $pdo): bool
{
    static $has = null;
    if ($has !== null) {
        return $has;
    }
    try {
        $n = (int) $pdo->query("SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'partner_creators' AND COLUMN_NAME = 'application_ref'")->fetchColumn();
        $has = $n > 0;
    } catch (Throwable $e) {
        $has = false;
    }
    return $has;
}

function ph_generate_application_ref(PDO $pdo): string
{
    $alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
    $max = strlen($alphabet) - 1;
    for ($attempt = 0; $attempt < 15; $attempt++) {
        $suffix = '';
        $bytes = random_bytes(8);
        for ($i = 0; $i < 8; $i++) {
            $suffix .= $alphabet[ord($bytes[$i]) % ($max + 1)];
        }
        $ref = 'PH-APP-' . $suffix;
        $chk = $pdo->prepare('SELECT 1 FROM partner_creators WHERE application_ref = ? LIMIT 1');
        $chk->execute([$ref]);
        if (!$chk->fetchColumn()) {
            return $ref;
        }
    }
    throw new RuntimeException('Unable to generate a unique application reference.');
}

function ph_register_creator(PDO $pdo, array $profile, string $email, string $mobile, string $password, bool $marketing): ?array
{
    $settings = $pdo->query(
        "SELECT setting_key, setting_value FROM partner_settings
         WHERE setting_key IN ('registration_status', 'terms_version')"
    )->fetchAll(PDO::FETCH_KEY_PAIR);
    $status = $settings['registration_status'] ?? '';
    $terms = $settings['terms_version'] ?? '';
    if (!in_array($status, ['pending', 'active'], true) || !ph_valid_text($terms, 40)) {
        throw new RuntimeException('Registration settings are incomplete.');
    }

    $hash = ph_password_hash($password);
    $acceptedAt = gmdate('Y-m-d H:i:s');
    $hasAppRef = ph_has_application_ref_column($pdo);
    $appRef = $hasAppRef ? ph_generate_application_ref($pdo) : null;
    $pdo->beginTransaction();
    try {
        if ($hasAppRef) {
            $account = $pdo->prepare(
                'INSERT INTO partner_creators
                 (application_ref, email, mobile, password_hash, status, approved_at, terms_version, terms_accepted_at, marketing_consent_at)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)'
            );
            $account->execute([$appRef, $email, $mobile, $hash, $status, $status === 'active' ? $acceptedAt : null,
                $terms, $acceptedAt, $marketing ? $acceptedAt : null]);
        } else {
            $account = $pdo->prepare(
                'INSERT INTO partner_creators
                 (email, mobile, password_hash, status, approved_at, terms_version, terms_accepted_at, marketing_consent_at)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
            );
            $account->execute([$email, $mobile, $hash, $status, $status === 'active' ? $acceptedAt : null,
                $terms, $acceptedAt, $marketing ? $acceptedAt : null]);
        }
        $id = $pdo->lastInsertId();
        $details = $pdo->prepare(
            'INSERT INTO partner_creator_profiles
             (creator_id, full_name, category, city, social_details, content_language) VALUES (?, ?, ?, ?, ?, ?)'
        );
        $details->execute([$id, $profile['full_name'], $profile['category'], $profile['city'],
            $profile['social_details'], $profile['content_language']]);
        $pdo->commit();
        return ['id' => $id, 'application_ref' => $appRef ?? ('PH-APP-' . strtoupper(substr(hash('sha256', (string) $id), 0, 8))), 'auth_version' => '1', 'status' => $status];
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        if ($e instanceof PDOException && (int) ($e->errorInfo[1] ?? 0) === 1062) {
            return null;
        }
        throw $e;
    }
}

// Lock the same creator row first for profile writes, password changes, and resets.
function ph_lock_creator(PDO $pdo, string $id): ?array
{
    $stmt = $pdo->prepare('SELECT email, status, password_hash, auth_version FROM partner_creators WHERE id = ? FOR UPDATE');
    $stmt->execute([$id]);
    return $stmt->fetch() ?: null;
}

function ph_locked_creator_is_current(?array $locked): bool
{
    return $locked && $locked['status'] === 'active'
        && (string) $locked['auth_version'] === ($_SESSION['creator']['version'] ?? '');
}

function ph_save_profile(PDO $pdo, string $id, array $profile, bool $notifications, bool $marketing): bool
{
    $pdo->beginTransaction();
    try {
        if (!ph_locked_creator_is_current(ph_lock_creator($pdo, $id))) {
            $pdo->rollBack();
            return false;
        }
        $stmt = $pdo->prepare(
            'UPDATE partner_creator_profiles SET full_name = ?, category = ?, city = ?, instagram = ?, youtube = ?,
             social_details = ?, content_language = ?, email_notifications = ? WHERE creator_id = ?'
        );
        $stmt->execute([$profile['full_name'], $profile['category'], $profile['city'], $profile['instagram'],
            $profile['youtube'], $profile['social_details'], $profile['content_language'], (int) $notifications, $id]);

        $consent = $pdo->prepare(
            'UPDATE partner_creators SET marketing_consent_at = IF(?, COALESCE(marketing_consent_at, CURRENT_TIMESTAMP), NULL)
             WHERE id = ?'
        );
        $consent->execute([(int) $marketing, $id]);
        $pdo->commit();
        return true;
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $e;
    }
}

// Caller must hold the account row lock in a transaction.
function ph_save_password(PDO $pdo, string $id, string $hash): void
{
    $stmt = $pdo->prepare('UPDATE partner_creators SET password_hash = ?, auth_version = auth_version + 1 WHERE id = ?');
    $stmt->execute([$hash, $id]);
    $delete = $pdo->prepare('DELETE FROM partner_password_resets WHERE creator_id = ?');
    $delete->execute([$id]);
}

function ph_change_password(PDO $pdo, string $id, string $current, string $password): string
{
    if (!ph_rate_limit($pdo, 'password_change', $id, 30, 8, 900)) {
        return 'Too many attempts. Try again in a few minutes.';
    }

    $pdo->beginTransaction();
    try {
        $locked = ph_lock_creator($pdo, $id);
        if (!ph_locked_creator_is_current($locked)) {
            $pdo->rollBack();
            unset($_SESSION['creator']);
            ph_rotate_session();
            ph_redirect('../login.php');
        }
        if ($current === '' || strlen($current) > 72 || strpos($current, "\0") !== false
            || !password_verify($current, $locked['password_hash'])) {
            $pdo->rollBack();
            return 'The current password is incorrect.';
        }
        ph_save_password($pdo, $id, ph_password_hash($password));
        $pdo->commit();
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $e;
    }

    ph_sign_in(['id' => $id, 'auth_version' => (int) $locked['auth_version'] + 1]);
    return '';
}
