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

$name = trim($_POST["name"] ?? "");
$code = strtoupper(trim($_POST["code"] ?? ""));
$location = trim($_POST["location"] ?? "");

if ($name === "" || $code === "") {
    header("Location: ../../Admin/academic_structure.php?error=" . urlencode("Please enter a college name and code."));
    exit;
}

$stmt = $conn->prepare("SELECT id FROM colleges WHERE code = ? LIMIT 1");
$stmt->bind_param("s", $code);
$stmt->execute();
$exists = $stmt->get_result()->fetch_assoc();
$stmt->close();

if ($exists) {
    header("Location: ../../Admin/academic_structure.php?error=" . urlencode("A college with this code already exists."));
    exit;
}

$stmt = $conn->prepare("INSERT INTO colleges (name, code, location) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $name, $code, $location);

if (!$stmt->execute()) {
    $stmt->close();
    header("Location: ../../Admin/academic_structure.php?error=" . urlencode("Could not save the college."));
    exit;
}
$stmt->close();

header("Location: ../../Admin/academic_structure.php?success=" . urlencode("College added successfully.") . "#colleges");
exit;
