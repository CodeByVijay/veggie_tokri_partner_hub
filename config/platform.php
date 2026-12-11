<?php
if (!defined('PH_APP_ENTRY')) {
    http_response_code(403);
    exit('Direct access is not permitted.');
}
/**
 * Centralized Platform Mock Configuration (Phase 1 — V4)
 *
 * Single source of truth for Partner Hub branding, theme palette, navigation,
 * 11 storytelling sections, Marketing Studio presets, optional plan previews,
 * and dashboard engagement previews.
 */

return [
    'platform' => [
        'name'                 => 'Partner Hub',
        'short_name'           => 'PH',
        'domain_placeholder'   => 'partnerhub.demo',
        'favicon'              => 'assets/images/favicon.svg',
        'language'             => 'en',
        'currency'             => [
            'code'   => 'INR',
            'symbol' => '₹',
            'locale' => 'en-IN',
        ],
        'demo_mode'            => true,
        'copyright_start_year' => 2026,
    ],

    'colors' => [
        'midnight'           => '#161329',
        'midnight_elevated'  => '#201C3D',
        'midnight_card'      => '#29244E',
        'electric_violet'    => '#7545FF',
        'violet_accessible'  => '#5B2BE8',
        'coral'              => '#FF776D',
        'coral_accessible'   => '#C9342B',
        'neon_lime'          => '#D5FA62',
        'soft_lavender'      => '#FAF7FF',
        'lavender_tint'      => '#F1EAFF',
        'white'              => '#FFFFFF',
        'ink_dark'           => '#161329',
        'ink_muted'          => '#565078',
    ],

    // Leave empty until genuine business contact details are configured in admin.
    'contact' => [
        'email'         => '',
        'phone'         => '',
        'whatsapp'      => '',
        'address'       => '',
        'support_hours' => '',
    ],

    // Disabled by default until official social channels are configured.
    'social_links' => [
        ['id' => 'instagram', 'label' => 'Instagram', 'url' => '', 'enabled' => false],
        ['id' => 'youtube',   'label' => 'YouTube',   'url' => '', 'enabled' => false],
        ['id' => 'facebook',  'label' => 'Facebook',  'url' => '', 'enabled' => false],
        ['id' => 'whatsapp',  'label' => 'WhatsApp',  'url' => '', 'enabled' => false],
    ],

    'features' => [
        'announcement_bar'  => false,
        'marketing_studio'  => false, // Hidden for MVP launch — future update
        'share_your_way'    => true,
        'dashboard_preview' => false, // Hidden for MVP launch — future update
        'paid_plans_preview'=> false, // Basic plan only at MVP launch
        'membership_plans'  => true,
        'testimonials'      => false, // Hidden by default until genuine partner testimonials exist
    ],

    'sections' => [
        'visibility' => [
            'hero'              => true,
            'who_can_join'      => true,
            'how_it_works'      => true,
            'marketing_studio'  => false,
            'share_your_way'    => true,
            'benefits'          => true,
            'dashboard_preview' => false,
            'plans'             => true,
            'trust'             => true,
            'testimonials'      => false,
            'faq'               => true,
            'final_cta'         => true,
        ],
        'order' => [
            'hero',
            'who_can_join',
            'how_it_works',
            'marketing_studio',
            'share_your_way',
            'benefits',
            'dashboard_preview',
            'plans',
            'trust',
            'testimonials',
            'faq',
            'final_cta',
        ],
    ],

    'navigation' => [
        ['id' => 'home',         'href' => 'index.php#home',         'label_key' => 'nav.home'],
        ['id' => 'who-can-join', 'href' => 'index.php#who-can-join', 'label_key' => 'nav.people'],
        ['id' => 'how-it-works', 'href' => 'index.php#how-it-works', 'label_key' => 'nav.how_it_works'],
        ['id' => 'benefits',     'href' => 'index.php#benefits',     'label_key' => 'nav.benefits'],
        ['id' => 'plans',        'href' => 'index.php#plans',        'label_key' => 'nav.plans'],
        ['id' => 'faq',          'href' => 'index.php#faq',          'label_key' => 'nav.faq'],
    ],

    'hero' => [
        'image'              => 'assets/images/hero-creator-stage.webp',
        'demo_coupon'        => 'FRESH10',
        'demo_referral_slug' => 'ananya-creates',
        'demo_preview_theme' => '15-Min Stir-Fry Reel Kit',
    ],

    'partner_categories' => [
        ['id' => 'content_creators',      'icon' => 'sparkles',   'tone' => 'violet', 'sample_code' => 'CREATE10',  'image' => 'assets/images/studio-stirfry-kit.webp'],
        ['id' => 'influencers',           'icon' => 'instagram',  'tone' => 'coral',  'sample_code' => 'STORY10',   'image' => 'assets/images/studio-salad-greens.webp'],
        ['id' => 'homemakers',            'icon' => 'home',       'tone' => 'lime',   'sample_code' => 'ANITA10',   'image' => 'assets/images/studio-veggie-box.webp'],
        ['id' => 'students',              'icon' => 'graduation', 'tone' => 'violet', 'sample_code' => 'CAMPUS10',  'image' => 'assets/images/studio-salad-greens.webp'],
        ['id' => 'working_professionals', 'icon' => 'briefcase',  'tone' => 'coral',  'sample_code' => 'QUICK10',   'image' => 'assets/images/studio-curry-prep.webp'],
        ['id' => 'food_bloggers',         'icon' => 'utensils',   'tone' => 'lime',   'sample_code' => 'RECIPE10',  'image' => 'assets/images/studio-curry-prep.webp'],
        ['id' => 'community_members',     'icon' => 'users',      'tone' => 'violet', 'sample_code' => 'CIRCLE10',  'image' => 'assets/images/studio-veggie-box.webp'],
        ['id' => 'local_business_owners', 'icon' => 'store',      'tone' => 'coral',  'sample_code' => 'LOCAL10',   'image' => 'assets/images/studio-stirfry-kit.webp'],
    ],

    'how_it_works' => [
        ['step' => '01', 'id' => 'join',   'icon' => 'user-plus'],
        ['step' => '02', 'id' => 'create', 'icon' => 'wand'],
        ['step' => '03', 'id' => 'share',  'icon' => 'share'],
        ['step' => '04', 'id' => 'grow',   'icon' => 'sparkles'],
    ],

    'share_channels' => [
        ['id' => 'instagram_reels',   'icon' => 'video',     'tone' => 'coral'],
        ['id' => 'instagram_stories', 'icon' => 'instagram', 'tone' => 'violet'],
        ['id' => 'facebook',          'icon' => 'globe',     'tone' => 'lavender'],
        ['id' => 'whatsapp',          'icon' => 'message',   'tone' => 'lime'],
        ['id' => 'youtube_shorts',    'icon' => 'play',      'tone' => 'coral'],
        ['id' => 'personal',          'icon' => 'users',     'tone' => 'violet'],
    ],

    'benefits' => [
        ['id' => 'free_to_join',      'icon' => 'badge-check', 'size' => 'wide'],
        ['id' => 'personal_coupon',   'icon' => 'ticket',      'size' => 'standard'],
        ['id' => 'unique_link',       'icon' => 'link',        'size' => 'standard'],
        ['id' => 'original_content',  'icon' => 'sparkles',    'size' => 'tall'],
        ['id' => 'flexible_promo',    'icon' => 'clock',       'size' => 'standard'],
        ['id' => 'transparent_track', 'icon' => 'bar-chart',   'size' => 'wide'],
        ['id' => 'simple_payouts',    'icon' => 'wallet',      'size' => 'span-3'],
    ],

    'marketing_studio' => [
        'default_coupon'        => 'KITCHEN10',
        'default_slug'          => 'meera-creates',
        'default_format'        => 'ig_post',
        'default_creative'      => 'veggie_box',
        'default_content_lang'  => 'en',
        'qr_demo_destination'   => 'https://partnerhub.demo/preview-qr',
        'content_languages'     => ['en', 'hi', 'hinglish'],
        'formats' => [
            ['id' => 'ig_post',   'aspect' => 'square',   'icon' => 'instagram'],
            ['id' => 'ig_story',  'aspect' => 'vertical', 'icon' => 'smartphone'],
            ['id' => 'fb_post',   'aspect' => 'feed',     'icon' => 'globe'],
            ['id' => 'wa_status', 'aspect' => 'card',     'icon' => 'message'],
        ],
        'creatives' => [
            ['id' => 'veggie_box',   'image' => 'assets/images/studio-veggie-box.webp',   'category_key' => 'seasonal',  'badge_tone' => 'violet'],
            ['id' => 'stirfry_kit',  'image' => 'assets/images/studio-stirfry-kit.webp',  'category_key' => 'problem',   'badge_tone' => 'coral'],
            ['id' => 'curry_prep',   'image' => 'assets/images/studio-curry-prep.webp',   'category_key' => 'product',   'badge_tone' => 'lime'],
            ['id' => 'salad_greens', 'image' => 'assets/images/studio-salad-greens.webp', 'category_key' => 'ready',     'badge_tone' => 'violet'],
        ],
    ],

    // Non-financial creator workspace preview data (clearly illustrative)
    'dashboard_preview' => [
        'demo_coupon'        => 'MEERA10',
        'demo_referral_link' => 'https://partnerhub.demo/r/meera-creates',
        'creative_library_count' => 48,
        'periods' => [
            '7d' => [
                'referral_taps'   => 184,
                'creative_shares' => 9,
                'campaign_joins'  => 2,
                'active_streak'   => 5,
                'engagement_series' => [18, 26, 22, 34, 29, 38, 17],
                'labels'            => ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
            ],
            '30d' => [
                'referral_taps'   => 740,
                'creative_shares' => 28,
                'campaign_joins'  => 4,
                'active_streak'   => 12,
                'engagement_series' => [145, 178, 196, 221],
                'labels'            => ['Week 1', 'Week 2', 'Week 3', 'Week 4'],
            ],
            'season' => [
                'referral_taps'   => 1960,
                'creative_shares' => 76,
                'campaign_joins'  => 9,
                'active_streak'   => 24,
                'engagement_series' => [540, 680, 740],
                'labels'            => ['Month 1', 'Month 2', 'Month 3'],
            ],
        ],
        'campaigns' => [
            ['id' => 'harvest_week',   'tag' => 'Seasonal Produce', 'status' => 'active'],
            ['id' => 'quick_curry',    'tag' => '15-Min Meal Kits', 'status' => 'active'],
            ['id' => 'weekend_greens', 'tag' => 'Fresh Greens',     'status' => 'upcoming'],
        ],
        'notifications' => [
            'studio_drop',
            'campaign_live',
            'kit_ready',
        ],
        'achievement' => [
            'current_shares' => 12,
            'target_shares'  => 15,
        ],
    ],

    // Preserve commercial baseline rates & plan rules identically while keeping optional paid plans compact
    'plans' => [
        'items' => [
            [
                'id'              => 'starter',
                'visible'         => true,
                'popular'         => false,
                'is_free'         => true,
                'monthly_price'   => 0,
                'quarterly_price' => 0,
                'commission_rate' => '8%',
                'limits'          => [
                    'creatives' => '15 / mo',
                    'coupons'   => '1 active',
                    'analytics' => 'Standard',
                ],
                'features_count'  => 6,
            ],
            [
                'id'              => 'plus',
                'visible'         => true,
                'popular'         => true,
                'is_free'         => false,
                'monthly_price'   => 299,
                'quarterly_price' => 749,
                'commission_rate' => '10%',
                'limits'          => [
                    'creatives' => '60 / mo',
                    'coupons'   => '3 active',
                    'analytics' => 'Enhanced',
                ],
                'features_count'  => 6,
            ],
            [
                'id'              => 'pro',
                'visible'         => true,
                'popular'         => false,
                'is_free'         => false,
                'monthly_price'   => 699,
                'quarterly_price' => 1749,
                'commission_rate' => '12%',
                'limits'          => [
                    'creatives' => 'Unlimited',
                    'coupons'   => '5 active',
                    'analytics' => 'Full Suite',
                ],
                'features_count'  => 6,
            ],
        ],
        'comparison_rows' => [
            'participation_fee',
            'commission_preview',
            'personal_coupon',
            'referral_qr',
            'studio_templates',
            'campaign_insights',
            'commission_payouts',
        ],
    ],

    'trust_pillars' => [
        ['id' => 'earning_mechanism', 'icon' => 'badge-check'],
        ['id' => 'eligibility_rules', 'icon' => 'file-text'],
        ['id' => 'payout_process',    'icon' => 'wallet'],
        ['id' => 'platform_duties',   'icon' => 'truck'],
        ['id' => 'optional_plans',    'icon' => 'sliders'],
        ['id' => 'no_recruitment',    'icon' => 'ban'],
    ],

    'testimonials' => [
        'enabled' => false, // Must remain false by default in Phase 1
        'items'   => [],
    ],

    'faqs' => [
        'who_can_join',
        'is_free',
        'many_followers',
        'marketing_exp',
        'how_to_promote',
        'how_commissions',
        'who_delivers',
        'paid_compulsory',
        'how_payouts',
    ],

    'policies' => [
        'terms',
        'privacy',
        'commission',
        'payout',
        'membership',
    ],

    'auth' => [
        'showcase_image' => 'assets/images/auth-creator-v3.webp',
    ],

    'seo' => [
        'home'            => ['title_key' => 'seo.home.title',            'desc_key' => 'seo.home.desc'],
        'login'           => ['title_key' => 'seo.login.title',           'desc_key' => 'seo.login.desc'],
        'register'        => ['title_key' => 'seo.register.title',        'desc_key' => 'seo.register.desc'],
        'forgot_password' => ['title_key' => 'seo.forgot_password.title', 'desc_key' => 'seo.forgot_password.desc'],
        'reset_password'  => ['title_key' => 'seo.reset_password.title',  'desc_key' => 'seo.reset_password.desc'],
        'policy'          => ['title_key' => 'seo.policy.title',          'desc_key' => 'seo.policy.desc'],
    ],
];
