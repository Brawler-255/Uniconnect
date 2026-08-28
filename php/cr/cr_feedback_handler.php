<?php

require_once __DIR__ . '/../../includes/cr_auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../../Cr/feedback.php');
    exit;
}

$type = trim($_POST['type'] ?? '');
$subject = trim($_POST['subject'] ?? '');
$message = trim($_POST['message'] ?? '');

$allowed_types = ['suggestion', 'complaint', 'report'];

if (!in_array($type, $allowed_types, true) || $subject === '' || $message === '') {
    header('Location: ../../Cr/feedback.php?error=' . urlencode('Please complete all fields correctly.'));
    exit;
}

$stmt = $conn->prepare("INSERT INTO feedback (user_id, type, subject, message) VALUES (?, ?, ?, ?)");
$stmt->bind_param('isss', $user_id, $type, $subject, $message);

if ($stmt->execute()) {
    header('Location: ../../Cr/feedback.php?success=' . urlencode('Your message was sent to administration.'));
} else {
    header('Location: ../../Cr/feedback.php?error=' . urlencode('Unable to submit your message. Please try again.'));
}
exit;
