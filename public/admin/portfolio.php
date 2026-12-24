<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/layout.php';

$admin = require_admin();
$repository = new ContentRepository();
$errors = [];
$editingId = isset($_GET['id']) ? (int) $_GET['id'] : null;
$formData = [
    'title_en' => '', 'title_id' => '', 'description_en' => '', 'description_id' => '',
    'image' => '/assets/images/portfolio-retail.svg', 'project_url' => '',
    'tags' => ['en' => [], 'id' => []], 'featured' => 0, 'published' => 1, 'sort_order' => 0,
];

if ($editingId) {
    $editing = $repository->findPortfolio($editingId);
    if ($editing) $formData = $editing;
}

if (is_post()) {
    verify_csrf();
    $action = (string) ($_POST['action'] ?? '');

    if ($action === 'delete') {
        $id = (int) ($_POST['id'] ?? 0);
        if ($id > 0) {
            try {
                $repository->deletePortfolio($id);
                flash('success', 'Portfolio project deleted.');
            } catch (Throwable $exception) {
                flash('error', $exception->getMessage());
            }
        }
        redirect('portfolio.php');
    }

    if ($action === 'save') {
        $editingId = !empty($_POST['id']) ? (int) $_POST['id'] : null;
        $tags = static function (mixed $value): array {
            if (!is_string($value)) return [];
            $parts = preg_split('/[,，]/', $value) ?: [];
            $parts = array_map(static fn ($part) => clean_text($part, 40), $parts);
            return array_values(array_unique(array_filter($parts, static fn ($part) => $part !== '')));
        };
        $data = [
            'title_en' => clean_text($_POST['title_en'] ?? '', 190),
            'title_id' => clean_text($_POST['title_id'] ?? '', 190),
            'description_en' => clean_text($_POST['description_en'] ?? '', 2000),
            'description_id' => clean_text($_POST['description_id'] ?? '', 2000),
            'image' => clean_text($_POST['image'] ?? '', 255),
            'project_url' => clean_text($_POST['project_url'] ?? '', 255),
            'tags' => ['en' => $tags($_POST['tags_en'] ?? ''), 'id' => $tags($_POST['tags_id'] ?? '')],
            'featured' => isset($_POST['featured']) ? 1 : 0,
            'published' => isset($_POST['published']) ? 1 : 0,
            'sort_order' => (int) ($_POST['sort_order'] ?? 0),
        ];
        $formData = $data;
        $formData['id'] = $editingId;

        if ($data['title_en'] === '' || $data['title_id'] === '') $errors[] = 'Project titles are required in both languages.';
        if ($data['image'] === '' || !is_safe_image_url($data['image'])) $errors[] = 'Choose a valid local or http(s) image for this project.';
        if ($data['project_url'] !== '' && !is_http_url($data['project_url'])) $errors[] = 'Project URL must be a valid http:// or https:// URL.';
        if ($editingId && !$repository->findPortfolio($editingId)) $errors[] = 'The project you are editing no longer exists.';

        if ($errors === []) {
            try {
                if ($editingId) {
                    $repository->updatePortfolio($editingId, $data);
                    flash('success', 'Portfolio project updated.');
                    redirect('portfolio.php?id=' . $editingId);
                }
                $repository->createPortfolio($data);
                flash('success', 'Portfolio project created.');
                redirect('portfolio.php');
            } catch (Throwable $exception) {
                $errors[] = $exception->getMessage();
            }
        }
    }
}

$items = $repository->allPortfolio();
$imageOptions = [
    '/assets/images/portfolio-retail.svg' => 'Retail illustration (SVG)',
    '/assets/images/portfolio-data.svg' => 'Data illustration (SVG)',
    '/assets/images/portfolio-security.svg' => 'Security illustration (SVG)',
];
foreach ($repository->allMedia() as $media) {
    $imageOptions[UPLOAD_URL . '/' . $media['filename']] = $media['name'] . ' (uploaded)';
}
if ($formData['image'] !== '' && !isset($imageOptions[$formData['image']])) {
    $imageOptions[$formData['image']] = $formData['image'];
}

admin_header('Portfolio', 'portfolio', 'Create, publish, and organize your selected work.');
?>
<?php if ($errors !== []): ?><div class="admin-alert admin-alert-error"><strong>Please check the project:</strong><ul><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<div class="admin-portfolio-layout">
    <section class="admin-panel admin-portfolio-list-panel">
        <div class="admin-panel-head"><div><h3>All projects <span class="admin-count"><?= count($items) ?></span></h3><p>Publish the work you want visitors to discover.</p></div><a class="admin-button admin-button-small admin-button-primary" href="portfolio.php"><?= icon('plus') ?>New project</a></div>
        <?php if ($items === []): ?><div class="admin-empty"><span><?= icon('folder') ?></span><h4>Your portfolio is ready for its first story</h4><p>Use the project form to add a title, description, and image.</p></div><?php else: ?>
            <div class="admin-table-wrap"><table class="admin-table"><thead><tr><th>Project</th><th>Status</th><th>Order</th><th><span class="admin-sr-only">Actions</span></th></tr></thead><tbody>
                <?php foreach ($items as $item): ?><tr><td><div class="admin-project-cell"><img src="<?= e($item['image']) ?>" alt=""><div><strong><?= e($item['title_en']) ?></strong><span><?= e($item['title_id']) ?></span><?php if (!empty($item['featured'])): ?><small><?= icon('sparkles') ?>Featured</small><?php endif; ?></div></div></td><td><span class="admin-badge <?= !empty($item['published']) ? 'is-published' : '' ?>"><?= !empty($item['published']) ? 'Published' : 'Draft' ?></span></td><td><span class="admin-order"><?= e($item['sort_order']) ?></span></td><td><div class="admin-row-actions"><a href="portfolio.php?id=<?= e($item['id']) ?>" title="Edit project" aria-label="Edit <?= e($item['title_en']) ?>"><?= icon('edit') ?></a><form method="post" action="portfolio.php" data-confirm="Delete this portfolio project? This cannot be undone."><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= e($item['id']) ?>"><button type="submit" title="Delete project" aria-label="Delete <?= e($item['title_en']) ?>"><?= icon('trash') ?></button></form></div></td></tr><?php endforeach; ?>
            </tbody></table></div>
        <?php endif; ?>
    </section>
    <section class="admin-panel admin-project-form-panel">
        <div class="admin-panel-head"><div><h3><?= $editingId ? 'Edit project' : 'Add a project' ?></h3><p><?= $editingId ? 'Update this portfolio entry.' : 'A new story for your website.' ?></p></div><span class="admin-panel-icon"><?= icon('folder') ?></span></div>
        <form method="post" action="portfolio.php" class="admin-form admin-project-form">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="save">
            <?php if ($editingId): ?><input type="hidden" name="id" value="<?= e($editingId) ?>"><?php endif; ?>
            <div class="admin-form-grid admin-form-grid-2">
                <label class="admin-field"><span>English title</span><input type="text" name="title_en" required maxlength="190" value="<?= e($formData['title_en']) ?>"></label>
                <label class="admin-field"><span>Indonesian title</span><input type="text" name="title_id" required maxlength="190" value="<?= e($formData['title_id']) ?>"></label>
                <label class="admin-field admin-field-full"><span>English description</span><textarea name="description_en" rows="3" maxlength="2000"><?= e($formData['description_en']) ?></textarea></label>
                <label class="admin-field admin-field-full"><span>Indonesian description</span><textarea name="description_id" rows="3" maxlength="2000"><?= e($formData['description_id']) ?></textarea></label>
                <label class="admin-field admin-field-full"><span>Project image</span><select name="image" required><?php foreach ($imageOptions as $path => $label): ?><option value="<?= e($path) ?>" <?= $formData['image'] === $path ? 'selected' : '' ?>><?= e($label) ?></option><?php endforeach; ?></select><small>Upload new images in the Media library first.</small></label>
                <label class="admin-field admin-field-full"><span>Project URL <small>optional</small></span><input type="url" name="project_url" maxlength="255" value="<?= e($formData['project_url']) ?>" placeholder="https://..."></label>
                <label class="admin-field"><span>English tags</span><input type="text" name="tags_en" value="<?= e(implode(', ', $formData['tags']['en'] ?? [])) ?>" placeholder="Cloud, Strategy"><small>Separate with commas.</small></label>
                <label class="admin-field"><span>Indonesian tags</span><input type="text" name="tags_id" value="<?= e(implode(', ', $formData['tags']['id'] ?? [])) ?>" placeholder="Cloud, Strategi"><small>Separate with commas.</small></label>
                <label class="admin-field"><span>Sort order</span><input type="number" name="sort_order" min="0" value="<?= e($formData['sort_order']) ?>"></label>
                <div class="admin-field admin-checkbox-field"><span>Visibility</span><label class="admin-checkbox"><input type="checkbox" name="published" <?= !empty($formData['published']) ? 'checked' : '' ?>><span>Published</span></label><label class="admin-checkbox"><input type="checkbox" name="featured" <?= !empty($formData['featured']) ? 'checked' : '' ?>><span>Featured on homepage</span></label></div>
            </div>
            <div class="admin-form-actions"><a class="admin-button admin-button-secondary" href="portfolio.php">Reset</a><button class="admin-button admin-button-primary" type="submit"><?= icon('check') ?><?= $editingId ? 'Update project' : 'Create project' ?></button></div>
        </form>
    </section>
</div>
<?php admin_footer(); ?>
