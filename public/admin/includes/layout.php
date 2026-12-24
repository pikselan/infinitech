<?php

declare(strict_types=1);

function admin_header(string $pageTitle, string $activePage, string $pageDescription = ''): void
{
    $admin = current_admin();
    $navItems = [
        'dashboard' => ['dashboard.php', 'Overview', 'dashboard'],
        'homepage' => ['homepage.php', 'Homepage', 'home'],
        'portfolio' => ['portfolio.php', 'Portfolio', 'folder'],
        'media' => ['media.php', 'Media library', 'image'],
        'settings' => ['settings.php', 'Settings & SEO', 'settings'],
    ];
    $initial = strtoupper(substr((string) ($admin['name'] ?? 'A'), 0, 1));
    $databaseReady = isset($repository) && $repository instanceof ContentRepository && $repository->isDatabaseAvailable();
    ?>
<!doctype html>
<html lang="en" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title><?= e($pageTitle) ?> · infinitech CMS</title>
    <script>
        try { document.documentElement.dataset.theme = localStorage.getItem('infinitech-theme') === 'dark' ? 'dark' : 'light'; } catch (error) { document.documentElement.dataset.theme = 'light'; }
    </script>
    <link rel="icon" href="<?= asset('assets/images/favicon.svg') ?>" type="image/svg+xml">
    <link rel="stylesheet" href="<?= asset('admin/assets/admin.css') ?>">
    <script src="<?= asset('admin/assets/admin.js') ?>" defer></script>
</head>
<body class="admin-body">
<div class="admin-shell">
    <aside class="admin-sidebar" id="admin-sidebar">
        <div class="admin-sidebar-head">
            <a class="admin-brand" href="dashboard.php"><?= brand_mark() ?><span>infinitech<span>.</span><small>CMS</small></span></a>
            <button class="admin-sidebar-close" type="button" data-admin-menu aria-label="Close navigation"><?= icon('close') ?></button>
        </div>
        <p class="admin-nav-label">Workspace</p>
        <nav class="admin-nav" aria-label="CMS navigation">
            <?php foreach ($navItems as $key => $item): ?>
                <a href="<?= e($item[0]) ?>" class="<?= $activePage === $key ? 'is-active' : '' ?>" <?= $activePage === $key ? 'aria-current="page"' : '' ?>><?= icon($item[2]) ?><span><?= e($item[1]) ?></span><?= $activePage === $key ? '<i></i>' : '' ?></a>
            <?php endforeach; ?>
        </nav>
        <div class="admin-sidebar-bottom">
            <a class="admin-view-site" href="/" target="_blank" rel="noopener"><?= icon('external') ?><span>View website</span><?= icon('arrow-up-right') ?></a>
            <div class="admin-user-card">
                <span class="admin-avatar"><?= e($initial) ?></span>
                <div><strong><?= e($admin['name'] ?? 'Administrator') ?></strong><small><?= e($admin['email'] ?? '') ?></small></div>
                <form method="post" action="logout.php">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <button type="submit" title="Log out" aria-label="Log out"><?= icon('logout') ?></button>
                </form>
            </div>
        </div>
    </aside>
    <div class="admin-main">
        <header class="admin-topbar">
            <div class="admin-topbar-title">
                <button class="admin-menu-button" type="button" data-admin-menu aria-label="Open navigation" aria-controls="admin-sidebar"><?= icon('menu') ?></button>
                <div><p>CMS <span>/</span> <?= e($activePage) ?></p><h1><?= e($pageTitle) ?></h1><?php if ($pageDescription !== ''): ?><span><?= e($pageDescription) ?></span><?php endif; ?></div>
            </div>
            <div class="admin-topbar-actions">
                <span class="admin-status <?= $databaseReady ? 'is-online' : 'is-offline' ?>"><i></i><?= $databaseReady ? 'Database connected' : 'Database unavailable' ?></span>
                <button class="admin-theme-button" type="button" data-theme-toggle aria-label="Toggle color theme"><?= icon('sun') ?><?= icon('moon') ?></button>
            </div>
        </header>
        <main class="admin-content">
            <?php if (!$databaseReady): ?><div class="admin-alert admin-alert-warning"><strong>Database is not ready.</strong> Import <code>database/schema.sql</code>, then check the <code>.env</code> connection settings.</div><?php endif; ?>
            <?php if ($message = flash('success')): ?><div class="admin-alert admin-alert-success"><?= icon('check') ?><?= e($message) ?></div><?php endif; ?>
            <?php if ($message = flash('error')): ?><div class="admin-alert admin-alert-error"><?= e($message) ?></div><?php endif; ?>
    <?php
}

function admin_footer(): void
{
    ?>
        </main>
        <footer class="admin-footer"><span>infinitech CMS</span><span>Native PHP · MariaDB</span></footer>
    </div>
</div>
<div class="admin-overlay" data-admin-overlay hidden></div>
</body>
</html>
    <?php
}
