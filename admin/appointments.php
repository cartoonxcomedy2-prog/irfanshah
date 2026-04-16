<?php
declare(strict_types=1);

require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/auth.php';

require_admin_login();

$appointments = $pdo->query(
    'SELECT id, name, phone, email, appointment_date, message, created_at FROM appointments ORDER BY created_at DESC, id DESC'
)->fetchAll();

$pageTitle = 'Appointments';
$activePage = 'appointments';
require_once __DIR__ . '/partials/header.php';
?>

<section class="panel">
    <div class="page-head">
        <div>
            <h1>Appointment Requests</h1>
            <p>View all appointment submissions from the public website.</p>
        </div>
    </div>

    <table>
        <thead>
        <tr>
            <th>Name</th>
            <th>Phone</th>
            <th>Email</th>
            <th>Date</th>
            <th>Message</th>
            <th>Submitted</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($appointments as $appointment): ?>
            <tr>
                <td><?php echo e((string) $appointment['name']); ?></td>
                <td><?php echo e((string) $appointment['phone']); ?></td>
                <td><?php echo e((string) $appointment['email']); ?></td>
                <td><?php echo e(format_date((string) $appointment['appointment_date'])); ?></td>
                <td><?php echo e((string) $appointment['message']); ?></td>
                <td><?php echo e(format_date((string) $appointment['created_at'])); ?></td>
            </tr>
        <?php endforeach; ?>
        <?php if ($appointments === []): ?>
            <tr>
                <td colspan="6">No appointment requests found.</td>
            </tr>
        <?php endif; ?>
        </tbody>
    </table>
</section>

<?php require_once __DIR__ . '/partials/footer.php'; ?>
