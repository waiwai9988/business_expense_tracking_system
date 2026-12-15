<?php
$pageTitle = $pageTitle ?? 'Dashboard';
$flashMessage = get_flash();
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> | BizTrack</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
<div class="app-shell">
    <aside class="sidebar">
        <a class="brand" href="index.php"><span class="brand-mark">B</span><span>BizTrack<small>BUSINESS FINANCE</small></span></a>
        <div class="side-label">WORKSPACE</div>
        <nav>
            <a class="<?= basename($_SERVER['PHP_SELF'])==='index.php'?'active':'' ?>" href="index.php"><span>▦</span> Dashboard</a>
            <a class="<?= basename($_SERVER['PHP_SELF'])==='transactions.php'?'active':'' ?>" href="transactions.php"><span>⇄</span> Transactions</a>
            <?php if(has_permission('categories.manage')): ?><a class="<?= basename($_SERVER['PHP_SELF'])==='categories.php'?'active':'' ?>" href="categories.php"><span>▤</span> Categories</a><?php endif; ?>
            <a class="<?= basename($_SERVER['PHP_SELF'])==='reports.php'?'active':'' ?>" href="reports.php"><span>▥</span> Reports</a>
        </nav>
        <div class="sidebar-bottom">
            <div class="profile"><div class="avatar"><?= strtoupper(substr($_SESSION['admin_name'] ?? 'A',0,1)) ?></div><div><strong><?= e($_SESSION['admin_name'] ?? 'Admin') ?></strong><small><?= e(ucfirst($_SESSION['admin_role'] ?? 'viewer')) ?></small></div></div>
            <?php if(has_permission('users.manage')): ?><a class="logout-link" href="admin_users.php">Manage users</a><?php endif; ?><a class="logout-link" href="logout.php">↪ Sign out</a>
        </div>
    </aside>
    <main class="main-area">
        <header class="topbar"><div><div class="eyebrow">BUSINESS OVERVIEW</div><h1><?= e($pageTitle) ?></h1></div><div class="topbar-right"><span class="live-dot"></span> Finance workspace <span class="top-date"><?= date('d M Y') ?></span></div></header>
        <div class="content">
            <?php if ($flashMessage): ?>
                <div class="alert <?= e($flashMessage['type']) ?>"><?= e($flashMessage['message']) ?></div>
            <?php endif; ?>
