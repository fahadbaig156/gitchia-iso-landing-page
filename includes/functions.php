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

/**
 * Phone countries: ISO code => [name, dial code, min digits, max digits].
 * Digits = national number without the leading 0 trunk prefix.
 */
const PHONE_COUNTRIES = [
    'PK' => ['Pakistan', '92', 10, 10],
    'AF' => ['Afghanistan', '93', 9, 9],
    'AU' => ['Australia', '61', 9, 9],
    'BH' => ['Bahrain', '973', 8, 8],
    'BD' => ['Bangladesh', '880', 10, 10],
    'BE' => ['Belgium', '32', 8, 9],
    'BR' => ['Brazil', '55', 10, 11],
    'CA' => ['Canada', '1', 10, 10],
    'CN' => ['China', '86', 11, 11],
    'DK' => ['Denmark', '45', 8, 8],
    'EG' => ['Egypt', '20', 10, 10],
    'ET' => ['Ethiopia', '251', 9, 9],
    'FR' => ['France', '33', 9, 9],
    'DE' => ['Germany', '49', 10, 11],
    'GH' => ['Ghana', '233', 9, 9],
    'GR' => ['Greece', '30', 10, 10],
    'HK' => ['Hong Kong', '852', 8, 8],
    'IN' => ['India', '91', 10, 10],
    'ID' => ['Indonesia', '62', 9, 12],
    'IR' => ['Iran', '98', 10, 10],
    'IQ' => ['Iraq', '964', 10, 10],
    'IE' => ['Ireland', '353', 9, 9],
    'IT' => ['Italy', '39', 9, 10],
    'JP' => ['Japan', '81', 10, 10],
    'JO' => ['Jordan', '962', 9, 9],
    'KE' => ['Kenya', '254', 9, 9],
    'KW' => ['Kuwait', '965', 8, 8],
    'MY' => ['Malaysia', '60', 9, 10],
    'MV' => ['Maldives', '960', 7, 7],
    'MX' => ['Mexico', '52', 10, 10],
    'MA' => ['Morocco', '212', 9, 9],
    'NP' => ['Nepal', '977', 10, 10],
    'NL' => ['Netherlands', '31', 9, 9],
    'NZ' => ['New Zealand', '64', 8, 10],
    'NG' => ['Nigeria', '234', 10, 10],
    'NO' => ['Norway', '47', 8, 8],
    'OM' => ['Oman', '968', 8, 8],
    'PH' => ['Philippines', '63', 10, 10],
    'PL' => ['Poland', '48', 9, 9],
    'PT' => ['Portugal', '351', 9, 9],
    'QA' => ['Qatar', '974', 8, 8],
    'RU' => ['Russia', '7', 10, 10],
    'SA' => ['Saudi Arabia', '966', 9, 9],
    'SG' => ['Singapore', '65', 8, 8],
    'ZA' => ['South Africa', '27', 9, 9],
    'KR' => ['South Korea', '82', 9, 10],
    'ES' => ['Spain', '34', 9, 9],
    'LK' => ['Sri Lanka', '94', 9, 9],
    'SE' => ['Sweden', '46', 7, 9],
    'CH' => ['Switzerland', '41', 9, 9],
    'TZ' => ['Tanzania', '255', 9, 9],
    'TH' => ['Thailand', '66', 9, 9],
    'TR' => ['Turkey', '90', 10, 10],
    'UG' => ['Uganda', '256', 9, 9],
    'AE' => ['United Arab Emirates', '971', 9, 9],
    'GB' => ['United Kingdom', '44', 10, 10],
    'US' => ['United States', '1', 10, 10],
    'UZ' => ['Uzbekistan', '998', 9, 9],
    'VN' => ['Vietnam', '84', 9, 10],
    'YE' => ['Yemen', '967', 9, 9],
];

/** Digits of a national phone number: drops a typed dial code and the leading 0 trunk prefix. */
function phone_national_digits(string $phone, string $dial, string $country): string
{
    $raw    = trim($phone);
    $digits = preg_replace('/\D/', '', $raw) ?? '';
    // An international form typed into the box: +92 300... or 0092 300...
    $international = str_starts_with($raw, '+') || str_starts_with($digits, '00');
    if (str_starts_with($digits, '00')) {
        $digits = substr($digits, 2);
    }
    if ($international && str_starts_with($digits, $dial)) {
        $digits = substr($digits, strlen($dial));
    }
    if ($country !== 'IT' && str_starts_with($digits, '0')) {
        $digits = substr($digits, 1);
    }
    return $digits;
}

/** The visitor's IP address, readable (IPv6 loopback ::1 becomes 127.0.0.1). */
function client_ip(): ?string
{
    $remote = (string) ($_SERVER['REMOTE_ADDR'] ?? '');
    $ip     = $remote;

    // Behind a reverse proxy / load balancer on a private network, trust its forwarded header.
    $isPrivate = $remote !== '' && !filter_var($remote, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE);
    if ($isPrivate) {
        foreach (['HTTP_CF_CONNECTING_IP', 'HTTP_X_REAL_IP', 'HTTP_X_FORWARDED_FOR'] as $h) {
            $candidate = trim(explode(',', (string) ($_SERVER[$h] ?? ''))[0]);
            if ($candidate !== '' && filter_var($candidate, FILTER_VALIDATE_IP)) {
                $ip = $candidate;
                break;
            }
        }
    }

    if (str_starts_with(strtolower($ip), '::ffff:') && filter_var(substr($ip, 7), FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) {
        $ip = substr($ip, 7);
    }
    if ($ip === '::1') {
        $ip = '127.0.0.1';
    }
    return filter_var($ip, FILTER_VALIDATE_IP) ? $ip : null;
}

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

    // Phone: country picked from the list, number length checked against that country.
    $country = strtoupper(trim((string) ($input['phone_country'] ?? '')));
    $data['phone_country'] = $country;
    if (!isset(PHONE_COUNTRIES[$country])) {
        $errors['phone'] = 'Please select your country.';
    } elseif ($data['phone'] === '') {
        $errors['phone'] = 'Phone number is required.';
    } elseif (!preg_match('/^\+?[0-9\s\-()]+$/', $data['phone'])) {
        $errors['phone'] = 'Phone number may only contain digits.';
    } else {
        [$cName, $dial, $min, $max] = PHONE_COUNTRIES[$country];
        $digits = phone_national_digits($data['phone'], $dial, $country);
        $count  = strlen($digits);
        if ($count < $min || $count > $max) {
            $need = $min === $max ? "$min digits" : "$min–$max digits";
            $errors['phone'] = "$cName numbers must be $need after +$dial (you entered $count).";
        } else {
            $data['phone'] = '+' . $dial . ' ' . $digits;
            $data['city']  = $cName;   // shown in admin as City / Country
        }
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
