<?php
if (!defined('PH_APP_ENTRY')) {
    http_response_code(403);
    exit('Direct access is not permitted.');
}
/**
 * English Copy Dictionary — Partner Hub V4 (Phase 1)
 * Balanced for curiosity, creativity, creator identity, convenience, and commercial honesty.
 */

return [
    'brand' => [
        'tagline'     => 'Create. Share. Grow — Your Way.',
        'description' => 'A digital creator and community partner platform where everyday voices share fresh food essentials with personalized coupons, referral links, and studio visuals.',
        'demo_badge'  => 'Illustrative Preview',
        'preview_bar' => 'Phase 1 Public Preview — Coupons, creative mockups, and workspace activity shown here are interactive demonstrations.',
    ],

    'seo' => [
        'home' => [
            'title' => '{platform} — Creator & Community Partner Platform',
            'desc'  => 'Turn everyday connections into creative opportunities. Personalize social reels, coupons, and referral links for fresh food essentials — free to join.',
        ],
        'login' => [
            'title' => 'Partner Login — {platform}',
            'desc'  => 'Sign in to preview your {platform} creator space.',
        ],
        'register' => [
            'title' => 'Become a Partner — {platform}',
            'desc'  => 'Join the {platform} creator community for free and unlock your digital Marketing Studio tools.',
        ],
        'forgot_password' => [
            'title' => 'Reset Password Request — {platform}',
            'desc'  => 'Preview the password recovery step for {platform}.',
        ],
        'reset_password' => [
            'title' => 'Create New Password — {platform}',
            'desc'  => 'Choose a new password for your {platform} preview account.',
        ],
        'policy' => [
            'title' => 'Program & Legal Policies — {platform}',
            'desc'  => 'Transparent terms, privacy, commission rules, payout conditions, and membership policies for {platform}.',
        ],
    ],

    'nav' => [
        'home'             => 'Home',
        'people'           => 'Who Can Join',
        'marketing_studio' => 'Creative Studio',
        'benefits'         => 'Benefits',
        'plans'            => 'Plans',
        'faq'              => 'FAQs',
        'login'            => 'Login',
        'join_cta'         => 'Become a Partner',
        'menu_open'        => 'Open navigation menu',
        'menu_close'       => 'Close navigation menu',
        'skip_to_content'  => 'Skip to main content',
    ],

    // Section 1 — Discover Your Opportunity
    'hero' => [
        'eyebrow'           => 'Digital Creator & Community Program',
        'headline_line1'    => 'Your Creativity.',
        'headline_line2'    => 'Your Community.',
        'headline_line3'    => 'Your Opportunity.',
        'subtitle'          => 'Turn everyday connections into meaningful opportunities. Create, share and grow — your way.',
        'cta_primary'       => 'Become a Partner',
        'cta_secondary'     => 'Explore the Experience',
        'trust' => [
            'Free to join',
            'Ready-to-share content',
            'Flexible participation',
        ],
        'visual' => [
            'image_alt'        => 'Creator holding a smartphone filming an artisan meal prep bowl under violet and coral studio lighting',
            'demo_pill'        => 'Studio Demo Mockup',
            'coupon_badge'     => '10% Buyer Perk',
            'coupon_label'     => 'Sample Partner Code',
            'referral_label'   => 'Personal Referral Link',
            'creative_caption' => 'Ready-to-share reel pack',
            'studio_tag'       => 'Instant Marketing Kit',
        ],
    ],

    // Section 2 — Made for People Like You
    'who_can_join' => [
        'eyebrow'  => 'Made for People Like You',
        'title'    => 'Ordinary Voices. Real Connections.',
        'lead'     => 'You don’t need a massive following or studio experience. Honest recommendations among people you already reach carry the biggest spark.',
        'note'     => 'Zero follower minimums. Participate online whenever it fits your week.',
        'categories' => [
            'content_creators' => [
                'title'       => 'Content Creators',
                'desc'        => 'Drop custom codes into short reels, unboxings, or kitchen hacks using templates built in seconds.',
                'channel'     => 'Reels & Shorts',
                'sample_post' => '“15-min dinner prep wrapped! Drop CREATE10 at checkout if you try this fresh kit.”',
            ],
            'influencers' => [
                'title'       => 'Influencers',
                'desc'        => 'Give your followers a thoughtful buyer perk on everyday fresh cooking essentials they already need.',
                'channel'     => 'Stories & Link-in-Bio',
                'sample_post' => '“Sharing something genuinely useful for busy weeknights — use STORY10 for 10% off.”',
            ],
            'homemakers' => [
                'title'       => 'Homemakers',
                'desc'        => 'Recommend trusted fresh produce and prep packs across apartment and family WhatsApp circles.',
                'channel'     => 'WhatsApp Circles',
                'sample_post' => '“Morning basket arrived crisp & washed! Try ANITA10 on your first family order.”',
            ],
            'students' => [
                'title'       => 'Students',
                'desc'        => 'Share effortless smart cooking combos around campus chats cleanly between classes and projects.',
                'channel'     => 'Campus & Stories',
                'sample_post' => '“Zero chopping after late labs — stir-fry kit sorted with CAMPUS10.”',
            ],
            'working_professionals' => [
                'title'       => 'Working Professionals',
                'desc'        => 'Help busy coworkers skip evening veggie prep with fresh ready-to-cook bundles.',
                'channel'     => 'Peer & Team Groups',
                'sample_post' => '“Honest weeknight time-saver after office hours — my code QUICK10 takes 10% off.”',
            ],
            'food_bloggers' => [
                'title'       => 'Food Bloggers',
                'desc'        => 'Pair written recipes, weekly menus, and culinary tutorials with scannable links and memorable coupons.',
                'channel'     => 'Blogs & YouTube',
                'sample_post' => '“Exact pre-cut ingredient box linked in the recipe notes — code RECIPE10.”',
            ],
            'community_members' => [
                'title'       => 'Community Members',
                'desc'        => 'Share curated weekend drops and seasonal baskets inside neighborhood feeds and fitness clubs.',
                'channel'     => 'Community Groups',
                'sample_post' => '“Weekend fresh greens drop for our club group — apply CIRCLE10 anytime.”',
            ],
            'local_business_owners' => [
                'title'       => 'Local Business Owners',
                'desc'        => 'Keep a scannable QR card or digital link ready for local regulars looking for fresh meal shortcuts.',
                'channel'     => 'Digital Broadcasts',
                'sample_post' => '“Scan or tap my partner QR for fresh daily cooking packs with code LOCAL10.”',
            ],
        ],
    ],

    // Section 3 — Your Journey Starts Here
    'how_it_works' => [
        'eyebrow' => 'Your Journey Starts Here',
        'title'   => 'Join. Create. Share. Grow.',
        'lead'    => 'Four simple milestones take you from sign-up to your own creative toolkit — zero ad expertise required.',
        'steps'   => [
            'join' => [
                'title'     => 'Join',
                'desc'      => 'Open your free partner account in under two minutes with zero joining fees.',
                'highlight' => 'Free Starter entry',
            ],
            'create' => [
                'title'     => 'Create',
                'desc'      => 'Personalize your coupon, referral link, and ready-made visuals inside Creative Studio.',
                'highlight' => 'Custom handle & QR',
            ],
            'share' => [
                'title'     => 'Share',
                'desc'      => 'Post Stories, Reels, WhatsApp updates, or blog links cleanly whenever it suits you.',
                'highlight' => 'Zero targets or stress',
            ],
            'grow' => [
                'title'     => 'Grow',
                'desc'      => 'Earn transparent rewards from genuine delivered product orders tied to your shares.',
                'highlight' => 'Eligible-sale tracking',
            ],
        ],
    ],

    // Section 4 — Marketing Command Center Preview
    'studio' => [
        'eyebrow'            => 'AI Marketing Command Center Preview',
        'title'              => 'Ready-Made Campaigns. Zero Design Work.',
        'lead'               => 'Our central command center prepares seasonal posters, product ads, captions, hashtags, and your tracked code automatically — pick a campaign, choose format and language, and share.',
        'controls_title'     => '1. Choose Campaign  →  2. Format & Language',
        'creative_label'     => 'Choose Campaign',
        'format_label'       => 'Select Format',
        'content_lang_label' => 'Marketing Content Language',
        'assigned_kit_label' => 'Auto-Assigned Creator Details (Demo)',
        'assigned_creator'   => 'Sample Creator',
        'coupon_label'       => 'Assigned Code',
        'link_label'         => 'Auto Link',
        'qr_label'           => 'Auto-Generated Demo QR',
        'qr_note'            => 'Non-functional preview QR & illustrative campaign content',
        'copy_link'          => 'Copy Referral Link',
        'copy_caption'       => 'Copy Caption',
        'download_poster'    => 'Save Poster',
        'share_btn'          => 'Share',
        'share_copied'       => 'Share Kit Copied!',
        'poster_saved'       => 'Saved!',
        'copied_label'       => 'Copied!',
        'preview_badge'      => 'Sample Ad Preview · Illustrative Content',
        'hashtags_label'     => 'Relevant Hashtags',
        'use_coupon_cta'     => 'Code',
        'categories' => [
            'seasonal' => 'Seasonal Campaign',
            'problem'  => 'Problem & Solution',
            'product'  => 'Product-Specific',
            'ready'    => 'Ready-to-Share',
        ],
        'content_languages' => [
            'en'       => 'English',
            'hi'       => 'Hindi',
            'hinglish' => 'Hinglish',
        ],
        'formats' => [
            'ig_post'   => 'Instagram Post',
            'ig_story'  => 'Instagram Story',
            'fb_post'   => 'Facebook',
            'wa_status' => 'WhatsApp',
        ],
        'creatives' => [
            'veggie_box' => [
                'name' => 'Harvest Week Basket',
                'content' => [
                    'en' => [
                        'tag'      => 'Seasonal Harvest',
                        'headline' => 'Farm-Fresh Veggies, Morning Picked',
                        'subline'  => 'Crisp spinach, sweet carrots & vine tomatoes packed fresh for your daily kitchen.',
                        'cta'      => 'Order Fresh Basket',
                        'caption'  => 'Fresh seasonal veggies straight to your kitchen without market rush! Enjoy 10% buyer savings with code {coupon}: {link}',
                        'hashtags' => '#FreshHarvest #MorningVeggies #FarmToKitchen #HealthyCooking #DailyEssentials',
                    ],
                    'hi' => [
                        'tag'      => 'सीज़नल हार्वेस्ट',
                        'headline' => 'ताज़ा सब्ज़ियाँ, सुबह की चुनाई',
                        'subline'  => 'ताज़ा पालक, मीठी गाजर और टमाटर — रोज़मर्रा की रसोई के लिए सीधे आपके घर।',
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
            'stirfry_kit' => [
                'name' => '10-Min Dinner Rescue',
                'content' => [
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
            'curry_prep' => [
                'name' => 'Homestyle Curry Prep',
                'content' => [
                    'en' => [
                        'tag'      => 'Ready-to-Cook Pack',
                        'headline' => 'Homestyle Curry, Half the Effort',
                        'subline'  => 'Diced tomatoes, green peas & whole aromatics cleaned, portioned, and ready to simmer.',
                        'cta'      => 'Shop Curry Kit',
                        'caption'  => 'Rich homestyle curries without spending 30 minutes prepping! Grab my buyer perk code {coupon} here: {link}',
                        'hashtags' => '#HomestyleCurry #ReadyToCook #FreshPrep #IndianKitchen #EasyDinner',
                    ],
                    'hi' => [
                        'tag'      => 'रेडी-टू-कुक पैक',
                        'headline' => 'घर जैसा स्वाद, आधी मेहनत में',
                        'subline'  => 'कटे टमाटर, हरी मटर और साबुत मसाले — साफ और सही मात्रा में पैक।',
                        'cta'      => 'करी किट चुनें',
                        'caption'  => 'बिना लंबी तैयारी के घर जैसी स्वादिष्ट करी बनाएं! कोड {coupon} के साथ खास छूट पाएं: {link}',
                        'hashtags' => '#HomestyleCurry #ReadyToCook #IndianKitchen #EasyCooking #FreshPrep',
                    ],
                    'hinglish' => [
                        'tag'      => 'Ready-to-Cook Pack',
                        'headline' => 'Ghar Jaisi Curry, Bina Prep Rush',
                        'subline'  => 'Chopped tomatoes, matar aur aromatics — bas sauté karo aur garam serve karo.',
                        'cta'      => 'Shop Curry Kit',
                        'caption'  => 'Half time mein bilkul ghar jaisi curry ready! Cleaned & prepped pack ke liye code {coupon} use karo: {link}',
                        'hashtags' => '#HomestyleCurry #GharJaisaKhana #ReadyToCook #KitchenHack #EasyMeals',
                    ],
                ],
            ],
            'salad_greens' => [
                'name' => 'Crisp Salad & Herbs',
                'content' => [
                    'en' => [
                        'tag'      => 'Ready-to-Share Pick',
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
                        'tag'      => 'Ready-to-Share Pick',
                        'headline' => 'Crisp Greens, Seedha Bowl Mein',
                        'subline'  => 'Chilled kale, romaine aur fresh herbs — healthy lunch ke liye instant crunch.',
                        'cta'      => 'Explore Salad Bundle',
                        'caption'  => 'Bina murjhaye bilkul fresh aur crunchy greens ab daily lunch mein! Code {coupon} apply karein: {link}',
                        'hashtags' => '#CrispGreens #SaladBowl #FitLunch #CleanEating #DailyFresh',
                    ],
                ],
            ],
        ],
    ],

    // Section 5 — Share Your Way
    'share_your_way' => [
        'eyebrow' => 'Share Your Way',
        'title'   => 'Your Voice. Your Platforms. Zero Scripts.',
        'lead'    => 'No forced sales pitches or daily quotas. Share fresh finds inside the apps and conversations you already love.',
        'principles' => [
            'Your content',
            'Your audience',
            'Your preferred platforms',
            'Your own schedule',
            'Your creative approach',
        ],
        'channels' => [
            'instagram' => [
                'name'    => 'Instagram Reels & Stories',
                'format'  => '9:16 Swipe-Ready Cards',
                'example' => 'Pin a quick link sticker over a 15-second cooking clip with your coupon floating in frame.',
                'handle'  => '@ananya.creates',
            ],
            'whatsapp' => [
                'name'    => 'WhatsApp Status & Groups',
                'format'  => '1-Tap Link & QR Share',
                'example' => 'Drop an evening meal idea into family chats or apartment groups with a memorable 10% perk.',
                'handle'  => 'Weekend Basket Note',
            ],
            'youtube' => [
                'name'    => 'YouTube Shorts & Blogs',
                'format'  => 'Pinned Description Links',
                'example' => 'Add your short referral link below recipes so viewers can order exact prepped ingredients.',
                'handle'  => 'Recipe Description Box',
            ],
            'community' => [
                'name'    => 'Neighborhood & Clubs',
                'format'  => 'Printable or Digital QR',
                'example' => 'Share trusted healthy cooking bundles with yoga friends, co-working peers, or local circles.',
                'handle'  => 'Community Bulletin',
            ],
        ],
    ],

    // Section 6 — More Freedom. Less Complexity.
    'benefits' => [
        'eyebrow' => 'More Freedom. Less Complexity.',
        'title'   => 'You Create & Share. We Handle Everything Else.',
        'lead'    => 'All logistics stay completely off your plate so you can focus on real people and great content.',
        'items'   => [
            'free_to_join' => [
                'title' => 'Free to Join Forever',
                'desc'  => 'Open your account at ₹0 and start sharing without paying any entry or renewal fee.',
                'tag'   => '₹0 Starter Tier',
            ],
            'ready_creatives' => [
                'title' => 'Ready-to-Share Content Library',
                'desc'  => 'Pre-styled Story templates, Reels frames, product shots, and copy captions ready whenever inspiration strikes.',
                'tag'   => 'Studio Access',
            ],
            'custom_tools' => [
                'title' => 'Personalized Referral Tools',
                'desc'  => 'Your own memorable coupon code, clean trackable short URL, and instant demo QR pass.',
                'tag'   => 'Auto-Branded',
            ],
            'no_inventory' => [
                'title' => 'No Inventory Management',
                'desc'  => 'Never buy upfront stock, track freshness, or manage warehouse storage yourself.',
                'tag'   => 'Zero Stock',
            ],
            'no_packaging' => [
                'title' => 'No Packaging Work',
                'desc'  => 'Food sorting, cold-chain packing, and quality checks happen at the store facility.',
                'tag'   => 'Store Handled',
            ],
            'no_delivery' => [
                'title' => 'No Delivery Duties',
                'desc'  => 'Doorstep fulfillment and customer order support are managed end-to-end digitally.',
                'tag'   => '100% Online',
            ],
            'flexible_pace' => [
                'title' => 'Flexible Participation',
                'desc'  => 'Share three times a week or once a month — zero sales pressure or forced targets.',
                'tag'   => 'Your Schedule',
            ],
            'transparent_track' => [
                'title' => 'Transparent Performance Tracking',
                'desc'  => 'Clean visibility into link taps, coupon redemptions, order validation windows, and commission rules.',
                'tag'   => 'Open Attribution',
            ],
        ],
    ],

    // Section 7 — Your Growth, Your Way (Non-financial creative hub preview)
    'dashboard' => [
        'eyebrow'         => 'Your Growth, Your Way',
        'title'           => 'Your Creative Space After Signing In',
        'lead'            => 'Explore upcoming campaigns, fresh creative templates, your referral toolkit, achievement milestones, and audience engagement — clearly illustrated below.',
        'mock_banner'     => 'Illustrative Workspace Preview — Phase 2 Authenticated Experience (Demo Activity Data Only).',
        'period_7d'       => '7 Days',
        'period_30d'      => '30 Days',
        'period_season'   => 'This Season',
        'kpi_taps'        => 'Referral Link Taps',
        'kpi_shares'      => 'Creatives Shared',
        'kpi_campaigns'   => 'Active Campaigns',
        'kpi_streak'      => 'Creator Streak (Days)',
        'chart_title'     => 'Content Engagement & Referral Activity (Illustrative)',
        'library_title'   => 'Fresh Studio Library',
        'library_desc'    => '{count} ready-to-share templates across Stories, Reels & WhatsApp',
        'share_title'     => 'Your Referral Toolkit',
        'coupon_label'    => 'Personalized Coupon',
        'link_label'      => 'Referral Link',
        'studio_shortcut' => 'Customize in Studio',
        'campaigns_title' => 'Available Campaigns',
        'notif_title'     => 'Workspace Feed',
        'achieve_title'   => 'Achievement Preview',
        'achieve_badge'   => 'Community Storyteller · {current}/{target} Shares',
        'campaigns' => [
            'harvest_week'   => ['title' => 'Fresh Harvest Basket Week',  'status' => 'Live'],
            'quick_curry'    => ['title' => '15-Min Ready Curry Kits',    'status' => 'Live'],
            'weekend_greens' => ['title' => 'Weekend Crisp Salad Bundle', 'status' => 'Upcoming'],
        ],
        'notifications' => [
            'studio_drop'   => 'Summer Stir-Fry Reel pack unlocked inside Creative Studio.',
            'campaign_live' => 'Fresh Harvest Basket Week is open for community sharing.',
            'kit_ready'     => 'Custom referral code MEERA10 and QR pass synced cleanly.',
        ],
    ],

    // Section 8 — Start Free. Explore More. (Compact, non-dominant; strict preservation of prices & rates)
    'plans' => [
        'eyebrow'           => 'Start Free. Explore More.',
        'title'             => 'Join Free Today. Optional Upgrades Wait Until You Want More.',
        'lead'              => 'Every core feature to promote and earn on eligible orders is included on the free Starter plan — zero card or fee required.',
        'illustrative_note' => 'Commercial Preview: Starter is ₹0 forever. Optional paid plan fees & commission rates shown below reflect sample commercial configurations.',
        'billing_monthly'   => 'Monthly',
        'billing_quarterly' => 'Quarterly',
        'quarterly_badge'   => 'Save ~16%',
        'per_month'         => '/ month',
        'per_quarter'       => '/ quarter',
        'free_label'        => 'Free Forever',
        'popular_badge'     => 'Optional Growth Tier',
        'commission_label'  => 'Eligible Commission Rate',
        'limit_creatives'   => 'Studio Templates',
        'limit_coupons'     => 'Active Coupons',
        'limit_analytics'   => 'Insights Level',
        'compare_toggle'    => 'View Full Commercial Comparison',
        'compare_title'     => 'Membership & Commercial Terms Comparison (Preview)',
        'items' => [
            'starter' => [
                'name'     => 'Starter',
                'tagline'  => 'Start with ₹0 — create, share, and earn eligible commissions normally.',
                'cta'      => 'Become a Partner Free',
                'features' => [
                    'Zero registration fee and zero renewal charges',
                    '1 active personalized coupon code',
                    'Unique trackable referral link & QR pass',
                    '15 ready-to-share Creative Studio templates/month',
                    'Live link tap & eligible order attribution',
                    'Standard commission payout eligibility with no paid lock-in',
                ],
            ],
            'plus' => [
                'name'     => 'Plus (Optional)',
                'tagline'  => 'Optional capacity boost for active bloggers & busy community hosts.',
                'cta'      => 'Preview Plus Tier',
                'features' => [
                    'Always optional — never required to participate or earn',
                    'Up to 3 active campaign coupon codes',
                    '60 Creative Studio templates/month',
                    '10% illustrative commission tier rate',
                    'Enhanced campaign insight breakdown',
                    'Early access to seasonal creative drops',
                ],
            ],
            'pro' => [
                'name'     => 'Pro (Optional)',
                'tagline'  => 'Optional studio suite for high-volume creators & multi-channel hubs.',
                'cta'      => 'Preview Pro Tier',
                'features' => [
                    'Always optional — zero obligation to upgrade',
                    'Up to 5 active custom coupons for channel testing',
                    'Unlimited Creative Studio templates & downloads',
                    '12% illustrative top commission tier rate',
                    'Full audience & multi-campaign suite',
                    'Priority seasonal launch bundles',
                ],
            ],
        ],
        'comparison' => [
            'headers' => ['Feature / Condition', 'Starter (Free)', 'Plus (Optional)', 'Pro (Optional)'],
            'rows' => [
                'participation_fee'  => ['Membership Fee', '₹0 (Free)', '₹299/mo (or ₹749/qtr)', '₹699/mo (or ₹1,749/qtr)'],
                'commission_preview' => ['Sample Commission Rate', '8% on eligible sales', '10% on eligible sales', '12% on eligible sales'],
                'personal_coupon'    => ['Personalized Coupons', '1 active code', 'Up to 3 codes', 'Up to 5 codes'],
                'referral_qr'        => ['Referral Link & QR', 'Included', 'Included', 'Included'],
                'studio_templates'   => ['Studio Templates', '15 / month', '60 / month', 'Unlimited'],
                'campaign_insights'  => ['Insights Level', 'Standard', 'Enhanced', 'Full Suite'],
                'commission_payouts' => ['Commission Withdrawals', 'Included', 'Included', 'Included'],
            ],
        ],
    ],

    // Section 9 — Built on Transparency
    'trust' => [
        'eyebrow' => 'Built on Transparency',
        'title'   => 'Clear Mechanics. Honest Ground Rules.',
        'lead'    => 'Before you join, here is exactly how commissions, logistics, and payouts operate — no fine-print surprises.',
        'policy_cta' => 'Read Full Program Policies',
        'items'   => [
            'earning_mechanism' => [
                'title' => 'How Rewards Work',
                'desc'  => 'Commissions are calculated strictly on eligible net product value from delivered, non-cancelled orders using your coupon or link.',
            ],
            'eligibility_rules' => [
                'title' => 'Honest Eligibility & Returns',
                'desc'  => 'Pending orders transition to approved status once delivery completes and the store return/refund window closes cleanly.',
            ],
            'payout_process' => [
                'title' => 'Upfront Payout Conditions',
                'desc'  => 'Payout verification (such as UPI or bank setup inside the portal), minimum thresholds, and scheduled cycles follow published Payout Policy rules.',
            ],
            'platform_duties' => [
                'title' => 'Full Fulfillment by Store',
                'desc'  => 'Food sourcing, packing, delivery logistics, and customer support are handled solely by the business — partners never ship or carry inventory.',
            ],
            'optional_plans' => [
                'title' => 'Free Core Participation',
                'desc'  => 'Paid tiers only expand Creative Studio allowances and optional perks — you never have to pay to earn or withdraw commissions.',
            ],
            'no_recruitment' => [
                'title' => 'Direct Promotion Only',
                'desc'  => 'Zero downlines, zero recruiting bonuses, and zero income guarantees. Outcomes depend genuinely on authentic sharing and customer demand.',
            ],
        ],
    ],

    // Section 10 — FAQ
    'faq' => [
        'eyebrow' => 'Frequently Asked Questions',
        'title'   => 'Quick Answers Before You Join',
        'lead'    => 'Everything clearly explained so you know what to expect from day one.',
        'items'   => [
            'who_can_join' => [
                'q' => 'Who can join Partner Hub?',
                'a' => 'Any adult interested in recommending fresh vegetables and ready-to-cook essentials online — creators, influencers, homemakers, students, home chefs, working professionals, food bloggers, community members, and local business owners.',
            ],
            'is_free' => [
                'q' => 'Is joining free?',
                'a' => 'Yes. Opening an account on Starter is 100% free with zero registration charges or mandatory purchases.',
            ],
            'many_followers' => [
                'q' => 'Do I need many followers?',
                'a' => 'No. Everyday recommendations across family chats, college groups, housing societies, or small personal pages are completely welcome.',
            ],
            'marketing_exp' => [
                'q' => 'Do I need marketing experience?',
                'a' => 'Not at all. Creative Studio gives you ready-to-post images, video frames, QR codes, and written captions you can personalize and copy in seconds.',
            ],
            'how_to_promote' => [
                'q' => 'How do I promote products?',
                'a' => 'Share your personalized coupon code, trackable referral link, QR code, or studio creatives on Instagram, WhatsApp, YouTube, Facebook, or blogs.',
            ],
            'how_commissions' => [
                'q' => 'How are eligible commissions earned?',
                'a' => 'When someone completes and keeps an eligible order using your code or referral link, a transparent commission percentage applies to the net eligible product value after cancellations and refunds.',
            ],
            'who_delivers' => [
                'q' => 'Who handles delivery?',
                'a' => 'The platform business manages all food sourcing, packing, delivery, and customer support. You never stock products or arrange deliveries.',
            ],
            'paid_compulsory' => [
                'q' => 'Are paid memberships compulsory?',
                'a' => 'No. Paid tiers are strictly optional for partners wanting more creative templates or tier perks. Starter partners earn and withdraw commissions normally.',
            ],
            'how_payouts' => [
                'q' => 'How do payouts work?',
                'a' => 'Once approved commissions meet the minimum threshold in our Payout Policy, settlements release to your verified payout method on the scheduled payout cycle.',
            ],
        ],
    ],

    // Section 11 — Final Emotional CTA
    'final_cta' => [
        'eyebrow'       => 'Something Exciting Starts With You',
        'title'         => 'Something exciting starts with you.',
        'subtitle'      => 'Your creativity. Your connections. Your next opportunity.',
        'cta_primary'   => 'Become a Partner',
        'cta_secondary' => 'Review Terms & Transparency',
        'reassurance'   => 'Free Starter access · Paid plans optional · Zero inventory',
    ],

    'footer' => [
        'quick_links_title' => 'Explore',
        'policies_title'    => 'Policies',
        'contact_title'     => 'Contact',
        'social_title'      => 'Connect',
        'rights'            => 'All rights reserved.',
        'phase_note'        => 'Phase 1 Public Frontend Preview — Neutral Demo Mode',
        'policies' => [
            'terms'      => 'Terms and Conditions',
            'privacy'    => 'Privacy Policy',
            'commission' => 'Commission Policy',
            'payout'     => 'Payout Policy',
            'membership' => 'Membership & Refund Policy',
        ],
    ],

    'auth' => [
        'demo_notice'          => 'Phase 1 Frontend Preview: Form inputs are checked in your browser only. No personal data is collected or transmitted.',
        'back_home'            => 'Back to Home',
        'showcase_eyebrow'     => 'Creator & Community Partner Hub',
        'showcase_title'       => 'Create, share & grow from the people you already inspire.',
        'showcase_points'      => [
            'Free to join — zero upfront membership fee required',
            'Personal coupon handle, referral link & instant QR kit',
            'Mobile-ready Creative Studio templates in two taps',
        ],
        'showcase_alt'         => 'Digital creator framing fresh food prep essentials with a tabletop smartphone studio setup',
        'email_label'          => 'Email Address',
        'email_placeholder'    => 'you@example.com',
        'password_label'       => 'Password',
        'password_placeholder' => 'Enter your password',
        'show_password'        => 'Show password',
        'hide_password'        => 'Hide password',
        'login' => [
            'title'          => 'Welcome Back',
            'subtitle'       => 'Sign in to preview your {platform} creative workspace.',
            'remember'       => 'Remember me on this device',
            'forgot_link'    => 'Forgot password?',
            'submit'         => 'Sign In (Demo)',
            'submitting'     => 'Validating Preview...',
            'no_account'     => 'New to {platform}?',
            'register_link'  => 'Become a Partner free',
            'success_title'  => 'Demo Sign-In Validated',
            'success_desc'   => 'Frontend checks succeeded in demo preview mode. No credentials were transmitted. Full portal accounts arrive in Phase 2.',
            'success_cta'    => 'Return to Home Preview',
        ],
        'register' => [
            'title'               => 'Join {platform} Free',
            'subtitle'            => 'Unlock your creator profile preview in under two minutes — zero bank or ID details requested now.',
            'name_label'          => 'Full Name',
            'name_placeholder'    => 'e.g. Ananya Sharma',
            'mobile_label'        => 'Mobile Number',
            'mobile_placeholder'  => '10-digit mobile number',
            'category_label'      => 'How do you plan to share?',
            'category_select'     => 'Choose your partner style',
            'city_label'          => 'City or Community',
            'city_placeholder'    => 'e.g. Pune, Jaipur, Bengaluru',
            'social_label'        => 'Social Link or Handle',
            'optional_badge'      => 'Optional',
            'social_placeholder'  => 'e.g. @username or YouTube URL',
            'confirm_label'       => 'Confirm Password',
            'confirm_placeholder' => 'Re-enter your password',
            'strength_label'      => 'Password strength:',
            'strength_levels'     => ['Too short', 'Weak', 'Fair', 'Good', 'Strong'],
            'terms_label'         => 'I agree to the {terms} and {privacy}.',
            'marketing_label'     => 'Send me optional updates about seasonal creative drops.',
            'submit'              => 'Become a Partner (Demo)',
            'submitting'          => 'Preparing Welcome Preview...',
            'has_account'         => 'Already joined?',
            'login_link'          => 'Sign in here',
            'success_title'       => 'Welcome to the Preview!',
            'success_desc'        => 'Your details passed frontend checks cleanly and were not stored anywhere. In live mode, your custom coupon and Creative Studio unlock right away.',
            'success_reset'       => 'Test Form Again',
        ],
        'forgot' => [
            'title'         => 'Reset Your Password',
            'subtitle'      => 'Enter your account email to preview the password recovery step.',
            'submit'        => 'Send Demo Reset Link',
            'submitting'    => 'Preparing Demo Confirmation...',
            'back_login'    => 'Back to Login',
            'success_title' => 'Demo Reset Instructions Ready',
            'success_desc'  => 'In a live environment, recovery instructions would be sent to your inbox. No email is sent during Phase 1 preview.',
            'preview_reset' => 'Preview New Password Screen',
        ],
        'reset' => [
            'title'               => 'Choose a New Password',
            'subtitle'            => 'Set a fresh password for your {platform} preview profile.',
            'new_pass_label'      => 'New Password',
            'new_pass_placeholder'=> 'Minimum 8 characters',
            'submit'              => 'Save Password (Demo)',
            'submitting'          => 'Updating Preview...',
            'back_login'          => 'Back to Login',
            'success_title'       => 'Demo Password Reset Complete',
            'success_desc'        => 'Browser validation passed in preview mode. No real account password was updated.',
        ],
        'validation' => [
            'required'          => 'This field is required.',
            'invalid_email'     => 'Please enter a valid email address.',
            'invalid_mobile'    => 'Please enter a valid 10-digit mobile number.',
            'password_min'      => 'Password must be at least 8 characters long.',
            'password_mismatch' => 'Passwords do not match.',
            'terms_required'    => 'Please accept the Terms and Conditions and Privacy Policy to continue.',
            'category_required' => 'Please choose how you plan to share.',
        ],
    ],

    'policy' => [
        'eyebrow'     => 'Program Transparency',
        'title'       => 'Legal & Program Policies',
        'subtitle'    => 'Clear draft terms governing participation, eligible commissions, fulfillment, and payouts on {platform}.',
        'draft_badge' => 'Phase 1 Draft Preview — Subject to Final Commercial Review',
        'back_home'   => 'Back to {platform} Home',
        'sections' => [
            'terms' => [
                'title'   => 'Terms and Conditions',
                'updated' => 'Draft Preview · Updated ' . date('Y'),
                'items'   => [
                    'Participation in {platform} is voluntary, free at the Starter tier, and strictly digital.',
                    'Partners share fresh vegetables and ready-to-cook food essentials solely through authorized referral links, coupons, and Creative Studio materials.',
                    'Partners must not misrepresent themselves as employees, make misleading product claims, or run unauthorized paid ads bidding on platform keywords.',
                    'Account access may be reviewed or paused in case of coupon misuse, self-referral abuse, or deceptive claims.',
                ],
            ],
            'privacy' => [
                'title'   => 'Privacy Policy',
                'updated' => 'Draft Preview · Updated ' . date('Y'),
                'items'   => [
                    'During Phase 1 public preview, no personal data, credentials, or registration entries are saved or sent to backend servers.',
                    'In live operation, contact details (name, email, mobile, location) are used exclusively for onboarding, attribution, and partner support.',
                    'Interactive previews run locally inside your browser without persistent tracking profiles.',
                    'Partner contact information is never sold to third-party data brokers.',
                ],
            ],
            'commission' => [
                'title'   => 'Commission Policy',
                'updated' => 'Draft Preview · Updated ' . date('Y'),
                'items'   => [
                    'Commissions apply exclusively to eligible, delivered, non-cancelled product orders attributed to a partner’s valid coupon or link.',
                    'Displayed plan commission percentages (8%, 10%, 12%) represent current preview tiers and may vary across approved product campaigns.',
                    'Eligible net order value excludes taxes, delivery fees, store credits, and returned or cancelled items.',
                    'There are no multi-level downlines or recruitment-based payouts.',
                ],
            ],
            'payout' => [
                'title'   => 'Payout Policy',
                'updated' => 'Draft Preview · Updated ' . date('Y'),
                'items'   => [
                    'Pending commissions move to approved status after delivery confirmation and completion of the return/refund window.',
                    'Payout methods (UPI or bank verification) are configured only after onboarding inside the authenticated portal — never during public registration.',
                    'Minimum payout thresholds and settlement cycles will be clearly posted inside your partner workspace.',
                    'Purchasing an optional paid plan is never required to earn or withdraw eligible commissions.',
                ],
            ],
            'membership' => [
                'title'   => 'Membership & Refund Policy',
                'updated' => 'Draft Preview · Updated ' . date('Y'),
                'items'   => [
                    'Starter membership is ₹0 with full access to coupon sharing, referral links, and standard commission payouts.',
                    'Optional paid tiers (Plus at ₹299/mo or ₹749/qtr; Pro at ₹699/mo or ₹1,749/qtr) are illustrative previews expanding Studio template limits and campaign insights.',
                    'No fee is ever charged to join as a Starter partner.',
                    'Before live paid subscriptions launch, exact cancellation windows and refund terms will be displayed prior to checkout.',
                ],
            ],
        ],
    ],
];
