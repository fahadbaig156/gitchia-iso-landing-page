<?php
/**
 * Handles inquiry form submissions.
 * - Normal POST: validates, saves, redirects back (Post/Redirect/Get).
 * - AJAX POST (X-Requested-With: XMLHttpRequest): returns JSON.
 */

declare(strict_types=1);

require_once __DIR__ . '/config/config.php';

$isAjax = strtolower($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'xmlhttprequest';

function respond(bool $ok, string $message, array $errors = [], array $old = []): never
{
    global $isAjax;

    if ($isAjax) {
        header('Content-Type: application/json; charset=utf-8');
        http_response_code($ok ? 200 : 422);
        echo json_encode(['success' => $ok, 'message' => $message, 'errors' => $errors]);
        exit;
    }

    if ($ok) {
        flash('form_success', $message);
    } else {
        flash('form_errors', $errors ?: ['_general' => $message]);
        flash('form_old', $old);
    }
    redirect('index.php#inquiry');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('index.php');
}

// CSRF protection
if (!csrf_verify($_POST['csrf_token'] ?? null)) {
    respond(false, 'Your session has expired. Please refresh the page and try again.');
}

// Honeypot: bots fill hidden fields. Pretend success, store nothing.
if (!empty($_POST['website'])) {
    respond(true, 'Thank you! Your inquiry has been received.');
}

// Simple rate-limit: one submission per 30 seconds per session
if (isset($_SESSION['last_inquiry_at']) && time() - $_SESSION['last_inquiry_at'] < 30) {
    respond(false, 'Please wait a few seconds before submitting another inquiry.');
}

[$data, $errors] = validate_inquiry($_POST);

if ($errors) {
    respond(false, 'Please correct the highlighted fields.', $errors, $data);
}

try {
    $stmt = db()->prepare(
        'INSERT INTO inquiries
            (full_name, company_name, email, phone, city, iso_standard, service_type, employees, message, ip_address)
         VALUES
            (:full_name, :company_name, :email, :phone, :city, :iso_standard, :service_type, :employees, :message, :ip)'
    );
    $orNull = fn(string $v): ?string => $v !== '' ? $v : null;
    $stmt->execute([
        ':full_name'    => $data['full_name'],
        ':company_name' => $orNull($data['company_name']),
        ':email'        => $data['email'],
        ':phone'        => $orNull($data['phone']),
        ':city'         => $orNull($data['city']),
        ':iso_standard' => $orNull($data['iso_standard']),
        ':service_type' => $orNull($data['service_type']),
        ':employees'    => $orNull($data['employees']),
        ':message'      => $orNull($data['message']),
        ':ip'           => $_SERVER['REMOTE_ADDR'] ?? null,
    ]);
} catch (PDOException $e) {
    error_log('Inquiry insert failed: ' . $e->getMessage());
    respond(false, 'Something went wrong while saving your inquiry. Please try again later.', [], $data);
}

$_SESSION['last_inquiry_at'] = time();

respond(true, 'Thank you, ' . $data['full_name'] . '! Your inquiry has been received. Our team will contact you within 24 business hours.');
