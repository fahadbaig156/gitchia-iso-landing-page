<?php
/**
 * Application configuration.
 * Update the database credentials below to match your MySQL server.
 */

declare(strict_types=1);

// ---- Database ----
define('DB_HOST', 'localhost');
define('DB_PORT', '3306');
define('DB_NAME', 'gitchia_iso');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// ---- Application ----
define('APP_NAME', 'Gitchia Institute of Global Certification');
define('APP_SHORT', 'Gitchia Institute');
define('APP_DEBUG', false);              // true only during development
define('ADMIN_SESSION_TIMEOUT', 1800);   // seconds of inactivity before auto logout
define('LOGIN_MAX_ATTEMPTS', 5);
define('LOGIN_LOCKOUT_SECONDS', 300);

// ---- Contact details (shown on landing page) ----
define('CONTACT_ADDRESS', '43-L Abdul Haque Road, Johar Town, Lahore, Pakistan');
define('CONTACT_PHONE', '042-35445641');            // office line, as on gitchia.com
define('CONTACT_PHONE_ALT', '+92 305-4441670');     // mobile / WhatsApp, as on gitchia.com
define('CONTACT_EMAIL', 'info@gitchia.com');
define('CONTACT_HOURS', 'Mon – Sat: 10:00 AM – 6:00 PM');
define('WHATSAPP_NUMBER', '923054441670');         // wa.me format of the mobile number

// ---- Errors ----
error_reporting(E_ALL);
ini_set('display_errors', APP_DEBUG ? '1' : '0');
date_default_timezone_set('Asia/Karachi');

// ---- Secure session ----
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'secure'   => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_name('GITCHIASESSID');
    session_start();
}

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';
