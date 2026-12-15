<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    flash('admin_error', 'Invalid inquiry ID.');
    redirect('index.php');
}

$stmt = db()->prepare('SELECT * FROM inquiries WHERE id = ?');
$stmt->execute([$id]);
$inq = $stmt->fetch();

if (!$inq) {
    flash('admin_error', 'Inquiry not found.');
    redirect('index.php');
}

$pageTitle = 'Inquiry Details';
$returnTo  = 'view.php?id=' . $inq['id'];
$waNumber  = preg_replace('/\D/', '', (string) $inq['phone']);
$subject   = 'Re: Your ' . ($inq['iso_standard'] ? $inq['iso_standard'] . ' ' : '') . 'inquiry – Gitchia Institute';
$body      = "Dear {$inq['full_name']},\n\nThank you for contacting Gitchia Institute of Global Certification"
           . ($inq['service_type'] ? " about our {$inq['service_type']} service" : '') . ".\n\n\n\nBest regards,\nGitchia Institute of Global Certification";
// Opens a ready reply in Gmail in the browser (works without a desktop email app)
$gmailUrl  = 'https://mail.google.com/mail/?' . http_build_query(['view' => 'cm', 'fs' => 1, 'to' => $inq['email'], 'su' => $subject, 'body' => $body], '', '&', PHP_QUERY_RFC3986);
$mailtoUrl = 'mailto:' . $inq['email'] . '?subject=' . rawurlencode($subject) . '&body=' . rawurlencode($body);

require __DIR__ . '/includes/header.php';
?>

<a href="index.php" class="back-link"><i class="fa-solid fa-arrow-left"></i> Back to inquiries</a>

<div class="detail-grid">
    <div class="panel">
        <div class="detail-head">
            <div>
                <h2><?= e($inq['full_name']) ?></h2>
                <p class="muted"><?= e($inq['company_name'] ?: 'No company provided') ?></p>
            </div>
            <span class="badge <?= status_badge_class($inq['status']) ?>"><?= e($inq['status']) ?></span>
        </div>

        <dl class="detail-list">
            <dt>Email</dt><dd><a href="mailto:<?= e($inq['email']) ?>"><?= e($inq['email']) ?></a></dd>
            <dt>Phone</dt><dd><?= $inq['phone'] ? '<a href="tel:' . e($inq['phone']) . '">' . e($inq['phone']) . '</a>' : '—' ?></dd>
            <dt>City / Country</dt><dd><?= e($inq['city'] ?: '—') ?></dd>
            <dt>Service</dt><dd><?= e($inq['service_type'] ?: '—') ?></dd>
            <dt>Submitted</dt><dd><?= e(date('d M Y, h:i A', strtotime($inq['created_at']))) ?></dd>
            <dt>Last Updated</dt><dd><?= e(date('d M Y, h:i A', strtotime($inq['updated_at']))) ?></dd>
            <?php
                $ip = (string) ($inq['ip_address'] ?? '');
                if ($ip === '::1') $ip = '127.0.0.1';
                $isLocal = $ip !== '' && !filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE);
            ?>
            <dt>IP Address</dt><dd><?= $ip === '' ? '—' : e($ip) . ($isLocal ? ' <small class="muted">(local network / this computer)</small>' : '') ?></dd>
        </dl>

        <h3 class="sub-title">Message</h3>
        <div class="message-box"><?= $inq['message'] ? nl2br(e($inq['message'])) : '<em class="muted">No message provided.</em>' ?></div>
    </div>

    <div class="panel side-panel">
        <h3 class="sub-title">Update Status</h3>
        <form method="POST" action="update-status.php" class="status-buttons">
            <?= csrf_field() ?>
            <input type="hidden" name="id" value="<?= (int) $inq['id'] ?>">
            <input type="hidden" name="return" value="<?= e($returnTo) ?>">
            <?php foreach (INQUIRY_STATUSES as $s): ?>
                <button type="submit" name="status" value="<?= e($s) ?>" class="status-btn <?= status_badge_class($s) ?><?= $inq['status'] === $s ? ' current' : '' ?>">
                    <?= $inq['status'] === $s ? '<i class="fa-solid fa-check"></i>' : '' ?> <?= e($s) ?>
                </button>
            <?php endforeach; ?>
        </form>

        <h3 class="sub-title">Quick Actions</h3>
        <div class="quick-actions">
            <a href="<?= e($gmailUrl) ?>" target="_blank" rel="noopener" class="btn btn-primary btn-block"><i class="fa-solid fa-envelope"></i> Reply by Email</a>
            <a href="<?= e($mailtoUrl) ?>" class="mail-app-link"><i class="fa-regular fa-envelope-open"></i> Open in email app instead</a>
            <?php if ($waNumber): ?>
                <a href="https://wa.me/<?= e($waNumber) ?>" target="_blank" rel="noopener" class="btn btn-whatsapp btn-block"><i class="fa-brands fa-whatsapp"></i> WhatsApp</a>
            <?php endif; ?>
            <form method="POST" action="delete.php" onsubmit="return confirm('Delete this inquiry permanently?');">
                <?= csrf_field() ?>
                <input type="hidden" name="id" value="<?= (int) $inq['id'] ?>">
                <button type="submit" class="btn btn-danger btn-block"><i class="fa-solid fa-trash"></i> Delete Inquiry</button>
            </form>
        </div>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
