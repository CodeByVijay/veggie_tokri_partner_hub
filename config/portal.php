<?php
if (!defined('PH_APP_ENTRY')) {
    http_response_code(403);
    exit('Direct access is not permitted.');
}
/** Creator Portal navigation, feature labels, and sample Studio content. */

return [
    'feature_permissions' => [
        'ready_posters'       => ['label' => 'Ready-Made Marketing Posters', 'note' => 'Sample layouts are available in Marketing Studio.'],
        'personalized_qr'     => ['label' => 'Personalized Coupon & QR', 'note' => 'Creator codes and referral links are unavailable.'],
        'poster_downloads'    => ['label' => 'Poster Downloads', 'note' => 'Downloads require approved campaign assets.'],
        'marketing_captions'  => ['label' => 'Marketing Captions', 'note' => 'Marketing Studio displays sample captions.'],
        'hashtag_suggestions' => ['label' => 'Hashtag Suggestions', 'note' => 'Marketing Studio displays sample hashtags.'],
        'social_sharing'      => ['label' => 'Social Media Sharing', 'note' => 'Sharing requires approved campaign assets.'],
        'ai_marketing_tools'  => ['label' => 'AI Marketing Assistance', 'note' => 'Guided examples using preset text.'],
        'ai_video_generation' => ['label' => 'AI Video Generation', 'note' => 'Unavailable to all creators.'],
        'reels_video_render'  => ['label' => 'Automated Reels Video Rendering', 'note' => 'Unavailable to all creators.'],
        'ffmpeg_execution'    => ['label' => 'FFmpeg Execution', 'note' => 'Unavailable to all creators.'],
    ],

    'sidebar_groups' => [
        [
            'title' => 'Discover & Create',
            'items' => [
                ['id' => 'dashboard',        'href' => 'dashboard.php',        'icon' => 'home',        'label' => 'Dashboard'],
                ['id' => 'marketing_studio', 'href' => 'marketing-studio.php', 'icon' => 'wand',        'label' => 'Marketing Studio'],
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
                ['id' => 'notifications', 'href' => 'notifications.php', 'icon' => 'bell',        'label' => 'Notifications'],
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

    'studio_samples' => [
        [
            'id'         => 'harvest_basket',
            'categories' => ['seasonal', 'product', 'ready_share'],
            'image'      => 'assets/images/studio-veggie-box.webp',
            'audience'   => 'Families, Homemakers & Daily Kitchen Buyers',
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
            'categories' => ['problem', 'quick_meal', 'lifestyle'],
            'image'      => 'assets/images/studio-stirfry-kit.webp',
            'audience'   => 'Working Professionals, Students & Busy Households',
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
            'categories' => ['product', 'recipe', 'combo'],
            'image'      => 'assets/images/studio-curry-prep.webp',
            'audience'   => 'Home Chefs, Food Bloggers & Family Cooks',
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
            'categories' => ['new_arrivals', 'lifestyle', 'ready_share'],
            'image'      => 'assets/images/studio-salad-greens.webp',
            'audience'   => 'Fitness Creators, Students & Clean-Eating Audiences',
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
            'categories' => ['weekend', 'festival', 'combo'],
            'image'      => 'assets/images/hero-creator-stage.webp',
            'audience'   => 'Community Groups, Apartment Circles & Weekend Hosts',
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
];
