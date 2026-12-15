<?php
/**
 * Admin authentication guard.
 * Include at the top of every protected admin page.
 */

declare(strict_types=1);

require_once __DIR__ . '/../../config/config.php';

function is_admin_logged_in(): bool
{
    return !empty($_SESSION['admin_id']);
}

function require_admin(): void
{
    if (!is_admin_logged_in()) {
        redirect('login.php');
    }

    // Inactivity timeout
    if (isset($_SESSION['admin_last_activity'])
        && time() - $_SESSION['admin_last_activity'] > ADMIN_SESSION_TIMEOUT) {
        admin_logout();
        session_start();
        flash('login_error', 'Your session expired due to inactivity. Please log in again.');
        redirect('login.php');
    }

    // Bind session to user agent to reduce hijacking risk
    if (($_SESSION['admin_ua'] ?? '') !== hash('sha256', $_SERVER['HTTP_USER_AGENT'] ?? '')) {
        admin_logout();
        redirect('login.php');
    }

    $_SESSION['admin_last_activity'] = time();
}

function admin_logout(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
}

/**
 * Only allow redirects back to local admin pages (prevents open redirects).
 */
function safe_return(string $url): string
{
    return preg_match('#^(index|view)\.php(\?[A-Za-z0-9_=&%+.\-]*)?$#', $url) ? $url : 'index.php';
}

require_admin();

// Prevent caching of admin pages
header('Cache-Control: no-store, no-cache, must-revalidate');
header('Pragma: no-cache');
header('X-Frame-Options: DENY');
