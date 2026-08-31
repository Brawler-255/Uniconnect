<?php
$page_title = 'Academic Structure | UniConnect';
$page_heading = 'Academic Structure';
require_once __DIR__ . "/../includes/admin_auth.php";
require_once __DIR__ . "/../php/db_con.php";

$success = $_GET['success'] ?? '';
$error = $_GET['error'] ?? '';

$colleges = $conn->query("SELECT id, name, code, location, status FROM colleges ORDER BY name ASC");
$colleges_for_select = $conn->query("SELECT id, name FROM colleges WHERE status = 'active' ORDER BY name ASC");

$departments = $conn->query("
    SELECT d.id, d.name, d.code, d.status, c.name AS college_name
    FROM departments d
    INNER JOIN colleges c ON c.id = d.college_id
    ORDER BY c.name ASC, d.name ASC
");
$departments_for_select = $conn->query("
    SELECT d.id, d.name, c.name AS college_name
    FROM departments d
    INNER JOIN colleges c ON c.id = d.college_id
    WHERE d.status = 'active'
    ORDER BY c.name ASC, d.name ASC
");

$programs = $conn->query("
    SELECT p.id, p.name, p.code, p.level_type, p.duration_years, p.status,
           d.name AS department_name, c.name AS college_name
    FROM programs p
    INNER JOIN departments d ON d.id = p.department_id
    INNER JOIN colleges c ON c.id = d.college_id
    ORDER BY c.name ASC, d.name ASC, p.name ASC
");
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

<p style="color:#8a93a3;font-size:12px;margin-bottom:18px;">
    Colleges contain Departments, and Departments contain Programs. Add each level before the next —
    a department needs a college to belong to, and a program needs a department. Deactivating hides
    an item from registration and new class creation without deleting its history.
</p>

<!-- ===================== COLLEGES ===================== -->
<div class="two-panels" id="colleges">
<section class="panel">
    <h2>Add College</h2>
    <form method="POST" action="../php/admin/create_college.php">
        <label>College Name</label>
        <input type="text" name="name" placeholder="e.g. College of Information and Communication Technology" required>
        <label>College Code</label>
        <input type="text" name="code" placeholder="e.g. CICT" maxlength="20" required>
        <label>Location</label>
        <input type="text" name="location" placeholder="Optional, e.g. Main Campus">
        <button class="btn primary" style="width:100%;">Add College</button>
    </form>
</section>
<section class="panel">
    <h2>Colleges</h2>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Name</th><th>Code</th><th>Status</th><th></th></tr></thead>
            <tbody>
            <?php if ($colleges->num_rows === 0): ?>
                <tr><td colspan="4" style="text-align:center;padding:20px;color:#8a93a3;">No colleges added yet.</td></tr>
            <?php else: while ($c = $colleges->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($c["name"]) ?></td>
                    <td><?= htmlspecialchars($c["code"]) ?></td>
                    <td><span class="badge"><?= htmlspecialchars($c["status"]) ?></span></td>
                    <td>
                        <form method="POST" action="../php/admin/toggle_academic_status.php" style="display:inline;">
                            <input type="hidden" name="type" value="college">
                            <input type="hidden" name="id" value="<?= (int) $c["id"] ?>">
                            <input type="hidden" name="status" value="<?= $c["status"] === "active" ? "inactive" : "active" ?>">
                            <button class="btn small" type="submit"><?= $c["status"] === "active" ? "Deactivate" : "Activate" ?></button>
                        </form>
                    </td>
                </tr>
            <?php endwhile; endif; ?>
            </tbody>
        </table>
    </div>
</section>
</div>

<!-- ===================== DEPARTMENTS ===================== -->
<div class="two-panels" id="departments">
<section class="panel">
    <h2>Add Department</h2>
    <form method="POST" action="../php/admin/create_department.php">
        <label>College</label>
        <select name="college_id" required>
            <option value="">Select college</option>
            <?php while ($c = $colleges_for_select->fetch_assoc()): ?>
                <option value="<?= (int) $c["id"] ?>"><?= htmlspecialchars($c["name"]) ?></option>
            <?php endwhile; ?>
        </select>
        <label>Department Name</label>
        <input type="text" name="name" placeholder="e.g. Department of Computer Science" required>
        <label>Department Code</label>
        <input type="text" name="code" placeholder="e.g. DCS" maxlength="20" required>
        <button class="btn primary" style="width:100%;">Add Department</button>
    </form>
</section>
<section class="panel">
    <h2>Departments</h2>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Name</th><th>College</th><th>Status</th><th></th></tr></thead>
            <tbody>
            <?php if ($departments->num_rows === 0): ?>
                <tr><td colspan="4" style="text-align:center;padding:20px;color:#8a93a3;">No departments added yet.</td></tr>
            <?php else: while ($d = $departments->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($d["name"]) ?> <small>(<?= htmlspecialchars($d["code"]) ?>)</small></td>
                    <td><?= htmlspecialchars($d["college_name"]) ?></td>
                    <td><span class="badge"><?= htmlspecialchars($d["status"]) ?></span></td>
                    <td>
                        <form method="POST" action="../php/admin/toggle_academic_status.php" style="display:inline;">
                            <input type="hidden" name="type" value="department">
                            <input type="hidden" name="id" value="<?= (int) $d["id"] ?>">
                            <input type="hidden" name="status" value="<?= $d["status"] === "active" ? "inactive" : "active" ?>">
                            <button class="btn small" type="submit"><?= $d["status"] === "active" ? "Deactivate" : "Activate" ?></button>
                        </form>
                    </td>
                </tr>
            <?php endwhile; endif; ?>
            </tbody>
        </table>
    </div>
</section>
</div>

<!-- ===================== PROGRAMS ===================== -->
<div class="two-panels" id="programs">
<section class="panel">
    <h2>Add Program</h2>
    <form method="POST" action="../php/admin/create_program.php">
        <label>Department</label>
        <select name="department_id" required>
            <option value="">Select department</option>
            <?php while ($d = $departments_for_select->fetch_assoc()): ?>
                <option value="<?= (int) $d["id"] ?>"><?= htmlspecialchars($d["college_name"]) ?> — <?= htmlspecialchars($d["name"]) ?></option>
            <?php endwhile; ?>
        </select>
        <label>Program Name</label>
        <input type="text" name="name" placeholder="e.g. Diploma in Information Communication Technology" required>
        <label>Program Code</label>
        <input type="text" name="code" placeholder="e.g. DICT" maxlength="30" required>
        <label>Level</label>
        <select name="level_type" required>
            <option value="certificate">Certificate</option>
            <option value="diploma">Diploma</option>
            <option value="bachelor">Bachelor</option>
            <option value="masters">Masters</option>
        </select>
        <label>Duration (years)</label>
        <input type="number" name="duration_years" min="1" max="8" value="3" required>
        <button class="btn primary" style="width:100%;">Add Program</button>
    </form>
</section>
<section class="panel">
    <h2>Programs</h2>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Name</th><th>Department</th><th>Level</th><th>Status</th><th></th></tr></thead>
            <tbody>
            <?php if ($programs->num_rows === 0): ?>
                <tr><td colspan="5" style="text-align:center;padding:20px;color:#8a93a3;">No programs added yet.</td></tr>
            <?php else: while ($p = $programs->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($p["name"]) ?> <small>(<?= htmlspecialchars($p["code"]) ?>)</small></td>
                    <td><?= htmlspecialchars($p["department_name"]) ?></td>
                    <td><?= htmlspecialchars(ucfirst($p["level_type"])) ?> · <?= (int) $p["duration_years"] ?>yr</td>
                    <td><span class="badge"><?= htmlspecialchars($p["status"]) ?></span></td>
                    <td>
                        <form method="POST" action="../php/admin/toggle_academic_status.php" style="display:inline;">
                            <input type="hidden" name="type" value="program">
                            <input type="hidden" name="id" value="<?= (int) $p["id"] ?>">
                            <input type="hidden" name="status" value="<?= $p["status"] === "active" ? "inactive" : "active" ?>">
                            <button class="btn small" type="submit"><?= $p["status"] === "active" ? "Deactivate" : "Activate" ?></button>
                        </form>
                    </td>
                </tr>
            <?php endwhile; endif; ?>
            </tbody>
        </table>
    </div>
</section>
</div>

</main>
</div>
<script src="../js/session_timeout.js"></script>
</body>
</html>
