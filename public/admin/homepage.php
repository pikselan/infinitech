<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/layout.php';

$admin = require_admin();
$repository = new ContentRepository();
$settings = $repository->settings();
$home = $settings['home'];
$errors = [];

$textFields = [
    'hero_eyebrow' => 'Hero eyebrow',
    'hero_title' => 'Hero title',
    'hero_accent' => 'Hero accent line',
    'hero_description' => 'Hero description',
    'primary_cta' => 'Primary button label',
    'secondary_cta' => 'Secondary button label',
    'hero_note' => 'Hero footnote',
    'visual_label' => 'Banner label',
    'visual_title' => 'Banner title',
    'visual_text' => 'Banner description',
    'visual_status' => 'Banner status',
    'visual_item_one' => 'Banner card one',
    'visual_item_two' => 'Banner card two',
    'services_eyebrow' => 'Services eyebrow',
    'services_title' => 'Services title',
    'services_description' => 'Services description',
    'work_eyebrow' => 'Work eyebrow',
    'work_title' => 'Work title',
    'work_description' => 'Work description',
    'work_cta' => 'Work link label',
    'about_eyebrow' => 'About eyebrow',
    'about_title' => 'About title',
    'about_description' => 'About description',
    'about_note' => 'About note',
    'process_eyebrow' => 'Process eyebrow',
    'process_title' => 'Process title',
    'process_description' => 'Process description',
    'cta_eyebrow' => 'CTA eyebrow',
    'cta_title' => 'CTA title',
    'cta_description' => 'CTA description',
    'cta_button' => 'CTA button label',
];
$textareaFields = ['hero_description', 'visual_text', 'services_description', 'work_description', 'about_description', 'process_description', 'cta_description'];
$fieldGroups = [
    'Hero & banner' => array_slice(array_keys($textFields), 0, 13),
    'Services heading' => ['services_eyebrow', 'services_title', 'services_description'],
    'Work heading' => ['work_eyebrow', 'work_title', 'work_description', 'work_cta'],
    'About' => ['about_eyebrow', 'about_title', 'about_description', 'about_note'],
    'Process heading' => ['process_eyebrow', 'process_title', 'process_description'],
    'Contact CTA' => ['cta_eyebrow', 'cta_title', 'cta_description', 'cta_button'],
];
$iconOptions = ['compass', 'cloud', 'database', 'shield', 'code', 'sparkles', 'layers'];
$postText = static fn (mixed $value): string => is_scalar($value) ? clean_text($value, 5000) : '';

if (is_post()) {
    verify_csrf();
    $input = isset($_POST['home']) && is_array($_POST['home']) ? $_POST['home'] : [];
    $clean = ['en' => [], 'id' => []];

    foreach (['en', 'id'] as $language) {
        $languageInput = isset($input[$language]) && is_array($input[$language]) ? $input[$language] : [];
        foreach ($textFields as $field => $label) {
            if (array_key_exists($field, $languageInput)) {
                $clean[$language][$field] = $postText($languageInput[$field]);
            }
        }

        if (isset($languageInput['services']) && is_array($languageInput['services'])) {
            foreach ($languageInput['services'] as $index => $service) {
                if (!is_array($service)) continue;
                $clean[$language]['services'][$index] = [
                    'title' => $postText($service['title'] ?? ''),
                    'description' => $postText($service['description'] ?? ''),
                    'icon' => in_array($service['icon'] ?? '', $iconOptions, true) ? $service['icon'] : 'sparkles',
                ];
            }
        }

        if (isset($languageInput['about_points']) && is_array($languageInput['about_points'])) {
            foreach ($languageInput['about_points'] as $index => $point) {
                $clean[$language]['about_points'][$index] = $postText($point);
            }
        }

        if (isset($languageInput['process']) && is_array($languageInput['process'])) {
            foreach ($languageInput['process'] as $index => $step) {
                if (!is_array($step)) continue;
                $clean[$language]['process'][$index] = [
                    'number' => $postText($step['number'] ?? ''),
                    'title' => $postText($step['title'] ?? ''),
                    'description' => $postText($step['description'] ?? ''),
                ];
            }
        }
    }

    $home = array_replace_recursive($home, $clean);
    try {
        $repository->saveSetting('home', $home);
        flash('success', 'Homepage content saved in English and Indonesian.');
        redirect('homepage.php');
    } catch (Throwable $exception) {
        $errors[] = $exception->getMessage();
    }
}

admin_header('Homepage content', 'homepage', 'Edit the story, banner, services, and calls to action.');
?>
<?php if ($errors !== []): ?><div class="admin-alert admin-alert-error"><?php foreach ($errors as $error): ?><p><?= e($error) ?></p><?php endforeach; ?></div><?php endif; ?>
<form method="post" action="homepage.php" class="admin-form">
    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
    <div class="admin-form-toolbar"><div><h2>Bilingual homepage editor</h2><p>Changes are saved to MariaDB and appear on the public homepage immediately.</p></div><a class="admin-button admin-button-secondary" href="/?lang=en" target="_blank" rel="noopener"><?= icon('external') ?>Preview English</a></div>
    <div class="admin-language-grid">
        <?php foreach (['en' => 'English', 'id' => 'Indonesian'] as $language => $languageLabel): ?>
            <section class="admin-panel admin-language-panel">
                <div class="admin-language-head"><span class="admin-lang-badge"><?= strtoupper($language) ?></span><div><h3><?= e($languageLabel) ?></h3><p><?= $language === 'en' ? 'Primary language' : 'Second language option' ?></p></div></div>
                <?php foreach ($fieldGroups as $groupTitle => $fields): ?>
                    <details class="admin-field-group" <?= $groupTitle === 'Hero & banner' ? 'open' : '' ?>>
                        <summary><?= e($groupTitle) ?><?= icon('chevron-down') ?></summary>
                        <div class="admin-field-grid">
                            <?php foreach ($fields as $field): $value = $home[$language][$field] ?? ''; ?>
                                <label class="admin-field <?= in_array($field, $textareaFields, true) ? 'admin-field-full' : '' ?>"><span><?= e($textFields[$field]) ?></span>
                                    <?php if (in_array($field, $textareaFields, true)): ?><textarea name="home[<?= e($language) ?>][<?= e($field) ?>]" rows="3"><?= e($value) ?></textarea><?php else: ?><input type="text" name="home[<?= e($language) ?>][<?= e($field) ?>]" value="<?= e($value) ?>"><?php endif; ?>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </details>
                <?php endforeach; ?>
                <details class="admin-field-group">
                    <summary>Service cards <?= icon('chevron-down') ?></summary>
                    <div class="admin-service-editors">
                        <?php foreach ($home[$language]['services'] as $index => $service): ?>
                            <div class="admin-service-editor"><div class="admin-service-editor-head"><strong>Service 0<?= e($index + 1) ?></strong><label><span>Icon</span><select name="home[<?= e($language) ?>][services][<?= e($index) ?>][icon]"><?php foreach ($iconOptions as $iconOption): ?><option value="<?= e($iconOption) ?>" <?= ($service['icon'] ?? '') === $iconOption ? 'selected' : '' ?>><?= e(ucfirst($iconOption)) ?></option><?php endforeach; ?></select></label></div><label class="admin-field"><span>Title</span><input type="text" name="home[<?= e($language) ?>][services][<?= e($index) ?>][title]" value="<?= e($service['title']) ?>"></label><label class="admin-field"><span>Description</span><textarea name="home[<?= e($language) ?>][services][<?= e($index) ?>][description]" rows="3"><?= e($service['description']) ?></textarea></label></div>
                        <?php endforeach; ?>
                    </div>
                </details>
                <details class="admin-field-group">
                    <summary>About principles <?= icon('chevron-down') ?></summary>
                    <div class="admin-field-grid">
                        <?php foreach ($home[$language]['about_points'] as $index => $point): ?><label class="admin-field admin-field-full"><span>Principle <?= e($index + 1) ?></span><input type="text" name="home[<?= e($language) ?>][about_points][<?= e($index) ?>]" value="<?= e($point) ?>"></label><?php endforeach; ?>
                    </div>
                </details>
                <details class="admin-field-group">
                    <summary>Process steps <?= icon('chevron-down') ?></summary>
                    <div class="admin-service-editors">
                        <?php foreach ($home[$language]['process'] as $index => $step): ?><div class="admin-service-editor"><div class="admin-service-editor-head"><strong>Step <?= e($step['number']) ?></strong></div><div class="admin-form-grid admin-form-grid-2"><label class="admin-field"><span>Number</span><input type="text" name="home[<?= e($language) ?>][process][<?= e($index) ?>][number]" value="<?= e($step['number']) ?>"></label><label class="admin-field"><span>Title</span><input type="text" name="home[<?= e($language) ?>][process][<?= e($index) ?>][title]" value="<?= e($step['title']) ?>"></label></div><label class="admin-field"><span>Description</span><textarea name="home[<?= e($language) ?>][process][<?= e($index) ?>][description]" rows="3"><?= e($step['description']) ?></textarea></label></div><?php endforeach; ?>
                    </div>
                </details>
            </section>
        <?php endforeach; ?>
    </div>
    <div class="admin-form-actions"><a class="admin-button admin-button-secondary" href="dashboard.php">Cancel</a><button class="admin-button admin-button-primary" type="submit"><?= icon('check') ?>Save homepage</button></div>
</form>
<?php admin_footer(); ?>
