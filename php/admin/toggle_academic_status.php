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

$type = $_POST["type"] ?? "";
$id = (int) ($_POST["id"] ?? 0);
$new_status = $_POST["status"] ?? "";

$allowed_types = [
    "college" => "colleges",
    "department" => "departments",
    "program" => "programs",
];

if (!isset($allowed_types[$type]) || $id <= 0 || !in_array($new_status, ["active", "inactive"], true)) {
    header("Location: ../../Admin/academic_structure.php?error=" . urlencode("Invalid request."));
    exit;
}

$table = $allowed_types[$type];

// Table/column names above come only from the fixed $allowed_types map, never from user input.
$stmt = $conn->prepare("UPDATE `$table` SET status = ? WHERE id = ?");
$stmt->bind_param("si", $new_status, $id);
$stmt->execute();
$stmt->close();

header("Location: ../../Admin/academic_structure.php?success=" . urlencode("Status updated.") . "#" . urlencode($type) . "s");
exit;
