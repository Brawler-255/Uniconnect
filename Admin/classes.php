<?php
$page_title = 'Classes | UniConnect';
$page_heading = 'Classes';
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
if ($_SERVER["REQUEST_METHOD"]==="POST" && ($_POST["action"]??"")==="create") {
    $program_id=(int)$_POST["program_id"]; $level_id=(int)$_POST["level_id"]; $year_id=(int)$_POST["academic_year_id"];
    $name=trim($_POST["name"]);
    $stmt=$conn->prepare("INSERT INTO classes(program_id,level_id,academic_year_id,name,status) VALUES(?,?,?,?,'active')");
    $stmt->bind_param("iiis",$program_id,$level_id,$year_id,$name); $stmt->execute();
    header("Location: classes.php"); exit;
}
$programs=$conn->query("SELECT id,name,code FROM programs WHERE status='active' ORDER BY name");
$levels=$conn->query("SELECT id,name FROM levels ORDER BY id");
$years=$conn->query("SELECT id,name FROM academic_years WHERE status='active' ORDER BY name DESC");
$classes=$conn->query("SELECT c.*,p.name program_name,l.name level_name,ay.name academic_year FROM classes c JOIN programs p ON p.id=c.program_id JOIN levels l ON l.id=c.level_id JOIN academic_years ay ON ay.id=c.academic_year_id ORDER BY c.id DESC");
?>
<div class="two-panels">
<section class="panel"><h2>Create Class</h2>
<form method="POST">
<input type="hidden" name="action" value="create">
<label>Program</label><select name="program_id" required><option value="">Select</option><?php while($p=$programs->fetch_assoc()): ?><option value="<?= (int)$p["id"] ?>"><?= htmlspecialchars($p["code"]." — ".$p["name"]) ?></option><?php endwhile; ?></select>
<label>Level</label><select name="level_id" required><option value="">Select</option><?php while($l=$levels->fetch_assoc()): ?><option value="<?= (int)$l["id"] ?>"><?= htmlspecialchars($l["name"]) ?></option><?php endwhile; ?></select>
<label>Academic year</label><select name="academic_year_id" required><option value="">Select</option><?php while($y=$years->fetch_assoc()): ?><option value="<?= (int)$y["id"] ?>"><?= htmlspecialchars($y["name"]) ?></option><?php endwhile; ?></select>
<label>Class name</label><input name="name" required>
<button class="btn primary" type="submit">Create Class</button>
</form></section>
<section class="panel"><h2>Existing Classes</h2><div class="table-wrap"><table><thead><tr><th>Class</th><th>Program</th><th>Level</th><th>Year</th><th>Status</th></tr></thead><tbody>
<?php while($c=$classes->fetch_assoc()): ?><tr><td><?= htmlspecialchars($c["name"]) ?></td><td><?= htmlspecialchars($c["program_name"]) ?></td><td><?= htmlspecialchars($c["level_name"]) ?></td><td><?= htmlspecialchars($c["academic_year"]) ?></td><td><span class="badge"><?= htmlspecialchars($c["status"]) ?></span></td></tr><?php endwhile; ?>
</tbody></table></div></section>
</div>

</main>
</div>
<script src="../js/session_timeout.js"></script>
</body>
</html>
