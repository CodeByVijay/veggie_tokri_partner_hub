-- Apply after the shared 1.81.0 Partner Meta tracking migration.
-- Partner Hub stores only a hash of the random browser cookie identifier.
CREATE TABLE partner_cookie_consents (
    browser_hash CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    policy_version SMALLINT UNSIGNED NOT NULL,
    analytics_enabled TINYINT(1) NOT NULL,
    marketing_enabled TINYINT(1) NOT NULL,
    grant_id CHAR(32) CHARACTER SET ascii COLLATE ascii_bin DEFAULT NULL,
    creator_id BIGINT UNSIGNED DEFAULT NULL,
    decided_at DATETIME NOT NULL,
    expires_at DATETIME NOT NULL,
    PRIMARY KEY (browser_hash),
    KEY idx_partner_cookie_expiry (expires_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- The previous external withdrawal channel is retired. Existing Partner
-- accounts establish a fresh grant through the Partner Hub consent dialog.
UPDATE partner_creators
SET meta_consent_grant = NULL, meta_consent_expires_at = NULL, updated_at = updated_at
WHERE meta_consent_grant IS NOT NULL;
