<?php

require_once __DIR__ . "/../includes/student_auth.php";

$announcement_count = 0;
$notes_count = 0;
$printing_count = 0;
$feedback_count = 0;

$stmt = $conn->prepare("SELECT COUNT(*) AS total FROM announcements WHERE class_id IS NULL OR class_id = ?");
$stmt->bind_param('i', $class_id);
$stmt->execute();
$announcement_count = (int) $stmt->get_result()->fetch_assoc()['total'];
$stmt->close();

if ($program_id !== null) {
    $stmt = $conn->prepare("SELECT COUNT(*) AS total
                            FROM notes n
                            INNER JOIN modules m ON m.id = n.module_id
                            WHERE m.program_id = ?");
    $stmt->bind_param('i', $program_id);
    $stmt->execute();
    $notes_count = (int) $stmt->get_result()->fetch_assoc()['total'];
    $stmt->close();
}

$stmt = $conn->prepare("SELECT COUNT(*) AS total FROM print_orders WHERE student_id = ?");
$stmt->bind_param('i', $student_id);
$stmt->execute();
$printing_count = (int) $stmt->get_result()->fetch_assoc()['total'];
$stmt->close();

$stmt = $conn->prepare("SELECT COUNT(*) AS total FROM feedback WHERE user_id = ?");
$stmt->bind_param('i', $user_id);
$stmt->execute();
$feedback_count = (int) $stmt->get_result()->fetch_assoc()['total'];
$stmt->close();

$stmt = $conn->prepare("SELECT title, type, created_at
                        FROM announcements
                        WHERE class_id IS NULL OR class_id = ?
                        ORDER BY created_at DESC LIMIT 5");
$stmt->bind_param('i', $class_id);
$stmt->execute();
$latest_announcements = $stmt->get_result();

$timetable_count = 0;
if ($class_id !== null) {
    $stmt = $conn->prepare("SELECT COUNT(*) AS total FROM timetables WHERE class_id = ?");
    $stmt->bind_param('i', $class_id);
    $stmt->execute();
    $timetable_count = (int) $stmt->get_result()->fetch_assoc()['total'];
    $stmt->close();
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Student Dashboard | UniConnect</title>
    <link rel="stylesheet" href="../Css/student_dashboard.css">
    <?php include __DIR__ . "/../includes/pwa_head_sub.php"; ?>
</head>
<body data-timeout-seconds="90" data-logout-url="../php/logout.php">
<div class="layout">
    <?php include '../includes/student_sidebar.php'; ?>

    <main class="content">
        <header class="topbar">
            <div>
                <h1>Welcome, <?= htmlspecialchars($student['full_name']) ?></h1>
                <p><?= htmlspecialchars($student['registration_number']) ?> · <?= htmlspecialchars($student['program_name'] ?? 'Student') ?></p>
            </div>
        </header>

        <section class="grid">
            <a class="card" href="timetable.php"><h3>Timetable</h3><p><?= $timetable_count ?> session(s) scheduled for your class.</p></a>
            <a class="card" href="notes.php"><h3>Notes</h3><p><?= $notes_count ?> notes available for your programme.</p></a>
            <a class="card" href="announcements.php"><h3>Announcements</h3><p><?= $announcement_count ?> announcements available to you.</p></a>
            <a class="card" href="printing.php"><h3>Printing</h3><p><?= $printing_count ?> printing record(s).</p></a>
            <a class="card" href="feedback.php"><h3>Feedback / Reports</h3><p><?= $feedback_count ?> report(s) submitted.</p></a>
        </section>

        <section class="card">
            <h3>Student Information</h3>
            <p><strong>Name:</strong> <?= htmlspecialchars($student['full_name']) ?></p>
            <p><strong>Registration:</strong> <?= htmlspecialchars($student['registration_number']) ?></p>
            <p><strong>Class:</strong> <?= htmlspecialchars($student['class_name'] ?? 'Not assigned') ?></p>
            <p><strong>Level:</strong> <?= htmlspecialchars($student['level_name'] ?? 'Not assigned') ?></p>
            <p><strong>Academic Year:</strong> <?= htmlspecialchars($student['academic_year'] ?? 'Not assigned') ?></p>
            <p><strong>Payment Status:</strong> <?= htmlspecialchars(ucfirst($student['payment_status'])) ?></p>
        </section>

        <section class="card">
            <h3>Latest Announcements</h3>
            <?php if ($latest_announcements->num_rows === 0): ?>
                <p>No announcements available.</p>
            <?php else: ?>
                <?php while ($row = $latest_announcements->fetch_assoc()): ?>
                    <div style="padding:12px 0;border-bottom:1px solid #eee;">
                        <strong><?= htmlspecialchars($row['title']) ?></strong>
                        <small style="display:block;opacity:.7;"><?= htmlspecialchars(ucfirst($row['type'])) ?> · <?= htmlspecialchars($row['created_at']) ?></small>
                    </div>
                <?php endwhile; ?>
            <?php endif; ?>
        </section>
    </main>
</div>
<script src="../js/app.js"></script>
<script src="../js/alerts.js"></script>
<script src="../js/session_timeout.js"></script>
</body>
</html>
<?php $stmt->close(); ?>
