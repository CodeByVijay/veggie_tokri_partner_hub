<?php
if (!defined('PH_APP_ENTRY')) {
    http_response_code(403);
    exit('Direct access is not permitted.');
}
/**
 * Centralized Platform Mock Configuration (Phase 1)
 *
 * All branding, theme colors, section order, visibility flags, calculator ranges,
 * membership plan previews, Marketing Studio presets, and dashboard demo metrics
 * live here so an admin panel can override them cleanly in later phases.
 */

return [
    'platform' => [
        'name'                 => 'Partner Hub',
        'short_name'           => 'PH',
        'domain_placeholder'   => 'partnerhub.demo',
        'favicon'              => 'assets/images/favicon.svg',
        'default_language'     => 'en',
        'supported_languages'  => [
            'en' => ['label' => 'EN', 'name' => 'English'],
            'hi' => ['label' => 'हिन्दी', 'name' => 'हिन्दी'],
        ],
        'currency'             => [
            'code'   => 'INR',
            'symbol' => '₹',
            'locale' => 'en-IN',
        ],
        'demo_mode'            => true,
        'copyright_start_year' => 2026,
    ],

    'colors' => [
        'forest_green' => '#174D32',
        'fresh_green'  => '#438C45',
        'orange'       => '#F59E32',
        'warm_cream'   => '#FFF7E8',
        'white'        => '#FFFFFF',
        'ink_dark'     => '#12261C',
        'ink_muted'    => '#496154',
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
        'language_switcher'   => true,
        'announcement_bar'    => true,
        'earnings_calculator' => true,
        'marketing_studio'    => true,
        'dashboard_preview'   => true,
        'membership_plans'    => true,
        'testimonials'        => false, // Hidden by default until genuine partner testimonials exist
    ],

    'sections' => [
        'visibility' => [
            'hero'              => true,
            'who_can_join'      => true,
            'how_it_works'      => true,
            'benefits'          => true,
            'calculator'        => true,
            'marketing_studio'  => true,
            'plans'             => true,
            'dashboard_preview' => true,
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
            'benefits',
            'calculator',
            'dashboard_preview',
            'plans',
            'trust',
            'testimonials',
            'faq',
            'final_cta',
        ],
    ],

    'navigation' => [
        ['id' => 'home',             'href' => 'index.php#home',             'label_key' => 'nav.home'],
        ['id' => 'how-it-works',     'href' => 'index.php#how-it-works',     'label_key' => 'nav.how_it_works'],
        ['id' => 'marketing-studio', 'href' => 'index.php#marketing-studio', 'label_key' => 'nav.marketing_studio'],
        ['id' => 'benefits',         'href' => 'index.php#benefits',         'label_key' => 'nav.benefits'],
        ['id' => 'plans',            'href' => 'index.php#plans',            'label_key' => 'nav.plans'],
        ['id' => 'faq',              'href' => 'index.php#faq',              'label_key' => 'nav.faq'],
    ],

    'hero' => [
        'image'               => 'assets/images/hero-stage-dark.webp',
        'demo_coupon'         => 'FRESH10',
        'demo_referral_slug'  => 'ananya-kitchen',
        'demo_earnings_value' => 8450,
        'demo_orders_count'   => 42,
        'demo_sales_value'    => 28400,
    ],

    'partner_categories' => [
        ['id' => 'content_creators',      'icon' => 'sparkles',   'tone' => 'forest', 'sample_code' => 'CREATE10', 'image' => 'assets/images/studio-stirfry-kit.webp'],
        ['id' => 'homemakers',            'icon' => 'home',       'tone' => 'orange', 'sample_code' => 'ANITA10',  'image' => 'assets/images/studio-veggie-box.webp'],
        ['id' => 'students',              'icon' => 'graduation', 'tone' => 'fresh',  'sample_code' => 'CAMPUS10', 'image' => 'assets/images/studio-salad-greens.webp'],
        ['id' => 'working_professionals', 'icon' => 'briefcase',  'tone' => 'forest', 'sample_code' => 'QUICK10',  'image' => 'assets/images/studio-curry-prep.webp'],
        ['id' => 'food_bloggers',         'icon' => 'utensils',   'tone' => 'orange', 'sample_code' => 'RECIPE10', 'image' => 'assets/images/studio-curry-prep.webp'],
        ['id' => 'home_chefs',            'icon' => 'flame',      'tone' => 'fresh',  'sample_code' => 'CHEF10',   'image' => 'assets/images/studio-stirfry-kit.webp'],
        ['id' => 'community_partners',    'icon' => 'users',      'tone' => 'forest', 'sample_code' => 'CIRCLE10', 'image' => 'assets/images/studio-veggie-box.webp'],
        ['id' => 'local_business_owners', 'icon' => 'store',      'tone' => 'orange', 'sample_code' => 'LOCAL10',  'image' => 'assets/images/studio-salad-greens.webp'],
    ],

    'how_it_works' => [
        ['step' => '01', 'id' => 'join',          'icon' => 'user-plus'],
        ['step' => '02', 'id' => 'marketing_kit', 'icon' => 'gift'],
        ['step' => '03', 'id' => 'promote',       'icon' => 'share'],
        ['step' => '04', 'id' => 'earn',          'icon' => 'wallet'],
    ],

    'benefits' => [
        ['id' => 'free_membership',   'icon' => 'badge-check', 'size' => 'wide'],
        ['id' => 'custom_coupons',    'icon' => 'ticket',      'size' => 'standard'],
        ['id' => 'referral_links',    'icon' => 'link',        'size' => 'standard'],
        ['id' => 'digital_creatives', 'icon' => 'image',       'size' => 'tall'],
        ['id' => 'perf_tracking',     'icon' => 'bar-chart',   'size' => 'standard'],
        ['id' => 'earnings_dash',     'icon' => 'layout',      'size' => 'standard'],
        ['id' => 'transparent_rules', 'icon' => 'shield',      'size' => 'standard'],
        ['id' => 'flexible_promo',    'icon' => 'smartphone',  'size' => 'standard'],
        ['id' => 'optional_upgrades', 'icon' => 'layers',      'size' => 'standard'],
        ['id' => 'auto_tools',        'icon' => 'wand',        'size' => 'standard'],
    ],

    'calculator' => [
        'orders' => [
            'min'     => 5,
            'max'     => 300,
            'step'    => 5,
            'default' => 45,
        ],
        'order_value' => [
            'min'     => 250,
            'max'     => 3000,
            'step'    => 50,
            'default' => 650,
        ],
        'commission_rate' => [
            'min'     => 3,
            'max'     => 20,
            'step'    => 1,
            'default' => 8,
        ],
        'plan_presets' => [
            'none' => [
                'id'              => 'none',
                'monthly_fee'     => 0,
                'sample_rate'     => 8,
            ],
            'starter' => [
                'id'              => 'starter',
                'monthly_fee'     => 0,
                'sample_rate'     => 8,
            ],
            'plus' => [
                'id'              => 'plus',
                'monthly_fee'     => 299,
                'sample_rate'     => 10,
            ],
            'pro' => [
                'id'              => 'pro',
                'monthly_fee'     => 699,
                'sample_rate'     => 12,
            ],
        ],
    ],

    'marketing_studio' => [
        'default_coupon'      => 'KITCHEN10',
        'default_slug'        => 'meera-fresh',
        'default_format'      => 'ig_post',
        'default_creative'    => 'veggie_box',
        'qr_demo_destination' => 'https://partnerhub.demo/preview-qr',
        'formats' => [
            ['id' => 'ig_post',       'aspect' => 'square',   'icon' => 'instagram'],
            ['id' => 'ig_story',      'aspect' => 'vertical', 'icon' => 'smartphone'],
            ['id' => 'fb_post',       'aspect' => 'feed',     'icon' => 'globe'],
            ['id' => 'wa_status',     'aspect' => 'vertical', 'icon' => 'message'],
            ['id' => 'promo_reel',    'aspect' => 'vertical', 'icon' => 'video'],
            ['id' => 'product_promo', 'aspect' => 'card',     'icon' => 'shopping-bag'],
        ],
        'creatives' => [
            [
                'id'    => 'veggie_box',
                'image' => 'assets/images/studio-veggie-box.webp',
                'badge_tone' => 'fresh',
            ],
            [
                'id'    => 'stirfry_kit',
                'image' => 'assets/images/studio-stirfry-kit.webp',
                'badge_tone' => 'orange',
            ],
            [
                'id'    => 'curry_prep',
                'image' => 'assets/images/studio-curry-prep.webp',
                'badge_tone' => 'forest',
            ],
            [
                'id'    => 'salad_greens',
                'image' => 'assets/images/studio-salad-greens.webp',
                'badge_tone' => 'fresh',
            ],
        ],
    ],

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

    'dashboard_preview' => [
        'demo_coupon'        => 'MEERA10',
        'demo_referral_link' => 'https://partnerhub.demo/r/meera-fresh',
        'periods' => [
            '7d' => [
                'estimated_earnings' => 2340,
                'generated_sales'    => 29250,
                'eligible_orders'    => 14,
                'referral_clicks'    => 318,
                'pending_amount'     => 640,
                'approved_amount'    => 1700,
                'payout_ready'       => 1700,
                'chart'              => [240, 310, 290, 410, 360, 450, 280],
                'labels_en'          => ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
                'labels_hi'          => ['सोम', 'मंगल', 'बुध', 'गुरु', 'शुक्र', 'शनि', 'रवि'],
            ],
            '30d' => [
                'estimated_earnings' => 8450,
                'generated_sales'    => 105625,
                'eligible_orders'    => 48,
                'referral_clicks'    => 1240,
                'pending_amount'     => 1950,
                'approved_amount'    => 6500,
                'payout_ready'       => 6500,
                'chart'              => [1420, 1890, 2240, 2900],
                'labels_en'          => ['Week 1', 'Week 2', 'Week 3', 'Week 4'],
                'labels_hi'          => ['सप्ताह 1', 'सप्ताह 2', 'सप्ताह 3', 'सप्ताह 4'],
            ],
            '90d' => [
                'estimated_earnings' => 23800,
                'generated_sales'    => 297500,
                'eligible_orders'    => 136,
                'referral_clicks'    => 3620,
                'pending_amount'     => 2400,
                'approved_amount'    => 21400,
                'payout_ready'       => 12950,
                'chart'              => [6400, 8950, 8450],
                'labels_en'          => ['Month 1', 'Month 2', 'Month 3'],
                'labels_hi'          => ['माह 1', 'माह 2', 'माह 3'],
            ],
        ],
        'campaigns' => [
            ['id' => 'harvest_week',   'rate' => '8%–10%', 'status' => 'active'],
            ['id' => 'quick_curry',    'rate' => '10%',    'status' => 'active'],
            ['id' => 'weekend_greens', 'rate' => '8%',     'status' => 'upcoming'],
        ],
        'rewards' => [
            'current_orders' => 48,
            'target_orders'  => 60,
        ],
    ],

    'trust_pillars' => [
        ['id' => 'free_join',        'icon' => 'badge-check'],
        ['id' => 'optional_paid',    'icon' => 'sliders'],
        ['id' => 'real_sales',       'icon' => 'shopping-bag'],
        ['id' => 'clear_rules',      'icon' => 'file-text'],
        ['id' => 'no_recruitment',   'icon' => 'ban'],
        ['id' => 'no_guarantees',    'icon' => 'info'],
        ['id' => 'secure_account',   'icon' => 'lock'],
        ['id' => 'payout_clarity',   'icon' => 'wallet'],
    ],

    'testimonials' => [
        'enabled' => false, // Must remain false by default in Phase 1
        'items'   => [],
    ],

    'faqs' => [
        'who_can_join',
        'is_free',
        'large_following',
        'how_to_promote',
        'commission_calc',
        'commission_available',
        'how_payouts_work',
        'paid_mandatory',
        'promote_whatsapp',
        'need_to_buy',
        'without_videos',
        'refund_cancellation',
    ],

    'policies' => [
        'terms',
        'privacy',
        'commission',
        'payout',
        'membership',
    ],

    'auth' => [
        'showcase_image' => 'assets/images/auth-showcase.webp',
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
