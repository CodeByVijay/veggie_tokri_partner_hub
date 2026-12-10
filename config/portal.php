<?php
if (!defined('PH_APP_ENTRY')) {
    http_response_code(403);
    exit('Direct access is not permitted.');
}
/**
 * Centralized Phase 2 Creator Portal Mock Configuration
 *
 * PHP 7.3+ & 8.3+ compatible. All values are frontend demonstration defaults;
 * zero database, payment, referral tracking, or AI API integration is active.
 */

return [
    'creator' => [
        'name'               => 'Meera Sharma',
        'initials'           => 'MS',
        'handle'             => 'meera-creates',
        'email'              => 'meera@example.demo',
        'mobile'             => '+91 98XXXXXX10',
        'category'           => 'homemakers',
        'category_label'     => 'Homemaker & Community Host',
        'city'               => 'Pune',
        'plan_id'            => 'starter',
        'plan_label'         => 'Starter (Free Forever)',
        'commission_rate'    => '8%',
        'profile_completion' => 65,
        'coupon_code'        => 'KITCHEN10',
        'coupon_offer'       => '10% Buyer Perk on Eligible Fresh Orders',
        'coupon_status'      => 'Active (Demo)',
        'coupon_validity'    => 'Valid through Dec 2026 (Demo)',
        'referral_slug'      => 'meera-creates',
        'social_instagram'   => '@meera.creates',
        'social_youtube'     => '',
        'content_lang_pref'  => 'hinglish',
    ],

    // Section 8 — Centralized Feature Availability Flags
    'feature_permissions' => [
        'ready_posters'        => ['label' => 'Ready-Made Marketing Posters',     'status' => 'enabled',      'note' => 'Approved product & seasonal templates ready to customize with your code.'],
        'personalized_qr'      => ['label' => 'Personalized Coupon & QR',         'status' => 'enabled',      'note' => 'Read-only auto-assigned code and sample QR pass embedded automatically.'],
        'poster_downloads'     => ['label' => 'Poster Downloads',                 'status' => 'enabled',      'note' => 'Client-side demonstration PNG poster export at selected format dimensions.'],
        'marketing_captions'   => ['label' => 'Marketing Captions',               'status' => 'enabled',      'note' => 'Pre-written English, Hindi, and Hinglish captions matched to each campaign.'],
        'hashtag_suggestions'  => ['label' => 'Hashtag Suggestions',              'status' => 'enabled',      'note' => 'Curated hashtags included for one-tap copying.'],
        'social_sharing'       => ['label' => 'Social Media Sharing',             'status' => 'enabled',      'note' => 'Native Web Share API with clean clipboard fallback.'],
        'ai_marketing_tools'   => ['label' => 'AI Marketing Assistance',          'status' => 'preview_only', 'note' => 'Frontend preview only — guided sample ideas without live AI API calls.'],
        'ai_video_generation'  => ['label' => 'AI Video Generation',              'status' => 'disabled',     'note' => 'Disabled for all creators by platform configuration.'],
        'reels_video_render'   => ['label' => 'Automated Reels Video Rendering',  'status' => 'disabled',     'note' => 'Disabled — use text-only Reel Script Ideas in AI Marketing Tools instead.'],
    ],

    'sidebar_groups' => [
        [
            'title' => 'Discover & Create',
            'items' => [
                ['id' => 'dashboard',        'href' => 'dashboard.php',        'icon' => 'home',        'label' => 'Dashboard'],
                ['id' => 'marketing_studio', 'href' => 'marketing-studio.php', 'icon' => 'wand',        'label' => 'Marketing Studio', 'badge' => 'Priority'],
                ['id' => 'ai_tools',         'href' => 'ai-tools.php',         'icon' => 'sparkles',    'label' => 'AI Marketing Tools'],
                ['id' => 'campaigns',        'href' => 'campaigns.php',        'icon' => 'megaphone',   'label' => 'Active Campaigns'],
                ['id' => 'coupons',          'href' => 'coupons.php',          'icon' => 'ticket',      'label' => 'My Coupons & Links'],
            ],
        ],
        [
            'title' => 'Promote & Track',
            'items' => [
                ['id' => 'sales',     'href' => 'sales.php',     'icon' => 'shopping-bag', 'label' => 'My Sales & Orders'],
                ['id' => 'analytics', 'href' => 'analytics.php', 'icon' => 'bar-chart',    'label' => 'Performance Analytics'],
                ['id' => 'rewards',   'href' => 'rewards.php',   'icon' => 'award',        'label' => 'Rewards & Challenges'],
            ],
        ],
        [
            'title' => 'Earnings & Account',
            'items' => [
                ['id' => 'earnings',      'href' => 'earnings.php',      'icon' => 'wallet',      'label' => 'My Earnings'],
                ['id' => 'payouts',       'href' => 'payouts.php',       'icon' => 'credit-card', 'label' => 'Payouts & History'],
                ['id' => 'membership',    'href' => 'membership.php',    'icon' => 'layers',      'label' => 'Membership & Billing'],
                ['id' => 'notifications', 'href' => 'notifications.php', 'icon' => 'bell',        'label' => 'Notifications', 'badge_count' => 2],
                ['id' => 'help',          'href' => 'help.php',          'icon' => 'help-circle', 'label' => 'Help & Support'],
                ['id' => 'profile',       'href' => 'profile.php',       'icon' => 'user',        'label' => 'My Profile & Settings'],
            ],
        ],
    ],

    'mobile_bottom_nav' => [
        ['id' => 'dashboard',        'href' => 'dashboard.php',        'icon' => 'home',            'label' => 'Home'],
        ['id' => 'sales',            'href' => 'sales.php',            'icon' => 'shopping-bag',    'label' => 'Sales'],
        ['id' => 'marketing_studio', 'href' => 'marketing-studio.php', 'icon' => 'wand',            'label' => 'Promote', 'featured' => true],
        ['id' => 'earnings',         'href' => 'earnings.php',         'icon' => 'wallet',          'label' => 'Earnings'],
        ['id' => 'more',             'href' => '#more',                'icon' => 'more-horizontal', 'label' => 'More',    'is_more' => true],
    ],

    // Section 7 — Dismissible 6-Step Creator Onboarding Checklist
    'onboarding_steps' => [
        ['id' => 'complete_profile', 'title' => 'Complete your creator profile',                 'desc' => 'Add your city and preferred sharing style so recommendations fit you.', 'href' => 'profile.php',          'cta' => 'Review Profile'],
        ['id' => 'discover_coupon',  'title' => 'Discover your assigned coupon & referral link', 'desc' => 'Copy your personal code KITCHEN10 and sample QR pass.',                 'href' => 'coupons.php',          'cta' => 'View My Kit'],
        ['id' => 'explore_campaign', 'title' => 'Explore available marketing campaigns',         'desc' => 'Browse ready-to-share product, seasonal, and quick-meal promotions.',   'href' => 'campaigns.php',        'cta' => 'Browse Campaigns'],
        ['id' => 'download_poster',  'title' => 'Download your first marketing poster',          'desc' => 'Pick a campaign, format, and language in Marketing Studio.',            'href' => 'marketing-studio.php', 'cta' => 'Open Studio'],
        ['id' => 'share_content',    'title' => 'Share your first promotional post',           'desc' => 'Post to Instagram Story, WhatsApp Status, or a family group.',          'href' => 'marketing-studio.php', 'cta' => 'Share Now'],
        ['id' => 'learn_payouts',    'title' => 'Learn how commissions & payouts work',          'desc' => 'Understand eligible delivered orders, holds, and payout rules.',         'href' => 'help.php#payouts',     'cta' => 'Read Guide'],
    ],

    // Zero-state honest defaults for new creators
    'zero_metrics' => [
        'earnings_total'     => 0.00,
        'earnings_pending'   => 0.00,
        'earnings_available' => 0.00,
        'earnings_on_hold'   => 0.00,
        'earnings_paid'      => 0.00,
        'earnings_adjusted'  => 0.00,
        'orders_count'       => 0,
        'clicks_count'       => 0,
        'coupon_uses'        => 0,
        'conversion_rate'    => '0.0%',
    ],

    // Marketing Studio 2.0 — 11 Categories, 5 Formats, 3 Content Languages, 3 Creative Styles
    'studio_categories' => [
        'all'           => 'All Campaigns',
        'product'       => 'Product Promotions',
        'combo'         => 'Combo Promotions',
        'new_arrivals'  => 'New Arrivals',
        'seasonal'      => 'Seasonal Campaigns',
        'festival'      => 'Festival Campaigns',
        'weekend'       => 'Weekend Campaigns',
        'problem'       => 'Problem & Solution',
        'quick_meal'    => 'Quick Meal Preparation',
        'recipe'        => 'Recipe & Cooking Ideas',
        'lifestyle'     => 'Lifestyle Campaigns',
        'ready_share'   => 'Ready-to-Share Content',
    ],

    'studio_formats' => [
        ['id' => 'ig_post',     'label' => 'Instagram Post',     'spec' => '1080 × 1080', 'aspect' => 'square',   'w' => 1080, 'h' => 1080, 'icon' => 'instagram'],
        ['id' => 'ig_portrait', 'label' => 'Instagram Portrait', 'spec' => '1080 × 1350', 'aspect' => 'portrait', 'w' => 1080, 'h' => 1350, 'icon' => 'image'],
        ['id' => 'ig_story',    'label' => 'Instagram Story',    'spec' => '1080 × 1920', 'aspect' => 'vertical', 'w' => 1080, 'h' => 1920, 'icon' => 'smartphone'],
        ['id' => 'fb_post',     'label' => 'Facebook Post',      'spec' => '1200 × 630',  'aspect' => 'feed',     'w' => 1200, 'h' => 900,  'icon' => 'globe'],
        ['id' => 'wa_status',   'label' => 'WhatsApp Sharing',   'spec' => 'Share Card',  'aspect' => 'card',     'w' => 900,  'h' => 900,  'icon' => 'message'],
    ],

    'studio_variations' => [
        ['id' => 'editorial', 'label' => 'Fresh Editorial',   'desc' => 'Clean bright produce focus with Midnight offer band'],
        ['id' => 'spotlight', 'label' => 'Offer Spotlight',   'desc' => 'Bold Violet gradient card with prominent coupon callout'],
        ['id' => 'warm_hook', 'label' => 'Kitchen Story Hook','desc' => 'Warm Coral accent tag tailored for everyday home cooks'],
    ],

    'studio_languages' => [
        'en'       => 'English',
        'hi'       => 'Hindi',
        'hinglish' => 'Hinglish',
    ],

    'campaigns' => [
        [
            'id'         => 'harvest_basket',
            'status'     => 'featured',
            'categories' => ['seasonal', 'product', 'ready_share'],
            'image'      => 'assets/images/studio-veggie-box.webp',
            'validity'   => 'Through Dec 31, 2026 (Demo)',
            'audience'   => 'Families, Homemakers & Daily Kitchen Buyers',
            'objective'  => 'Introduce fresh morning-harvested daily vegetable baskets.',
            'title'      => 'Morning Harvest Veggie Basket',
            'content'    => [
                'en' => [
                    'tag'      => 'Seasonal Harvest',
                    'headline' => 'Farm-Fresh Veggies, Morning Picked',
                    'subline'  => 'Crisp spinach, sweet carrots & vine tomatoes packed fresh for everyday cooking.',
                    'cta'      => 'Order Fresh Basket',
                    'caption'  => 'Fresh seasonal veggies straight to your kitchen without market rush! Enjoy 10% buyer savings with code {coupon}: {link}',
                    'hashtags' => '#FreshHarvest #MorningVeggies #FarmToKitchen #HealthyCooking #DailyEssentials',
                ],
                'hi' => [
                    'tag'      => 'सीज़नल हार्वेस्ट',
                    'headline' => 'ताज़ा सब्ज़ियाँ, सुबह की चुनाई',
                    'subline'  => 'ताज़ा पालक, मीठी गाजर और टमाटर — रोज़मर्रा की रसोई के लिए सीधे घर तक।',
                    'cta'      => 'ताज़ा बास्केट मंगाएं',
                    'caption'  => 'बाज़ार की भागदौड़ के बिना ताज़ा सीज़नल सब्ज़ियाँ घर बैठे पाएं! कोड {coupon} से 10% बचत पाएं: {link}',
                    'hashtags' => '#FreshHarvest #TaazaSabzi #HomeKitchen #HealthyEating #DailyFresh',
                ],
                'hinglish' => [
                    'tag'      => 'Seasonal Harvest',
                    'headline' => 'Subah Ki Taaza Veggies, Ghar Tak',
                    'subline'  => 'Crisp palak, gajar aur red tomatoes — daily cooking ke liye bilkul fresh pack.',
                    'cta'      => 'Order Fresh Basket',
                    'caption'  => 'Subah ki fresh sabziyon ka basket ab bina mandi jaaye ghar par! Code {coupon} lagao aur 10% save karo: {link}',
                    'hashtags' => '#FreshHarvest #GharKaKhana #TaazaVeggies #KitchenSmart #HealthyIndia',
                ],
            ],
        ],
        [
            'id'         => 'dinner_rescue',
            'status'     => 'available',
            'categories' => ['problem', 'quick_meal', 'lifestyle'],
            'image'      => 'assets/images/studio-stirfry-kit.webp',
            'validity'   => 'Ongoing Demo Campaign',
            'audience'   => 'Working Professionals, Students & Busy Households',
            'objective'  => 'Solve weeknight chopping fatigue with 10-minute pre-washed stir-fry packs.',
            'title'      => '10-Min Weeknight Stir-Fry Kit',
            'content'    => [
                'en' => [
                    'tag'      => '10-Min Solution',
                    'headline' => 'Skip Chopping. Cook in 10 Mins.',
                    'subline'  => 'Pre-washed peppers, crisp broccoli & snap peas ready for fast weeknight meals.',
                    'cta'      => 'Grab Stir-Fry Kit',
                    'caption'  => 'No evening chopping hassle after work — washed, crisp stir-fry veggies straight into the pan! Use {coupon}: {link}',
                    'hashtags' => '#10MinDinner #ZeroPrep #QuickMeals #SmartKitchen #FreshStirFry',
                ],
                'hi' => [
                    'tag'      => '10 मिनट में डिनर',
                    'headline' => 'कटिंग छोड़ें, 10 मिनट में पकाएं',
                    'subline'  => 'धुली हुई शिमला मिर्च, ब्रोकली और मटर — झटपट टेस्टी डिनर के लिए तैयार।',
                    'cta'      => 'किट अभी मंगाएं',
                    'caption'  => 'ऑफिस के बाद सब्ज़ी काटने की झंझट खत्म — सीधे पैन में डालें और 10 मिनट में डिनर तैयार! कोड {coupon}: {link}',
                    'hashtags' => '#10MinDinner #ZeroPrep #QuickCooking #SmartKitchen #HealthyDinner',
                ],
                'hinglish' => [
                    'tag'      => '10-Min Solution',
                    'headline' => 'Chopping Ki Tension Khatam!',
                    'subline'  => 'Pre-washed broccoli, peppers aur snap peas — 10 min mein fresh dinner ready.',
                    'cta'      => 'Grab Stir-Fry Kit',
                    'caption'  => 'Office ke baad chopping ka time nahi? Yeh washed stir-fry kit direct pan mein daalo aur dinner sorted! Code {coupon}: {link}',
                    'hashtags' => '#10MinDinner #ZeroPrep #BusyWeeknights #SmartKitchen #QuickRecipes',
                ],
            ],
        ],
        [
            'id'         => 'homestyle_curry',
            'status'     => 'available',
            'categories' => ['product', 'recipe', 'combo'],
            'image'      => 'assets/images/studio-curry-prep.webp',
            'validity'   => 'Through Dec 31, 2026 (Demo)',
            'audience'   => 'Home Chefs, Food Bloggers & Family Cooks',
            'objective'  => 'Highlight ready-to-simmer curry base kits with portioned aromatics.',
            'title'      => 'Homestyle Curry Prep Combo',
            'content'    => [
                'en' => [
                    'tag'      => 'Ready-to-Cook Combo',
                    'headline' => 'Homestyle Curry, Half the Effort',
                    'subline'  => 'Diced tomatoes, green peas & whole aromatics cleaned, portioned, and ready to simmer.',
                    'cta'      => 'Shop Curry Kit',
                    'caption'  => 'Rich homestyle curries without spending 30 minutes prepping! Grab my buyer perk code {coupon} here: {link}',
                    'hashtags' => '#HomestyleCurry #ReadyToCook #FreshPrep #IndianKitchen #EasyDinner',
                ],
                'hi' => [
                    'tag'      => 'रेडी-टू-कुक कॉम्बो',
                    'headline' => 'घर जैसा स्वाद, आधी मेहनत में',
                    'subline'  => 'कटे टमाटर, हरी मटर और साबुत मसाले — साफ और सही मात्रा में पैक।',
                    'cta'      => 'करी किट चुनें',
                    'caption'  => 'बिना लंबी तैयारी के घर जैसी स्वादिष्ट करी बनाएं! कोड {coupon} के साथ खास छूट पाएं: {link}',
                    'hashtags' => '#HomestyleCurry #ReadyToCook #IndianKitchen #EasyCooking #FreshPrep',
                ],
                'hinglish' => [
                    'tag'      => 'Ready-to-Cook Combo',
                    'headline' => 'Ghar Jaisi Curry, Bina Prep Rush',
                    'subline'  => 'Chopped tomatoes, matar aur aromatics — bas sauté karo aur garam serve karo.',
                    'cta'      => 'Shop Curry Kit',
                    'caption'  => 'Half time mein bilkul ghar jaisi curry ready! Cleaned & prepped pack ke liye code {coupon} use karo: {link}',
                    'hashtags' => '#HomestyleCurry #GharJaisaKhana #ReadyToCook #KitchenHack #EasyMeals',
                ],
            ],
        ],
        [
            'id'         => 'crisp_salad_bowl',
            'status'     => 'featured',
            'categories' => ['new_arrivals', 'lifestyle', 'ready_share'],
            'image'      => 'assets/images/studio-salad-greens.webp',
            'validity'   => 'Ongoing Demo Campaign',
            'audience'   => 'Fitness Creators, Students & Clean-Eating Audiences',
            'objective'  => 'Promote hydro-chilled ready-to-toss salad greens & herb bundles.',
            'title'      => 'Crisp Salad & Herb Bundle',
            'content'    => [
                'en' => [
                    'tag'      => 'New Arrival Greens',
                    'headline' => 'Chilled Greens, Straight to Bowl',
                    'subline'  => 'Hydro-chilled baby kale, romaine & garden herbs packed crisp for effortless lunches.',
                    'cta'      => 'Explore Salad Bundle',
                    'caption'  => 'Zero wilting, instant crunch for busy weekday lunches! Use code {coupon} for savings: {link}',
                    'hashtags' => '#CrispGreens #SaladBowl #CleanEating #FreshLunch #DailyWellness',
                ],
                'hi' => [
                    'tag'      => 'ताज़ा सलाद बंडल',
                    'headline' => 'ठंडी और कुरकुरी हरी पत्तियाँ',
                    'subline'  => 'ताज़ा केल, रोमेन और खुशबूदार हर्ब्स — लंच बाउल के लिए बिल्कुल तैयार।',
                    'cta'      => 'सलाद बंडल देखें',
                    'caption'  => 'दोपहर के लंच के लिए एकदम ताज़ा और कुरकुरा सलाद बंडल! बचत के लिए कोड {coupon} लगाएं: {link}',
                    'hashtags' => '#CrispGreens #SaladBowl #HealthyLunch #CleanEating #TaazaSalad',
                ],
                'hinglish' => [
                    'tag'      => 'New Arrival Greens',
                    'headline' => 'Crisp Greens, Seedha Bowl Mein',
                    'subline'  => 'Chilled kale, romaine aur fresh herbs — healthy lunch ke liye instant crunch.',
                    'cta'      => 'Explore Salad Bundle',
                    'caption'  => 'Bina murjhaye bilkul fresh aur crunchy greens ab daily lunch mein! Code {coupon} apply karein: {link}',
                    'hashtags' => '#CrispGreens #SaladBowl #FitLunch #CleanEating #DailyFresh',
                ],
            ],
        ],
        [
            'id'         => 'weekend_family_feast',
            'status'     => 'upcoming',
            'categories' => ['weekend', 'festival', 'combo'],
            'image'      => 'assets/images/hero-creator-stage.webp',
            'validity'   => 'Weekend & Festive Preview',
            'audience'   => 'Community Groups, Apartment Circles & Weekend Hosts',
            'objective'  => 'Bundle fresh bowls and prepped sides for stress-free weekend hosting.',
            'title'      => 'Weekend & Festive Hosting Pack',
            'content'    => [
                'en' => [
                    'tag'      => 'Weekend Hosting',
                    'headline' => 'Host Without the Kitchen Rush',
                    'subline'  => 'Prepped veggies, herb garnishes & fresh meal bowls ready for weekend gatherings.',
                    'cta'      => 'Preview Hosting Pack',
                    'caption'  => 'Weekend guests coming over? Spend time at the table instead of chopping in the kitchen! Code {coupon}: {link}',
                    'hashtags' => '#WeekendCooking #FestiveHosting #ReadyPrep #FamilyMeals #SmartHost',
                ],
                'hi' => [
                    'tag'      => 'वीकेंड स्पेशल',
                    'headline' => 'मेहमानों की मेज़बानी, बिना किचन की भागदौड़',
                    'subline'  => 'कटी सब्ज़ियाँ और ताज़ा हर्ब्स — वीकेंड और त्योहारों के लिए परफेक्ट तैयारी।',
                    'cta'      => 'पैक देखें',
                    'caption'  => 'वीकेंड पर परिवार या दोस्तों की दावत? बिना घंटों तैयारी के ताज़ा खाना बनाएं! कोड {coupon}: {link}',
                    'hashtags' => '#WeekendCooking #FestiveMeals #FamilyTime #EasyHosting #HomeKitchen',
                ],
                'hinglish' => [
                    'tag'      => 'Weekend Hosting',
                    'headline' => 'Weekend Guests, Zero Kitchen Stress',
                    'subline'  => 'Prepped veggies aur fresh garnishes — festive & weekend dinners ke liye ready.',
                    'cta'      => 'Preview Hosting Pack',
                    'caption'  => 'Weekend pe ghar guests aa rahe hain? Kitchen prep skip karo aur ready fresh pack try karo! Code {coupon}: {link}',
                    'hashtags' => '#WeekendHosting #FestiveVibes #GharKiDaawat #ZeroPrep #SmartKitchen',
                ],
            ],
        ],
    ],

    // Strictly illustrative sample rows (off by default behind toggle in sales.php; zero customer PII)
    'sample_orders_preview' => [
        ['ref' => 'ORD-DEMO-1042', 'date' => '2026-12-08', 'status' => 'Delivered',  'source' => 'Coupon (KITCHEN10)', 'commission' => '₹48.00', 'comm_status' => 'Pending Window'],
        ['ref' => 'ORD-DEMO-1039', 'date' => '2026-12-05', 'status' => 'Delivered',  'source' => 'Referral Link',      'commission' => '₹36.00', 'comm_status' => 'Approved (Demo)'],
        ['ref' => 'ORD-DEMO-1031', 'date' => '2026-12-02', 'status' => 'Cancelled',  'source' => 'Coupon (KITCHEN10)', 'commission' => '₹0.00',  'comm_status' => 'Not Eligible'],
    ],

    'notifications' => [
        [
            'id'       => 'notif_1',
            'category' => 'campaigns',
            'unread'   => true,
            'time'     => 'Today',
            'title'    => 'New Campaign Pack Ready in Marketing Studio',
            'body'     => 'Morning Harvest Veggie Basket posters are ready in English, Hindi, and Hinglish.',
            'href'     => 'marketing-studio.php',
        ],
        [
            'id'       => 'notif_2',
            'category' => 'announcements',
            'unread'   => true,
            'time'     => 'Yesterday',
            'title'    => 'Your Demo Coupon KITCHEN10 is Assigned',
            'body'     => 'Every creative in Marketing Studio now embeds your code and sample QR pass automatically.',
            'href'     => 'coupons.php',
        ],
        [
            'id'       => 'notif_3',
            'category' => 'membership',
            'unread'   => false,
            'time'     => '3 days ago',
            'title'    => 'Starter Tier Active — ₹0 Free Forever',
            'body'     => 'You have full access to core campaigns, coupons, and commission eligibility with no renewal fee.',
            'href'     => 'membership.php',
        ],
        [
            'id'       => 'notif_4',
            'category' => 'payouts',
            'unread'   => false,
            'time'     => '5 days ago',
            'title'    => 'How Payout Eligibility Works',
            'body'     => 'Eligible commissions move from Pending to Available after delivery confirmation and the return window.',
            'href'     => 'help.php#payouts',
        ],
    ],

    'challenges' => [
        ['id' => 'first_share',     'category' => 'Getting Started',   'status' => 'available', 'title' => 'First Studio Poster Download',      'desc' => 'Pick any campaign in Marketing Studio and download your first personalized poster.',           'progress' => 0, 'target' => 1],
        ['id' => 'three_channels',  'category' => 'Consistency',       'status' => 'available', 'title' => 'Multi-Format Creator',              'desc' => 'Preview or export creatives for both Instagram Story and WhatsApp Sharing.',                   'progress' => 0, 'target' => 2],
        ['id' => 'seasonal_sprint', 'category' => 'Seasonal Spotlight','status' => 'upcoming',  'title' => 'Seasonal Harvest Spotlight Badge',  'desc' => 'Configurable future challenge milestone for active seasonal sharing periods.',                 'progress' => 0, 'target' => 5],
    ],
];
