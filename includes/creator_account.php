<?php
declare(strict_types=1);

if (!defined('PH_APP_ENTRY')) {
    http_response_code(403);
    exit('Direct access is not permitted.');
}

require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/meta_tracking.php';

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
        $registrationEvent = ph_meta_registered($pdo, (int) $id, $email, $mobile, $status === 'active');
        $pdo->commit();
        return ['id' => $id, 'application_ref' => $appRef ?? ('PH-APP-' . strtoupper(substr(hash('sha256', (string) $id), 0, 8))),
            'auth_version' => '1', 'status' => $status, 'meta_registration_event' => $registrationEvent['event_id'] ?? null,
            'meta_registration_grant' => $registrationEvent['grant_id'] ?? null];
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

function ph_has_contact_verifications_table(PDO $pdo): bool
{
    static $has = null;
    if ($has !== null) {
        return $has;
    }
    try {
        $has = (bool) $pdo->query("SHOW TABLES LIKE 'partner_contact_verifications'")->fetchColumn();
    } catch (Throwable $e) {
        $has = false;
    }

    return $has;
}

function ph_load_apni_tokri_notifications(): bool
{
    static $loaded = null;
    if ($loaded !== null) {
        return $loaded;
    }
    $atRoot = dirname(__DIR__, 2) . '/Apni_Tokri';
    $bootstrap = $atRoot . '/includes/bootstrap.php';
    if (!is_file($bootstrap)) {
        $loaded = false;
        return false;
    }
    try {
        if (!defined('APNI_TOKRI_ROOT')) {
            require_once $bootstrap;
        }
        $loaded = class_exists('SmtpSettingsService') && class_exists('SmtpMailer');
    } catch (Throwable $e) {
        $loaded = false;
    }

    return $loaded;
}

function ph_contact_otp_hash(string $creatorId, string $channel, string $newValue, string $otp): string
{
    return hash('sha256', $creatorId . '|' . $channel . '|' . $newValue . '|' . $otp);
}

/**
 * Request an email or mobile change with current password verification and OTP ownership check.
 *
 * @return array{ok: bool, message: string, pending_value?: string}
 */
function ph_request_contact_change(PDO $pdo, string $creatorId, string $channel, string $newValue, string $currentPassword): array
{
    if (!in_array($channel, ['email', 'mobile'], true)) {
        return ['ok' => false, 'message' => 'Invalid contact channel.'];
    }
    if (!ph_has_contact_verifications_table($pdo)) {
        return ['ok' => false, 'message' => 'Contact verification is not available right now. Please contact Partner Support.'];
    }

    $normalized = $channel === 'email' ? ph_normalize_email($newValue) : ph_normalize_mobile($newValue);
    if ($normalized === '') {
        return [
            'ok' => false,
            'message' => $channel === 'email'
                ? 'Enter a valid email address.'
                : 'Enter a valid 10-digit Indian mobile number.',
        ];
    }

    $locked = ph_lock_creator($pdo, $creatorId);
    if (!ph_locked_creator_is_current($locked)) {
        return ['ok' => false, 'message' => 'Your session is no longer valid. Please sign in again.'];
    }
    if ($currentPassword === '' || strlen($currentPassword) > 72 || strpos($currentPassword, "\0") !== false
        || !password_verify($currentPassword, $locked['password_hash'])) {
        return ['ok' => false, 'message' => 'Current password is incorrect.'];
    }

    if ($locked[$channel] === $normalized) {
        return ['ok' => false, 'message' => 'This is already your registered ' . $channel . '.'];
    }

    $dup = $pdo->prepare('SELECT id FROM partner_creators WHERE id <> ? AND (email = ? OR mobile = ?) LIMIT 1');
    $dup->execute([$creatorId, $normalized, $normalized]);
    if ($dup->fetchColumn()) {
        return ['ok' => false, 'message' => 'This ' . $channel . ' is already associated with another Partner Hub account.'];
    }

    if (!ph_rate_limit($pdo, 'contact_verify_' . $channel, $creatorId, 5, 0, 900)) {
        return ['ok' => false, 'message' => 'Too many verification attempts. Please try again later.'];
    }

    $recentStmt = $pdo->prepare(
        'SELECT created_at FROM partner_contact_verifications
         WHERE creator_id = ? AND channel = ? AND consumed_at IS NULL
         ORDER BY id DESC LIMIT 1'
    );
    $recentStmt->execute([$creatorId, $channel]);
    $lastCreated = $recentStmt->fetchColumn();
    if (is_string($lastCreated) && $lastCreated !== '') {
        $elapsed = time() - (int) strtotime($lastCreated . ' UTC');
        if ($elapsed >= 0 && $elapsed < 60) {
            return ['ok' => false, 'message' => 'Please wait ' . (60 - $elapsed) . ' seconds before requesting another verification code.'];
        }
    }

    $otp = (string) random_int(100000, 999999);
    $codeHash = ph_contact_otp_hash($creatorId, $channel, $normalized, $otp);
    $expiresAt = gmdate('Y-m-d H:i:s', time() + 600);

    // Check real delivery readiness before storing/sending — never bypass ownership verification
    if (!ph_load_apni_tokri_notifications()) {
        return ['ok' => false, 'message' => 'Verification delivery service is unavailable. Please contact Partner Support.'];
    }

    if ($channel === 'email') {
        $cfg = SmtpSettingsService::runtimeConfig();
        if (SmtpSettingsService::readinessError($cfg) !== null) {
            return ['ok' => false, 'message' => 'Email verification is currently unavailable. Please contact Partner Support.'];
        }
    } else {
        if (!class_exists('OtpSmsService') || OtpSmsService::operationMode() !== OtpSmsService::MODE_LIVE) {
            return ['ok' => false, 'message' => 'Mobile OTP verification is currently unavailable. Please contact Partner Support to update your mobile number.'];
        }
    }

    $pdo->prepare(
        'INSERT INTO partner_contact_verifications (creator_id, channel, new_value, code_hash, expires_at)
         VALUES (?, ?, ?, ?, ?)'
    )->execute([$creatorId, $channel, $normalized, $codeHash, $expiresAt]);
    $verifyId = (int) $pdo->lastInsertId();

    $sentOk = false;
    if ($channel === 'email') {
        $mailer = new SmtpMailer();
        $subject = 'Verify Your New Partner Hub Email Address';
        $text = "Your Partner Hub email verification code is: {$otp}\n\nThis code expires in 10 minutes. If you did not request this change, secure your account immediately.";
        $html = '<p>Your Partner Hub email verification code is:</p>'
            . '<p style="font-size:24px;font-weight:700;letter-spacing:4px;">' . htmlspecialchars($otp, ENT_QUOTES, 'UTF-8') . '</p>'
            . '<p>This code expires in 10 minutes. If you did not request this change, please ignore this email and update your password.</p>';
        $sendRes = $mailer->send($normalized, $subject, $text, $html);
        $sentOk = !empty($sendRes['ok']);
    } else {
        try {
            $smsRes = OtpSmsService::sendOtpSms($normalized, $otp);
            $sentOk = !empty($smsRes['ok']);
        } catch (Throwable $e) {
            $sentOk = false;
        }
    }

    if (!$sentOk) {
        $pdo->prepare('UPDATE partner_contact_verifications SET consumed_at = UTC_TIMESTAMP() WHERE id = ?')->execute([$verifyId]);
        return ['ok' => false, 'message' => 'Could not deliver the verification code. Please try again later or contact Partner Support.'];
    }

    return [
        'ok' => true,
        'message' => 'A 6-digit verification code has been sent to ' . $normalized . '. Enter it below within 10 minutes.',
        'pending_value' => $normalized,
    ];
}

/**
 * Verify OTP and apply email/mobile change transactionally, revoking sessions & notifying previous contact.
 *
 * @return array{ok: bool, message: string, signed_out?: bool}
 */
function ph_verify_contact_change(PDO $pdo, string $creatorId, string $channel, string $otp): array
{
    if (!in_array($channel, ['email', 'mobile'], true)) {
        return ['ok' => false, 'message' => 'Invalid contact channel.'];
    }
    if (!ph_has_contact_verifications_table($pdo)) {
        return ['ok' => false, 'message' => 'Contact verification is not available right now.'];
    }
    $otp = preg_replace('/\s+/', '', $otp);
    if (!is_string($otp) || !preg_match('/^\d{6}$/', $otp)) {
        return ['ok' => false, 'message' => 'Enter the 6-digit verification code.'];
    }

    $pdo->beginTransaction();
    try {
        $locked = ph_lock_creator($pdo, $creatorId);
        if (!ph_locked_creator_is_current($locked)) {
            $pdo->rollBack();
            return ['ok' => false, 'message' => 'Your session is no longer valid. Please sign in again.'];
        }

        $st = $pdo->prepare(
            'SELECT * FROM partner_contact_verifications
             WHERE creator_id = ? AND channel = ? AND consumed_at IS NULL AND expires_at >= UTC_TIMESTAMP()
             ORDER BY id DESC LIMIT 1 FOR UPDATE'
        );
        $st->execute([$creatorId, $channel]);
        $row = $st->fetch(PDO::FETCH_ASSOC);
        if (!$row) {
            $pdo->rollBack();
            return ['ok' => false, 'message' => 'No active verification code found or the code has expired. Request a new one.'];
        }
        if ((int) $row['attempts'] >= 5) {
            $pdo->prepare('UPDATE partner_contact_verifications SET consumed_at = UTC_TIMESTAMP() WHERE id = ?')->execute([$row['id']]);
            $pdo->commit();
            return ['ok' => false, 'message' => 'Too many incorrect attempts. Please request a new verification code.'];
        }

        $expectedHash = (string) $row['code_hash'];
        $actualHash = ph_contact_otp_hash($creatorId, $channel, (string) $row['new_value'], $otp);
        if (!hash_equals($expectedHash, $actualHash)) {
            $pdo->prepare('UPDATE partner_contact_verifications SET attempts = attempts + 1 WHERE id = ?')->execute([$row['id']]);
            $pdo->commit();
            return ['ok' => false, 'message' => 'Invalid verification code. Please check and try again.'];
        }

        $newVal = (string) $row['new_value'];
        $dup = $pdo->prepare('SELECT id FROM partner_creators WHERE id <> ? AND (email = ? OR mobile = ?) LIMIT 1');
        $dup->execute([$creatorId, $newVal, $newVal]);
        if ($dup->fetchColumn()) {
            $pdo->rollBack();
            return ['ok' => false, 'message' => 'This ' . $channel . ' is already associated with another Partner Hub account.'];
        }

        $oldEmail = (string) $locked['email'];
        $oldMobile = (string) $locked['mobile'];

        if ($channel === 'email') {
            $pdo->prepare('UPDATE partner_creators SET email = ?, auth_version = auth_version + 1 WHERE id = ?')
                ->execute([$newVal, $creatorId]);
            try {
                $pdo->prepare("UPDATE notification_queue SET recipient = ? WHERE recipient_ref = ? AND status = 'pending'")
                    ->execute([$newVal, 'partner_creator:' . $creatorId]);
            } catch (Throwable $qe) {
                // ignore if notification_queue absent
            }
        } else {
            $pdo->prepare('UPDATE partner_creators SET mobile = ?, auth_version = auth_version + 1 WHERE id = ?')
                ->execute([$newVal, $creatorId]);
        }

        $pdo->prepare('UPDATE partner_contact_verifications SET verified_at = UTC_TIMESTAMP(), consumed_at = UTC_TIMESTAMP() WHERE id = ?')
            ->execute([$row['id']]);
        $pdo->prepare('DELETE FROM partner_password_resets WHERE creator_id = ?')->execute([$creatorId]);
        $pdo->commit();

        // Notify previous email contact best-effort after commit
        if (ph_load_apni_tokri_notifications() && SmtpSettingsService::readinessError(SmtpSettingsService::runtimeConfig()) === null) {
            try {
                $mailer = new SmtpMailer();
                $label = $channel === 'email' ? 'email address' : 'mobile number';
                $msg = "Your Partner Hub {$label} was updated to {$newVal}. If you did not make this change, please contact Partner Support immediately.";
                $mailer->send($oldEmail, 'Partner Hub Contact Details Updated', $msg, '<p>' . htmlspecialchars($msg, ENT_QUOTES, 'UTF-8') . '</p>');
            } catch (Throwable $ne) {
                // best effort
            }
        }

        ph_sign_out();

        return [
            'ok' => true,
            'message' => 'Your ' . $channel . ' was verified and updated. For security, all sessions have been signed out — please sign in again.',
            'signed_out' => true,
        ];
    } catch (PDOException $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        if ((string) $e->getCode() === '23000') {
            return ['ok' => false, 'message' => 'This ' . $channel . ' is already associated with another Partner Hub account.'];
        }
        return ['ok' => false, 'message' => 'Unable to verify contact change. Please try again.'];
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        return ['ok' => false, 'message' => 'Unable to verify contact change. Please try again.'];
    }
}

function ph_has_reconsideration_schema(PDO $pdo): bool
{
    static $has = null;
    if ($has !== null) {
        return $has;
    }
    try {
        $hasTable = (bool) $pdo->query("SHOW TABLES LIKE 'partner_reconsideration_requests'")->fetchColumn();
        $hasCol = (int) $pdo->query(
            "SELECT COUNT(*) FROM information_schema.COLUMNS
             WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'partner_creators' AND COLUMN_NAME = 'reconsideration_eligible_at'"
        )->fetchColumn() > 0;
        $has = $hasTable && $hasCol;
    } catch (Throwable $e) {
        $has = false;
    }

    return $has;
}

/**
 * Compute authoritative server-side reconsideration state for a creator.
 *
 * @return array{
 *   has_schema: bool,
 *   application_ref: string,
 *   rejected_at_ist: string,
 *   rejection_feedback: string,
 *   blocked: bool,
 *   eligible_at_utc: ?string,
 *   eligible_at_ist: string,
 *   eligible_epoch: int,
 *   seconds_remaining: int,
 *   pending_request: ?array<string, mixed>,
 *   history: list<array<string, mixed>>,
 *   can_request_now: bool
 * }
 */
function ph_reconsideration_state(PDO $pdo, array $creator): array
{
    $creatorId = (string) ($creator['id'] ?? '0');
    $appRef = trim((string) ($creator['application_ref'] ?? ''));
    if ($appRef === '') {
        $appRef = 'PH-APP-' . strtoupper(substr(hash('sha256', $creatorId), 0, 8));
    }

    $state = [
        'has_schema' => false,
        'application_ref' => $appRef,
        'rejected_at_ist' => '—',
        'rejection_feedback' => '',
        'blocked' => false,
        'eligible_at_utc' => null,
        'eligible_at_ist' => '—',
        'eligible_epoch' => 0,
        'seconds_remaining' => 0,
        'pending_request' => null,
        'history' => [],
        'can_request_now' => false,
    ];

    if (!ph_has_reconsideration_schema($pdo)) {
        return $state;
    }
    $state['has_schema'] = true;

    $cStmt = $pdo->prepare(
        'SELECT rejection_feedback, rejected_at, reconsideration_eligible_at, reconsideration_blocked
         FROM partner_creators WHERE id = ? LIMIT 1'
    );
    $cStmt->execute([$creatorId]);
    $cRow = $cStmt->fetch(PDO::FETCH_ASSOC);
    if ($cRow) {
        $state['rejection_feedback'] = trim((string) ($cRow['rejection_feedback'] ?? ''));
        $state['blocked'] = !empty($cRow['reconsideration_blocked']);
        if (!empty($cRow['rejected_at'])) {
            try {
                $state['rejected_at_ist'] = (new DateTimeImmutable((string) $cRow['rejected_at'], new DateTimeZone('UTC')))
                    ->setTimezone(new DateTimeZone('Asia/Kolkata'))
                    ->format('d M Y, h:i A \I\S\T');
            } catch (Throwable $e) {
                $state['rejected_at_ist'] = (string) $cRow['rejected_at'];
            }
        }
        if (!empty($cRow['reconsideration_eligible_at'])) {
            $eligUtc = (string) $cRow['reconsideration_eligible_at'];
            $state['eligible_at_utc'] = $eligUtc;
            $epoch = (int) strtotime($eligUtc . ' UTC');
            $state['eligible_epoch'] = $epoch;
            $state['seconds_remaining'] = max(0, $epoch - time());
            try {
                $state['eligible_at_ist'] = (new DateTimeImmutable($eligUtc, new DateTimeZone('UTC')))
                    ->setTimezone(new DateTimeZone('Asia/Kolkata'))
                    ->format('d M Y, h:i A \I\S\T');
            } catch (Throwable $e) {
                $state['eligible_at_ist'] = $eligUtc;
            }
        }
    }

    $hStmt = $pdo->prepare('SELECT * FROM partner_reconsideration_requests WHERE creator_id = ? ORDER BY id DESC');
    $hStmt->execute([$creatorId]);
    $history = $hStmt->fetchAll(PDO::FETCH_ASSOC);
    if (is_array($history)) {
        $state['history'] = $history;
        foreach ($history as $h) {
            if (($h['status'] ?? '') === 'pending') {
                $state['pending_request'] = $h;
                break;
            }
        }
    }

    $state['can_request_now'] = (($creator['status'] ?? '') === 'rejected')
        && !$state['blocked']
        && $state['pending_request'] === null
        && $state['seconds_remaining'] === 0;

    return $state;
}

/**
 * Submit a partner reconsideration request with server-side waiting period and duplicate protection.
 *
 * @return array{ok: bool, message: string}
 */
function ph_submit_reconsideration(PDO $pdo, array $creator, array $post, array $config): array
{
    if (!ph_has_reconsideration_schema($pdo)) {
        return ['ok' => false, 'message' => 'Reconsideration requests are not enabled yet.'];
    }
    $creatorId = (string) ($creator['id'] ?? '0');
    $clarification = trim((string) ($post['clarification_message'] ?? ''));
    $supporting = trim((string) ($post['supporting_details'] ?? ''));
    if (mb_strlen($clarification) < 20 || mb_strlen($clarification) > 2000) {
        return ['ok' => false, 'message' => 'Please enter a clarification message (20 to 2000 characters) explaining what has changed.'];
    }
    if (mb_strlen($supporting) > 1500) {
        return ['ok' => false, 'message' => 'Supporting details must be 1500 characters or fewer.'];
    }
    if (($post['confirm_accurate'] ?? '') !== '1') {
        return ['ok' => false, 'message' => 'Please confirm that all submitted information is accurate.'];
    }

    // Optional profile corrections
    $updates = [];
    $newName = trim((string) ($post['full_name'] ?? ''));
    $newCity = trim((string) ($post['city'] ?? ''));
    $newCategory = trim((string) ($post['category'] ?? ''));
    $newSocial = trim((string) ($post['social_details'] ?? ''));
    if ($newName !== '') {
        if (mb_strlen($newName) < 2 || mb_strlen($newName) > 120) {
            return ['ok' => false, 'message' => 'Full name must be between 2 and 120 characters.'];
        }
        $updates['full_name'] = $newName;
    }
    if ($newCity !== '') {
        if (mb_strlen($newCity) < 2 || mb_strlen($newCity) > 100) {
            return ['ok' => false, 'message' => 'City must be between 2 and 100 characters.'];
        }
        $updates['city'] = $newCity;
    }
    if ($newCategory !== '') {
        $validCats = array_column($config['partner_categories'] ?? [], 'id');
        if ($validCats !== [] && !in_array($newCategory, $validCats, true)) {
            return ['ok' => false, 'message' => 'Select a valid creator category.'];
        }
        $updates['category'] = $newCategory;
    }
    if ($newSocial !== '') {
        if (mb_strlen($newSocial) > 255) {
            return ['ok' => false, 'message' => 'Social media profile must be 255 characters or fewer.'];
        }
        $updates['social_details'] = $newSocial;
    }

    $pdo->beginTransaction();
    try {
        $cStmt = $pdo->prepare(
            'SELECT id, status, rejection_feedback, reconsideration_eligible_at, reconsideration_blocked
             FROM partner_creators WHERE id = ? FOR UPDATE'
        );
        $cStmt->execute([$creatorId]);
        $locked = $cStmt->fetch(PDO::FETCH_ASSOC);
        if (!$locked || (string) $locked['status'] !== 'rejected') {
            $pdo->rollBack();
            return ['ok' => false, 'message' => 'Reconsideration is only available for rejected applications.'];
        }
        if (!empty($locked['reconsideration_blocked'])) {
            $pdo->rollBack();
            return ['ok' => false, 'message' => 'Further reconsideration requests are not permitted for this application.'];
        }
        if (!empty($locked['reconsideration_eligible_at'])) {
            $epoch = (int) strtotime((string) $locked['reconsideration_eligible_at'] . ' UTC');
            if ($epoch > time()) {
                $pdo->rollBack();
                return ['ok' => false, 'message' => 'Your reconsideration waiting period has not ended yet.'];
            }
        }

        $pStmt = $pdo->prepare(
            "SELECT id FROM partner_reconsideration_requests WHERE creator_id = ? AND status = 'pending' LIMIT 1 FOR UPDATE"
        );
        $pStmt->execute([$creatorId]);
        if ($pStmt->fetchColumn()) {
            $pdo->rollBack();
            return ['ok' => false, 'message' => 'You already have a reconsideration request under review.'];
        }

        if ($updates !== []) {
            $setCols = [];
            $params = [];
            foreach ($updates as $col => $val) {
                $setCols[] = "`{$col}` = ?";
                $params[] = $val;
            }
            $params[] = $creatorId;
            $pdo->prepare('UPDATE partner_creator_profiles SET ' . implode(', ', $setCols) . ' WHERE creator_id = ?')->execute($params);
        }

        $ins = $pdo->prepare(
            'INSERT INTO partner_reconsideration_requests
             (creator_id, status, clarification_message, supporting_details, updated_profile_json, previous_feedback)
             VALUES (?, ?, ?, ?, ?, ?)'
        );
        $ins->execute([
            $creatorId,
            'pending',
            $clarification,
            $supporting !== '' ? $supporting : null,
            $updates !== [] ? json_encode($updates, JSON_UNESCAPED_UNICODE) : null,
            $locked['rejection_feedback'] ?? null,
        ]);
        $reqId = (int) $pdo->lastInsertId();
        $pdo->commit();
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        return ['ok' => false, 'message' => 'Unable to submit reconsideration request. Please try again.'];
    }

    if (ph_load_apni_tokri_notifications() && class_exists('PartnerEmailRenderer')) {
        PartnerEmailRenderer::enqueueReconsiderationSubmitted((int) $creatorId, $reqId);
    }

    return ['ok' => true, 'message' => 'Your reconsideration request has been submitted and is now Under Review.'];
}
