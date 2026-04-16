<?php
declare(strict_types=1);

require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/auth.php';

require_admin_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        set_flash('admin_notice', 'Security verification failed. Please try again.', 'error');
        redirect('reviews.php');
    }

    $action = $_POST['action'] ?? '';
    if ($action === 'delete') {
        $id = (int) ($_POST['id'] ?? 0);
        if ($id > 0) {
            $deleteStmt = $pdo->prepare('DELETE FROM reviews WHERE id = ?');
            $deleteStmt->execute([$id]);
            set_flash('admin_notice', 'Review deleted successfully.', 'success');
        } else {
            set_flash('admin_notice', 'Invalid review selected.', 'error');
        }
    }

    redirect('reviews.php');
}

$reviews = $pdo->query(
    'SELECT id, name, rating, comment, created_at FROM reviews ORDER BY created_at DESC, id DESC'
)->fetchAll();

$pageTitle = 'Reviews';
$activePage = 'reviews';
require_once __DIR__ . '/partials/header.php';
?>

<section class="panel">
    <div class="page-head">
        <div>
            <h1>Manage Reviews</h1>
            <p>Moderate submitted reviews and remove spam comments.</p>
        </div>
    </div>

    <table>
        <thead>
        <tr>
            <th>Name</th>
            <th>Rating</th>
            <th>Comment</th>
            <th>Submitted</th>
            <th>Action</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($reviews as $review): ?>
            <tr>
                <td><?php echo e((string) $review['name']); ?></td>
                <td><?php echo e(render_stars((int) $review['rating'])); ?></td>
                <td><?php echo e((string) $review['comment']); ?></td>
                <td><?php echo e(format_date((string) $review['created_at'])); ?></td>
                <td>
                    <form method="post" action="reviews.php" class="inline-form" onsubmit="return confirm('Delete this review?');">
                        <input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?php echo e((string) $review['id']); ?>">
                        <button class="btn btn-danger" type="submit">Delete</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if ($reviews === []): ?>
            <tr>
                <td colspan="5">No reviews submitted yet.</td>
            </tr>
        <?php endif; ?>
        </tbody>
    </table>
</section>

<?php require_once __DIR__ . '/partials/footer.php'; ?>
