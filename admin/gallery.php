<?php
declare(strict_types=1);

require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/auth.php';

require_admin_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        set_flash('admin_notice', 'Security verification failed. Please try again.', 'error');
        redirect('gallery.php');
    }

    $action = $_POST['action'] ?? 'add';

    if ($action === 'delete') {
        $id = (int) ($_POST['id'] ?? 0);
        if ($id <= 0) {
            set_flash('admin_notice', 'Invalid gallery item selected.', 'error');
            redirect('gallery.php');
        }

        $itemStmt = $pdo->prepare('SELECT image FROM gallery WHERE id = ? LIMIT 1');
        $itemStmt->execute([$id]);
        $item = $itemStmt->fetch();

        $deleteStmt = $pdo->prepare('DELETE FROM gallery WHERE id = ?');
        $deleteStmt->execute([$id]);

        if ($item && str_starts_with((string) $item['image'], 'uploads/gallery/')) {
            delete_uploaded_file((string) $item['image']);
        }

        set_flash('admin_notice', 'Gallery item deleted successfully.', 'success');
        redirect('gallery.php');
    }

    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $eventDate = trim($_POST['event_date'] ?? '');
    $errors = [];

    if ($title === '') {
        $errors[] = 'Title is required.';
    }
    if ($description === '') {
        $errors[] = 'Description is required.';
    }
    if ($location === '') {
        $errors[] = 'Location is required.';
    }
    if ($eventDate === '') {
        $errors[] = 'Event date is required.';
    }

    $imagePath = store_uploaded_image('image', 'uploads/gallery', $errors, true);

    if ($errors === []) {
        $stmt = $pdo->prepare(
            'INSERT INTO gallery (image, title, description, location, event_date) VALUES (?, ?, ?, ?, ?)'
        );
        $stmt->execute([$imagePath, $title, $description, $location, $eventDate]);
        set_flash('admin_notice', 'Gallery item added successfully.', 'success');
    } else {
        set_flash('admin_notice', implode(' ', $errors), 'error');
    }

    redirect('gallery.php');
}

$galleryItems = $pdo->query('SELECT * FROM gallery ORDER BY event_date DESC, id DESC')->fetchAll();

$pageTitle = 'Gallery';
$activePage = 'gallery';
require_once __DIR__ . '/partials/header.php';
?>

<section class="panel">
    <div class="page-head">
        <div>
            <h1>Manage Gallery</h1>
            <p>Add political meetings, events, and public engagement visuals.</p>
        </div>
    </div>

    <form method="post" action="gallery.php" enctype="multipart/form-data" class="form-grid">
        <input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">
        <input type="hidden" name="action" value="add">

        <label>
            Event Title
            <input type="text" name="title" required>
        </label>
        <label>
            Location
            <input type="text" name="location" required>
        </label>
        <label class="full">
            Description
            <textarea name="description" rows="3" required></textarea>
        </label>
        <label>
            Event Date
            <input type="date" name="event_date" required>
        </label>
        <label>
            Image
            <input type="file" name="image" accept="image/*" required>
        </label>

        <div class="full">
            <button class="btn btn-primary" type="submit">Add Gallery Item</button>
        </div>
    </form>
</section>

<section class="panel">
    <h2>Existing Gallery Items</h2>
    <div class="gallery-admin-grid">
        <?php foreach ($galleryItems as $item): ?>
            <article class="gallery-admin-card">
                <img src="../<?php echo e((string) $item['image']); ?>" alt="<?php echo e((string) $item['title']); ?>">
                <div class="gallery-admin-content">
                    <h3><?php echo e((string) $item['title']); ?></h3>
                    <p><?php echo e((string) $item['description']); ?></p>
                    <p><strong>📍</strong> <?php echo e((string) $item['location']); ?></p>
                    <p><strong>📅</strong> <?php echo e(format_date((string) $item['event_date'])); ?></p>
                    <form class="inline-form" method="post" action="gallery.php" onsubmit="return confirm('Delete this gallery item?');">
                        <input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?php echo e((string) $item['id']); ?>">
                        <button class="btn btn-danger" type="submit">Delete</button>
                    </form>
                </div>
            </article>
        <?php endforeach; ?>

        <?php if ($galleryItems === []): ?>
            <p class="muted">No gallery records yet.</p>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/partials/footer.php'; ?>
