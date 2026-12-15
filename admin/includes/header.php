<?php
/** @var string $pageTitle */
$current     = basename($_SERVER['SCRIPT_NAME']);
$navStatus   = (string) ($_GET['status'] ?? '');
$onNewFilter = $current === 'index.php' && $navStatus === 'New';
$newCount    = (int) db()->query("SELECT COUNT(*) FROM inquiries WHERE status = 'New'")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title><?= e($pageTitle ?? 'Dashboard') ?> | <?= e(APP_SHORT) ?> Admin</title>
    <link rel="icon" href="../assets/img/favicon.svg" type="image/svg+xml">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="assets/admin.css">
</head>
<body>
<div class="layout">
    <aside class="sidebar" id="sidebar">
        <a href="index.php" class="side-brand">
            <img src="../assets/img/logo.png" alt="Gitchia Institute of Global Certification" class="brand-logo" width="400" height="126">
            <div><small>Admin Panel</small></div>
        </a>
        <nav class="side-nav">
            <a href="index.php" class="<?= in_array($current, ['index.php', 'view.php'], true) && !$onNewFilter ? 'active' : '' ?>"<?= in_array($current, ['index.php', 'view.php'], true) && !$onNewFilter ? ' aria-current="page"' : '' ?>><i class="fa-solid fa-inbox"></i> All Inquiries</a>
            <a href="index.php?status=New" class="<?= $onNewFilter ? 'active' : '' ?>"<?= $onNewFilter ? ' aria-current="page"' : '' ?>><i class="fa-solid fa-envelope-open-text"></i> New Inquiries<?php if ($newCount > 0): ?> <span class="nav-count" aria-label="<?= $newCount ?> new"><?= $newCount ?></span><?php endif; ?></a>
            <a href="../index.php" target="_blank" rel="noopener"><i class="fa-solid fa-globe"></i> View Website</a>
        </nav>
        <form method="POST" action="logout.php" class="side-logout">
            <?= csrf_field() ?>
            <button type="submit"><i class="fa-solid fa-right-from-bracket"></i> Logout</button>
        </form>
    </aside>
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <div class="main">
        <header class="topnav">
            <button class="menu-btn" id="menuBtn" aria-label="Toggle sidebar"><i class="fa-solid fa-bars"></i></button>
            <h1><?= e($pageTitle ?? 'Dashboard') ?></h1>
            <div class="admin-user">
                <span class="avatar"><?= e(mb_strtoupper(mb_substr($_SESSION['admin_name'] ?? 'A', 0, 1))) ?></span>
                <span class="admin-name"><?= e($_SESSION['admin_name'] ?? 'Admin') ?></span>
            </div>
        </header>
        <main class="content">
            <?php if ($msg = flash('admin_success')): ?>
                <div class="alert alert-success auto-hide"><i class="fa-solid fa-circle-check"></i> <?= e($msg) ?></div>
            <?php endif; ?>
            <?php if ($msg = flash('admin_error')): ?>
                <div class="alert alert-error auto-hide"><i class="fa-solid fa-circle-exclamation"></i> <?= e($msg) ?></div>
            <?php endif; ?>
