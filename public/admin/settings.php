<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/layout.php';

$admin = require_admin();
$repository = new ContentRepository();
$settings = $repository->settings();
$general = $settings['general'];
$seo = $settings['seo'];
$errors = [];

if (is_post()) {
    verify_csrf();
    $general = array_replace($general, [
        'site_name' => clean_text($_POST['site_name'] ?? '', 80),
        'domain' => clean_text($_POST['domain'] ?? '', 190),
        'tagline' => clean_text($_POST['tagline'] ?? '', 250),
        'description_en' => clean_text($_POST['description_en'] ?? '', 1200),
        'description_id' => clean_text($_POST['description_id'] ?? '', 1200),
        'email' => clean_text($_POST['email'] ?? '', 190),
        'phone' => clean_text($_POST['phone'] ?? '', 80),
        'location' => clean_text($_POST['location'] ?? '', 190),
        'linkedin' => clean_text($_POST['linkedin'] ?? '', 255),
        'instagram' => clean_text($_POST['instagram'] ?? '', 255),
    ]);
    $seo = array_replace($seo, [
        'title_en' => clean_text($_POST['seo_title_en'] ?? '', 180),
        'title_id' => clean_text($_POST['seo_title_id'] ?? '', 180),
        'description_en' => clean_text($_POST['seo_description_en'] ?? '', 1200),
        'description_id' => clean_text($_POST['seo_description_id'] ?? '', 1200),
        'keywords_en' => clean_text($_POST['seo_keywords_en'] ?? '', 1000),
        'keywords_id' => clean_text($_POST['seo_keywords_id'] ?? '', 1000),
        'og_image' => clean_text($_POST['og_image'] ?? '', 255),
    ]);

    if ($general['site_name'] === '') $errors[] = 'Site name is required.';
    if ($general['domain'] === '') $errors[] = 'Domain is required.';
    if ($general['email'] !== '' && !is_valid_email($general['email'])) $errors[] = 'Enter a valid contact email.';
    if ($seo['title_en'] === '' || $seo['title_id'] === '') $errors[] = 'SEO titles are required in both languages.';
    if ($seo['description_en'] === '' || $seo['description_id'] === '') $errors[] = 'SEO descriptions are required in both languages.';
    foreach (['linkedin', 'instagram'] as $socialField) {
        if ($general[$socialField] !== '' && !is_http_url($general[$socialField])) $errors[] = 'Social links must be valid http:// or https:// URLs.';
    }
    if ($seo['og_image'] !== '' && !is_safe_image_url($seo['og_image'])) $errors[] = 'Open Graph image must be an http(s) URL or a local path.';

    if ($errors === []) {
        try {
            $repository->saveSetting('general', $general);
            $repository->saveSetting('seo', $seo);
            flash('success', 'Settings and SEO information saved.');
            redirect('settings.php');
        } catch (Throwable $exception) {
            $errors[] = $exception->getMessage();
        }
    }
}

admin_header('Settings & SEO', 'settings', 'Manage your brand, contact details, and search appearance.');
?>
<?php if ($errors !== []): ?><div class="admin-alert admin-alert-error"><strong>Please check the form:</strong><ul><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<form method="post" action="settings.php" class="admin-form">
    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
    <div class="admin-form-toolbar"><div><h2>Website information</h2><p>These details appear in the footer, contact links, and structured data.</p></div><a class="admin-button admin-button-secondary" href="/" target="_blank" rel="noopener"><?= icon('external') ?>View live site</a></div>
    <section class="admin-panel admin-form-section">
        <div class="admin-panel-head"><div><h3>Brand & contact</h3><p>Use “infinitech” as the public brand name.</p></div><span class="admin-panel-icon"><?= icon('settings') ?></span></div>
        <div class="admin-form-grid admin-form-grid-2">
            <label class="admin-field"><span>Site name</span><input type="text" name="site_name" required maxlength="80" value="<?= e($general['site_name']) ?>"></label>
            <label class="admin-field"><span>Domain</span><input type="text" name="domain" required maxlength="190" value="<?= e($general['domain']) ?>" placeholder="infinitech.my.id"></label>
            <label class="admin-field admin-field-full"><span>Tagline</span><input type="text" name="tagline" maxlength="250" value="<?= e($general['tagline']) ?>"></label>
            <label class="admin-field"><span>Contact email</span><input type="email" name="email" maxlength="190" value="<?= e($general['email']) ?>"></label>
            <label class="admin-field"><span>Phone <small>optional</small></span><input type="text" name="phone" maxlength="80" value="<?= e($general['phone']) ?>"></label>
            <label class="admin-field admin-field-full"><span>Location</span><input type="text" name="location" maxlength="190" value="<?= e($general['location']) ?>"></label>
            <label class="admin-field"><span>LinkedIn URL <small>optional</small></span><input type="url" name="linkedin" maxlength="255" value="<?= e($general['linkedin']) ?>" placeholder="https://www.linkedin.com/company/..."></label>
            <label class="admin-field"><span>Instagram URL <small>optional</small></span><input type="url" name="instagram" maxlength="255" value="<?= e($general['instagram']) ?>" placeholder="https://www.instagram.com/..."></label>
        </div>
    </section>
    <section class="admin-panel admin-form-section">
        <div class="admin-panel-head"><div><h3>Bilingual descriptions</h3><p>English is the default language; Indonesian is the second option.</p></div><span class="admin-panel-icon"><?= icon('globe') ?></span></div>
        <div class="admin-form-grid admin-form-grid-2">
            <label class="admin-field"><span>English description</span><textarea name="description_en" rows="5" maxlength="1200"><?= e($general['description_en']) ?></textarea></label>
            <label class="admin-field"><span>Indonesian description</span><textarea name="description_id" rows="5" maxlength="1200"><?= e($general['description_id']) ?></textarea></label>
        </div>
    </section>
    <section class="admin-panel admin-form-section">
        <div class="admin-panel-head"><div><h3>SEO defaults</h3><p>Search titles, descriptions, keywords, and the social sharing image.</p></div><span class="admin-panel-icon"><?= icon('search') ?></span></div>
        <div class="admin-form-grid admin-form-grid-2">
            <label class="admin-field"><span>English SEO title</span><input type="text" name="seo_title_en" required maxlength="180" value="<?= e($seo['title_en']) ?>"></label>
            <label class="admin-field"><span>Indonesian SEO title</span><input type="text" name="seo_title_id" required maxlength="180" value="<?= e($seo['title_id']) ?>"></label>
            <label class="admin-field"><span>English meta description</span><textarea name="seo_description_en" rows="4" required maxlength="1200"><?= e($seo['description_en']) ?></textarea></label>
            <label class="admin-field"><span>Indonesian meta description</span><textarea name="seo_description_id" rows="4" required maxlength="1200"><?= e($seo['description_id']) ?></textarea></label>
            <label class="admin-field"><span>English keywords</span><textarea name="seo_keywords_en" rows="3" maxlength="1000"><?= e($seo['keywords_en']) ?></textarea><small>Separate keywords with commas.</small></label>
            <label class="admin-field"><span>Indonesian keywords</span><textarea name="seo_keywords_id" rows="3" maxlength="1000"><?= e($seo['keywords_id']) ?></textarea><small>Separate keywords with commas.</small></label>
            <label class="admin-field admin-field-full"><span>Open Graph image path or URL</span><input type="text" name="og_image" maxlength="255" value="<?= e($seo['og_image']) ?>" placeholder="/assets/images/og-image.png"><small>Use a JPG or PNG image for best social sharing compatibility.</small></label>
        </div>
    </section>
    <div class="admin-form-actions"><a class="admin-button admin-button-secondary" href="dashboard.php">Cancel</a><button class="admin-button admin-button-primary" type="submit"><?= icon('check') ?>Save settings</button></div>
</form>
<?php admin_footer(); ?>
