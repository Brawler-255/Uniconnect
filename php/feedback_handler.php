<?php
session_start();
require_once __DIR__ . '/db_con.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../Student/feedback.php');
    exit;
}

if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}

$user_id = (int) $_SESSION['user_id'];
$type = trim($_POST['type'] ?? '');
$subject = trim($_POST['subject'] ?? '');
$message = trim($_POST['message'] ?? '');

$allowed_types = ['suggestion', 'complaint', 'report'];

if (!in_array($type, $allowed_types, true) || $subject === '' || $message === '') {
    header('Location: ../Student/feedback.php?error=' . urlencode('Please complete all fields correctly.'));
    exit;
}

// Confirm the logged-in account is actually an active student.
$stmt = $conn->prepare("SELECT id FROM users WHERE id = ? AND role = 'student' AND status = 'active' LIMIT 1");
$stmt->bind_param('i', $user_id);
$stmt->execute();
$valid_student = $stmt->get_result()->num_rows === 1;
$stmt->close();

if (!$valid_student) {
    http_response_code(403);
    exit('Unauthorized.');
}

// feedback.type enum already supports suggestion / complaint / report directly.
$stmt = $conn->prepare("INSERT INTO feedback (user_id, type, subject, message) VALUES (?, ?, ?, ?)");
$stmt->bind_param('isss', $user_id, $type, $subject, $message);

if ($stmt->execute()) {
    header('Location: ../Student/feedback.php?success=' . urlencode('Your message was sent to administration.'));
} else {
    header('Location: ../Student/feedback.php?error=' . urlencode('Unable to submit your message. Please try again.'));
}
$stmt->close();
exit;
