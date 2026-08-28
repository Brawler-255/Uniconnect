<?php
$page_title = 'Feedback | UniConnect';
$page_heading = 'Feedback & Reports';
require_once __DIR__ . "/../includes/admin_auth.php";
require_once __DIR__ . "/../php/db_con.php";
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

<?php
$stmt=$conn->prepare("
SELECT f.*,u.name,u.email,u.role,s.registration_number
FROM feedback f
JOIN users u ON u.id=f.user_id
LEFT JOIN students s ON s.user_id=f.user_id
ORDER BY FIELD(f.status,'pending','reviewing','resolved','rejected'),f.id DESC
");
$stmt->execute();$feedback=$stmt->get_result();
?>
<section class="panel">
<div class="panel-head"><div><h2>Feedback & reports from students and CRs</h2><p>Reply and update the case status.</p></div></div>
<div class="feedback-list">
<?php if($feedback->num_rows===0): ?>
<div class="empty">No feedback or reports found.</div>
<?php else: while($f=$feedback->fetch_assoc()): ?>
<article class="feedback-item">
<div class="feedback-meta">
<div><strong><?= htmlspecialchars($f["subject"]) ?></strong><br><small><?= htmlspecialchars($f["name"]) ?> (<?= htmlspecialchars(ucfirst($f["role"])) ?>)<?= $f["registration_number"] ? ' · ' . htmlspecialchars($f["registration_number"]) : '' ?></small></div>
<span class="badge <?= $f["status"] ?>"><?= htmlspecialchars($f["status"]) ?></span>
</div>
<div class="feedback-message"><span class="badge neutral"><?= htmlspecialchars($f["type"]) ?></span><p><?= nl2br(htmlspecialchars($f["message"])) ?></p></div>
<form method="POST" action="../php/feedback_action.php">
<input type="hidden" name="feedback_id" value="<?= (int)$f["id"] ?>">
<label>Status</label>
<select name="status">
<?php foreach(["pending","reviewing","resolved","rejected"] as $st): ?>
<option value="<?= $st ?>" <?= $f["status"]===$st?'selected':'' ?>><?= ucfirst($st) ?></option>
<?php endforeach; ?>
</select>
<label>Admin response</label>
<textarea name="admin_response" rows="3" placeholder="Write a response to the student..."><?= htmlspecialchars($f["admin_response"] ?? "") ?></textarea>
<button class="btn primary" type="submit">Save Response</button>
</form>
</article>
<?php endwhile; endif; ?>
</div>
</section>

</main>
</div>
<script src="../js/session_timeout.js"></script>
</body>
</html>
