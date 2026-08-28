<?php
$page_title = 'Modules | UniConnect';
$page_heading = 'Modules';
require_once __DIR__ . "/../includes/admin_auth.php";
require_once __DIR__ . "/../php/db_con.php";

$mods = $conn->query("SELECT m.*,p.name program_name,s.name semester_name FROM modules m JOIN programs p ON p.id=m.program_id JOIN semesters s ON s.id=m.semester_id ORDER BY m.id DESC");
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

<section class="panel">
  <div class="panel-head">
    <div>
      <h2>Modules</h2>
      <p>View-only. Module records are maintained at the programme level, not created by administration.</p>
    </div>
  </div>
  <div class="table-wrap">
    <table>
      <thead><tr><th>Code</th><th>Name</th><th>Program</th><th>Semester</th></tr></thead>
      <tbody>
        <?php if ($mods->num_rows === 0): ?>
          <tr><td colspan="4" style="text-align:center;padding:24px;color:#8a93a3;">No modules found.</td></tr>
        <?php else: while ($m = $mods->fetch_assoc()): ?>
        <tr>
          <td><?= htmlspecialchars($m["code"]) ?></td>
          <td><?= htmlspecialchars($m["name"]) ?></td>
          <td><?= htmlspecialchars($m["program_name"]) ?></td>
          <td><?= htmlspecialchars($m["semester_name"]) ?></td>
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
