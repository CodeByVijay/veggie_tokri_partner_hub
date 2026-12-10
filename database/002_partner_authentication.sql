-- One current reset credential per creator. Raw tokens are never persisted.
CREATE TABLE partner_password_resets (
    creator_id BIGINT UNSIGNED NOT NULL,
    token_hash BINARY(32) NOT NULL,
    expires_at DATETIME NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (creator_id),
    UNIQUE KEY uq_partner_reset_hash (token_hash),
    CONSTRAINT fk_partner_reset_creator FOREIGN KEY (creator_id) REFERENCES partner_creators (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Atomic, shared rate limits across PHP requests and browser sessions.
CREATE TABLE partner_auth_limits (
    scope VARCHAR(32) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    subject_hash BINARY(32) NOT NULL,
    expires_at BIGINT UNSIGNED NOT NULL,
    attempts SMALLINT UNSIGNED NOT NULL,
    PRIMARY KEY (scope, subject_hash, expires_at),
    KEY ix_partner_auth_expiry (expires_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
