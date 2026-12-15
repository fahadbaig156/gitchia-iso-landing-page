<?php
/**
 * First-time setup: creates the initial admin account.
 * Only works while the `admins` table is empty – afterwards it redirects to login.
 */

declare(strict_types=1);

require_once __DIR__ . '/../config/config.php';

$adminCount = (int) db()->query('SELECT COUNT(*) FROM admins')->fetchColumn();
if ($adminCount > 0) {
    redirect('login.php');
}

$errors = [];
$data   = ['name' => '', 'username' => '', 'email' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data['name']     = trim((string) ($_POST['name'] ?? ''));
    $data['username'] = trim((string) ($_POST['username'] ?? ''));
    $data['email']    = trim((string) ($_POST['email'] ?? ''));
    $password         = (string) ($_POST['password'] ?? '');
    $confirm          = (string) ($_POST['password_confirm'] ?? '');

    if (!csrf_verify($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Invalid request. Please refresh and try again.';
    }
    if (mb_strlen($data['name']) < 3) {
        $errors[] = 'Name must be at least 3 characters.';
    }
    if (!preg_match('/^[A-Za-z0-9_.]{4,50}$/', $data['username'])) {
        $errors[] = 'Username must be 4–50 characters (letters, numbers, dot, underscore).';
    }
    if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }
    if (strlen($password) < 8 || !preg_match('/[A-Z]/', $password) || !preg_match('/[a-z]/', $password)
        || !preg_match('/[0-9]/', $password)) {
        $errors[] = 'Password must be at least 8 characters and include upper-case, lower-case letters and a number.';
    }
    if ($password !== $confirm) {
        $errors[] = 'Passwords do not match.';
    }

    if (!$errors) {
        $stmt = db()->prepare('INSERT INTO admins (name, username, email, password_hash) VALUES (?, ?, ?, ?)');
        $stmt->execute([$data['name'], $data['username'], $data['email'], password_hash($password, PASSWORD_DEFAULT)]);
        flash('login_notice', 'Admin account created. Please sign in.');
        redirect('login.php');
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Admin Setup | <?= e(APP_SHORT) ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="assets/admin.css">
</head>
<body class="auth-page">
    <div class="auth-card">
        <div class="auth-brand">
            <img src="../assets/img/logo.png" alt="Gitchia Institute of Global Certification" class="brand-logo" width="400" height="126">
            <div><small>First-time Setup</small></div>
        </div>
        <h1>Create Admin Account</h1>
        <p class="auth-sub">No admin exists yet. Create the first administrator account.</p>

        <?php if ($errors): ?>
            <div class="alert alert-error">
                <?php foreach ($errors as $er): ?><div><i class="fa-solid fa-circle-exclamation"></i> <?= e($er) ?></div><?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="POST" novalidate>
            <?= csrf_field() ?>
            <label class="form-label">Full Name</label>
            <div class="input-icon"><i class="fa-solid fa-id-card"></i><input type="text" name="name" value="<?= e($data['name']) ?>" required></div>
            <label class="form-label">Username</label>
            <div class="input-icon"><i class="fa-solid fa-user"></i><input type="text" name="username" value="<?= e($data['username']) ?>" required></div>
            <label class="form-label">Email</label>
            <div class="input-icon"><i class="fa-solid fa-envelope"></i><input type="email" name="email" value="<?= e($data['email']) ?>" required></div>
            <label class="form-label">Password</label>
            <div class="input-icon"><i class="fa-solid fa-lock"></i><input type="password" name="password" required></div>
            <label class="form-label">Confirm Password</label>
            <div class="input-icon"><i class="fa-solid fa-lock"></i><input type="password" name="password_confirm" required></div>
            <button type="submit" class="btn btn-primary btn-block"><i class="fa-solid fa-user-shield"></i> Create Admin</button>
        </form>
    </div>
</body>
</html>
