<?php
$page_title = 'Venue Directory | UniConnect';
$page_heading = 'Venue Directory';
require_once __DIR__ . "/../includes/admin_auth.php";
require_once __DIR__ . "/../php/db_con.php";

$success = $_GET['success'] ?? '';
$error = $_GET['error'] ?? '';

$venues = $conn->query("SELECT id, block, name, direction, created_at FROM venues ORDER BY block ASC, name ASC");

$grouped = [];
while ($v = $venues->fetch_assoc()) {
    $grouped[$v['block']][] = $v;
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= htmlspecialchars($page_title) ?></title>
<link rel="stylesheet" href="../Css/admin_css/admin.css">
    <?php include __DIR__ . "/../includes/pwa_head_sub.php"; ?>
</head>
<body data-timeout-seconds="90" data-logout-url="../Admin/admin_logout.php">
<div class="layout">
<?php require __DIR__ . "/../includes/admin_sidebar.php"; ?>
<main class="content">
<header class="topbar">
  <div>
    <span class="eyebrow">UNICONNECT ADMINISTRATION</span>
    <h1><?= htmlspecialchars($page_heading) ?></h1>
  </div>
  <div class="admin-user"><?= htmlspecialchars($_SESSION["admin_name"] ?? "Administrator") ?></div>
</header>

<?php if ($success): ?><div class="alert success"><?= htmlspecialchars($success) ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>

<div class="two-panels">
<section class="panel">
    <h2>Add a Venue</h2>
    <p style="color:#8a93a3;font-size:12px;margin-bottom:15px;">
        This becomes clickable wherever the venue is shown on a timetable — students see the block,
        venue name, and your directions in a popup.
    </p>
    <form method="POST" action="../php/admin/create_venue.php">
        <label>Block</label>
        <input type="text" name="block" list="block-suggestions" placeholder="e.g. Academic, Admin, Library, Workshop" required>
        <datalist id="block-suggestions">
            <option value="Academic">
            <option value="Admin">
            <option value="Library">
            <option value="Workshop">
            <option value="New Lecture Halls">
        </datalist>

        <label>Venue Name</label>
        <input type="text" name="name" placeholder="e.g. LT2, Computer Lab 1, HOD Office" required>

        <label>Direction</label>
        <textarea name="direction" rows="4" placeholder="e.g. Ground floor, second door on the left after reception" required></textarea>

        <button class="btn primary" style="width:100%;">Add Venue</button>
    </form>
</section>

<section class="panel">
    <h2>Venue Directory</h2>
    <?php if (empty($grouped)): ?>
        <div class="empty">No venues have been added yet.</div>
    <?php else: ?>
        <?php foreach ($grouped as $block => $items): ?>
            <div style="margin-bottom:20px;">
                <h3 style="font-size:14px;color:#344054;margin-bottom:8px;"><?= htmlspecialchars($block) ?></h3>
                <div class="table-wrap">
                    <table>
                        <thead><tr><th>Venue</th><th>Direction</th><th></th></tr></thead>
                        <tbody>
                        <?php foreach ($items as $v): ?>
                            <tr>
                                <td><?= htmlspecialchars($v['name']) ?></td>
                                <td><?= htmlspecialchars($v['direction']) ?></td>
                                <td>
                                    <form method="POST" action="../php/admin/delete_venue.php" onsubmit="return confirm('Remove this venue?');">
                                        <input type="hidden" name="id" value="<?= (int) $v['id'] ?>">
                                        <button class="btn small danger" type="submit">Remove</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</section>
</div>

</main>
</div>
<script src="../js/session_timeout.js"></script>
</body>
</html>
