<?php

?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
<?php if (!empty($noindex)): ?>
    <meta name="robots" content="noindex,nofollow">
<?php endif; ?>
    <title><?= e($judul ?? APP_NAME) ?></title>
    <link rel="stylesheet" href="<?= e(url('assets/vendor/bootstrap/bootstrap.min.css')) ?>">
    <link rel="stylesheet" href="<?= e(url('assets/css/style.css?v=' . filemtime(__DIR__ . '/../assets/css/style.css'))) ?>">
</head>
<body class="<?= e($body_class ?? '') ?>">
