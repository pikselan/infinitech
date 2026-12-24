<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/layout.php';

$admin = require_admin();
$repository = new ContentRepository();
$errors = [];

if (is_post()) {
    verify_csrf();
    $action = (string) ($_POST['action'] ?? 'upload');

    if ($action === 'delete') {
        $id = (int) ($_POST['id'] ?? 0);
        try {
            $filename = $repository->deleteMedia($id);
            if ($filename && basename($filename) === $filename) {
                $path = UPLOAD_DIR . '/' . $filename;
                if (is_file($path)) unlink($path);
            }
            flash('success', 'Media item deleted.');
        } catch (Throwable $exception) {
            flash('error', $exception->getMessage());
        }
        redirect('media.php');
    }

    if ($action === 'update_alt') {
        $id = (int) ($_POST['id'] ?? 0);
        $name = clean_text($_POST['name'] ?? '', 190);
        $altEn = clean_text($_POST['alt_en'] ?? '', 255);
        $altId = clean_text($_POST['alt_id'] ?? '', 255);
        if ($name === '') $errors[] = 'Media name is required.';
        try {
            if ($errors === []) {
                $repository->updateMedia($id, ['name' => $name, 'alt_en' => $altEn, 'alt_id' => $altId]);
                flash('success', 'Media details updated.');
                redirect('media.php');
            }
        } catch (Throwable $exception) {
            $errors[] = $exception->getMessage();
        }
    }

    if ($action === 'upload') {
        $file = $_FILES['file'] ?? null;
        if (!is_array($file) || ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            $errors[] = 'Choose an image to upload.';
        } elseif ((int) $file['size'] > MAX_UPLOAD_SIZE) {
            $errors[] = 'Images must be smaller than 5 MB.';
        } else {
            $temporaryPath = (string) $file['tmp_name'];
            $mime = (new finfo(FILEINFO_MIME_TYPE))->file($temporaryPath);
            $extensions = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif'];
            if (!isset($extensions[$mime]) || getimagesize($temporaryPath) === false) {
                $errors[] = 'Use a valid JPG, PNG, WebP, or GIF image.';
            } else {
                $filename = 'media_' . bin2hex(random_bytes(16)) . '.' . $extensions[$mime];
                $destination = UPLOAD_DIR . '/' . $filename;
                if (!is_dir(UPLOAD_DIR)) mkdir(UPLOAD_DIR, 0755, true);
                if (!move_uploaded_file($temporaryPath, $destination)) {
                    $errors[] = 'The image could not be saved. Check folder permissions.';
                } else {
                    $originalName = clean_text(basename((string) $file['name']), 255);
                    $name = clean_text(pathinfo($originalName, PATHINFO_FILENAME), 190);
                    try {
                        $repository->addMedia([
                            'name' => $name !== '' ? $name : 'Untitled image',
                            'filename' => $filename,
                            'original_name' => $originalName,
                            'mime_type' => $mime,
                            'size' => (int) $file['size'],
                            'alt_en' => clean_text($_POST['alt_en'] ?? '', 255),
                            'alt_id' => clean_text($_POST['alt_id'] ?? '', 255),
                        ]);
                        flash('success', 'Image uploaded to the media library.');
                        redirect('media.php');
                    } catch (Throwable $exception) {
                        if (is_file($destination)) unlink($destination);
                        $errors[] = $exception->getMessage();
                    }
                }
            }
        }
    }
}

$mediaItems = $repository->allMedia();
$formatSize = static function (int $bytes): string {
    if ($bytes >= 1048576) return round($bytes / 1048576, 1) . ' MB';
    return max(1, round($bytes / 1024)) . ' KB';
};

admin_header('Media library', 'media', 'Upload images and keep accessible alt text in both languages.');
?>
<?php if ($errors !== []): ?><div class="admin-alert admin-alert-error"><strong>Media update needs attention:</strong><ul><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<div class="admin-media-layout">
    <section class="admin-panel admin-upload-panel">
        <div class="admin-panel-head"><div><h3>Upload a new image</h3><p>JPG, PNG, WebP, or GIF · maximum 5 MB</p></div><span class="admin-panel-icon"><?= icon('upload') ?></span></div>
        <form method="post" action="media.php" enctype="multipart/form-data" class="admin-form">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="upload">
            <label class="admin-upload-dropzone" for="media-file"><?= icon('image') ?><strong>Choose an image</strong><span>or drag it into this area</span><input id="media-file" type="file" name="file" accept="image/jpeg,image/png,image/webp,image/gif" required></label>
            <div class="admin-form-grid admin-form-grid-2"><label class="admin-field"><span>English alt text</span><input type="text" name="alt_en" maxlength="255" placeholder="Describe the image in English"></label><label class="admin-field"><span>Indonesian alt text</span><input type="text" name="alt_id" maxlength="255" placeholder="Deskripsikan gambar dalam bahasa Indonesia"></label></div>
            <button class="admin-button admin-button-primary admin-upload-submit" type="submit"><?= icon('upload') ?>Upload image</button>
        </form>
        <p class="admin-media-note"><?= icon('sparkles') ?>The homepage also uses bundled SVG illustrations and icons for a crisp, dynamic look.</p>
    </section>
    <section class="admin-panel admin-media-library-panel">
        <div class="admin-panel-head"><div><h3>Library <span class="admin-count"><?= count($mediaItems) ?></span></h3><p>Select an uploaded image when editing a portfolio project.</p></div></div>
        <?php if ($mediaItems === []): ?><div class="admin-empty"><span><?= icon('image') ?></span><h4>No uploaded images yet</h4><p>Your first upload will appear here.</p></div><?php else: ?><div class="admin-media-grid">
            <?php foreach ($mediaItems as $media): ?><article class="admin-media-card"><div class="admin-media-preview"><img src="<?= e(UPLOAD_URL . '/' . $media['filename']) ?>" alt="<?= e($media['alt_en'] ?: $media['name']) ?>" loading="lazy"><form method="post" action="media.php" data-confirm="Delete this media item? Projects using it may need a new image."><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= e($media['id']) ?>"><button type="submit" title="Delete image" aria-label="Delete <?= e($media['name']) ?>"><?= icon('trash') ?></button></form></div><div class="admin-media-info"><strong><?= e($media['name']) ?></strong><span><?= e($formatSize((int) $media['size'])) ?> · <?= e(strtoupper(pathinfo($media['filename'], PATHINFO_EXTENSION))) ?></span><details><summary>Edit details <?= icon('chevron-down') ?></summary><form method="post" action="media.php" class="admin-media-edit-form"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="update_alt"><input type="hidden" name="id" value="<?= e($media['id']) ?>"><label class="admin-field"><span>Name</span><input type="text" name="name" required maxlength="190" value="<?= e($media['name']) ?>"></label><label class="admin-field"><span>English alt text</span><input type="text" name="alt_en" maxlength="255" value="<?= e($media['alt_en']) ?>"></label><label class="admin-field"><span>Indonesian alt text</span><input type="text" name="alt_id" maxlength="255" value="<?= e($media['alt_id']) ?>"></label><button class="admin-button admin-button-small admin-button-primary" type="submit"><?= icon('check') ?>Save details</button></form></details></div></article><?php endforeach; ?>
        </div><?php endif; ?>
    </section>
</div>
<?php admin_footer(); ?>
