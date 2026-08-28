<?php

require_once "../includes/cr_auth.php";
require_once "../includes/cloudinary_helper.php";

$stmt = $conn->prepare("
    SELECT a.id, a.title, a.message, a.type, a.created_at, a.attachment_path, a.attachment_type,
           u.name AS posted_by, u.id AS posted_by_id
    FROM announcements a
    INNER JOIN users u ON u.id = a.created_by
    WHERE a.class_id IS NULL OR a.class_id = ?
    ORDER BY a.created_at DESC
");
$stmt->bind_param('i', $crs_class_id);
$stmt->execute();
$announcements = $stmt->get_result();

$success = $_GET['success'] ?? '';
$error = $_GET['error'] ?? '';
?>

<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Announcements | UniConnect</title>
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
            <h1>Announcements</h1>
            <p>Post announcements to <?= htmlspecialchars($crs_class_name) ?>, and view what admin has posted.</p>
        </div>
    </header>

    <?php if ($success): ?><div class="crs-alert success"><?= htmlspecialchars($success) ?></div><?php endif; ?>
    <?php if ($error): ?><div class="crs-alert error"><?= htmlspecialchars($error) ?></div><?php endif; ?>

    <section class="crs-card">
        <h2>New Announcement</h2>
        <form action="../php/cr/create_announcement.php" method="POST" enctype="multipart/form-data">
            <div class="crs-form-group">
                <label for="title">Title</label>
                <input type="text" name="title" id="title" maxlength="180" required>
            </div>
            <div class="crs-form-group">
                <label for="type">Type</label>
                <select name="type" id="type">
                    <?php foreach (['general', 'lesson', 'quiz', 'test', 'assignment', 'discussion', 'urgent'] as $t): ?>
                        <option value="<?= $t ?>"><?= ucfirst($t) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="crs-form-group">
                <label for="message">Message</label>
                <textarea name="message" id="message" rows="6" required></textarea>
            </div>
            <div class="crs-form-group">
                <label for="attachment">Attachment (optional)</label>
                <input type="file" name="attachment" id="attachment" accept=".jpg,.jpeg,.png,.gif,.webp,.pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx">
                <small>Images, PDF, Word, Excel or PowerPoint. Maximum 15MB.</small>
            </div>
            <button type="submit" class="crs-btn crs-btn-primary">Publish to My Class</button>
        </form>
    </section>

    <section class="crs-card">
        <h2>All Announcements</h2>
        <?php if ($announcements->num_rows === 0): ?>
            <div class="crs-empty">No announcements yet.</div>
        <?php else: ?>
            <?php while ($a = $announcements->fetch_assoc()): ?>
                <article class="crs-item">
                    <div class="crs-item-header">
                        <h3><?= htmlspecialchars($a['title']) ?></h3>
                        <span class="crs-tag"><?= htmlspecialchars(ucfirst($a['type'])) ?></span>
                    </div>
                    <small><?= htmlspecialchars($a['created_at']) ?> · <?= htmlspecialchars($a['posted_by']) ?></small>
                    <p><?= nl2br(htmlspecialchars($a['message'])) ?></p>
                    <?php if (!empty($a['attachment_path'])): ?>
                        <?php if ($a['attachment_type'] === 'image'): ?>
                            <img src="<?= htmlspecialchars(asset_url($a['attachment_path'])) ?>" alt="Attachment" style="max-width:100%;border-radius:8px;margin-top:10px;">
                        <?php else: ?>
                            <p><a class="crs-btn" href="<?= htmlspecialchars(asset_url($a['attachment_path'])) ?>" target="_blank" rel="noopener">Open attachment</a></p>
                        <?php endif; ?>
                    <?php endif; ?>
                </article>
            <?php endwhile; ?>
        <?php endif; ?>
    </section>
</main>
</div>
<script src="../js/app.js"></script>
<script src="../js/session_timeout.js"></script>
</body>
</html>
