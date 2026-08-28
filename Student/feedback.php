<?php
require_once '../includes/student_auth.php';

$success = $_GET['success'] ?? '';
$error = $_GET['error'] ?? '';

$feedbacks = [];
$stmt = $conn->prepare("
    SELECT id, type, subject, message, status, admin_response, created_at, updated_at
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
    <title>Feedback &amp; Reports | UniConnect</title>
    <link rel="stylesheet" href="../Css/student_dashboard.css">
    <?php include __DIR__ . "/../includes/pwa_head_sub.php"; ?>
</head>
<body data-timeout-seconds="90" data-logout-url="../php/logout.php">
<div class="layout">
    <?php include '../includes/student_sidebar.php'; ?>

    <main class="content">
        <header class="topbar">
            <div>
                <h1>Feedback &amp; Reports</h1>
                <p>Share suggestions, report problems, or send a complaint directly to the administration.</p>
            </div>
        </header>

        <?php if ($success): ?>
            <div class="alert success">✓ <?= htmlspecialchars($success) ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert error">⚠ <?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <div class="composer-grid">
            <section class="card">
                <h2 style="margin-bottom:4px;">Send a Message</h2>
                <p style="color:#8a93a3;font-size:12px;margin-bottom:22px;">Your message will be sent to administration.</p>

                <form class="feedback-form" action="../php/feedback_handler.php" method="POST" data-validate data-prevent-double>
                    <label>What would you like to send?</label>
                    <div class="type-options">
                        <div class="type-option">
                            <input type="radio" name="type" id="suggestion" value="suggestion" required>
                            <label for="suggestion"><strong>Suggestion</strong><span>Share an idea</span></label>
                        </div>
                        <div class="type-option">
                            <input type="radio" name="type" id="complaint" value="complaint">
                            <label for="complaint"><strong>Complaint</strong><span>Raise an issue</span></label>
                        </div>
                        <div class="type-option">
                            <input type="radio" name="type" id="report" value="report">
                            <label for="report"><strong>Report</strong><span>Report a problem</span></label>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="subject">Subject</label>
                        <input type="text" name="subject" id="subject" maxlength="160" placeholder="What is this message about?" required>
                    </div>

                    <div class="form-group">
                        <label for="message">Message</label>
                        <textarea name="message" id="message" maxlength="3000" placeholder="Please describe your suggestion, complaint or report clearly..." required></textarea>
                    </div>

                    <button type="submit" class="btn btn-block">Send to Administration</button>
                </form>
            </section>

            <aside class="info-panel">
                <h2>How it works</h2>
                <p>Your feedback is sent directly to the UniConnect administration team.</p>

                <div class="info-item">
                    <div class="info-number">1</div>
                    <div><strong>Submit</strong><span>Choose the type of message and describe your issue clearly.</span></div>
                </div>
                <div class="info-item">
                    <div class="info-number">2</div>
                    <div><strong>Under Review</strong><span>Administration will review your message.</span></div>
                </div>
                <div class="info-item">
                    <div class="info-number">3</div>
                    <div><strong>Get a Response</strong><span>Return to this page to see the administrator's response.</span></div>
                </div>
            </aside>
        </div>

        <section>
            <div class="topbar" style="margin-bottom:16px;">
                <h2 style="font-size:20px;">My Submissions</h2>
                <span class="badge" style="background:#f2f4f7;color:#667085;">
                    <?= count($feedbacks) ?> submission<?= count($feedbacks) === 1 ? '' : 's' ?>
                </span>
            </div>

            <?php if (!$feedbacks): ?>
                <div class="empty-state">
                    <div class="icon">✉️</div>
                    <h3>No submissions yet</h3>
                    <p>Your feedback and reports will appear here after you submit them.</p>
                </div>
            <?php else: ?>
                <?php foreach ($feedbacks as $f):
                    $status = strtolower($f['status']);
                ?>
                    <article class="item-card">
                        <div class="item-card-header">
                            <div>
                                <h3><?= htmlspecialchars($f['subject']) ?></h3>
                                <span class="item-date">Submitted <?= htmlspecialchars($f['created_at']) ?></span>
                            </div>
                            <span class="badge badge-<?= htmlspecialchars($status) ?>"><?= htmlspecialchars(ucfirst($f['status'])) ?></span>
                        </div>
                        <div class="item-card-body">
                            <span class="item-tag"><?= htmlspecialchars($f['type']) ?></span>
                            <p style="color:#475467;font-size:13px;line-height:1.7;"><?= nl2br(htmlspecialchars($f['message'])) ?></p>

                            <div class="admin-response">
                                <div class="admin-response-title">Administration Response</div>
                                <p>
                                    <?php if ($f['admin_response']): ?>
                                        <?= nl2br(htmlspecialchars($f['admin_response'])) ?>
                                    <?php else: ?>
                                        No response yet. Administration will respond here.
                                    <?php endif; ?>
                                </p>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            <?php endif; ?>
        </section>
    </main>
</div>
<script src="../js/app.js"></script>
<script src="../js/forms.js"></script>
<script src="../js/session_timeout.js"></script>
</body>
</html>
