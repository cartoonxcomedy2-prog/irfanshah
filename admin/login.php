<?php
declare(strict_types=1);

require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/auth.php';

if (is_admin_logged_in()) {
    redirect('dashboard.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        set_flash('admin_notice', 'Security verification failed. Please try again.', 'error');
        redirect('login.php');
    }

    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($username === '' || $password === '') {
        set_flash('admin_notice', 'Username and password are required.', 'error');
        redirect('login.php');
    }

    $stmt = $pdo->prepare('SELECT id, username, password FROM users WHERE username = ? LIMIT 1');
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, (string) $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['admin_user_id'] = (int) $user['id'];
        $_SESSION['admin_username'] = (string) $user['username'];
        set_flash('admin_notice', 'Welcome back, ' . (string) $user['username'] . '.', 'success');
        redirect('dashboard.php');
    }

    set_flash('admin_notice', 'Invalid login credentials.', 'error');
    redirect('login.php');
}

$notice = get_flash('admin_notice');
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login - Irfan Shah</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
<div class="login-wrap">
    <div class="panel login-card">
        <?php if ($notice): ?>
            <div class="notice notice-<?php echo e($notice['type']); ?>">
                <?php echo e($notice['message']); ?>
            </div>
        <?php endif; ?>
        <h1>Admin Login</h1>
        <p class="muted">Use your credentials to access dashboard controls.</p>
        <form method="post" action="login.php">
            <input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">
            <label>
                Username
                <input type="text" name="username" required>
            </label>
            <label>
                Password
                <input type="password" name="password" required>
            </label>
            <button class="btn btn-primary" style="margin-top: 10px;" type="submit">Login</button>
        </form>
        <p class="muted" style="margin-top: 16px;">Back to public site: <a href="../index.php">Open Website</a></p>
    </div>
</div>
</body>
</html>
