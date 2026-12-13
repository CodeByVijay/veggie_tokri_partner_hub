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
        'description' => 'A digital creator and community partner platform where partners share fresh food essentials through original content, personal coupons, and referral links.',
        'demo_badge'  => 'Partner Overview',
        'preview_bar' => '',
    ],

    'seo' => [
        'home' => [
            'title' => '{platform} — Creator & Community Partner Platform',
            'desc'  => 'Promote fresh products through your own content, personal coupons, and referral links — free to join on the Basic Plan.',
        ],
        'login' => [
            'title' => 'Partner Login — {platform}',
            'desc'  => 'Sign in to your {platform} creator account.',
        ],
        'register' => [
            'title' => 'Become a Partner — {platform}',
            'desc'  => 'Apply to join the {platform} creator community for free on the Basic Plan.',
        ],
        'forgot_password' => [
            'title' => 'Reset Password Request — {platform}',
            'desc'  => 'Request password recovery for {platform}.',
        ],
        'reset_password' => [
            'title' => 'Create New Password — {platform}',
            'desc'  => 'Choose a new password for your {platform} creator account.',
        ],
        'policy' => [
            'title' => 'Program & Legal Policies — {platform}',
            'desc'  => 'Transparent terms, privacy, commission rules, payout conditions, and membership policies for {platform}.',
        ],
    ],

    'nav' => [
        'home'             => 'Home',
        'people'           => 'Who Can Join',
        'how_it_works'     => 'How It Works',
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
        'subtitle'          => 'Promote fresh products through your own content, personal coupons, and referral links — free to join and completely digital.',
        'cta_primary'       => 'Become a Partner',
        'cta_secondary'     => 'Partner Login',
        'trust' => [
            'Free to join',
            'Personal coupon & link on approval',
            'Create content your way',
        ],
        'visual' => [
            'image_alt'        => 'Creator holding a smartphone filming a fresh meal prep bowl under violet and coral studio lighting',
            'demo_pill'        => 'Creator Partner Program',
            'coupon_badge'     => 'Assigned on Approval',
            'coupon_label'     => 'Personal Promotional Coupon',
            'referral_label'   => 'Unique Referral Link',
            'creative_caption' => 'Your reels, stories & posts',
            'studio_tag'       => 'Create Your Way',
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
                'desc'        => 'Create short reels, unboxings, or kitchen hacks and share your personal partner code and link.',
                'channel'     => 'Reels & Shorts',
                'sample_post' => '“15-min dinner prep wrapped! Use my personal partner code at checkout if you try this fresh kit.”',
            ],
            'influencers' => [
                'title'       => 'Influencers',
                'desc'        => 'Give your followers a helpful recommendation on everyday fresh cooking essentials they already need.',
                'channel'     => 'Stories & Link-in-Bio',
                'sample_post' => '“Sharing something genuinely useful for busy weeknights — tap my referral link in Stories.”',
            ],
            'homemakers' => [
                'title'       => 'Homemakers',
                'desc'        => 'Recommend trusted fresh produce and prep packs across apartment and family WhatsApp circles.',
                'channel'     => 'WhatsApp Circles',
                'sample_post' => '“Morning basket arrived crisp & washed! Ask me for my partner code on your first family order.”',
            ],
            'students' => [
                'title'       => 'Students',
                'desc'        => 'Share effortless smart cooking combos around campus chats cleanly between classes and projects.',
                'channel'     => 'Campus & Stories',
                'sample_post' => '“Zero chopping after late labs — stir-fry kit sorted with my partner referral link.”',
            ],
            'working_professionals' => [
                'title'       => 'Working Professionals',
                'desc'        => 'Help busy coworkers skip evening veggie prep with fresh ready-to-cook bundles.',
                'channel'     => 'Peer & Team Groups',
                'sample_post' => '“Honest weeknight time-saver after office hours — try my partner code on your order.”',
            ],
            'food_bloggers' => [
                'title'       => 'Food Bloggers',
                'desc'        => 'Pair written recipes, weekly menus, and culinary tutorials with your personal link and coupon.',
                'channel'     => 'Blogs & YouTube',
                'sample_post' => '“Exact pre-cut ingredient box linked in the recipe notes — partner code included below.”',
            ],
            'community_members' => [
                'title'       => 'Community Members',
                'desc'        => 'Share curated weekend drops and seasonal baskets inside neighborhood feeds and fitness clubs.',
                'channel'     => 'Community Groups',
                'sample_post' => '“Weekend fresh greens drop for our club group — order through my partner link anytime.”',
            ],
            'local_business_owners' => [
                'title'       => 'Local Business Owners',
                'desc'        => 'Share your personal referral link or coupon with local regulars looking for fresh meal shortcuts.',
                'channel'     => 'Digital Broadcasts',
                'sample_post' => '“Tap my partner link or apply my code for fresh daily cooking packs.”',
            ],
        ],
    ],

    // Section 3 — Your Journey Starts Here
    'how_it_works' => [
        'eyebrow' => 'How It Works',
        'title'   => 'Register. Get Approved. Create. Earn.',
        'lead'    => 'Four straightforward steps from submitting your application to sharing with your audience.',
        'steps'   => [
            'join' => [
                'title'     => 'Register & Apply',
                'desc'      => 'Register and submit your application online for free on the Basic Plan.',
                'highlight' => 'Free registration',
            ],
            'create' => [
                'title'     => 'Get Approved',
                'desc'      => 'Once approved, receive your personal promotional coupon and unique referral link.',
                'highlight' => 'Coupon & referral link',
            ],
            'share' => [
                'title'     => 'Create Content',
                'desc'      => 'Create your own posts, reels, stories, and promotional content in your own style.',
                'highlight' => 'Your voice & style',
            ],
            'grow' => [
                'title'     => 'Share & Earn',
                'desc'      => 'Share with your audience and earn from eligible successful purchases.',
                'highlight' => 'Eligible purchases',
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
        'assigned_kit_label' => 'Auto-Assigned Creator Details',
        'assigned_creator'   => 'Sample Creator',
        'coupon_label'       => 'Assigned Code',
        'link_label'         => 'Auto Link',
        'qr_label'           => 'Sample Creator QR',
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

    // Section 5 — Create Your Content, Your Way
    'share_your_way' => [
        'eyebrow' => 'Create Your Content, Your Way',
        'title'   => 'Your Voice. Your Platforms. Zero Scripts.',
        'lead'    => 'Independently promote fresh products using the formats and channels your audience already trusts.',
        'principles' => [
            'Your own content',
            'Your audience',
            'Your preferred platforms',
            'Your own schedule',
            'Personal coupon & link',
        ],
        'channels' => [
            'instagram_reels' => [
                'name'    => 'Instagram Reels',
                'format'  => 'Short Cooking & Unboxing Clips',
                'example' => 'Film a quick kitchen prep or unboxing reel and mention your personal coupon in the caption.',
                'handle'  => 'Your Reels Feed',
            ],
            'instagram_stories' => [
                'name'    => 'Instagram Stories',
                'format'  => 'Link Stickers & Story Mentions',
                'example' => 'Add your unique referral link sticker over everyday meal photos and fresh vegetable hauls.',
                'handle'  => 'Daily Stories',
            ],
            'facebook' => [
                'name'    => 'Facebook Posts',
                'format'  => 'Community & Page Updates',
                'example' => 'Share honest product recommendations with your local community groups and Facebook followers.',
                'handle'  => 'Facebook Pages & Groups',
            ],
            'whatsapp' => [
                'name'    => 'WhatsApp Sharing',
                'format'  => 'Status & Family Circles',
                'example' => 'Send your referral link and coupon code in family chats, apartment groups, or Status updates.',
                'handle'  => 'WhatsApp Status & Chats',
            ],
            'youtube_shorts' => [
                'name'    => 'YouTube Shorts',
                'format'  => 'Pinned Description Links',
                'example' => 'Include your referral link and coupon code in Short descriptions or recipe tutorials.',
                'handle'  => 'Shorts & Descriptions',
            ],
            'personal' => [
                'name'    => 'Personal Recommendations',
                'format'  => 'Direct Word-of-Mouth',
                'example' => 'Recommend fresh produce packs directly to friends, colleagues, and neighborhood peers.',
                'handle'  => 'Direct Sharing',
            ],
        ],
    ],

    // Section 6 — Partner Benefits
    'benefits' => [
        'eyebrow' => 'Partner Benefits',
        'title'   => 'Everything You Need to Get Started.',
        'lead'    => 'Simple, transparent tools with zero inventory, zero packaging, and zero delivery duties.',
        'items'   => [
            'free_to_join' => [
                'title' => 'Free Registration',
                'desc'  => 'Apply and join on the Basic Plan for free with zero joining or renewal charges.',
                'tag'   => 'Basic Plan · Free',
            ],
            'personal_coupon' => [
                'title' => 'Personal Promotional Coupon',
                'desc'  => 'Receive an assigned coupon code after approval to share with your audience.',
                'tag'   => 'Assigned on Approval',
            ],
            'unique_link' => [
                'title' => 'Unique Referral Link',
                'desc'  => 'Share your personal referral link across social bios, chats, and video descriptions.',
                'tag'   => 'Direct Attribution',
            ],
            'original_content' => [
                'title' => 'Freedom to Create Original Content',
                'desc'  => 'Create reels, stories, posts, and recommendations in your own natural voice — no forced scripts.',
                'tag'   => 'Your Creative Style',
            ],
            'flexible_promo' => [
                'title' => 'Flexible Promotion Opportunities',
                'desc'  => 'Promote on Instagram, WhatsApp, Facebook, YouTube Shorts, or personal circles on your own schedule.',
                'tag'   => 'Zero Quotas',
            ],
            'transparent_track' => [
                'title' => 'Transparent Sales & Earnings Tracking',
                'desc'  => 'View referred orders, order statuses, pending earnings, and available earnings clearly inside your portal.',
                'tag'   => 'Clear Dashboard',
            ],
            'simple_payouts' => [
                'title' => 'Simple Payout Process',
                'desc'  => 'Clear commission availability after order verification and straightforward payout access.',
                'tag'   => 'Clear Rules',
            ],
        ],
    ],

    // Section 7 — Your Growth, Your Way (Non-financial creative hub preview)
    'dashboard' => [
        'eyebrow'         => 'Your Growth, Your Way',
        'title'           => 'Your Creative Space After Signing In',
        'lead'            => 'Explore upcoming campaigns, fresh creative templates, your referral toolkit, achievement milestones, and audience engagement — clearly illustrated below.',
        'mock_banner'     => 'Illustrative Workspace Preview — Sample Creator Activity.',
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

    // Section 8 — Basic Plan + Coming Soon
    'plans' => [
        'eyebrow'           => 'Membership Plan',
        'title'             => 'Start Free on the Basic Plan.',
        'lead'              => 'Every partner begins on our free Basic Plan with essential tools to promote, track sales, and earn on eligible purchases.',
        'free_label'        => 'Free to Join',
        'coming_soon_badge' => 'Coming Soon',
        'coming_soon_title' => 'More opportunities are on the way.',
        'coming_soon_desc'  => 'Stay tuned for advanced creative tools, exclusive partner benefits, and new membership options.',
        'basic' => [
            'name'     => 'Basic Plan',
            'tagline'  => 'Everything you need to apply, receive your coupon and link, and start sharing.',
            'cta'      => 'Become a Partner',
            'features' => [
                'Free to Join',
                'Personal coupon',
                'Unique referral link',
                'Sales tracking',
                'Earnings dashboard',
                'Payout access',
                'Partner support',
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
                'desc'  => 'Joining and participating on the Basic Plan is free — optional future tools or memberships will never be required to earn or withdraw eligible commissions.',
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
                'a' => 'Yes. Opening an account on the Basic Plan is 100% free with zero registration charges or mandatory purchases.',
            ],
            'many_followers' => [
                'q' => 'Do I need many followers?',
                'a' => 'No. Everyday recommendations across family chats, college groups, housing societies, or small personal pages are completely welcome.',
            ],
            'marketing_exp' => [
                'q' => 'Do I need marketing experience?',
                'a' => 'Not at all. Once approved, you receive your personal coupon and referral link and can share in your own everyday voice.',
            ],
            'how_to_promote' => [
                'q' => 'How do I promote products?',
                'a' => 'Create your own posts, reels, stories, or personal recommendations on Instagram, WhatsApp, Facebook, YouTube Shorts, or blogs using your assigned coupon code and referral link.',
            ],
            'how_commissions' => [
                'q' => 'How are eligible commissions earned?',
                'a' => 'When someone completes an eligible purchase using your assigned coupon or referral link and the order is verified after delivery, applicable commissions are credited per program terms.',
            ],
            'who_delivers' => [
                'q' => 'Who handles delivery?',
                'a' => 'The store manages all food sourcing, packing, delivery, and customer support. You never carry inventory or arrange deliveries.',
            ],
            'paid_compulsory' => [
                'q' => 'Is there any fee to join?',
                'a' => 'No. The Basic Plan is completely free to join. Optional future plans will be announced separately.',
            ],
            'how_payouts' => [
                'q' => 'How do payouts work?',
                'a' => 'Once your available earnings meet published payout conditions, you can request a payout through the Partner Hub portal.',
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
        'reassurance'   => 'Free Basic Plan · Pending approval review · Zero inventory',
    ],

    'footer' => [
        'quick_links_title' => 'Explore',
        'policies_title'    => 'Policies',
        'contact_title'     => 'Contact',
        'social_title'      => 'Connect',
        'rights'            => 'All rights reserved.',
        'phase_note'        => 'Partner Hub — Creator & Community Partner Program',
        'policies' => [
            'terms'      => 'Terms and Conditions',
            'privacy'    => 'Privacy Policy',
            'commission' => 'Commission Policy',
            'payout'     => 'Payout Policy',
            'membership' => 'Membership & Refund Policy',
        ],
    ],

    'auth' => [
        'back_home'            => 'Back to Home',
        'showcase_eyebrow'     => 'Creator & Community Partner Hub',
        'showcase_title'       => 'Create, share & grow from the people you already inspire.',
        'showcase_points'      => [
            'Free to join on the Basic Plan — zero upfront fee',
            'Receive your personal coupon & referral link after approval',
            'Track referred orders, earnings, and payouts in one place',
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
            'subtitle'       => 'Sign in to your {platform} creator account.',
            'forgot_link'    => 'Forgot password?',
            'submit'         => 'Sign In',
            'submitting'     => 'Signing In…',
            'no_account'     => 'New to {platform}?',
            'register_link'  => 'Become a Partner free',
        ],
        'register' => [
            'title'               => 'Join {platform} Free',
            'subtitle'            => 'Create your account and check the status of your creator application.',
            'name_label'          => 'Full Name',
            'name_placeholder'    => 'e.g. Ananya Sharma',
            'mobile_label'        => 'Mobile Number',
            'mobile_placeholder'  => '10-digit mobile number',
            'category_label'      => 'How do you plan to share?',
            'category_select'     => 'Choose your partner style',
            'city_label'          => 'City or Community',
            'city_placeholder'    => 'e.g. Pune, Jaipur, Bengaluru',
            'social_label'        => 'Social Media Profile',
            'optional_badge'      => 'Optional',
            'social_placeholder'  => 'Instagram handle, Facebook or YouTube link',
            'social_helper'       => "Don't have a social media profile? You can skip this.",
            'confirm_label'       => 'Confirm Password',
            'confirm_placeholder' => 'Re-enter your password',
            'strength_label'      => 'Password strength:',
            'strength_levels'     => ['Too short', 'Weak', 'Fair', 'Good', 'Strong'],
            'terms_label'         => 'I agree to the {terms} and {privacy}.',
            'marketing_label'     => 'Send me optional updates about seasonal creative drops.',
            'submit'              => 'Create Account',
            'submitting'          => 'Creating Account…',
            'has_account'         => 'Already joined?',
            'login_link'          => 'Sign in here',
        ],
        'forgot' => [
            'title'         => 'Reset Your Password',
            'subtitle'      => 'Enter your account email to request password reset instructions.',
            'submit'        => 'Request Reset Link',
            'submitting'    => 'Requesting Link…',
            'back_login'    => 'Back to Login',
        ],
        'reset' => [
            'title'               => 'Choose a New Password',
            'subtitle'            => 'Use the link from your email to set a new {platform} password.',
            'new_pass_label'      => 'New Password',
            'new_pass_placeholder'=> 'Minimum 8 characters',
            'submit'              => 'Save Password',
            'submitting'          => 'Saving Password…',
            'back_login'          => 'Back to Login',
        ],
    ],

    'policy' => [
        'eyebrow'     => 'Program Transparency',
        'title'       => 'Legal & Program Policies',
        'subtitle'    => 'Clear draft terms governing participation, eligible commissions, fulfillment, and payouts on {platform}.',
        'draft_badge' => 'Partner Program Terms & Privacy Policy',
        'back_home'   => 'Back to {platform} Home',
        'sections' => [
            'terms' => [
                'title'   => 'Terms and Conditions',
                'updated' => 'Draft Preview · Updated ' . date('Y'),
                'items'   => [
                    'Participation in {platform} is voluntary, free on the Basic Plan, and strictly digital.',
                    'Partners share fresh vegetables and ready-to-cook food essentials using their own original content alongside their assigned referral links and coupons.',
                    'Partners must not misrepresent themselves as employees, make misleading product claims, or run unauthorized paid ads bidding on platform keywords.',
                    'Account access may be reviewed or paused in case of coupon misuse, self-referral abuse, or deceptive claims.',
                ],
            ],
            'privacy' => [
                'title'   => 'Privacy Policy',
                'updated' => 'Draft Preview · Updated ' . date('Y'),
                'items'   => [
                    'Partner Hub stores your registration details and password hash to manage onboarding, account access, and recovery.',
                    'You can update your creator details and email preferences in your profile. Marketing updates require your consent.',
                    'You can choose analytics and marketing cookies separately in Cookie Preferences. With marketing permission, we use Meta to measure recruitment. Meta may receive visit, registration, approval and activation events, with hashed matching details such as email or phone. You can change or withdraw permission in Cookie Preferences.',
                    'Interactive previews run locally inside your browser without persistent tracking profiles.',
                    'Partner contact information is never sold to third-party data brokers.',
                ],
            ],
            'commission' => [
                'title'   => 'Commission Policy',
                'updated' => 'Draft Preview · Updated ' . date('Y'),
                'items'   => [
                    'Commissions apply exclusively to eligible, delivered, non-cancelled product orders attributed to a partner’s valid coupon or link.',
                    'Applicable commission terms and eligible campaign rates are communicated inside your approved partner workspace.',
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
                    'Basic membership is free to join with access to your assigned coupon, referral link, sales tracking, earnings dashboard, and payout access.',
                    'Additional membership options and advanced creative tools may be introduced in future platform updates.',
                    'No fee is ever charged to join as a Basic partner.',
                    'If optional paid plans are introduced later, exact terms and pricing will be clearly displayed prior to selection.',
                ],
            ],
        ],
    ],
];
