<?php
declare(strict_types=1);

require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/auth.php';

require_admin_login();

$search = trim($_GET['q'] ?? '');

if ($search !== '') {
    $like = '%' . $search . '%';
    $stmt = $pdo->prepare(
        'SELECT id, name, city, complaint, image, created_at
         FROM complaints
         WHERE name LIKE ? OR city LIKE ? OR complaint LIKE ?
         ORDER BY created_at DESC, id DESC'
    );
    $stmt->execute([$like, $like, $like]);
    $complaints = $stmt->fetchAll();
} else {
    $complaints = $pdo->query(
        'SELECT id, name, city, complaint, image, created_at FROM complaints ORDER BY created_at DESC, id DESC'
    )->fetchAll();
}

$pageTitle = 'Complaints';
$activePage = 'complaints';
require_once __DIR__ . '/partials/header.php';
?>

<section class="panel">
    <div class="page-head">
        <div>
            <h1>Public Complaints</h1>
            <p>Track citizen-reported issues with optional evidence images.</p>
        </div>
    </div>

    <form class="search-row" method="get" action="complaints.php" style="margin-top: 14px;">
        <input type="text" name="q" value="<?php echo e($search); ?>" placeholder="Search by name, city, or complaint...">
        <button class="btn btn-secondary" type="submit">Search</button>
        <?php if ($search !== ''): ?>
            <a class="btn btn-primary" href="complaints.php">Clear</a>
        <?php endif; ?>
    </form>
</section>

<section class="panel">
    <table>
        <thead>
        <tr>
            <th>Name</th>
            <th>City</th>
            <th>Complaint</th>
            <th>Image</th>
            <th>Submitted</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($complaints as $complaint): ?>
            <tr>
                <td><?php echo e((string) $complaint['name']); ?></td>
                <td><?php echo e((string) $complaint['city']); ?></td>
                <td><?php echo e((string) $complaint['complaint']); ?></td>
                <td>
                    <?php if (!empty($complaint['image'])): ?>
                        <a href="../<?php echo e((string) $complaint['image']); ?>" target="_blank" rel="noopener">
                            <img class="thumb" src="../<?php echo e((string) $complaint['image']); ?>" alt="Complaint image">
                        </a>
                    <?php else: ?>
                        <span class="muted">N/A</span>
                    <?php endif; ?>
                </td>
                <td><?php echo e(format_date((string) $complaint['created_at'])); ?></td>
            </tr>
        <?php endforeach; ?>
        <?php if ($complaints === []): ?>
            <tr>
                <td colspan="5">No complaints found.</td>
            </tr>
        <?php endif; ?>
        </tbody>
    </table>
</section>

<?php require_once __DIR__ . '/partials/footer.php'; ?>
