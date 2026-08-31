<?php
$page_title = 'Student Review | UniConnect';
$page_heading = 'Student Review';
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
$id = (int)($_GET["id"] ?? 0);
$stmt = $conn->prepare("
SELECT s.*,u.email,u.phone,u.status user_status,
       c.name class_name,c.program_id AS class_program_id,c.level_id,c.academic_year_id,
       cp.name class_program_name,
       sp.name selected_program_name,sp.code selected_program_code,
       ay.name academic_year,l.name level_name
FROM students s
JOIN users u ON u.id=s.user_id
LEFT JOIN classes c ON c.id=s.class_id
LEFT JOIN programs cp ON cp.id=c.program_id
LEFT JOIN programs sp ON sp.id=s.program_id
LEFT JOIN academic_years ay ON ay.id=c.academic_year_id
LEFT JOIN levels l ON l.id=c.level_id
WHERE s.id=?
");
$stmt->bind_param("i",$id); $stmt->execute(); $student=$stmt->get_result()->fetch_assoc();

if (!$student) { die("Student not found."); }

$pay = $conn->prepare("
SELECT py.*,sp.name plan_name,sp.duration_label,v.name verifier
FROM payments py
LEFT JOIN subscription_plans sp ON sp.id=py.subscription_plan_id
LEFT JOIN users v ON v.id=py.verified_by
WHERE py.user_id=?
ORDER BY py.id DESC
");
$pay->bind_param("i",$student["user_id"]); $pay->execute(); $payments=$pay->get_result();

$matching_classes = $conn->query("
SELECT c.id,c.name,p.name program_name,l.name level_name,ay.name academic_year
FROM classes c
JOIN programs p ON p.id=c.program_id
JOIN levels l ON l.id=c.level_id
JOIN academic_years ay ON ay.id=c.academic_year_id
WHERE c.status='active' AND c.program_id=" . (int)($student["program_id"] ?? 0) . "
ORDER BY ay.name DESC,l.name
");

$other_classes = $conn->query("
SELECT c.id,c.name,p.name program_name,l.name level_name,ay.name academic_year
FROM classes c
JOIN programs p ON p.id=c.program_id
JOIN levels l ON l.id=c.level_id
JOIN academic_years ay ON ay.id=c.academic_year_id
WHERE c.status='active' AND c.program_id!=" . (int)($student["program_id"] ?? 0) . "
ORDER BY p.name,c.name
");
?>
<div class="two-panels">
<section class="panel">
<div class="panel-head"><div><h2><?= htmlspecialchars($student["full_name"]) ?></h2><p><?= htmlspecialchars($student["registration_number"]) ?></p></div>
<span class="badge <?= $student["user_status"] ?>"><?= htmlspecialchars($student["user_status"]) ?></span></div>

<div class="details">
<div><span>Email</span><strong><?= htmlspecialchars($student["email"]) ?></strong></div>
<div><span>Phone</span><strong><?= htmlspecialchars($student["phone"] ?? "—") ?></strong></div>
<div><span>Payment</span><strong><span class="badge <?= $student["payment_status"] ?>"><?= htmlspecialchars($student["payment_status"]) ?></span></strong></div>
<div><span>Student status</span><strong><?= htmlspecialchars($student["status"]) ?></strong></div>
<div><span>Class</span><strong><?= htmlspecialchars($student["class_name"] ?? "Not assigned") ?></strong></div>
<div><span>Program (chosen at registration)</span><strong><?= htmlspecialchars($student["selected_program_name"] ? $student["selected_program_name"] . " (" . $student["selected_program_code"] . ")" : "Not set") ?></strong></div>
</div>

<form class="form-card" method="POST" action="../php/student_action.php">
<input type="hidden" name="student_id" value="<?= $id ?>">
<h3>Student administration</h3>

<label>Assign class</label>
<select name="class_id" required>
<option value="">Select class</option>
<?php if ($matching_classes->num_rows > 0): ?>
<optgroup label="Matches student's chosen program">
<?php while($c=$matching_classes->fetch_assoc()): ?>
<option value="<?= (int)$c["id"] ?>" <?= (int)$student["class_id"]===(int)$c["id"]?'selected':'' ?>>
<?= htmlspecialchars($c["program_name"]." — ".$c["name"]." — ".$c["level_name"]." — ".$c["academic_year"]) ?>
</option>
<?php endwhile; ?>
</optgroup>
<?php endif; ?>
<optgroup label="Other classes">
<?php while($c=$other_classes->fetch_assoc()): ?>
<option value="<?= (int)$c["id"] ?>" <?= (int)$student["class_id"]===(int)$c["id"]?'selected':'' ?>>
<?= htmlspecialchars($c["program_name"]." — ".$c["name"]." — ".$c["level_name"]." — ".$c["academic_year"]) ?>
</option>
<?php endwhile; ?>
</optgroup>
</select>

<div class="button-row">
<button class="btn primary" name="action" value="approve">Approve & Activate</button>
<button class="btn danger" name="action" value="reject" onclick="return confirm('Suspend this student account?')">Suspend</button>
</div>
<p class="hint">Approval is refused unless the student has a verified/paid payment record.</p>
</form>
</section>

<section class="panel">
<div class="panel-head"><div><h2>Payment history</h2><p>Verify payments before activating the account.</p></div><a class="btn small" href="payments.php">Payments</a></div>
<div class="table-wrap">
<table><thead><tr><th>Plan</th><th>Amount</th><th>Reference</th><th>Status</th><th>Date</th></tr></thead><tbody>
<?php if($payments->num_rows===0): ?>
<tr><td colspan="5" class="empty">No payment record found.</td></tr>
<?php else: while($p=$payments->fetch_assoc()): ?>
<tr>
<td><?= htmlspecialchars($p["plan_name"] ?? "—") ?></td>
<td>TZS <?= number_format((float)$p["amount"],2) ?></td>
<td><?= htmlspecialchars($p["reference"]) ?></td>
<td><span class="badge <?= $p["status"] ?>"><?= htmlspecialchars($p["status"]) ?></span></td>
<td><?= htmlspecialchars($p["created_at"]) ?></td>
</tr>
<?php endwhile; endif; ?>
</tbody></table>
</div>
</section>
</div>

</main>
</div>
<script src="../js/session_timeout.js"></script>
</body>
</html>
