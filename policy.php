<?php
define('PH_APP_ENTRY', true);
require_once __DIR__ . '/includes/functions.php';

$app = ph_bootstrap('policy');
$policies = $app['config']['policies'];
$activeSection = isset($_GET['section']) && in_array($_GET['section'], $policies, true)
    ? (string) $_GET['section']
    : $policies[0];

require __DIR__ . '/includes/header.php';
?>

<main id="main-content" class="ph-section ph-section-white">
    <div class="container">
        <div class="ph-section-head mb-4">
            <span class="ph-eyebrow-light"><?= e(t($app, 'policy.eyebrow')) ?></span>
            <h1 class="ph-section-title mt-2"><?= e(t($app, 'policy.title')) ?></h1>
            <p class="ph-section-lead mt-2"><?= e(t($app, 'policy.subtitle')) ?></p>
            <div class="ph-demo-alert mt-3 d-inline-flex">
                <?= ph_icon('info', 'ph-icon ph-violet-icon flex-shrink-0 mt-1', 16) ?>
                <span><?= e(t($app, 'policy.draft_badge')) ?></span>
            </div>
        </div>

        <div class="row g-4 align-items-start mt-2">
            <div class="col-lg-3">
                <nav class="ph-policy-nav" aria-label="Policy sections">
                    <ul class="list-unstyled mb-3">
                        <?php foreach ($policies as $slug): ?>
                            <li class="mb-1">
                                <a href="#policy-<?= e($slug) ?>"
                                   class="ph-policy-nav-link <?= $activeSection === $slug ? 'is-active' : '' ?>">
                                    <?= e(t($app, 'policy.sections.' . $slug . '.title')) ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                    <a href="index.php" class="btn ph-btn-outline w-100 btn-sm">
                        <?= e(t($app, 'policy.back_home')) ?>
                    </a>
                </nav>
            </div>

            <div class="col-lg-9">
                <div class="d-flex flex-column gap-4">
                    <?php foreach ($policies as $slug): ?>
                        <?php $items = t_array($app, 'policy.sections.' . $slug . '.items'); ?>
                        <article class="ph-policy-card" id="policy-<?= e($slug) ?>">
                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                                <h2 class="h4 fw-bold mb-0"><?= e(t($app, 'policy.sections.' . $slug . '.title')) ?></h2>
                                <span class="ph-badge-lavender-light"><?= e(t($app, 'policy.sections.' . $slug . '.updated')) ?></span>
                            </div>
                            <ul class="mb-0 ps-3">
                                <?php foreach ($items as $point): ?>
                                    <li class="mb-2 ph-muted-text">
                                        <?= e(strtr($point, ['{platform}' => $app['config']['platform']['name']])) ?>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</main>

<?php
require __DIR__ . '/includes/footer.php';
