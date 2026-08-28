<?php

require_once "../includes/cr_auth.php";

// Semesters for the dropdown (grouped implicitly by academic year name).
$semesters = $conn->query("
    SELECT s.id, s.name, ay.name AS academic_year
    FROM semesters s
    INNER JOIN academic_years ay ON ay.id = s.academic_year_id
    WHERE s.status = 'active'
    ORDER BY ay.name DESC, s.name ASC
");

// Modules belonging to this CR's own programme.
$stmt = $conn->prepare("
    SELECT m.id, m.code, m.name, s.name AS semester_name
    FROM modules m
    INNER JOIN classes c ON c.program_id = m.program_id
    INNER JOIN semesters s ON s.id = m.semester_id
    WHERE c.id = ?
    ORDER BY m.code ASC
");
$stmt->bind_param('i', $crs_class_id);
$stmt->execute();
$modules = $stmt->get_result();

$success = $_GET['success'] ?? '';
$error = $_GET['error'] ?? '';
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Modules | UniConnect</title>
<link rel="stylesheet" href="../Css/cr.css">
    <?php include __DIR__ . "/../includes/pwa_head_sub.php"; ?>
</head>

<body data-timeout-seconds="90" data-logout-url="../php/logout.php">
<div class="crs-layout">
<?php include "../includes/cr_sidebar.php"; ?>

<main class="crs-content">
    <header class="crs-topbar">
        <div>
            <span class="crs-eyebrow">CLASS MANAGEMENT</span>
            <h1>Modules</h1>
            <p>Add the modules you are studying this semester for <?= htmlspecialchars($crs_class_name) ?>.</p>
        </div>
    </header>

    <?php if ($success): ?><div class="crs-alert success"><?= htmlspecialchars($success) ?></div><?php endif; ?>
    <?php if ($error): ?><div class="crs-alert error"><?= htmlspecialchars($error) ?></div><?php endif; ?>

    <section class="crs-card">
        <h2>Add a Module</h2>
        <form action="../php/cr/create_module.php" method="POST">
            <div class="crs-form-group">
                <label for="code">Module Code</label>
                <input type="text" name="code" id="code" maxlength="30" placeholder="e.g. IT 6124" required>
            </div>
            <div class="crs-form-group">
                <label for="name">Module Name</label>
                <input type="text" name="name" id="name" maxlength="160" placeholder="e.g. Introduction to Database" required>
            </div>
            <div class="crs-form-group">
                <label for="semester_id">Semester</label>
                <select name="semester_id" id="semester_id" required>
                    <option value="">Select semester</option>
                    <?php while ($s = $semesters->fetch_assoc()): ?>
                        <option value="<?= (int) $s['id'] ?>"><?= htmlspecialchars($s['academic_year']) ?> - <?= htmlspecialchars($s['name']) ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <button type="submit" class="crs-btn crs-btn-primary">Add Module</button>
        </form>
    </section>

    <section class="crs-card">
        <h2>My Programme's Modules</h2>
        <?php if ($modules->num_rows === 0): ?>
            <div class="crs-empty">No modules have been added for your programme yet.</div>
        <?php else: ?>
            <div class="crs-table-wrap">
                <table class="crs-table">
                    <thead><tr><th>Code</th><th>Name</th><th>Semester</th></tr></thead>
                    <tbody>
                    <?php while ($m = $modules->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($m['code']) ?></td>
                            <td><?= htmlspecialchars($m['name']) ?></td>
                            <td><?= htmlspecialchars($m['semester_name']) ?></td>
                        </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
</main>
</div>
<script src="../js/app.js"></script>
<script src="../js/session_timeout.js"></script>
</body>
</html>
