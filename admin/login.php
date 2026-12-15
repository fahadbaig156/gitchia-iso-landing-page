<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/config.php';

if (!empty($_SESSION['admin_id'])) {
    redirect('index.php');
}

// No admin yet? Send to first-time setup.
$adminCount = (int) db()->query('SELECT COUNT(*) FROM admins')->fetchColumn();
if ($adminCount === 0) {
    redirect('setup.php');
}

$error    = flash('login_error');
$notice   = flash('login_notice');
$username = '';

$lockedUntil = $_SESSION['login_locked_until'] ?? 0;
$isLocked    = $lockedUntil > time();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    if (!csrf_verify($_POST['csrf_token'] ?? null)) {
        $error = 'Invalid request. Please refresh the page and try again.';
    } elseif ($isLocked) {
        $error = 'Too many failed attempts. Please try again in ' . ceil(($lockedUntil - time()) / 60) . ' minute(s).';
    } elseif ($username === '' || $password === '') {
        $error = 'Please enter your username and password.';
    } else {
        $stmt = db()->prepare('SELECT id, name, username, password_hash FROM admins WHERE username = :u1 OR email = :u2 LIMIT 1');
        $stmt->execute([':u1' => $username, ':u2' => $username]);
        $admin = $stmt->fetch();

        if ($admin && password_verify($password, $admin['password_hash'])) {
            // Success
            session_regenerate_id(true);
            unset($_SESSION['login_attempts'], $_SESSION['login_locked_until']);

            $_SESSION['admin_id']            = (int) $admin['id'];
            $_SESSION['admin_name']          = $admin['name'];
            $_SESSION['admin_last_activity'] = time();
            $_SESSION['admin_ua']            = hash('sha256', $_SERVER['HTTP_USER_AGENT'] ?? '');
            $_SESSION['csrf_token']          = bin2hex(random_bytes(32));

            if (password_needs_rehash($admin['password_hash'], PASSWORD_DEFAULT)) {
                db()->prepare('UPDATE admins SET password_hash = ? WHERE id = ?')
                    ->execute([password_hash($password, PASSWORD_DEFAULT), $admin['id']]);
            }
            db()->prepare('UPDATE admins SET last_login_at = NOW() WHERE id = ?')->execute([$admin['id']]);

            redirect('index.php');
        }

        $_SESSION['login_attempts'] = ($_SESSION['login_attempts'] ?? 0) + 1;
        if ($_SESSION['login_attempts'] >= LOGIN_MAX_ATTEMPTS) {
            $_SESSION['login_locked_until'] = time() + LOGIN_LOCKOUT_SECONDS;
            $_SESSION['login_attempts']     = 0;
            $error = 'Too many failed attempts. Login is locked for ' . (LOGIN_LOCKOUT_SECONDS / 60) . ' minutes.';
        } else {
            $error = 'Invalid username or password.';
        }
        usleep(400000); // slow down brute-force attempts
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Admin Login | <?= e(APP_SHORT) ?></title>
    <link rel="icon" href="../assets/img/favicon.svg" type="image/svg+xml">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="assets/admin.css">
</head>
<body class="auth-page">
    <div class="auth-card">
        <div class="auth-brand">
            <img src="../assets/img/logo.png" alt="Gitchia Institute of Global Certification" class="brand-logo" width="400" height="126">
            <div>
                <small>Admin Panel</small>
            </div>
        </div>
        <h1>Welcome back</h1>
        <p class="auth-sub">Sign in to manage customer inquiries.</p>

        <?php if ($notice): ?>
            <div class="alert alert-success"><i class="fa-solid fa-circle-check"></i> <?= e($notice) ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert alert-error"><i class="fa-solid fa-circle-exclamation"></i> <?= e($error) ?></div>
        <?php endif; ?>

        <form method="POST" autocomplete="off" novalidate>
            <?= csrf_field() ?>
            <label class="form-label" for="username">Username or Email</label>
            <div class="input-icon">
                <i class="fa-solid fa-user"></i>
                <input type="text" id="username" name="username" value="<?= e($username) ?>" required autofocus>
            </div>

            <label class="form-label" for="password">Password</label>
            <div class="input-icon">
                <i class="fa-solid fa-lock"></i>
                <input type="password" id="password" name="password" required>
                <button type="button" class="pw-toggle" aria-label="Show password" onclick="const p=document.getElementById('password');p.type=p.type==='password'?'text':'password';this.firstElementChild.classList.toggle('fa-eye-slash');">
                    <i class="fa-solid fa-eye"></i>
                </button>
            </div>

            <button type="submit" class="btn btn-primary btn-block"<?= $isLocked ? ' disabled' : '' ?>>
                <i class="fa-solid fa-right-to-bracket"></i> Sign In
            </button>
        </form>
        <a href="../index.php" class="auth-back"><i class="fa-solid fa-arrow-left"></i> Back to website</a>
    </div>
</body>
</html>
