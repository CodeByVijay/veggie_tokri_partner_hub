<?php
if (!defined('PH_APP_ENTRY')) {
    http_response_code(403);
    exit('Direct access is not permitted.');
}
?>
<?php if (!empty($notice)): ?>
    <p class="alert alert-success" role="status"><?= e($notice) ?></p>
<?php endif; ?>
<?php if (!empty($errors)): ?>
    <ul class="alert alert-danger list-unstyled" role="alert">
        <?php foreach ($errors as $error): ?>
            <li><?= e($error) ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
