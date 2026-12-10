-- New creator identities and profile data.
CREATE TABLE partner_creators (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    email VARCHAR(254) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    mobile VARCHAR(16) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    password_hash VARCHAR(255) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    auth_version INT UNSIGNED NOT NULL DEFAULT 1,
    status ENUM('pending', 'active', 'rejected', 'suspended', 'disabled') NOT NULL DEFAULT 'pending',
    status_updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    approved_at DATETIME NULL,
    terms_version VARCHAR(40) NOT NULL,
    terms_accepted_at DATETIME NOT NULL,
    marketing_consent_at DATETIME NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_partner_creator_email (email),
    UNIQUE KEY uq_partner_creator_mobile (mobile),
    KEY ix_partner_creator_status (status, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE partner_creator_profiles (
    creator_id BIGINT UNSIGNED NOT NULL,
    full_name VARCHAR(120) NOT NULL,
    category VARCHAR(40) NOT NULL,
    city VARCHAR(100) NOT NULL,
    instagram VARCHAR(255) NOT NULL DEFAULT '',
    youtube VARCHAR(255) NOT NULL DEFAULT '',
    social_details VARCHAR(255) NOT NULL DEFAULT '',
    content_language VARCHAR(12) NOT NULL DEFAULT 'en',
    email_notifications TINYINT UNSIGNED NOT NULL DEFAULT 1,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (creator_id),
    CONSTRAINT ck_partner_profile_email_notifications CHECK (email_notifications IN (0, 1)),
    CONSTRAINT fk_partner_profile_creator FOREIGN KEY (creator_id) REFERENCES partner_creators (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
