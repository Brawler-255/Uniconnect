<?php
$page_title = 'Printing | UniConnect';
$page_heading = 'Printing Queue';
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
if ($_SERVER["REQUEST_METHOD"]==="POST") {
    $id=(int)$_POST["id"]; $status=$_POST["status"]; $reason=trim($_POST["rejection_reason"] ?? "");
    $allowed=["submitted","processing","printing","ready","delivered","cancelled","rejected"];
    if(in_array($status,$allowed,true)){
        if(in_array($status,["delivered"],true)){
            $stmt=$conn->prepare("UPDATE print_orders SET status=?,rejection_reason=?,completed_at=NOW() WHERE id=?");
        } else {
            $stmt=$conn->prepare("UPDATE print_orders SET status=?,rejection_reason=? WHERE id=?");
        }
        $stmt->bind_param("ssi",$status,$reason,$id);$stmt->execute();
    }
    header("Location: printing.php");exit;
}
$rows=$conn->query("
    SELECT po.*,
           COALESCE(s.full_name, u.name) AS requester_name,
           s.registration_number,
           CASE WHEN po.student_id IS NOT NULL THEN 'Student' ELSE 'CR' END AS requester_role,
           m.code module_code
    FROM print_orders po
    LEFT JOIN students s ON s.id = po.student_id
    LEFT JOIN users u ON u.id = po.cr_id
    LEFT JOIN modules m ON m.id = po.module_id
    ORDER BY po.id DESC
");
?>
<section class="panel"><div class="panel-head"><div><h2>Printing Queue</h2><p>Manage printing jobs from students and CRs, and update statuses.</p></div></div>
<div class="table-wrap"><table><thead><tr><th>Requester</th><th>Title</th><th>Work Type</th><th>Copies</th><th>Price</th><th>Status</th><th>Update</th></tr></thead><tbody>
<?php while($p=$rows->fetch_assoc()): ?><tr>
<td><?= htmlspecialchars($p["requester_name"]) ?> <small>(<?= htmlspecialchars($p["requester_role"]) ?>)</small><?php if($p["registration_number"]): ?><br><small><?= htmlspecialchars($p["registration_number"]) ?></small><?php endif; ?></td>
<td><?= htmlspecialchars($p["title"]) ?></td>
<td><?= htmlspecialchars(ucfirst($p["work_type"])) ?></td>
<td><?= (int)$p["copies"] ?></td><td>TZS <?= number_format((float)$p["price"],2) ?></td>
<td><span class="badge"><?= htmlspecialchars($p["status"]) ?></span></td>
<td><form class="inline" method="POST"><input type="hidden" name="id" value="<?= (int)$p["id"] ?>"><select name="status"><?php foreach(["submitted","processing","printing","ready","delivered","cancelled","rejected"] as $st): ?><option <?= $p["status"]===$st?'selected':'' ?>><?= $st ?></option><?php endforeach; ?></select><input name="rejection_reason" placeholder="Reason if rejected" value="<?= htmlspecialchars($p["rejection_reason"] ?? "") ?>"><button class="btn small primary">Save</button></form></td>
</tr><?php endwhile; ?>
</tbody></table></div></section>

</main>
</div>
<script src="../js/session_timeout.js"></script>
</body>
</html>
