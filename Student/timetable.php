<?php
require_once '../includes/student_auth.php';

$rows = [];
if ($class_id !== null) {
    $stmt = $conn->prepare("SELECT t.day_of_week, t.start_time, t.end_time, t.room, t.venue_id,
                                   v.block AS venue_block, v.name AS venue_name, v.direction AS venue_direction,
                                   m.code AS module_code, m.name AS module_name,
                                   l.name AS lecturer_name
                            FROM timetables t
                            INNER JOIN modules m ON m.id = t.module_id
                            LEFT JOIN lecturers l ON l.id = t.lecturer_id
                            LEFT JOIN venues v ON v.id = t.venue_id
                            WHERE t.class_id = ?
                            ORDER BY FIELD(t.day_of_week,'Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'), t.start_time");
    $stmt->bind_param('i', $class_id);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) $rows[] = $row;
    $stmt->close();
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Timetable | UniConnect</title>
    <link rel="stylesheet" href="../Css/student_dashboard.css">
    <?php include __DIR__ . "/../includes/pwa_head_sub.php"; ?>
</head>
<body data-timeout-seconds="90" data-logout-url="../php/logout.php">
<div class="layout">
<?php include '../includes/student_sidebar.php'; ?>
<main class="content">
    <header class="topbar"><div><h1>Timetable</h1><p>Your class timetable. This page is view-only.</p></div></header>
    <section class="card">
        <?php if (!$rows): ?>
            <div class="empty-state">
                <div class="icon">🗓️</div>
                <h3>No timetable uploaded yet</h3>
                <p>Your class representative or admin hasn't published a timetable yet.</p>
            </div>
        <?php else: ?>
            <div class="table-wrap">
                <table class="data-table">
                    <thead><tr>
                        <th>Day</th>
                        <th>Time</th>
                        <th>Module</th>
                        <th>Lecturer</th>
                        <th>Room</th>
                    </tr></thead>
                    <tbody>
                    <?php foreach ($rows as $i => $row): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['day_of_week']) ?></td>
                            <td><?= htmlspecialchars(substr($row['start_time'],0,5)) ?> - <?= htmlspecialchars(substr($row['end_time'],0,5)) ?></td>
                            <td><strong><?= htmlspecialchars($row['module_code']) ?></strong><br><?= htmlspecialchars($row['module_name']) ?></td>
                            <td><?= htmlspecialchars($row['lecturer_name'] ?? 'Not assigned') ?></td>
                            <td>
                                <?php if (!empty($row['venue_id'])): ?>
                                    <a href="#" class="venue-link" data-modal-open="venue-modal-<?= $i ?>"><?= htmlspecialchars($row['venue_name']) ?></a>
                                    <div class="modal" id="venue-modal-<?= $i ?>">
                                        <div class="modal-content">
                                            <div class="modal-header"><h2><?= htmlspecialchars($row['venue_name']) ?></h2><button class="modal-close" data-modal-close>&times;</button></div>
                                            <p><strong>Block:</strong> <?= htmlspecialchars($row['venue_block']) ?></p>
                                            <p style="margin-top:10px;"><strong>Direction:</strong><br><?= nl2br(htmlspecialchars($row['venue_direction'])) ?></p>
                                        </div>
                                    </div>
                                <?php else: ?>
                                    <?= htmlspecialchars($row['room'] ?? 'Not assigned') ?>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
</main>
</div>
<script src="../js/app.js"></script>
<script src="../js/modal.js"></script>
<script src="../js/session_timeout.js"></script>
</body>
</html>
