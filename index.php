<?php
define('PH_APP_ENTRY', true);
require_once __DIR__ . '/includes/auth.php';

$app = ph_bootstrap('home');
$cfg = $app['config'];
$includeHomePlugins = true;

try {
    ph_start_session();
} catch (Throwable $e) {
    // Keep public homepage accessible even if session/DB is temporarily unavailable
}

require __DIR__ . '/includes/header.php';
?>

<main id="main-content" class="ph-main">
    <?php
    foreach ($cfg['sections']['order'] as $sectionId) {
        if (!ph_section_visible($app, $sectionId)) {
            continue;
        }
        $sectionFile = __DIR__ . '/includes/sections/' . $sectionId . '.php';
        if (is_file($sectionFile)) {
            require $sectionFile;
        }
    }
    ?>
</main>

<?php
$studioCreativesData = [];
foreach ($cfg['marketing_studio']['creatives'] as $cr) {
    $cid = $cr['id'];
    $studioCreativesData[$cid] = [
        'id'           => $cid,
        'image'        => $cr['image'],
        'category_key' => $cr['category_key'],
        'category'     => t($app, 'studio.categories.' . $cr['category_key']),
        'name'         => t($app, 'studio.creatives.' . $cid . '.name'),
        'content'      => t_array($app, 'studio.creatives.' . $cid . '.content'),
    ];
}

$studioFormatsData = [];
foreach ($cfg['marketing_studio']['formats'] as $fmt) {
    $fid = $fmt['id'];
    $studioFormatsData[$fid] = [
        'id'     => $fid,
        'aspect' => $fmt['aspect'],
        'label'  => t($app, 'studio.formats.' . $fid),
    ];
}

$personasData = [];
foreach ($cfg['partner_categories'] as $cat) {
    $pid = $cat['id'];
    $personasData[$pid] = [
        'id'          => $pid,
        'tone'        => $cat['tone'],
        'image'       => $cat['image'],
        'sample_code' => 'Personal Coupon',
        'title'       => t($app, 'who_can_join.categories.' . $pid . '.title'),
        'desc'        => t($app, 'who_can_join.categories.' . $pid . '.desc'),
        'channel'     => t($app, 'who_can_join.categories.' . $pid . '.channel'),
        'sample_post' => t($app, 'who_can_join.categories.' . $pid . '.sample_post'),
    ];
}

$clientPayload = [
    'currency' => $cfg['platform']['currency']['symbol'],
    'domain'   => $cfg['platform']['domain_placeholder'],
    'labels'   => [
        'copied'       => t($app, 'studio.copied_label'),
        'chart_series' => t($app, 'dashboard.chart_title'),
    ],
    'personas' => $personasData,
];
if (!empty($cfg['features']['marketing_studio'])) {
    $clientPayload['studio'] = [
        'default_format'       => $cfg['marketing_studio']['default_format'],
        'default_creative'     => $cfg['marketing_studio']['default_creative'],
        'default_coupon'       => $cfg['marketing_studio']['default_coupon'],
        'default_slug'         => $cfg['marketing_studio']['default_slug'],
        'default_content_lang' => $cfg['marketing_studio']['default_content_lang'],
        'share_copied_label'   => t($app, 'studio.share_copied'),
        'formats'              => $studioFormatsData,
        'creatives'            => $studioCreativesData,
    ];
}
if (!empty($cfg['features']['dashboard_preview'])) {
    $clientPayload['dashboard'] = [
        'periods' => $cfg['dashboard_preview']['periods'],
    ];
}
?>
<script>
window.PH_DATA = <?= json_encode($clientPayload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
</script>

<?php
require __DIR__ . '/includes/footer.php';
