<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';

// Logout must be a POST with a valid CSRF token
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_verify($_POST['csrf_token'] ?? null)) {
    redirect('index.php');
}

admin_logout();
session_start();
flash('login_notice', 'You have been logged out successfully.');
redirect('login.php');
