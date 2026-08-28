<?php

require_once __DIR__ . '/../includes/stationary_auth.php';
require_once __DIR__ . '/../includes/cloudinary_helper.php';

$stats = ['submitted' => 0, 'processing' => 0, 'printing' => 0, 'ready' => 0, 'delivered' => 0];
$statRows = $conn->query("SELECT status, COUNT(*) AS total FROM print_orders GROUP BY status");
while ($row = $statRows->fetch_assoc()) {
    if (isset($stats[$row['status']])) {
        $stats[$row['status']] = (int) $row['total'];
    }
}

$filter = $_GET['filter'] ?? 'active';
$where = "po.status NOT IN ('delivered','cancelled','rejected')";
if ($filter === 'all') {
    $where = "1=1";
} elseif ($filter === 'delivered') {
    $where = "po.status = 'delivered'";
} elseif ($filter === 'rejected') {
    $where = "po.status IN ('rejected','cancelled')";
}

$orders = $conn->query("
    SELECT po.*,
           COALESCE(s.full_name, u.name) AS requester_name,
           s.registration_number,
           CASE WHEN po.student_id IS NOT NULL THEN 'Student' ELSE 'CR' END AS requester_role,
           m.code AS module_code, m.name AS module_name
    FROM print_orders po
    LEFT JOIN students s ON s.id = po.student_id
    LEFT JOIN users u ON u.id = po.cr_id
    LEFT JOIN modules m ON m.id = po.module_id
    WHERE $where
    ORDER BY po.created_at ASC
");

$success = $_GET['success'] ?? '';
$error = $_GET['error'] ?? '';
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Printing Queue | UniConnect</title>
<link rel="stylesheet" href="../Css/stationary.css">
    <?php include __DIR__ . "/../includes/pwa_head_sub.php"; ?>
</head>
<body data-timeout-seconds="90" data-logout-url="../php/logout.php">
<div class="stn-layout">
<?php include '../includes/stationary_sidebar.php'; ?>

<main class="stn-content">
    <header class="stn-topbar">
        <div>
            <span class="stn-eyebrow">STATIONARY</span>
            <h1>Welcome, <?= htmlspecialchars($staff_name) ?></h1>
            <p>Print jobs submitted by students and class representatives.</p>
        </div>
    </header>

    <?php if ($success): ?><div class="stn-alert success"><?= htmlspecialchars($success) ?></div><?php endif; ?>
    <?php if ($error): ?><div class="stn-alert error"><?= htmlspecialchars($error) ?></div><?php endif; ?>

    <section class="stn-stat-grid">
        <div class="stn-stat"><span>Submitted</span><strong><?= $stats['submitted'] ?></strong></div>
        <div class="stn-stat"><span>Processing</span><strong><?= $stats['processing'] ?></strong></div>
        <div class="stn-stat"><span>Printing</span><strong><?= $stats['printing'] ?></strong></div>
        <div class="stn-stat"><span>Ready</span><strong><?= $stats['ready'] ?></strong></div>
        <div class="stn-stat"><span>Delivered</span><strong><?= $stats['delivered'] ?></strong></div>
    </section>

    <section class="stn-card">
        <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;">
            <div>
                <h2>Printing Queue</h2>
                <p>Update the status as a job moves through your workflow, and open the cover page to print it.</p>
            </div>
            <div style="display:flex;gap:8px;">
                <a class="stn-btn <?= $filter === 'active' ? '' : 'stn-btn-secondary' ?>" href="?filter=active">Active</a>
                <a class="stn-btn <?= $filter === 'all' ? '' : 'stn-btn-secondary' ?>" href="?filter=all">All</a>
                <a class="stn-btn <?= $filter === 'delivered' ? '' : 'stn-btn-secondary' ?>" href="?filter=delivered">Delivered</a>
                <a class="stn-btn <?= $filter === 'rejected' ? '' : 'stn-btn-secondary' ?>" href="?filter=rejected">Rejected/Cancelled</a>
            </div>
        </div>

        <?php if ($orders->num_rows === 0): ?>
            <div class="stn-empty">No print jobs in this view.</div>
        <?php else: ?>
            <div class="stn-table-wrap">
                <table class="stn-table">
                    <thead>
                        <tr>
                            <th>Requester</th>
                            <th>Document</th>
                            <th>Type</th>
                            <th>Module</th>
                            <th>Copies</th>
                            <th>Pages</th>
                            <th>Status</th>
                            <th>Cover Page</th>
                            <th>Update</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php while ($o = $orders->fetch_assoc()): ?>
                        <tr>
                            <td>
                                <?= htmlspecialchars($o['requester_name']) ?>
                                <small>(<?= htmlspecialchars($o['requester_role']) ?>)</small>
                                <?php if ($o['registration_number']): ?><br><small><?= htmlspecialchars($o['registration_number']) ?></small><?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($o['title']) ?></td>
                            <td><?= htmlspecialchars(ucfirst($o['work_type'])) ?></td>
                            <td><?= htmlspecialchars($o['module_code'] ?? 'N/A') ?></td>
                            <td><?= (int) $o['copies'] ?></td>
                            <td><?= (int) $o['pages'] ?></td>
                            <td><span class="stn-status <?= htmlspecialchars($o['status']) ?>"><?= htmlspecialchars(ucfirst($o['status'])) ?></span></td>
                            <td>
                                <a class="stn-btn stn-btn-outline" href="cover_page.php?id=<?= (int) $o['id'] ?>" target="_blank" rel="noopener">Open</a>
                                <br><a class="stn-btn stn-btn-outline" style="margin-top:6px;" href="<?= htmlspecialchars(asset_url($o['file_path'])) ?>" target="_blank" rel="noopener">Document</a>
                            </td>
                            <td>
                                <form class="stn-inline-form" method="POST" action="../php/stationary/update_print_status.php">
                                    <input type="hidden" name="id" value="<?= (int) $o['id'] ?>">
                                    <select name="status">
                                        <?php foreach (['submitted','processing','printing','ready','delivered','cancelled','rejected'] as $st): ?>
                                            <option value="<?= $st ?>" <?= $o['status'] === $st ? 'selected' : '' ?>><?= ucfirst($st) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <input type="number" step="0.01" name="price" placeholder="Price" value="<?= htmlspecialchars($o['price']) ?>" style="width:80px;">
                                    <input type="text" name="rejection_reason" placeholder="Reason if rejected" value="<?= htmlspecialchars($o['rejection_reason'] ?? '') ?>">
                                    <button type="submit" class="stn-btn">Save</button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
</main>
</div>
<script src="../js/session_timeout.js"></script>
</body>
</html>
