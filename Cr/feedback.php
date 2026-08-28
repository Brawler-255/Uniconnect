<?php

require_once "../includes/cr_auth.php";

$success = $_GET['success'] ?? '';
$error = $_GET['error'] ?? '';

$feedbacks = [];
$stmt = $conn->prepare("
    SELECT id, type, subject, message, status, admin_response, created_at
    FROM feedback
    WHERE user_id = ?
    ORDER BY created_at DESC
");
$stmt->bind_param('i', $user_id);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $feedbacks[] = $row;
}
$stmt->close();
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Feedback | UniConnect</title>
<link rel="stylesheet" href="../Css/cr.css">
    <?php include __DIR__ . "/../includes/pwa_head_sub.php"; ?>
</head>

<body data-timeout-seconds="90" data-logout-url="../php/logout.php">
<div class="crs-layout">
<?php include "../includes/cr_sidebar.php"; ?>

<main class="crs-content">
    <header class="crs-topbar">
        <div>
            <span class="crs-eyebrow">COMMUNICATION</span>
            <h1>Feedback</h1>
            <p>Talk directly to administration about any issue with the system or your class.</p>
        </div>
    </header>

    <?php if ($success): ?><div class="crs-alert success"><?= htmlspecialchars($success) ?></div><?php endif; ?>
    <?php if ($error): ?><div class="crs-alert error"><?= htmlspecialchars($error) ?></div><?php endif; ?>

    <section class="crs-card">
        <h2>Send a Message to Administration</h2>
        <form action="../php/cr/cr_feedback_handler.php" method="POST">
            <div class="crs-form-group">
                <label for="type">Type</label>
                <select name="type" id="type" required>
                    <option value="suggestion">Suggestion</option>
                    <option value="complaint">Complaint</option>
                    <option value="report">Report a Problem</option>
                </select>
            </div>
            <div class="crs-form-group">
                <label for="subject">Subject</label>
                <input type="text" name="subject" id="subject" maxlength="160" placeholder="What is this about?" required>
            </div>
            <div class="crs-form-group">
                <label for="message">Message</label>
                <textarea name="message" id="message" rows="6" placeholder="Describe your issue or suggestion clearly..." required></textarea>
            </div>
            <button type="submit" class="crs-btn crs-btn-primary">Send to Administration</button>
        </form>
    </section>

    <section class="crs-card">
        <h2>My Submissions</h2>
        <?php if (!$feedbacks): ?>
            <div class="crs-empty">No submissions yet.</div>
        <?php else: ?>
            <?php foreach ($feedbacks as $f): ?>
                <article class="crs-item">
                    <div class="crs-item-header">
                        <h3><?= htmlspecialchars($f['subject']) ?></h3>
                        <span class="crs-badge crs-badge-<?= htmlspecialchars(strtolower($f['status'])) ?>"><?= htmlspecialchars(ucfirst($f['status'])) ?></span>
                    </div>
                    <small><?= htmlspecialchars($f['created_at']) ?> · <?= htmlspecialchars(ucfirst($f['type'])) ?></small>
                    <p><?= nl2br(htmlspecialchars($f['message'])) ?></p>
                    <div class="crs-response">
                        <strong>Administration Response:</strong><br>
                        <?= $f['admin_response'] ? nl2br(htmlspecialchars($f['admin_response'])) : 'No response yet.' ?>
                    </div>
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
