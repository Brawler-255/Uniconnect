<?php
require_once '../includes/student_auth.php';
require_once '../includes/cloudinary_helper.php';

$announcements = [];
$stmt = $conn->prepare("SELECT a.id, a.title, a.message, a.type, a.created_at, a.attachment_path, a.attachment_type, u.name AS posted_by
                        FROM announcements a
                        INNER JOIN users u ON u.id = a.created_by
                        WHERE a.class_id IS NULL OR a.class_id = ?
                        ORDER BY a.created_at DESC");
$stmt->bind_param('i', $class_id);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) $announcements[] = $row;
$stmt->close();
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Announcements | UniConnect</title>
    <link rel="stylesheet" href="../Css/student_dashboard.css">
    <?php include __DIR__ . "/../includes/pwa_head_sub.php"; ?>
</head>
<body data-timeout-seconds="90" data-logout-url="../php/logout.php">
<div class="layout">
<?php include '../includes/student_sidebar.php'; ?>
<main class="content">
    <header class="topbar"><div><h1>Announcements</h1><p>Official announcements for you and your class.</p></div></header>
    <section class="grid">
        <?php if (!$announcements): ?>
            <div class="empty-state">
                <div class="icon">📣</div>
                <h3>No announcements yet</h3>
                <p>There are no announcements available at the moment.</p>
            </div>
        <?php else: ?>
            <?php foreach ($announcements as $a): ?>
                <article class="card">
                    <span class="item-tag"><?= htmlspecialchars(ucfirst($a['type'])) ?></span>
                    <h3><?= htmlspecialchars($a['title']) ?></h3>
                    <small><?= htmlspecialchars($a['created_at']) ?> · <?= htmlspecialchars($a['posted_by']) ?></small>
                    <p style="margin-top:10px;"><?= nl2br(htmlspecialchars($a['message'])) ?></p>

                    <?php if (!empty($a['attachment_path'])): ?>
                        <div class="announcement-attachment">
                            <?php if ($a['attachment_type'] === 'image'): ?>
                                <img src="<?= htmlspecialchars(asset_url($a['attachment_path'])) ?>" alt="Announcement image">
                            <?php else:
                                $ext = strtoupper(pathinfo($a['attachment_path'], PATHINFO_EXTENSION));
                            ?>
                                <a class="btn btn-secondary" href="<?= htmlspecialchars(asset_url($a['attachment_path'])) ?>" target="_blank" rel="noopener">
                                    Open attachment (<?= htmlspecialchars($ext) ?>)
                                </a>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>
        <?php endif; ?>
    </section>
</main>
</div>
<script src="../js/app.js"></script>
<script src="../js/session_timeout.js"></script>
</body>
</html>
