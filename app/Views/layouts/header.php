<?php

declare(strict_types=1);

if (!isset($pageTitle)) {
    $pageTitle = 'Dashboard';
}

$authLayout = $authLayout ?? false;
$user = $user ?? null;
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> - <?= e(app_config('app_name_short')) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(base_url('assets/css/style.css')) ?>">
</head>
<body class="<?= $authLayout ? 'auth-body' : 'app-body' ?>">
<?php if (!$authLayout): ?>
<div class="app-shell">
    <?php include __DIR__ . '/sidebar.php'; ?>
    <div class="main-area">
        <?php include __DIR__ . '/navbar.php'; ?>
        <main class="main-content">
            <?php include __DIR__ . '/../partials/flash.php'; ?>
<?php endif; ?>
