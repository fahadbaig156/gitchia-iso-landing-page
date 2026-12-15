<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';

$return = safe_return($_POST['return'] ?? '');

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_verify($_POST['csrf_token'] ?? null)) {
    flash('admin_error', 'Invalid request.');
    redirect($return);
}

$id     = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
$status = (string) ($_POST['status'] ?? '');

if (!$id || !in_array($status, INQUIRY_STATUSES, true)) {
    flash('admin_error', 'Invalid inquiry or status.');
    redirect($return);
}

$check = db()->prepare('SELECT status FROM inquiries WHERE id = ?');
$check->execute([$id]);
$current = $check->fetchColumn();

if ($current === false) {
    flash('admin_error', 'Inquiry not found.');
} elseif ($current === $status) {
    flash('admin_success', "Inquiry #$id is already marked as $status.");
} else {
    db()->prepare('UPDATE inquiries SET status = :status WHERE id = :id')
        ->execute([':status' => $status, ':id' => $id]);
    flash('admin_success', "Inquiry #$id marked as $status.");
}

redirect($return);
