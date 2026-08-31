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

$college_id = (int) ($_POST["college_id"] ?? 0);
$name = trim($_POST["name"] ?? "");
$code = strtoupper(trim($_POST["code"] ?? ""));

if ($college_id <= 0 || $name === "" || $code === "") {
    header("Location: ../../Admin/academic_structure.php?error=" . urlencode("Please select a college and enter a department name and code."));
    exit;
}

$stmt = $conn->prepare("SELECT id FROM colleges WHERE id = ? AND status = 'active' LIMIT 1");
$stmt->bind_param("i", $college_id);
$stmt->execute();
$collegeOk = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$collegeOk) {
    header("Location: ../../Admin/academic_structure.php?error=" . urlencode("Please select a valid college."));
    exit;
}

$stmt = $conn->prepare("SELECT id FROM departments WHERE college_id = ? AND code = ? LIMIT 1");
$stmt->bind_param("is", $college_id, $code);
$stmt->execute();
$exists = $stmt->get_result()->fetch_assoc();
$stmt->close();

if ($exists) {
    header("Location: ../../Admin/academic_structure.php?error=" . urlencode("A department with this code already exists in that college."));
    exit;
}

$stmt = $conn->prepare("INSERT INTO departments (college_id, name, code) VALUES (?, ?, ?)");
$stmt->bind_param("iss", $college_id, $name, $code);

if (!$stmt->execute()) {
    $stmt->close();
    header("Location: ../../Admin/academic_structure.php?error=" . urlencode("Could not save the department."));
    exit;
}
$stmt->close();

header("Location: ../../Admin/academic_structure.php?success=" . urlencode("Department added successfully.") . "#departments");
exit;
