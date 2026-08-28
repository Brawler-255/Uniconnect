<?php

require_once __DIR__ . '/../../includes/cr_auth.php';
require_once __DIR__ . '/../../includes/cloudinary_helper.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../../Cr/notes.php');
    exit;
}

$title = trim($_POST['title'] ?? '');
$module_id = (int) ($_POST['module_id'] ?? 0);

if ($title === '' || $module_id <= 0) {
    header('Location: ../../Cr/notes.php?error=' . urlencode('Please complete all fields.'));
    exit;
}

// Verify the module belongs to the CR's own class programme.
$moduleStmt = $conn->prepare("
    SELECT m.id
    FROM modules m
    INNER JOIN classes c ON c.program_id = m.program_id
    WHERE m.id = ? AND c.id = ?
    LIMIT 1
");
$moduleStmt->bind_param('ii', $module_id, $crs_class_id);
$moduleStmt->execute();
$moduleOk = $moduleStmt->get_result()->fetch_assoc();
$moduleStmt->close();

if (!$moduleOk) {
    header('Location: ../../Cr/notes.php?error=' . urlencode('That module does not belong to your class.'));
    exit;
}

if (!isset($_FILES['note_file']) || $_FILES['note_file']['error'] !== UPLOAD_ERR_OK) {
    header('Location: ../../Cr/notes.php?error=' . urlencode('Please select a file to upload.'));
    exit;
}

$file = $_FILES['note_file'];
$max_size = 20 * 1024 * 1024; // 20MB

if ($file['size'] > $max_size) {
    header('Location: ../../Cr/notes.php?error=' . urlencode('File is too large. Maximum size is 20MB.'));
    exit;
}

$extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
$allowed = ['pdf', 'doc', 'docx', 'ppt', 'pptx', 'xls', 'xlsx'];

if (!in_array($extension, $allowed, true)) {
    header('Location: ../../Cr/notes.php?error=' . urlencode('Only PDF, Word, PowerPoint and Excel files are allowed.'));
    exit;
}

$uploaded_url = cloudinary_upload_file($file['tmp_name'], 'uniconnect/notes');

if (!$uploaded_url) {
    header('Location: ../../Cr/notes.php?error=' . urlencode('Unable to upload the file.'));
    exit;
}

$file_size = (int) $file['size'];

$stmt = $conn->prepare("
    INSERT INTO notes (module_id, uploaded_by, title, file_path, file_size, created_at)
    VALUES (?, ?, ?, ?, ?, NOW())
");
$stmt->bind_param('iissi', $module_id, $user_id, $title, $uploaded_url, $file_size);

if (!$stmt->execute()) {
    $stmt->close();
    header('Location: ../../Cr/notes.php?error=' . urlencode('Could not save the note.'));
    exit;
}
$stmt->close();

header('Location: ../../Cr/notes.php?success=' . urlencode('Note uploaded successfully.'));
exit;
