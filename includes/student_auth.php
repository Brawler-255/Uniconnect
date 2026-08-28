<?php
// Protect every student page and expose the logged-in student's records.
session_start();

require_once __DIR__ . '/../php/db_con.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}

// 90-second inactivity timeout (shared across all roles).
$login_redirect = '../login.php';
require_once __DIR__ . '/session_timeout.php';

$user_id = (int) $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT u.id AS user_id, u.name, u.email, u.phone, u.role, u.status,
                               s.id AS student_id, s.registration_number, s.full_name,
                               s.class_id, s.status AS student_status, s.payment_status,
                               c.name AS class_name, c.program_id, c.level_id, c.academic_year_id,
                               p.name AS program_name, p.code AS program_code,
                               l.name AS level_name,
                               ay.name AS academic_year
                        FROM users u
                        INNER JOIN students s ON s.user_id = u.id
                        LEFT JOIN classes c ON c.id = s.class_id
                        LEFT JOIN programs p ON p.id = c.program_id
                        LEFT JOIN levels l ON l.id = c.level_id
                        LEFT JOIN academic_years ay ON ay.id = c.academic_year_id
                        WHERE u.id = ? AND u.role = 'student' AND u.status = 'active'
                        LIMIT 1");

$stmt->bind_param('i', $user_id);
$stmt->execute();
$result = $stmt->get_result();
$student = $result->fetch_assoc();
$stmt->close();

if (!$student) {
    session_unset();
    session_destroy();
    header('Location: ../login.php?error=unauthorized');
    exit;
}

$student_id = (int) $student['student_id'];
$class_id = $student['class_id'] !== null ? (int) $student['class_id'] : null;
$program_id = $student['program_id'] !== null ? (int) $student['program_id'] : null;
?>
