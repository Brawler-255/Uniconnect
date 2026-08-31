<?php

require_once __DIR__ . '/../../includes/cr_auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../../Cr/printing.php');
    exit;
}

$title = trim($_POST['title'] ?? '');
$work_type = trim($_POST['work_type'] ?? '');
$copies = (int) ($_POST['copies'] ?? 1);
$pages = (int) ($_POST['pages'] ?? 1);
$module_id = (int) ($_POST['module_id'] ?? 0);
$instructions = trim($_POST['instructions'] ?? '');
$group_members_raw = trim($_POST['group_members'] ?? '');

if ($title === '') {
    header('Location: ../../Cr/printing.php?error=' . urlencode('Please enter a document title.'));
    exit;
}

if (!in_array($work_type, ['individual', 'group'], true)) {
    header('Location: ../../Cr/printing.php?error=' . urlencode('Please choose whether this is an individual or group job.'));
    exit;
}

$group_members_json = null;
if ($work_type === 'group') {
    $decoded = json_decode($group_members_raw, true);
    $clean = [];
    if (is_array($decoded)) {
        foreach ($decoded as $member) {
            $name = trim($member['name'] ?? '');
            $reg_no = trim($member['reg_no'] ?? '');
            if ($name !== '' || $reg_no !== '') {
                $clean[] = ['name' => $name, 'reg_no' => $reg_no];
            }
        }
    }
    if (empty($clean)) {
        header('Location: ../../Cr/printing.php?error=' . urlencode('Please add at least one group member.'));
        exit;
    }
    $group_members_json = json_encode($clean);
}

if ($copies < 1 || $copies > 100) {
    header('Location: ../../Cr/printing.php?error=' . urlencode('Invalid number of copies.'));
    exit;
}

if ($pages < 1 || $pages > 1000) {
    header('Location: ../../Cr/printing.php?error=' . urlencode('Invalid number of pages.'));
    exit;
}

if ($module_id <= 0) {
    header('Location: ../../Cr/printing.php?error=' . urlencode('Please select a module.'));
    exit;
}

if (!isset($_FILES['document']) || $_FILES['document']['error'] !== UPLOAD_ERR_OK) {
    header('Location: ../../Cr/printing.php?error=' . urlencode('Please select a document.'));
    exit;
}

$file = $_FILES['document'];
$max_size = 10 * 1024 * 1024;

if ($file['size'] > $max_size) {
    header('Location: ../../Cr/printing.php?error=' . urlencode('File is too large. Maximum size is 10MB.'));
    exit;
}

$extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
$allowed_extensions = ['pdf', 'doc', 'docx'];

if (!in_array($extension, $allowed_extensions, true)) {
    header('Location: ../../Cr/printing.php?error=' . urlencode('Only PDF, DOC and DOCX files are allowed.'));
    exit;
}

$upload_dir = __DIR__ . '/../../uploads/printing/';
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0755, true);
}

$new_filename = 'print_cr_' . $user_id . '_' . bin2hex(random_bytes(12)) . '.' . $extension;
$file_path = $upload_dir . $new_filename;

if (!move_uploaded_file($file['tmp_name'], $file_path)) {
    header('Location: ../../Cr/printing.php?error=' . urlencode('Unable to upload the document.'));
    exit;
}

$relative_path = 'uploads/printing/' . $new_filename;

// CR print orders use cr_id instead of student_id (see schema_updates_phase2_cr.sql).
$stmt = $conn->prepare("
    INSERT INTO print_orders
    (cr_id, module_id, title, work_type, group_members, copies, pages, file_path, instructions, status, created_at)
    VALUES
    (?, ?, ?, ?, ?, ?, ?, ?, ?, 'submitted', NOW())
");
$stmt->bind_param(
    'iisssiiss',
    $user_id,
    $module_id,
    $title,
    $work_type,
    $group_members_json,
    $copies,
    $pages,
    $relative_path,
    $instructions
);

if (!$stmt->execute()) {
    if (file_exists($file_path)) {
        unlink($file_path);
    }
    $stmt->close();
    header('Location: ../../Cr/printing.php?error=' . urlencode('Could not create printing request.'));
    exit;
}
$stmt->close();

header('Location: ../../Cr/printing.php?success=' . urlencode('Your printing request has been submitted successfully.'));
exit;
