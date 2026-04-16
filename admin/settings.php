<?php
declare(strict_types=1);

require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/auth.php';

require_admin_login();

$defaultSettings = [
    'id' => 1,
    'main_image' => '',
    'main_quote' => 'Youth is the strength of our nation.',
    'about_text' => 'Irfan Shah works on youth empowerment, civic participation, and citizen-focused governance.',
    'phone' => '+92 300 0000000',
    'fax' => '+92 91 0000000',
    'office_address' => 'Office of Youth Affairs, Peshawar, Khyber Pakhtunkhwa, Pakistan',
    'map_embed_url' => 'https://www.google.com/maps?q=Pakistan&output=embed',
];

$settingsStmt = $pdo->query('SELECT * FROM settings WHERE id = 1 LIMIT 1');
$settings = $settingsStmt->fetch();
if (!$settings) {
    $insertStmt = $pdo->prepare(
        'INSERT INTO settings (id, main_image, main_quote, about_text, phone, fax, office_address, map_embed_url)
         VALUES (1, ?, ?, ?, ?, ?, ?, ?)'
    );
    $insertStmt->execute([
        $defaultSettings['main_image'],
        $defaultSettings['main_quote'],
        $defaultSettings['about_text'],
        $defaultSettings['phone'],
        $defaultSettings['fax'],
        $defaultSettings['office_address'],
        $defaultSettings['map_embed_url'],
    ]);
    $settings = $defaultSettings;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        set_flash('admin_notice', 'Security verification failed. Please try again.', 'error');
        redirect('settings.php');
    }

    $action = $_POST['action'] ?? 'update_settings';

    if ($action === 'replace_slides') {
        $errors = [];
        $newSlides = store_uploaded_images('hero_slides', 'uploads/hero-slides', $errors, true);

        if ($errors === [] && $newSlides !== []) {
            $existingSlides = $pdo->query('SELECT image FROM hero_slides')->fetchAll();

            $pdo->beginTransaction();
            try {
                $pdo->exec('DELETE FROM hero_slides');
                $insertSlide = $pdo->prepare('INSERT INTO hero_slides (image, display_order) VALUES (?, ?)');
                foreach ($newSlides as $index => $slideImage) {
                    $insertSlide->execute([$slideImage, $index + 1]);
                }
                $pdo->commit();
            } catch (Throwable $throwable) {
                $pdo->rollBack();
                foreach ($newSlides as $slideImage) {
                    delete_uploaded_file($slideImage);
                }
                set_flash('admin_notice', 'Slider update failed. Please try again.', 'error');
                redirect('settings.php');
            }

            foreach ($existingSlides as $slide) {
                if (!empty($slide['image']) && str_starts_with((string) $slide['image'], 'uploads/hero-slides/')) {
                    delete_uploaded_file((string) $slide['image']);
                }
            }

            set_flash('admin_notice', 'Hero slider images replaced successfully.', 'success');
        } else {
            foreach ($newSlides as $slideImage) {
                delete_uploaded_file($slideImage);
            }
            set_flash('admin_notice', implode(' ', $errors), 'error');
        }

        redirect('settings.php');
    }

    if ($action === 'delete_slide') {
        $slideId = (int) ($_POST['slide_id'] ?? 0);
        if ($slideId <= 0) {
            set_flash('admin_notice', 'Invalid slider image selected.', 'error');
            redirect('settings.php');
        }

        $slideStmt = $pdo->prepare('SELECT image FROM hero_slides WHERE id = ? LIMIT 1');
        $slideStmt->execute([$slideId]);
        $slide = $slideStmt->fetch();
        if (!$slide) {
            set_flash('admin_notice', 'Selected image not found.', 'error');
            redirect('settings.php');
        }

        $deleteSlideStmt = $pdo->prepare('DELETE FROM hero_slides WHERE id = ?');
        $deleteSlideStmt->execute([$slideId]);

        if (!empty($slide['image']) && str_starts_with((string) $slide['image'], 'uploads/hero-slides/')) {
            delete_uploaded_file((string) $slide['image']);
        }

        $remainingSlides = $pdo->query('SELECT id FROM hero_slides ORDER BY display_order ASC, id ASC')->fetchAll();
        $orderStmt = $pdo->prepare('UPDATE hero_slides SET display_order = ? WHERE id = ?');
        foreach ($remainingSlides as $index => $remainingSlide) {
            $orderStmt->execute([$index + 1, (int) $remainingSlide['id']]);
        }

        set_flash('admin_notice', 'Slider image deleted from database and storage.', 'success');
        redirect('settings.php');
    }

    $mainQuote = trim($_POST['main_quote'] ?? '');
    $aboutText = trim($_POST['about_text'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $fax = trim($_POST['fax'] ?? '');
    $officeAddress = trim($_POST['office_address'] ?? '');
    $mapEmbedUrl = trim($_POST['map_embed_url'] ?? '');
    $errors = [];

    if ($mainQuote === '') {
        $errors[] = 'Main quote is required.';
    }
    if ($aboutText === '') {
        $errors[] = 'About text is required.';
    }
    if ($phone === '') {
        $errors[] = 'Phone number is required.';
    }
    if ($officeAddress === '') {
        $errors[] = 'Office address is required.';
    }
    if ($mapEmbedUrl === '') {
        $errors[] = 'Map embed URL is required.';
    } elseif (!filter_var($mapEmbedUrl, FILTER_VALIDATE_URL)) {
        $errors[] = 'Map embed URL must be a valid URL.';
    }

    $newMainImage = null;
    if ($errors === []) {
        $newMainImage = store_uploaded_image('main_image', 'uploads/settings', $errors, false);
    }

    if ($errors === []) {
        if ($newMainImage) {
            $updateStmt = $pdo->prepare(
                'UPDATE settings
                 SET main_image = ?, main_quote = ?, about_text = ?, phone = ?, fax = ?, office_address = ?, map_embed_url = ?
                 WHERE id = 1'
            );
            $updateStmt->execute([$newMainImage, $mainQuote, $aboutText, $phone, $fax, $officeAddress, $mapEmbedUrl]);

            if (!empty($settings['main_image']) && str_starts_with((string) $settings['main_image'], 'uploads/settings/')) {
                delete_uploaded_file((string) $settings['main_image']);
            }
        } else {
            $updateStmt = $pdo->prepare(
                'UPDATE settings
                 SET main_quote = ?, about_text = ?, phone = ?, fax = ?, office_address = ?, map_embed_url = ?
                 WHERE id = 1'
            );
            $updateStmt->execute([$mainQuote, $aboutText, $phone, $fax, $officeAddress, $mapEmbedUrl]);
        }

        set_flash('admin_notice', 'Settings updated successfully.', 'success');
    } else {
        set_flash('admin_notice', implode(' ', $errors), 'error');
    }

    redirect('settings.php');
}

$settingsStmt = $pdo->query('SELECT * FROM settings WHERE id = 1 LIMIT 1');
$settings = $settingsStmt->fetch() ?: $defaultSettings;
$heroSlides = $pdo->query('SELECT id, image, display_order, created_at FROM hero_slides ORDER BY display_order ASC, id ASC')->fetchAll();

$pageTitle = 'Settings';
$activePage = 'settings';
require_once __DIR__ . '/partials/header.php';
?>

<section class="panel">
    <div class="page-head">
        <div>
            <h1>Website Settings</h1>
            <p>Update homepage content, contact details, and map information.</p>
        </div>
    </div>

    <form method="post" action="settings.php" enctype="multipart/form-data" class="form-grid">
        <input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">
        <input type="hidden" name="action" value="update_settings">

        <label class="full">
            Main Quote
            <input type="text" name="main_quote" value="<?php echo e((string) $settings['main_quote']); ?>" required>
        </label>

        <label class="full">
            About Text
            <textarea name="about_text" rows="5" required><?php echo e((string) $settings['about_text']); ?></textarea>
        </label>

        <label>
            Phone Number
            <input type="text" name="phone" value="<?php echo e((string) ($settings['phone'] ?? '')); ?>" required>
        </label>

        <label>
            Fax Number
            <input type="text" name="fax" value="<?php echo e((string) ($settings['fax'] ?? '')); ?>">
        </label>

        <label class="full">
            Office Address
            <textarea name="office_address" rows="3" required><?php echo e((string) ($settings['office_address'] ?? '')); ?></textarea>
        </label>

        <label class="full">
            Google Map Embed URL
            <input type="url" name="map_embed_url" value="<?php echo e((string) ($settings['map_embed_url'] ?? '')); ?>" required>
        </label>

        <label>
            Main Hero Image (optional fallback)
            <input type="file" name="main_image" accept="image/*">
        </label>

        <div>
            <?php if (!empty($settings['main_image'])): ?>
                <p class="muted">Current fallback image</p>
                <img class="thumb" style="width: 170px; height: 110px;" src="../<?php echo e((string) $settings['main_image']); ?>" alt="Current hero fallback image">
            <?php else: ?>
                <p class="muted">No fallback hero image uploaded yet.</p>
            <?php endif; ?>
        </div>

        <div class="full">
            <button class="btn btn-primary" type="submit">Save Settings</button>
        </div>
    </form>
</section>

<section class="panel">
    <div class="page-head">
        <div>
            <h2>Hero Slider Images</h2>
            <p>Upload new images to replace all old slides. Slider supports any number of images and auto-fits frame.</p>
        </div>
    </div>

    <form method="post" action="settings.php" enctype="multipart/form-data" class="form-grid" style="margin-top: 14px;">
        <input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">
        <input type="hidden" name="action" value="replace_slides">

        <label class="full">
            Upload Slider Images
            <input type="file" name="hero_slides[]" accept="image/*" multiple required>
        </label>

        <p class="muted full">
            Selecting new images will remove old slider images from both database and storage.
        </p>

        <div class="full">
            <button class="btn btn-secondary" type="submit">Replace Slider Images</button>
        </div>
    </form>

    <div class="gallery-admin-grid" style="margin-top: 16px;">
        <?php foreach ($heroSlides as $slide): ?>
            <article class="gallery-admin-card">
                <img src="../<?php echo e((string) $slide['image']); ?>" alt="Hero slide <?php echo e((string) $slide['id']); ?>">
                <div class="gallery-admin-content">
                    <p><strong>Slide #<?php echo e((string) $slide['display_order']); ?></strong></p>
                    <p class="muted"><?php echo e(format_date((string) $slide['created_at'])); ?></p>
                    <form class="inline-form" method="post" action="settings.php" onsubmit="return confirm('Delete this slider image from database and storage?');">
                        <input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">
                        <input type="hidden" name="action" value="delete_slide">
                        <input type="hidden" name="slide_id" value="<?php echo e((string) $slide['id']); ?>">
                        <button class="btn btn-danger" type="submit">Delete</button>
                    </form>
                </div>
            </article>
        <?php endforeach; ?>

        <?php if ($heroSlides === []): ?>
            <p class="muted">No slider images yet. Upload to activate homepage slider.</p>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/partials/footer.php'; ?>
