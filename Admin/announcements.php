<?php
$page_title = 'Announcements | UniConnect';
$page_heading = 'Announcements';
require_once __DIR__ . "/../includes/admin_auth.php";
require_once __DIR__ . "/../php/db_con.php";

$error = '';
$success = '';

$classes = $conn->query("SELECT id,name FROM classes WHERE status='active' ORDER BY name");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $class_id = ($_POST["class_id"] ?? "") === "" ? null : (int) $_POST["class_id"];
    $title = trim($_POST["title"]);
    $message = trim($_POST["message"]);
    $type = $_POST["type"];
    $uid = (int) $_SESSION["user_id"];

    $attachment_path = null;
    $attachment_type = null;

    if (!empty($_FILES['attachment']['name']) && $_FILES['attachment']['error'] === UPLOAD_ERR_OK) {
        $file = $_FILES['attachment'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $type_map = [
            'jpg' => 'image', 'jpeg' => 'image', 'png' => 'image', 'gif' => 'image', 'webp' => 'image',
            'pdf' => 'pdf',
            'doc' => 'doc', 'docx' => 'doc',
            'xls' => 'excel', 'xlsx' => 'excel',
            'ppt' => 'ppt', 'pptx' => 'ppt',
        ];

        if (!isset($type_map[$ext])) {
            $error = 'Unsupported attachment type. Use an image, PDF, Word, Excel or PowerPoint file.';
        } elseif ($file['size'] > 15 * 1024 * 1024) {
            $error = 'Attachment is too large. Maximum size is 15MB.';
        } else {
            $dir = __DIR__ . "/../uploads/announcements";
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $filename = bin2hex(random_bytes(16)) . "." . $ext;
            if (move_uploaded_file($file['tmp_name'], $dir . "/" . $filename)) {
                $attachment_path = "uploads/announcements/" . $filename;
                $attachment_type = $type_map[$ext];
            } else {
                $error = 'Unable to upload the attachment.';
            }
        }
    }

    if ($error === '' && $title !== '' && $message !== '') {
        $stmt = $conn->prepare("INSERT INTO announcements(created_by,class_id,title,message,type,attachment_path,attachment_type) VALUES(?,?,?,?,?,?,?)");
        $stmt->bind_param("iisssss", $uid, $class_id, $title, $message, $type, $attachment_path, $attachment_type);
        $stmt->execute();
        $stmt->close();
        header("Location: announcements.php?success=" . urlencode("Announcement published."));
        exit;
    } elseif ($error === '') {
        $error = 'Please fill in the title and message.';
    }
}

$rows = $conn->query("SELECT a.*,c.name class_name,u.name creator FROM announcements a JOIN users u ON u.id=a.created_by LEFT JOIN classes c ON c.id=a.class_id ORDER BY a.id DESC");
$success = $_GET['success'] ?? $success;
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

<div class="two-panels">
<section class="panel">
    <h2>Publish Announcement</h2>
    <form method="POST" enctype="multipart/form-data">
        <label>Audience</label>
        <select name="class_id">
            <option value="">All Students</option>
            <?php while ($c = $classes->fetch_assoc()): ?>
                <option value="<?= (int) $c["id"] ?>"><?= htmlspecialchars($c["name"]) ?></option>
            <?php endwhile; ?>
        </select>
        <label>Title</label>
        <input name="title" required>
        <label>Type</label>
        <select name="type">
            <?php foreach (["general","lesson","quiz","test","assignment","discussion","urgent"] as $t): ?>
                <option value="<?= $t ?>"><?= ucfirst($t) ?></option>
            <?php endforeach; ?>
        </select>
        <label>Message</label>
        <textarea name="message" rows="7" required></textarea>
        <label>Attachment (optional)</label>
        <input type="file" name="attachment" accept=".jpg,.jpeg,.png,.gif,.webp,.pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx">
        <p class="hint">Images, PDF, Word, Excel or PowerPoint. Maximum 15MB.</p>
        <button class="btn primary">Publish</button>
    </form>
</section>
<section class="panel">
    <h2>Published Announcements</h2>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Title</th><th>Audience</th><th>Type</th><th>Attachment</th><th>Date</th></tr></thead>
            <tbody>
            <?php while ($a = $rows->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($a["title"]) ?></td>
                    <td><?= htmlspecialchars($a["class_name"] ?? "All Students") ?></td>
                    <td><?= htmlspecialchars($a["type"]) ?></td>
                    <td><?= $a['attachment_path'] ? '<a href="../' . htmlspecialchars($a['attachment_path']) . '" target="_blank" rel="noopener">View</a>' : '—' ?></td>
                    <td><?= htmlspecialchars($a["created_at"]) ?></td>
                </tr>
            <?php endwhile; ?>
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
