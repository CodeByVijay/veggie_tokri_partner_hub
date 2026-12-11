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
        'open_studio'    => 'Open Marketing Studio',
        'video_disabled_title' => 'Video & Reels Rendering Disabled',
        'video_disabled_desc'  => 'Video generation and automated Reels rendering are unavailable. Text-only script examples are available when AI marketing previews are enabled.',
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

    'help_guides' => [
        [
            'id'    => 'getting-started',
            'title' => 'Getting Started as a New Creator',
            'icon'  => 'sparkles',
            'items' => [
                'Create a free Partner Hub account. The creator workspace opens after approval.',
                'You do not need thousands of followers or graphic design skills to participate.',
                'Review your creator category, social details, and content preferences in My Profile.',
            ],
        ],
        [
            'id'    => 'creating-content',
            'title' => 'Creating & Sharing Your Own Content',
            'icon'  => 'video',
            'items' => [
                'Create your own Instagram Reels, Stories, Facebook posts, WhatsApp messages, or YouTube Shorts.',
                'Share honest product recommendations in your own voice — no design software or large following required.',
                'Include your assigned coupon code or referral link once active.',
            ],
        ],
        [
            'id'    => 'coupons',
            'title' => 'Coupons & Referral Links',
            'icon'  => 'ticket',
            'items' => [
                'Your personal coupon and referral link are assigned centrally after approval.',
                'Check My Coupon and Referral Link in the sidebar to view availability and copy your details.',
            ],
        ],
        [
            'id'    => 'payouts',
            'title' => 'Earnings & Payouts Explained',
            'icon'  => 'wallet',
            'items' => [
                'Earnings and payout activity will appear after commission tracking is available.',
                'Refer to the commission and payout policies for the program terms.',
            ],
        ],
    ],
];
