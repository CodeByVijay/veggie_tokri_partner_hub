<?php
if (!defined('PH_APP_ENTRY')) {
    http_response_code(403);
    exit('Direct access is not permitted.');
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?> · <?= e(ph_portal_brand_name()) ?></title>
    <link rel="stylesheet" href="<?= e($prefix) ?>assets/vendor/bootstrap/bootstrap.min.css">
    <link rel="stylesheet" href="<?= e($prefix) ?>assets/css/theme.css">
</head>
<body class="ph-body ph-body-auth">
<main class="ph-auth-main">
    <div class="container">
        <div class="ph-auth-shell mx-auto" style="max-width: 620px;">
            <section class="ph-auth-form-pane">
                <?= ph_logo_svg('dark') ?>
                <h1 class="h3 fw-bold mt-4"><?= e($title) ?></h1>
                <p class="ph-muted-text"><?= e($message) ?></p>
                <a class="btn ph-btn-violet" href="<?= e($prefix) ?>login.php">Back to Sign In</a>
            </section>
        </div>
    </div>
</main>
</body>
</html>
