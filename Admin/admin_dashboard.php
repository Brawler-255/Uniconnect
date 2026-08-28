<?php
$page_title = 'Admin Dashboard | UniConnect';
$page_heading = 'Dashboard';
require_once __DIR__ . "/../includes/admin_auth.php";
require_once __DIR__ . "/../php/db_con.php";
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

<?php
$stats = [];
$q = $conn->query("SELECT COUNT(*) c FROM students");
$stats["students"] = (int)$q->fetch_assoc()["c"];
$q = $conn->query("SELECT COUNT(*) c FROM users WHERE role='student' AND status='pending'");
$stats["pending_accounts"] = (int)$q->fetch_assoc()["c"];
$q = $conn->query("SELECT COUNT(*) c FROM payments WHERE status='pending'");
$stats["pending_payments"] = (int)$q->fetch_assoc()["c"];
$q = $conn->query("SELECT COUNT(*) c FROM feedback WHERE status IN ('pending','reviewing')");
$stats["open_feedback"] = (int)$q->fetch_assoc()["c"];
$q = $conn->query("SELECT COUNT(*) c FROM print_orders WHERE status IN ('submitted','processing','printing')");
$stats["active_prints"] = (int)$q->fetch_assoc()["c"];
?>
<section class="stat-grid">
  <div class="stat-card"><span>Total Students</span><strong><?= $stats["students"] ?></strong></div>
  <div class="stat-card warning"><span>Pending Accounts</span><strong><?= $stats["pending_accounts"] ?></strong></div>
  <div class="stat-card gold"><span>Pending Payments</span><strong><?= $stats["pending_payments"] ?></strong></div>
  <div class="stat-card danger"><span>Open Feedback</span><strong><?= $stats["open_feedback"] ?></strong></div>
  <div class="stat-card"><span>Active Printing Jobs</span><strong><?= $stats["active_prints"] ?></strong></div>
</section>

<section class="panel">
  <div class="panel-head">
    <div>
      <h2>Students waiting for approval</h2>
      <p>Only students whose payment has been verified should be activated.</p>
    </div>
    <a class="btn primary" href="students.php?filter=pending">Review Students</a>
  </div>
  <div class="table-wrap">
  <table>
    <thead><tr><th>Name</th><th>Registration</th><th>Account</th><th>Payment</th><th>Action</th></tr></thead>
    <tbody>
    <?php
    $sql = "SELECT s.id,s.full_name,s.registration_number,s.status AS student_status,
                   u.status AS user_status,
                   COALESCE(s.payment_status,'unpaid') payment_status
            FROM students s JOIN users u ON u.id=s.user_id
            WHERE u.status='pending' OR s.status='inactive'
            ORDER BY s.id DESC LIMIT 10";
    $rows = $conn->query($sql);
    if ($rows->num_rows === 0):
    ?>
      <tr><td colspan="5" class="empty">No pending students.</td></tr>
    <?php else: while ($r = $rows->fetch_assoc()): ?>
      <tr>
        <td><?= htmlspecialchars($r["full_name"]) ?></td>
        <td><?= htmlspecialchars($r["registration_number"]) ?></td>
        <td><span class="badge <?= $r["user_status"] ?>"><?= htmlspecialchars($r["user_status"]) ?></span></td>
        <td><span class="badge <?= $r["payment_status"] ?>"><?= htmlspecialchars($r["payment_status"]) ?></span></td>
        <td><a class="btn small" href="student_view.php?id=<?= (int)$r["id"] ?>">Review</a></td>
      </tr>
    <?php endwhile; endif; ?>
    </tbody>
  </table>
  </div>
</section>

</main>
</div>
<script src="../js/session_timeout.js"></script>
</body>
</html>
