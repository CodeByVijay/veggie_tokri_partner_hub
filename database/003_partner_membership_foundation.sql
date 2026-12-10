-- Configurable plan catalog and one current assignment per creator.
-- Billing terms, prices, and subscription history will be modeled when rules are approved.
CREATE TABLE partner_membership_plans (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    plan_key VARCHAR(48) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    name VARCHAR(120) NOT NULL,
    plan_type ENUM('free', 'paid') NOT NULL,
    is_enabled TINYINT UNSIGNED NOT NULL DEFAULT 0,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_partner_plan_key (plan_key),
    CONSTRAINT ck_partner_plan_enabled CHECK (is_enabled IN (0, 1))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE partner_creator_memberships (
    creator_id BIGINT UNSIGNED NOT NULL,
    plan_id INT UNSIGNED NOT NULL,
    starts_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    ends_at DATETIME NULL,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (creator_id),
    KEY ix_partner_membership_plan (plan_id),
    CONSTRAINT ck_partner_membership_dates CHECK (ends_at IS NULL OR ends_at > starts_at),
    CONSTRAINT fk_partner_membership_creator FOREIGN KEY (creator_id) REFERENCES partner_creators (id),
    CONSTRAINT fk_partner_membership_plan FOREIGN KEY (plan_id) REFERENCES partner_membership_plans (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
