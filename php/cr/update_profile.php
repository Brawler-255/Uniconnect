<?php

require_once __DIR__ . '/../../includes/cr_auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../../Cr/profile.php');
    exit;
}

$registration_number = trim($_POST['registration_number'] ?? '');
$phone = trim($_POST['phone'] ?? '');

if ($registration_number === '') {
    header('Location: ../../Cr/profile.php?error=' . urlencode('Registration number cannot be empty.'));
    exit;
}

if (strlen($registration_number) > 50) {
    header('Location: ../../Cr/profile.php?error=' . urlencode('Registration number is too long.'));
    exit;
}

// Update the active class_crs assignment row for this CR.
$stmt = $conn->prepare("UPDATE class_crs SET registration_number = ? WHERE id = ? AND cr_user_id = ?");
$stmt->bind_param('sii', $registration_number, $crs_assignment_id, $user_id);
$stmt->execute();
$stmt->close();

// Update phone on the users account, if provided.
if ($phone !== '') {
    $stmt = $conn->prepare("UPDATE users SET phone = ? WHERE id = ?");
    $stmt->bind_param('si', $phone, $user_id);
    $stmt->execute();
    $stmt->close();
}

header('Location: ../../Cr/profile.php?success=' . urlencode('Profile updated successfully.'));
exit;
