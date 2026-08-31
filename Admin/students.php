<?php
$page_title = 'Students | UniConnect';
$page_heading = 'Students';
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
$filter = $_GET["filter"] ?? "all";
$where = "";
if ($filter === "pending") {
    $where = "WHERE u.status='pending' OR s.status='inactive'";
} elseif ($filter === "paid") {
    $where = "WHERE s.payment_status='paid'";
} elseif ($filter === "unpaid") {
    $where = "WHERE s.payment_status='unpaid'";
} elseif ($filter === "suspended") {
    $where = "WHERE u.status='suspended'";
}

$stmt = $conn->prepare("
SELECT s.id,s.user_id,s.full_name,s.registration_number,s.class_id,s.status student_status,
       s.payment_status,u.email,u.phone,u.status user_status,
       c.name class_name,cp.name class_program_name,sp.name selected_program_name
FROM students s
JOIN users u ON u.id=s.user_id
LEFT JOIN classes c ON c.id=s.class_id
LEFT JOIN programs cp ON cp.id=c.program_id
LEFT JOIN programs sp ON sp.id=s.program_id
$where
ORDER BY s.id DESC
");
$stmt->execute();
$students = $stmt->get_result();
?>
<section class="toolbar">
  <div class="filters">
    <a class="filter <?= $filter==='all'?'selected':'' ?>" href="students.php">All</a>
    <a class="filter <?= $filter==='pending'?'selected':'' ?>" href="students.php?filter=pending">Pending</a>
    <a class="filter <?= $filter==='paid'?'selected':'' ?>" href="students.php?filter=paid">Paid</a>
    <a class="filter <?= $filter==='unpaid'?'selected':'' ?>" href="students.php?filter=unpaid">Unpaid</a>
    <a class="filter <?= $filter==='suspended'?'selected':'' ?>" href="students.php?filter=suspended">Suspended</a>
  </div>
</section>

<section class="panel">
<div class="table-wrap">
<table>
<thead><tr><th>Student</th><th>Registration</th><th>Class</th><th>Account</th><th>Payment</th><th>Action</th></tr></thead>
<tbody>
<?php if ($students->num_rows===0): ?>
<tr><td colspan="6" class="empty">No students found.</td></tr>
<?php else: while($s=$students->fetch_assoc()): ?>
<tr>
<td><strong><?= htmlspecialchars($s["full_name"]) ?></strong><br><small><?= htmlspecialchars($s["email"]) ?></small></td>
<td><?= htmlspecialchars($s["registration_number"]) ?></td>
<td><?= htmlspecialchars($s["class_name"] ?? "Not assigned") ?><br><small><?= htmlspecialchars($s["class_name"] ? $s["class_program_name"] : ($s["selected_program_name"] ?? "No program selected")) ?></small></td>
<td><span class="badge <?= $s["user_status"] ?>"><?= htmlspecialchars($s["user_status"]) ?></span></td>
<td><span class="badge <?= $s["payment_status"] ?>"><?= htmlspecialchars($s["payment_status"]) ?></span></td>
<td><a class="btn small" href="student_view.php?id=<?= (int)$s["id"] ?>">View</a></td>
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
