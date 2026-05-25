<?php
require_once __DIR__ . '/../includes/functions.php';
if (!isset($PAGE_TITLE)) $PAGE_TITLE = 'Admin';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($PAGE_TITLE) ?> - <?= e(SITE_TITLE) ?> Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <link href="<?= e(BASE_URL) ?>/assets/css/style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="<?= e(BASE_URL) ?>/admin/">WPoets <span class="text-warning">Admin</span></a>
        <ul class="navbar-nav me-auto ms-3">
            <li class="nav-item"><a class="nav-link" href="<?= e(BASE_URL) ?>/admin/categories.php">Categories</a></li>
            <li class="nav-item"><a class="nav-link" href="<?= e(BASE_URL) ?>/admin/slides.php">Slides</a></li>
        </ul>
        <a class="btn btn-outline-light btn-sm" href="<?= e(BASE_URL) ?>/" target="_blank">View site</a>
    </div>
</nav>

<main class="admin-shell">
    <div class="container">
        <?php flash_render(); ?>
