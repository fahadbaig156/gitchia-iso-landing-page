<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';


/* ---------- Filters ---------- */
$search  = trim((string) ($_GET['q'] ?? ''));
$status  = (string) ($_GET['status'] ?? '');
$service = (string) ($_GET['service'] ?? '');
$sort    = (string) ($_GET['sort'] ?? 'newest');

if (!in_array($status, INQUIRY_STATUSES, true)) $status = '';
if (!in_array($service, SERVICE_OPTIONS, true)) $service = '';
$orderBy = $sort === 'oldest' ? 'created_at ASC' : 'created_at DESC';

$where  = [];
$params = [];

if ($search !== '') {
    $where[] = '(full_name LIKE :q1 OR company_name LIKE :q2 OR email LIKE :q3 OR phone LIKE :q4 OR iso_standard LIKE :q5 OR city LIKE :q6)';
    $like = '%' . addcslashes($search, '%_\\') . '%';
    foreach (['q1', 'q2', 'q3', 'q4', 'q5', 'q6'] as $k) {
        $params[":$k"] = $like;
    }
}
if ($status !== '') {
    $where[]           = 'status = :status';
    $params[':status'] = $status;
}
if ($service !== '') {
    $where[]            = 'service_type = :service';
    $params[':service'] = $service;
}
$whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

/* ---------- Pagination ---------- */
$perPage = 10;
$countStmt = db()->prepare("SELECT COUNT(*) FROM inquiries $whereSql");
$countStmt->execute($params);
$total      = (int) $countStmt->fetchColumn();
$totalPages = max(1, (int) ceil($total / $perPage));
$page       = min($totalPages, max(1, (int) ($_GET['page'] ?? 1)));
$offset     = ($page - 1) * $perPage;

$stmt = db()->prepare(
    "SELECT id, full_name, company_name, email, phone, iso_standard, service_type, status, created_at
     FROM inquiries $whereSql
     ORDER BY $orderBy
     LIMIT :limit OFFSET :offset"
);
foreach ($params as $k => $v) {
    $stmt->bindValue($k, $v);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$inquiries = $stmt->fetchAll();

/* ---------- Stats ---------- */
$statsRaw = db()->query('SELECT status, COUNT(*) c FROM inquiries GROUP BY status')->fetchAll(PDO::FETCH_KEY_PAIR);
$stats = [
    'Total'     => array_sum($statsRaw),
    'New'       => (int) ($statsRaw['New'] ?? 0),
    'Contacted' => (int) ($statsRaw['Contacted'] ?? 0),
    'Converted' => (int) ($statsRaw['Converted'] ?? 0),
];
$conversion = $stats['Total'] > 0 ? round($stats['Converted'] / $stats['Total'] * 100) : 0;

// Keep current filters when building links
$qs = fn(array $extra = []): string => http_build_query(array_filter(
    array_merge(['q' => $search, 'status' => $status, 'service' => $service, 'sort' => $sort, 'page' => $page], $extra),
    fn($v) => $v !== '' && $v !== null
));
$returnTo = 'index.php?' . $qs();

// Page title follows the active status filter, so it is obvious the filter applied
$pageTitle = $status !== '' ? $status . ' Inquiries' : 'All Inquiries';

require __DIR__ . '/includes/header.php';
?>

<div class="stat-grid">
    <a href="index.php" class="stat-card<?= $status === '' ? ' active' : '' ?>">
        <span class="stat-icon total"><i class="fa-solid fa-inbox"></i></span>
        <div><strong><?= $stats['Total'] ?></strong><span>Total Inquiries</span></div>
    </a>
    <a href="index.php?status=New" class="stat-card<?= $status === 'New' ? ' active' : '' ?>">
        <span class="stat-icon new"><i class="fa-solid fa-envelope"></i></span>
        <div><strong><?= $stats['New'] ?></strong><span>New</span></div>
    </a>
    <a href="index.php?status=Contacted" class="stat-card<?= $status === 'Contacted' ? ' active' : '' ?>">
        <span class="stat-icon contacted"><i class="fa-solid fa-phone"></i></span>
        <div><strong><?= $stats['Contacted'] ?></strong><span>Contacted</span></div>
    </a>
    <a href="index.php?status=Converted" class="stat-card<?= $status === 'Converted' ? ' active' : '' ?>">
        <span class="stat-icon converted"><i class="fa-solid fa-handshake"></i></span>
        <div><strong><?= $stats['Converted'] ?></strong><span>Converted (<?= $conversion ?>%)</span></div>
    </a>
</div>

<div class="panel">
    <form method="GET" class="filters">
        <div class="search-box">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="search" name="q" value="<?= e($search) ?>" placeholder="Search by name, company, email, phone, standard or city...">
        </div>
        <select name="status" onchange="this.form.submit()">
            <option value="">All Statuses</option>
            <?php foreach (INQUIRY_STATUSES as $s): ?>
                <option value="<?= e($s) ?>"<?= $status === $s ? ' selected' : '' ?>><?= e($s) ?></option>
            <?php endforeach; ?>
        </select>
        <select name="service" onchange="this.form.submit()">
            <option value="">All Services</option>
            <?php foreach (SERVICE_OPTIONS as $s): ?>
                <option value="<?= e($s) ?>"<?= $service === $s ? ' selected' : '' ?>><?= e($s) ?></option>
            <?php endforeach; ?>
        </select>
        <select name="sort" onchange="this.form.submit()">
            <option value="newest"<?= $sort !== 'oldest' ? ' selected' : '' ?>>Newest first</option>
            <option value="oldest"<?= $sort === 'oldest' ? ' selected' : '' ?>>Oldest first</option>
        </select>
        <button type="submit" class="btn btn-primary"><i class="fa-solid fa-magnifying-glass"></i> Search</button>
        <?php if ($search !== '' || $status !== '' || $service !== ''): ?>
            <a href="index.php" class="btn btn-ghost"><i class="fa-solid fa-xmark"></i> Clear</a>
        <?php endif; ?>
    </form>

    <p class="result-info">
        Showing <strong><?= $total ? $offset + 1 : 0 ?>–<?= min($offset + $perPage, $total) ?></strong> of <strong><?= $total ?></strong><?php if ($status !== ''): ?> <span class="badge filter-chip <?= status_badge_class($status) ?>"><?= e($status) ?></span><?php endif; ?> inquiries
        <?= $search !== '' ? 'for “<strong>' . e($search) . '</strong>”' : '' ?>
    </p>

    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Customer</th>
                    <th>Contact</th>
                    <th>Standard / Service</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th class="t-right">Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php if (!$inquiries): ?>
                <tr><td colspan="7" class="empty"><i class="fa-regular fa-folder-open"></i><br>No inquiries found.</td></tr>
            <?php endif; ?>
            <?php foreach ($inquiries as $row): ?>
                <tr>
                    <td data-label="#"><?= (int) $row['id'] ?></td>
                    <td data-label="Customer">
                        <strong><?= e($row['full_name']) ?></strong>
                        <small><?= e($row['company_name']) ?></small>
                    </td>
                    <td data-label="Contact">
                        <a href="mailto:<?= e($row['email']) ?>"><?= e($row['email']) ?></a>
                        <small><?= e($row['phone']) ?></small>
                    </td>
                    <td data-label="Standard">
                        <?php if ($row['iso_standard']): ?><span class="tag"><?= e($row['iso_standard']) ?></span><?php else: ?>—<?php endif; ?>
                        <small><?= e($row['service_type'] ?? '') ?></small>
                    </td>
                    <td data-label="Date">
                        <?= e(date('d M Y', strtotime($row['created_at']))) ?>
                        <small><?= e(date('h:i A', strtotime($row['created_at']))) ?></small>
                    </td>
                    <td data-label="Status">
                        <form method="POST" action="update-status.php" class="status-form">
                            <?= csrf_field() ?>
                            <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                            <input type="hidden" name="return" value="<?= e($returnTo) ?>">
                            <select name="status" class="status-select <?= status_badge_class($row['status']) ?>" onchange="this.form.submit()" aria-label="Update status">
                                <?php foreach (INQUIRY_STATUSES as $s): ?>
                                    <option value="<?= e($s) ?>"<?= $row['status'] === $s ? ' selected' : '' ?>><?= e($s) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <noscript><button type="submit" class="btn btn-sm">Save</button></noscript>
                        </form>
                    </td>
                    <td data-label="Actions" class="t-right actions">
                        <a href="view.php?id=<?= (int) $row['id'] ?>" class="icon-btn" title="View details"><i class="fa-solid fa-eye"></i></a>
                        <form method="POST" action="delete.php" class="inline" onsubmit="return confirm('Delete inquiry from <?= e(addslashes($row['full_name'])) ?>? This cannot be undone.');">
                            <?= csrf_field() ?>
                            <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                            <input type="hidden" name="return" value="<?= e($returnTo) ?>">
                            <button type="submit" class="icon-btn danger" title="Delete"><i class="fa-solid fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <?php if ($totalPages > 1): ?>
        <nav class="pagination" aria-label="Pagination">
            <a href="?<?= $qs(['page' => max(1, $page - 1)]) ?>" class="<?= $page <= 1 ? 'disabled' : '' ?>"><i class="fa-solid fa-chevron-left"></i></a>
            <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                <?php if ($p === 1 || $p === $totalPages || abs($p - $page) <= 2): ?>
                    <a href="?<?= $qs(['page' => $p]) ?>" class="<?= $p === $page ? 'active' : '' ?>"><?= $p ?></a>
                <?php elseif (abs($p - $page) === 3): ?>
                    <span>…</span>
                <?php endif; ?>
            <?php endfor; ?>
            <a href="?<?= $qs(['page' => min($totalPages, $page + 1)]) ?>" class="<?= $page >= $totalPages ? 'disabled' : '' ?>"><i class="fa-solid fa-chevron-right"></i></a>
        </nav>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
