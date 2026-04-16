<?php
declare(strict_types=1);

require_once __DIR__ . '/helpers.php';

function is_admin_logged_in(): bool
{
    return !empty($_SESSION['admin_user_id']);
}

function require_admin_login(): void
{
    if (!is_admin_logged_in()) {
        set_flash('admin_notice', 'Please login to access the admin panel.', 'warning');
        redirect('login.php');
    }
}

function current_admin_username(): string
{
    return $_SESSION['admin_username'] ?? 'Admin';
}
