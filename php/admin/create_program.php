<?php

session_start();

require_once __DIR__ . "/../db_con.php";

if (!isset($_SESSION["user_id"]) || ($_SESSION["role"] ?? "") !== "admin") {
    header("Location: ../../Admin/admin_login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../../Admin/academic_structure.php");
    exit;
}

$department_id = (int) ($_POST["department_id"] ?? 0);
$name = trim($_POST["name"] ?? "");
$code = strtoupper(trim($_POST["code"] ?? ""));
$level_type = trim($_POST["level_type"] ?? "");
$duration_years = (int) ($_POST["duration_years"] ?? 3);

$allowed_levels = ["certificate", "diploma", "bachelor", "masters"];

if ($department_id <= 0 || $name === "" || $code === "" || !in_array($level_type, $allowed_levels, true)) {
    header("Location: ../../Admin/academic_structure.php?error=" . urlencode("Please complete all program fields correctly."));
    exit;
}

if ($duration_years < 1 || $duration_years > 8) {
    $duration_years = 3;
}

$stmt = $conn->prepare("SELECT id FROM departments WHERE id = ? AND status = 'active' LIMIT 1");
$stmt->bind_param("i", $department_id);
$stmt->execute();
$deptOk = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$deptOk) {
    header("Location: ../../Admin/academic_structure.php?error=" . urlencode("Please select a valid department."));
    exit;
}

$stmt = $conn->prepare("SELECT id FROM programs WHERE department_id = ? AND code = ? LIMIT 1");
$stmt->bind_param("is", $department_id, $code);
$stmt->execute();
$exists = $stmt->get_result()->fetch_assoc();
$stmt->close();

if ($exists) {
    header("Location: ../../Admin/academic_structure.php?error=" . urlencode("A program with this code already exists in that department."));
    exit;
}

$stmt = $conn->prepare("INSERT INTO programs (department_id, name, code, level_type, duration_years) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("isssi", $department_id, $name, $code, $level_type, $duration_years);

if (!$stmt->execute()) {
    $stmt->close();
    header("Location: ../../Admin/academic_structure.php?error=" . urlencode("Could not save the program."));
    exit;
}
$stmt->close();

header("Location: ../../Admin/academic_structure.php?success=" . urlencode("Program added successfully.") . "#programs");
exit;
