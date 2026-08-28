<?php
require_once '../includes/student_auth.php';
require_once '../includes/cloudinary_helper.php';

$notes = [];
if ($program_id !== null) {
    $stmt = $conn->prepare("SELECT n.id, n.title, n.file_path, n.file_size, n.created_at,
                                   m.code AS module_code, m.name AS module_name,
                                   u.name AS uploaded_by_name
                            FROM notes n
                            INNER JOIN modules m ON m.id = n.module_id
                            INNER JOIN users u ON u.id = n.uploaded_by
                            WHERE m.program_id = ?
                            ORDER BY n.created_at DESC");
    $stmt->bind_param('i', $program_id);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) $notes[] = $row;
    $stmt->close();
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Notes | UniConnect</title>
    <link rel="stylesheet" href="../Css/student_dashboard.css">
    <?php include __DIR__ . "/../includes/pwa_head_sub.php"; ?>
</head>
<body data-timeout-seconds="90" data-logout-url="../php/logout.php">
<div class="layout">
<?php include '../includes/student_sidebar.php'; ?>
<main class="content">
    <header class="topbar"><div><h1>Notes</h1><p>Notes published for your programme. View and download only.</p></div></header>
    <section class="grid">
        <?php if (!$notes): ?>
            <div class="empty-state">
                <div class="icon">📄</div>
                <h3>No notes uploaded yet</h3>
                <p>Your lecturers or class rep have not uploaded notes for your programme.</p>
            </div>
        <?php else: ?>
            <?php foreach ($notes as $note):
                $ext = strtolower(pathinfo($note['file_path'], PATHINFO_EXTENSION));
                $badge = 'other'; $label = strtoupper($ext ?: 'FILE');
                if ($ext === 'pdf') { $badge = 'pdf'; }
                elseif (in_array($ext, ['doc', 'docx'], true)) { $badge = 'doc'; $label = 'Word'; }
                elseif (in_array($ext, ['xls', 'xlsx', 'csv'], true)) { $badge = 'excel'; $label = 'Excel'; }
                elseif (in_array($ext, ['ppt', 'pptx'], true)) { $badge = 'ppt'; $label = 'PowerPoint'; }
            ?>
                <div class="card">
                    <span class="file-badge <?= $badge ?>"><?= htmlspecialchars($label) ?></span>
                    <h3><?= htmlspecialchars($note['title']) ?></h3>
                    <p><strong><?= htmlspecialchars($note['module_code']) ?></strong> — <?= htmlspecialchars($note['module_name']) ?></p>
                    <p>Uploaded by: <?= htmlspecialchars($note['uploaded_by_name']) ?></p>
                    <small><?= htmlspecialchars($note['created_at']) ?> · <?= number_format(((int)$note['file_size']) / 1024, 1) ?> KB</small>
                    <p style="margin-top:10px;">
                        <a class="btn" href="<?= htmlspecialchars(asset_url($note['file_path'])) ?>" target="_blank" rel="noopener">View</a>
                        <a class="btn btn-secondary" href="<?= htmlspecialchars(asset_url($note['file_path'])) ?>" target="_blank" rel="noopener">Download</a>
                    </p>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </section>
</main>
</div>
<script src="../js/app.js"></script>
<script src="../js/session_timeout.js"></script>
</body>
</html>
