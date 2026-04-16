<?php
declare(strict_types=1);

require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/auth.php';

require_admin_login();

$counts = [
    'appointments' => (int) $pdo->query('SELECT COUNT(*) FROM appointments')->fetchColumn(),
    'complaints' => (int) $pdo->query('SELECT COUNT(*) FROM complaints')->fetchColumn(),
    'reviews' => (int) $pdo->query('SELECT COUNT(*) FROM reviews')->fetchColumn(),
    'gallery' => (int) $pdo->query('SELECT COUNT(*) FROM gallery')->fetchColumn(),
    'hero_slides' => (int) $pdo->query('SELECT COUNT(*) FROM hero_slides')->fetchColumn(),
];

$recentAppointments = $pdo->query(
    'SELECT id, name, phone, appointment_date, created_at FROM appointments ORDER BY created_at DESC, id DESC LIMIT 5'
)->fetchAll();

$recentComplaints = $pdo->query(
    'SELECT id, name, city, created_at FROM complaints ORDER BY created_at DESC, id DESC LIMIT 5'
)->fetchAll();

$pageTitle = 'Dashboard';
$activePage = 'dashboard';
require_once __DIR__ . '/partials/header.php';
?>

<section class="panel">
    <div class="page-head">
        <div>
            <h1>Dashboard Overview</h1>
            <p>Monitor public interactions and manage all portfolio sections.</p>
        </div>
        <a class="btn btn-secondary" href="../index.php" target="_blank" rel="noopener">View Public Website</a>
    </div>

    <div class="stats-grid">
        <article class="stat-card">
            <p>Total Appointments</p>
            <strong><?php echo e((string) $counts['appointments']); ?></strong>
        </article>
        <article class="stat-card">
            <p>Total Complaints</p>
            <strong><?php echo e((string) $counts['complaints']); ?></strong>
        </article>
        <article class="stat-card">
            <p>Total Reviews</p>
            <strong><?php echo e((string) $counts['reviews']); ?></strong>
        </article>
        <article class="stat-card">
            <p>Gallery Events</p>
            <strong><?php echo e((string) $counts['gallery']); ?></strong>
        </article>
        <article class="stat-card">
            <p>Hero Slides</p>
            <strong><?php echo e((string) $counts['hero_slides']); ?></strong>
        </article>
    </div>
</section>

<section class="split">
    <article class="panel">
        <h2>Recent Appointments</h2>
        <table>
            <thead>
            <tr>
                <th>Name</th>
                <th>Phone</th>
                <th>Date</th>
                <th>Submitted</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($recentAppointments as $appointment): ?>
                <tr>
                    <td><?php echo e((string) $appointment['name']); ?></td>
                    <td><?php echo e((string) $appointment['phone']); ?></td>
                    <td><?php echo e(format_date((string) $appointment['appointment_date'])); ?></td>
                    <td><?php echo e(format_date((string) $appointment['created_at'])); ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if ($recentAppointments === []): ?>
                <tr>
                    <td colspan="4">No appointments submitted yet.</td>
                </tr>
            <?php endif; ?>
            </tbody>
        </table>
    </article>

    <article class="panel">
        <h2>Recent Complaints</h2>
        <table>
            <thead>
            <tr>
                <th>Name</th>
                <th>City</th>
                <th>Submitted</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($recentComplaints as $complaint): ?>
                <tr>
                    <td><?php echo e((string) $complaint['name']); ?></td>
                    <td><?php echo e((string) $complaint['city']); ?></td>
                    <td><?php echo e(format_date((string) $complaint['created_at'])); ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if ($recentComplaints === []): ?>
                <tr>
                    <td colspan="3">No complaints submitted yet.</td>
                </tr>
            <?php endif; ?>
            </tbody>
        </table>
    </article>
</section>

<?php require_once __DIR__ . '/partials/footer.php'; ?>
