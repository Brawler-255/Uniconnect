<?php
/**
 * Protects every Stationary page.
 *
 * users.role enum uses 'stationery' (the DB spelling) - the UI/folder
 * names use "Stationary" for readability, but the session role check
 * below must match the database value exactly.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../php/db_con.php';

if (
    !isset($_SESSION['user_id']) ||
    empty($_SESSION['user_id']) ||
    ($_SESSION['role'] ?? '') !== 'stationery'
) {
    header('Location: ../login.php?error=' . urlencode('Please login first.'));
    exit;
}

$user_id = (int) $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT id, name, email, phone, status FROM users WHERE id = ? AND role = 'stationery' AND status = 'active' LIMIT 1");
$stmt->bind_param('i', $user_id);
$stmt->execute();
$staff = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$staff) {
    session_unset();
    session_destroy();
    header('Location: ../login.php?error=' . urlencode('Your stationary account is inactive or no longer exists.'));
    exit;
}

$staff_name = $staff['name'];
$staff_email = $staff['email'];

// 90-second inactivity timeout (shared across all roles).
$login_redirect = '../login.php';
require_once __DIR__ . '/session_timeout.php';
