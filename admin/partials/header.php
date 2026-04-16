<?php
declare(strict_types=1);

$pageTitle = $pageTitle ?? 'Admin Panel';
$activePage = $activePage ?? '';
$notice = get_flash('admin_notice');
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo e($pageTitle); ?> - Irfan Shah Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
<div class="admin-shell">
    <header class="admin-topbar">
        <div class="inner">
            <div>
                <div class="admin-brand">Irfan Shah Admin</div>
                <small>Signed in as <?php echo e(current_admin_username()); ?></small>
            </div>
            <nav class="admin-nav">
                <a class="<?php echo $activePage === 'dashboard' ? 'active' : ''; ?>" href="dashboard.php">Dashboard</a>
                <a class="<?php echo $activePage === 'gallery' ? 'active' : ''; ?>" href="gallery.php">Gallery</a>
                <a class="<?php echo $activePage === 'appointments' ? 'active' : ''; ?>" href="appointments.php">Appointments</a>
                <a class="<?php echo $activePage === 'complaints' ? 'active' : ''; ?>" href="complaints.php">Complaints</a>
                <a class="<?php echo $activePage === 'reviews' ? 'active' : ''; ?>" href="reviews.php">Reviews</a>
                <a class="<?php echo $activePage === 'settings' ? 'active' : ''; ?>" href="settings.php">Settings</a>
                <a href="logout.php">Logout</a>
            </nav>
        </div>
    </header>

    <main class="admin-main">
        <?php if ($notice): ?>
            <div class="notice notice-<?php echo e($notice['type']); ?>">
                <?php echo e($notice['message']); ?>
            </div>
        <?php endif; ?>
