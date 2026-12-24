<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/layout.php';

$admin = require_admin();
$repository = new ContentRepository();
$stats = $repository->stats();
$settings = $repository->settings();
$recent = array_slice($repository->allPortfolio(), 0, 4);

admin_header('Overview', 'dashboard', 'A quick look at your website content.');
?>
<section class="admin-welcome">
    <div><p class="admin-kicker">GOOD TO SEE YOU, <?= e(strtoupper($admin['name'])) ?></p><h2>Your website, at a glance.</h2><p>Keep your story fresh, your work visible, and your visitors informed.</p></div>
    <a class="admin-button admin-button-primary" href="homepage.php"><?= icon('edit') ?>Edit homepage</a>
</section>
<div class="admin-stat-grid">
    <a class="admin-stat-card" href="portfolio.php"><span class="admin-stat-icon"><?= icon('folder') ?></span><div><strong><?= e($stats['portfolio']) ?></strong><span>Portfolio projects</span></div><?= icon('arrow-up-right', 'admin-stat-arrow') ?></a>
    <a class="admin-stat-card" href="media.php"><span class="admin-stat-icon"><?= icon('image') ?></span><div><strong><?= e($stats['media']) ?></strong><span>Media items</span></div><?= icon('arrow-up-right', 'admin-stat-arrow') ?></a>
    <a class="admin-stat-card" href="settings.php"><span class="admin-stat-icon"><?= icon('settings') ?></span><div><strong><?= e($stats['settings']) ?></strong><span>Content groups</span></div><?= icon('arrow-up-right', 'admin-stat-arrow') ?></a>
</div>
<div class="admin-dashboard-grid">
    <section class="admin-panel">
        <div class="admin-panel-head"><div><h3>Recent portfolio</h3><p>Your latest selected work.</p></div><a href="portfolio.php">Manage all <?= icon('arrow-right') ?></a></div>
        <?php if ($recent === []): ?>
            <div class="admin-empty"><span><?= icon('folder') ?></span><h4>No projects yet</h4><p>Add your first project to start building your portfolio.</p><a class="admin-button admin-button-primary" href="portfolio.php"><?= icon('plus') ?>Add a project</a></div>
        <?php else: ?>
            <div class="admin-recent-list">
                <?php foreach ($recent as $item): ?><a href="portfolio.php?id=<?= e($item['id']) ?>"><img src="<?= e($item['image']) ?>" alt=""><div><strong><?= e($item['title_en']) ?></strong><span><?= e($item['title_id']) ?></span></div><span class="admin-badge <?= !empty($item['published']) ? 'is-published' : '' ?>"><?= !empty($item['published']) ? 'Published' : 'Draft' ?></span><?= icon('chevron-right') ?></a><?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
    <aside class="admin-panel admin-quick-panel">
        <div class="admin-panel-head"><div><h3>Quick actions</h3><p>Jump back into your content.</p></div></div>
        <a href="homepage.php"><?= icon('home') ?><span><strong>Update homepage</strong><small>Hero, services, about & CTA</small></span><?= icon('chevron-right') ?></a>
        <a href="media.php"><?= icon('upload') ?><span><strong>Upload an image</strong><small>Add a new media asset</small></span><?= icon('chevron-right') ?></a>
        <a href="settings.php"><?= icon('search') ?><span><strong>Review SEO</strong><small>Titles, descriptions & keywords</small></span><?= icon('chevron-right') ?></a>
        <div class="admin-quick-note"><?= icon('sparkles') ?><p><strong>A little tip</strong>Keep your English and Indonesian content in sync for the best visitor experience.</p></div>
    </aside>
</div>
<?php admin_footer(); ?>
