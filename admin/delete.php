<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';

$return = safe_return($_POST['return'] ?? '');

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_verify($_POST['csrf_token'] ?? null)) {
    flash('admin_error', 'Invalid request.');
    redirect($return);
}

$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
if (!$id) {
    flash('admin_error', 'Invalid inquiry ID.');
    redirect($return);
}

$stmt = db()->prepare('DELETE FROM inquiries WHERE id = ?');
$stmt->execute([$id]);

$stmt->rowCount()
    ? flash('admin_success', "Inquiry #$id has been deleted.")
    : flash('admin_error', 'Inquiry not found or already deleted.');

redirect($return);
