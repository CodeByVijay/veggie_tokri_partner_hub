<?php
define('PH_APP_ENTRY', true);
require_once __DIR__ . '/../includes/portal/bootstrap.php';
require_once __DIR__ . '/../includes/portal/components.php';

$portalApp = ph_portal_bootstrap('ai_tools', 'AI Marketing Tools', 'Guided sample copy, hooks, hashtags, WhatsApp notes, and text-only Reel scripts');
$ai = $portalApp['strings']['ai_tools'];

require __DIR__ . '/../includes/portal/header.php';
?>

<?php if ($portalApp['portal']['feature_permissions']['ai_marketing_tools']['status'] !== 'preview_only'): ?>
    <section class="ph-portal-card mb-4">
        <?= ph_portal_empty_state('sparkles', 'AI marketing previews are unavailable', 'You can explore sample layouts in Marketing Studio.', 'Open Marketing Studio', 'marketing-studio.php') ?>
    </section>
    <?= ph_portal_video_disabled_banner($portalApp) ?>
    <?php require __DIR__ . '/../includes/portal/footer.php'; ?>
    <?php return; ?>
<?php endif; ?>

<div class="mb-3">
    <?= ph_portal_demo_notice('Explore guided marketing examples using preset text.') ?>
</div>

<div class="mb-4">
    <?= ph_portal_video_disabled_banner($portalApp) ?>
</div>

<div class="row g-4">
    <!-- Tool Selector -->
    <div class="col-lg-4">
        <section class="ph-portal-card h-100">
            <h2 class="h5 fw-bold mb-3">1. Choose Assistant Tool</h2>
            <div class="d-flex flex-column gap-2" role="group" aria-label="AI marketing tools">
                <?php $first = true; foreach ($ai['tools'] as $toolKey => $toolInfo): ?>
                    <button type="button"
                            class="btn text-start p-3 rounded-3 border <?= $first ? 'ph-btn-violet is-active' : 'bg-light' ?>"
                            data-ai-tool="<?= e($toolKey) ?>"
                            aria-pressed="<?= $first ? 'true' : 'false' ?>">
                        <div class="ph-ai-tool-name fw-bold small"><?= e($toolInfo['label']) ?></div>
                        <div class="small opacity-75"><?= e($toolInfo['desc']) ?></div>
                    </button>
                    <?php $first = false; ?>
                <?php endforeach; ?>
            </div>
        </section>
    </div>

    <!-- Guided Inputs & Sample Preview -->
    <div class="col-lg-8">
        <section class="ph-portal-card mb-4">
            <h2 class="h5 fw-bold mb-3">2. Set Campaign Context</h2>
            <form id="phAiToolForm" class="row g-3">
                <div class="col-md-6">
                    <label for="aiProductSelect" class="form-label fw-semibold small">Product / Pack</label>
                    <select id="aiProductSelect" class="form-select ph-form-control">
                        <?php foreach ($ai['products'] as $k => $v): ?>
                            <option value="<?= e($k) ?>"><?= e($v) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label for="aiObjectiveSelect" class="form-label fw-semibold small">Campaign Objective</label>
                    <select id="aiObjectiveSelect" class="form-select ph-form-control">
                        <?php foreach ($ai['objectives'] as $k => $v): ?>
                            <option value="<?= e($k) ?>"><?= e($v) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="aiAudienceSelect" class="form-label fw-semibold small">Target Audience</label>
                    <select id="aiAudienceSelect" class="form-select ph-form-control">
                        <?php foreach ($ai['audiences'] as $k => $v): ?>
                            <option value="<?= e($k) ?>"><?= e($v) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="aiLanguageSelect" class="form-label fw-semibold small">Content Language</label>
                    <select id="aiLanguageSelect" class="form-select ph-form-control">
                        <option value="en">English</option>
                        <option value="hi">Hindi</option>
                        <option value="hinglish">Hinglish</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="aiPlatformSelect" class="form-label fw-semibold small">Platform</label>
                    <select id="aiPlatformSelect" class="form-select ph-form-control">
                        <?php foreach ($ai['platforms'] as $k => $v): ?>
                            <option value="<?= e($k) ?>"><?= e($v) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn ph-btn-violet">
                        <?= ph_icon('sparkles', 'ph-icon', 16) ?>
                        <span>Refresh Sample Output</span>
                    </button>
                </div>
            </form>
        </section>

        <section class="ph-portal-card" style="background:var(--ph-midnight); color:var(--ph-white);">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                <div>
                    <h2 class="h5 fw-bold text-white mb-0" id="aiOutputTitle">Caption Generator · Demo Preview</h2>
                </div>
            </div>
            <pre class="p-3 rounded-3 mb-3 text-white" id="aiOutputBody" style="background:rgba(255,255,255,0.08); white-space:pre-wrap; font-family:var(--ph-font-body); font-size:0.94rem;"></pre>
            <div class="small ph-lime-text font-monospace" id="aiOutputHashtags"></div>
        </section>
    </div>
</div>

<?php require __DIR__ . '/../includes/portal/footer.php';
