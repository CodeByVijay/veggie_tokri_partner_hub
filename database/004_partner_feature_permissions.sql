-- Global gate, plan rules, and explicit creator overrides.
CREATE TABLE partner_features (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    feature_key VARCHAR(48) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    access_mode ENUM('disabled', 'preview_only', 'enabled') NOT NULL DEFAULT 'disabled',
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_partner_feature_key (feature_key),
    CONSTRAINT ck_partner_rendering_disabled CHECK (
        feature_key NOT IN ('ai_video_generation', 'reels_video_render', 'ffmpeg_execution') OR access_mode = 'disabled'
    )
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE partner_plan_features (
    plan_id INT UNSIGNED NOT NULL,
    feature_id INT UNSIGNED NOT NULL,
    is_allowed TINYINT UNSIGNED NOT NULL,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (plan_id, feature_id),
    KEY ix_partner_plan_feature (feature_id),
    CONSTRAINT ck_partner_plan_feature_allowed CHECK (is_allowed IN (0, 1)),
    CONSTRAINT fk_partner_rule_plan FOREIGN KEY (plan_id) REFERENCES partner_membership_plans (id),
    CONSTRAINT fk_partner_rule_feature FOREIGN KEY (feature_id) REFERENCES partner_features (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE partner_creator_features (
    creator_id BIGINT UNSIGNED NOT NULL,
    feature_id INT UNSIGNED NOT NULL,
    is_allowed TINYINT UNSIGNED NOT NULL,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (creator_id, feature_id),
    KEY ix_partner_creator_feature (feature_id),
    CONSTRAINT ck_partner_creator_feature_allowed CHECK (is_allowed IN (0, 1)),
    CONSTRAINT fk_partner_override_creator FOREIGN KEY (creator_id) REFERENCES partner_creators (id),
    CONSTRAINT fk_partner_override_feature FOREIGN KEY (feature_id) REFERENCES partner_features (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
