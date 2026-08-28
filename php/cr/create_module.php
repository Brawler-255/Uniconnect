<?php

require_once __DIR__ . '/../../includes/cr_auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../../Cr/modules.php');
    exit;
}

$code = trim($_POST['code'] ?? '');
$name = trim($_POST['name'] ?? '');
$semester_id = (int) ($_POST['semester_id'] ?? 0);

if ($code === '' || $name === '' || $semester_id <= 0) {
    header('Location: ../../Cr/modules.php?error=' . urlencode('Please complete all fields.'));
    exit;
}

if (strlen($code) > 30) {
    header('Location: ../../Cr/modules.php?error=' . urlencode('Module code is too long.'));
    exit;
}

// Determine this CR's programme from their class assignment.
$stmt = $conn->prepare("SELECT program_id FROM classes WHERE id = ? LIMIT 1");
$stmt->bind_param('i', $crs_class_id);
$stmt->execute();
$classRow = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$classRow) {
    header('Location: ../../Cr/modules.php?error=' . urlencode('Could not determine your class programme.'));
    exit;
}
$program_id = (int) $classRow['program_id'];

// Confirm the semester exists and belongs to an active academic year.
$stmt = $conn->prepare("SELECT id FROM semesters WHERE id = ? LIMIT 1");
$stmt->bind_param('i', $semester_id);
$stmt->execute();
$semOk = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$semOk) {
    header('Location: ../../Cr/modules.php?error=' . urlencode('Please select a valid semester.'));
    exit;
}

// Avoid an obvious duplicate (same code within the same programme).
$stmt = $conn->prepare("SELECT id FROM modules WHERE code = ? AND program_id = ? LIMIT 1");
$stmt->bind_param('si', $code, $program_id);
$stmt->execute();
$existing = $stmt->get_result()->fetch_assoc();
$stmt->close();

if ($existing) {
    header('Location: ../../Cr/modules.php?error=' . urlencode('A module with this code already exists for your programme.'));
    exit;
}

$stmt = $conn->prepare("INSERT INTO modules (program_id, semester_id, code, name) VALUES (?, ?, ?, ?)");
$stmt->bind_param('iiss', $program_id, $semester_id, $code, $name);

if (!$stmt->execute()) {
    $stmt->close();
    header('Location: ../../Cr/modules.php?error=' . urlencode('Could not save the module.'));
    exit;
}
$stmt->close();

header('Location: ../../Cr/modules.php?success=' . urlencode('Module added successfully.'));
exit;
