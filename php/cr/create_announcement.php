<?php

require_once __DIR__ . '/../../includes/cr_auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../../Cr/announcements.php');
    exit;
}

$title = trim($_POST['title'] ?? '');
$message = trim($_POST['message'] ?? '');
$type = trim($_POST['type'] ?? 'general');

$allowed_types = ['general', 'lesson', 'quiz', 'test', 'assignment', 'discussion', 'urgent'];
if (!in_array($type, $allowed_types, true)) {
    $type = 'general';
}

if ($title === '' || $message === '') {
    header('Location: ../../Cr/announcements.php?error=' . urlencode('Please fill in the title and message.'));
    exit;
}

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
        header('Location: ../../Cr/announcements.php?error=' . urlencode('Unsupported attachment type.'));
        exit;
    }
    if ($file['size'] > 15 * 1024 * 1024) {
        header('Location: ../../Cr/announcements.php?error=' . urlencode('Attachment is too large. Maximum size is 15MB.'));
        exit;
    }

    $dir = __DIR__ . '/../../uploads/announcements/';
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
    $filename = bin2hex(random_bytes(16)) . '.' . $ext;
    if (!move_uploaded_file($file['tmp_name'], $dir . $filename)) {
        header('Location: ../../Cr/announcements.php?error=' . urlencode('Unable to upload attachment.'));
        exit;
    }
    $attachment_path = 'uploads/announcements/' . $filename;
    $attachment_type = $type_map[$ext];
}

$stmt = $conn->prepare("
    INSERT INTO announcements (created_by, class_id, title, message, type, attachment_path, attachment_type)
    VALUES (?, ?, ?, ?, ?, ?, ?)
");
$stmt->bind_param('iisssss', $user_id, $crs_class_id, $title, $message, $type, $attachment_path, $attachment_type);

if (!$stmt->execute()) {
    $stmt->close();
    header('Location: ../../Cr/announcements.php?error=' . urlencode('Could not publish the announcement.'));
    exit;
}
$stmt->close();

header('Location: ../../Cr/announcements.php?success=' . urlencode('Announcement published to your class.'));
exit;
