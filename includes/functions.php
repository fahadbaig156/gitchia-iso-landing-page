<?php
/**
 * Shared helper functions.
 */

declare(strict_types=1);

/** Escape output for HTML. */
function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function redirect(string $url): never
{
    header('Location: ' . $url);
    exit;
}

/* ---------------- CSRF ---------------- */

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function csrf_verify(?string $token): bool
{
    return is_string($token) && !empty($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $token);
}

/* ---------------- Flash messages ---------------- */

function flash(string $key, $value = null)
{
    if ($value !== null) {
        $_SESSION['flash'][$key] = $value;
        return null;
    }
    $data = $_SESSION['flash'][$key] ?? null;
    unset($_SESSION['flash'][$key]);
    return $data;
}

/* ---------------- Inquiry options ---------------- */

const INQUIRY_STATUSES = ['New', 'Contacted', 'Converted'];

const ISO_OPTIONS = [
    'ISO 9001'  => 'ISO 9001:2015 – Quality Management',
    'ISO 14001' => 'ISO 14001:2015 – Environmental Management',
    'ISO 45001' => 'ISO 45001:2018 – Occupational Health & Safety',
    'ISO 22000' => 'ISO 22000:2018 – Food Safety Management',
    'ISO 27001' => 'ISO/IEC 27001:2022 – Information Security',
    'Other'     => 'Other / Not sure yet',
];

const SERVICE_OPTIONS = ['Certification', 'Training', 'Inspection', 'Consulting', 'Auditing', 'Global Assurance'];

const EMPLOYEE_OPTIONS = ['1-10', '11-50', '51-200', '201-500', '500+'];

/* ---------------- Validation ---------------- */

/**
 * Validate & normalise inquiry input.
 * @return array{0: array<string,string>, 1: array<string,string>} [cleanData, errors]
 */
function validate_inquiry(array $input): array
{
    $data = [
        'full_name'    => trim((string) ($input['full_name'] ?? '')),
        'company_name' => trim((string) ($input['company_name'] ?? '')),
        'email'        => trim((string) ($input['email'] ?? '')),
        'phone'        => trim((string) ($input['phone'] ?? '')),
        'city'         => trim((string) ($input['city'] ?? '')),
        'iso_standard' => trim((string) ($input['iso_standard'] ?? '')),
        'service_type' => trim((string) ($input['service_type'] ?? '')),
        'employees'    => trim((string) ($input['employees'] ?? '')),
        'message'      => trim((string) ($input['message'] ?? '')),
    ];
    $errors = [];

    $len = static fn(string $s): int => mb_strlen($s, 'UTF-8');

    if ($data['full_name'] === '') {
        $errors['full_name'] = 'Full name is required.';
    } elseif ($len($data['full_name']) < 3 || $len($data['full_name']) > 100) {
        $errors['full_name'] = 'Name must be between 3 and 100 characters.';
    } elseif (!preg_match("/^[\p{L}\s.'-]+$/u", $data['full_name'])) {
        $errors['full_name'] = 'Name may only contain letters, spaces, dots, apostrophes and hyphens.';
    }

    // Landing-page form collects name, email & message; other fields are optional.
    if ($len($data['company_name']) > 150) {
        $errors['company_name'] = 'Company name must not exceed 150 characters.';
    }

    if ($data['email'] === '') {
        $errors['email'] = 'Email address is required.';
    } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL) || $len($data['email']) > 150) {
        $errors['email'] = 'Please enter a valid email address.';
    }

    if ($data['phone'] === '') {
        $errors['phone'] = 'Phone number is required.';
    } elseif (!preg_match('/^\+?[0-9\s\-()]{7,20}$/', $data['phone'])) {
        $errors['phone'] = 'Please enter a valid phone number (7–20 digits).';
    }

    if ($len($data['city']) > 100) {
        $errors['city'] = 'City / country must not exceed 100 characters.';
    }

    if ($data['iso_standard'] !== '' && !array_key_exists($data['iso_standard'], ISO_OPTIONS)) {
        $errors['iso_standard'] = 'Please select an ISO standard.';
    }

    if ($data['service_type'] !== '' && !in_array($data['service_type'], SERVICE_OPTIONS, true)) {
        $errors['service_type'] = 'Please select a service.';
    }

    if ($data['employees'] !== '' && !in_array($data['employees'], EMPLOYEE_OPTIONS, true)) {
        $errors['employees'] = 'Please select a valid company size.';
    }

    if ($data['message'] === '') {
        $errors['message'] = 'Message is required.';
    } elseif ($len($data['message']) < 10) {
        $errors['message'] = 'Please write at least 10 characters.';
    } elseif ($len($data['message']) > 2000) {
        $errors['message'] = 'Message must not exceed 2000 characters.';
    }

    return [$data, $errors];
}

function status_badge_class(string $status): string
{
    return match ($status) {
        'Contacted' => 'badge-contacted',
        'Converted' => 'badge-converted',
        default     => 'badge-new',
    };
}
