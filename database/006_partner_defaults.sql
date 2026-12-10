-- Run once after the schema scripts. These are operational defaults only.
SET SESSION time_zone = '+00:00';
START TRANSACTION;

INSERT INTO partner_settings (setting_key, setting_value) VALUES
    ('registration_status', 'pending'),
    ('terms_version', 'phase-3-v1');

INSERT INTO partner_features (feature_key, access_mode) VALUES
    ('ready_posters', 'disabled'),
    ('personalized_qr', 'disabled'),
    ('poster_downloads', 'disabled'),
    ('marketing_captions', 'disabled'),
    ('hashtag_suggestions', 'disabled'),
    ('social_sharing', 'disabled'),
    ('ai_marketing_tools', 'preview_only'),
    ('ai_video_generation', 'disabled'),
    ('reels_video_render', 'disabled'),
    ('ffmpeg_execution', 'disabled');

COMMIT;
