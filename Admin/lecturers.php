<?php
$page_title = 'Lecturers | UniConnect';
$page_heading = 'Lecturers';
require_once __DIR__ . "/../includes/admin_auth.php";
require_once __DIR__ . "/../php/db_con.php";

$rows = $conn->query("SELECT l.*,d.name department_name FROM lecturers l JOIN departments d ON d.id=l.department_id ORDER BY l.id DESC");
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
            <h2>Lecturers</h2>
            <p>View-only. Lecturer records are maintained at the department level, not created by administration.</p>
          </div>
        </div>
        <div class="table-wrap">
          <table>
            <thead>
              <tr>
                <th>Name</th>
                <th>Department</th>
                <th>Email</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <?php if ($rows->num_rows === 0): ?>
                <tr><td colspan="4" style="text-align:center;padding:24px;color:#8a93a3;">No lecturers found.</td></tr>
              <?php else: while ($l = $rows->fetch_assoc()): ?>
                <tr>
                  <td><?= htmlspecialchars($l["name"]) ?></td>
                  <td><?= htmlspecialchars($l["department_name"]) ?></td>
                  <td><?= htmlspecialchars($l["email"] ?? "") ?></td>
                  <td><span class="badge"><?= htmlspecialchars($l["status"]) ?></span></td>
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
