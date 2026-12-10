<?php
if (!defined('PH_APP_ENTRY')) {
    http_response_code(403);
    exit('Direct access is not permitted.');
}
/**
 * English-only UI Strings for Phase 2 Creator Portal
 */

return [
    'portal' => [
        'demo_banner'    => 'Phase 2 Creator Portal Preview — Demonstration mode using local mock data. No live database, payments, or tracking are connected.',
        'exit_portal'    => 'Public Website',
        'open_studio'    => 'Open Marketing Studio',
        'video_disabled_title' => 'Video & Reels Rendering Disabled',
        'video_disabled_desc'  => 'Automated AI video and Reels rendering are disabled by platform configuration. Use ready-made image posters or text-only Reel Script Ideas instead.',
    ],

    'ai_tools' => [
        'tools' => [
            'caption'       => ['label' => 'Caption Generator',               'desc' => 'Warm, natural social captions matched to your product and audience.'],
            'hook'          => ['label' => 'Marketing Hook Generator',        'desc' => 'Scroll-stopping opening lines for Stories, Reels, and posts.'],
            'hashtags'      => ['label' => 'Hashtag Suggestions',           'desc' => 'Balanced mix of broad food tags and focused kitchen niches.'],
            'whatsapp'      => ['label' => 'WhatsApp Promotional Message',    'desc' => 'Short, friendly group or broadcast messages people actually read.'],
            'post_ideas'    => ['label' => 'Social Media Post Ideas',         'desc' => 'Simple visual angles you can shoot or pair with Studio posters.'],
            'product_ideas' => ['label' => 'Product Promotion Ideas',         'desc' => 'Highlight freshness, time savings, and zero-prep convenience.'],
            'content_plan'  => ['label' => 'Content Planning',                'desc' => '3-day gentle sharing rhythm with zero spam or pressure.'],
            'audience_tips' => ['label' => 'Audience-Based Suggestions',      'desc' => 'Tailor tone for families, students, or busy working peers.'],
            'campaign_rec'  => ['label' => 'Campaign Recommendations',        'desc' => 'Pick the best seasonal or combo campaign for this week.'],
            'reel_script'   => ['label' => 'Reel Script Ideas (Text-Only)',   'desc' => '15-second spoken/text storyboard scripts — no video rendering tool required.'],
        ],
        'products' => [
            'harvest_basket'   => 'Morning Harvest Veggie Basket',
            'dinner_rescue'    => '10-Min Weeknight Stir-Fry Kit',
            'homestyle_curry'  => 'Homestyle Curry Prep Combo',
            'crisp_salad_bowl' => 'Crisp Salad & Herb Bundle',
        ],
        'objectives' => [
            'awareness' => 'Introduce Freshness & Quality',
            'timesave'  => 'Highlight Time-Saving Convenience',
            'perk'      => 'Share Buyer Coupon Savings',
        ],
        'audiences' => [
            'families'      => 'Homemakers & Families',
            'professionals' => 'Working Professionals',
            'students'      => 'Students & Hostellers',
            'fitness'       => 'Fitness & Clean-Eating Circles',
        ],
        'platforms' => [
            'instagram' => 'Instagram',
            'whatsapp'  => 'WhatsApp',
            'facebook'  => 'Facebook',
            'youtube'   => 'YouTube Shorts',
        ],
    ],

    'earnings_guide' => [
        ['status' => 'Pending Commission',   'tone' => 'lavender', 'desc' => 'Recorded after a customer places an eligible order using your coupon or link, waiting for delivery and return-window completion.'],
        ['status' => 'Available Balance',    'tone' => 'lime',     'desc' => 'Verified earnings from completed non-cancelled orders ready for withdrawal once minimum payout conditions are met.'],
        ['status' => 'On-Hold Commission',   'tone' => 'coral',    'desc' => 'Temporarily paused for routine order verification or policy review before release.'],
        ['status' => 'Paid Earnings',        'tone' => 'midnight', 'desc' => 'Total settled payouts already transferred to your verified payout destination.'],
        ['status' => 'Adjustments/Reversals','tone' => 'muted',    'desc' => 'Deductions applied automatically if a customer cancels, returns, or receives a refund on an order.'],
    ],

    'help_guides' => [
        [
            'id'    => 'getting-started',
            'title' => 'Getting Started as a New Creator',
            'icon'  => 'sparkles',
            'items' => [
                'Start completely free on Starter — zero registration or renewal fee is needed.',
                'You do not need thousands of followers or graphic design skills to participate.',
                'Everything runs digitally: pick a ready poster in Marketing Studio and share your link or code.',
            ],
        ],
        [
            'id'    => 'marketing-studio',
            'title' => 'Using Marketing Studio in 4 Steps',
            'icon'  => 'wand',
            'items' => [
                'Step 1: Choose a campaign by category (Product, Seasonal, Quick Meal, or Ready-to-Share).',
                'Step 2: Pick a visual style variation, social format (1080×1080, 1080×1350, Story, Facebook, or WhatsApp), and language (English, Hindi, or Hinglish).',
                'Step 3: Your assigned coupon, referral link, and sample QR appear automatically on the poster.',
                'Step 4: Click Download Poster, Copy Caption, Copy Referral Link, or Share.',
            ],
        ],
        [
            'id'    => 'coupons',
            'title' => 'Coupons, Referral Links & Attribution',
            'icon'  => 'ticket',
            'items' => [
                'Your assigned coupon code and referral link are read-only so offer terms stay accurate.',
                'Orders are attributed only when buyers apply your valid coupon or order through your link.',
                'The store handles all fresh produce packing, cold-chain delivery, and customer support.',
            ],
        ],
        [
            'id'    => 'payouts',
            'title' => 'Earnings & Payouts Explained',
            'icon'  => 'wallet',
            'items' => [
                'Commissions accrue strictly on genuine delivered, non-cancelled eligible product sales.',
                'If a customer cancels or receives a refund, the pending commission reverses automatically.',
                'Once your Available Balance meets threshold rules and payout verification is active (in backend phase), you can request a payout.',
            ],
        ],
    ],
];
