<?php

require_once "../includes/cr_auth.php";
require_once "../includes/cloudinary_helper.php";

$module_stmt = $conn->prepare("
    SELECT m.id, m.code, m.name
    FROM modules m
    INNER JOIN classes c ON c.program_id = m.program_id
    WHERE c.id = ?
    ORDER BY m.code ASC
");
$module_stmt->bind_param('i', $crs_class_id);
$module_stmt->execute();
$modules = $module_stmt->get_result();

$notes_stmt = $conn->prepare("
    SELECT n.id, n.title, n.file_path, n.file_size, n.created_at,
           m.code AS module_code, m.name AS module_name,
           u.name AS uploaded_by_name
    FROM notes n
    INNER JOIN modules m ON m.id = n.module_id
    INNER JOIN classes c ON c.program_id = m.program_id
    INNER JOIN users u ON u.id = n.uploaded_by
    WHERE c.id = ?
    ORDER BY n.created_at DESC
");
$notes_stmt->bind_param('i', $crs_class_id);
$notes_stmt->execute();
$notes = $notes_stmt->get_result();

$success = $_GET['success'] ?? '';
$error = $_GET['error'] ?? '';
?>

<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Notes | UniConnect</title>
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
            <h1>Notes</h1>
            <p>Upload notes for your class modules. Every student in <?= htmlspecialchars($crs_class_name) ?> will see them.</p>
        </div>
    </header>

    <?php if ($success): ?><div class="crs-alert success"><?= htmlspecialchars($success) ?></div><?php endif; ?>
    <?php if ($error): ?><div class="crs-alert error"><?= htmlspecialchars($error) ?></div><?php endif; ?>

    <section class="crs-card">
        <h2>Upload a Note</h2>
        <form action="../php/cr/create_note.php" method="POST" enctype="multipart/form-data">
            <div class="crs-form-group">
                <label for="title">Note Title</label>
                <input type="text" name="title" id="title" maxlength="180" placeholder="e.g. Chapter 3 Lecture Notes" required>
            </div>
            <div class="crs-form-group">
                <label for="module_id">Module</label>
                <select name="module_id" id="module_id" required>
                    <option value="">Select module</option>
                    <?php while ($m = $modules->fetch_assoc()): ?>
                        <option value="<?= (int) $m['id'] ?>"><?= htmlspecialchars($m['code']) ?> - <?= htmlspecialchars($m['name']) ?></option>
                    <?php endwhile; $module_stmt->close(); ?>
                </select>
            </div>
            <div class="crs-form-group">
                <label for="note_file">File</label>
                <input type="file" name="note_file" id="note_file" accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx" required>
            </div>
            <button type="submit" class="crs-btn crs-btn-primary">Upload Note</button>
        </form>
    </section>

    <section class="crs-card">
        <h2>Uploaded Notes</h2>
        <?php if ($notes->num_rows === 0): ?>
            <div class="crs-empty">No notes have been uploaded for your class yet.</div>
        <?php else: ?>
            <div class="crs-table-wrap">
                <table class="crs-table">
                    <thead><tr><th>Title</th><th>Module</th><th>Uploaded By</th><th>Size</th><th>Date</th><th></th></tr></thead>
                    <tbody>
                    <?php while ($n = $notes->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($n['title']) ?></td>
                            <td><?= htmlspecialchars($n['module_code']) ?></td>
                            <td><?= htmlspecialchars($n['uploaded_by_name']) ?></td>
                            <td><?= number_format(((int) $n['file_size']) / 1024, 1) ?> KB</td>
                            <td><?= htmlspecialchars($n['created_at']) ?></td>
                            <td><a class="crs-btn" href="<?= htmlspecialchars(asset_url($n['file_path'])) ?>" target="_blank" rel="noopener">View</a></td>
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
