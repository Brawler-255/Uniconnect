<?php

session_start();

require_once __DIR__ . "/../db_con.php";

if (!isset($_SESSION["user_id"]) || ($_SESSION["role"] ?? "") !== "admin") {
    header("Location: ../../Admin/admin_login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../../Admin/venues.php");
    exit;
}

$block = trim($_POST["block"] ?? "");
$name = trim($_POST["name"] ?? "");
$direction = trim($_POST["direction"] ?? "");
$uid = (int) $_SESSION["user_id"];

if ($block === "" || $name === "" || $direction === "") {
    header("Location: ../../Admin/venues.php?error=" . urlencode("Please complete all fields."));
    exit;
}

$stmt = $conn->prepare("SELECT id FROM venues WHERE block = ? AND name = ? LIMIT 1");
$stmt->bind_param("ss", $block, $name);
$stmt->execute();
$exists = $stmt->get_result()->fetch_assoc();
$stmt->close();

if ($exists) {
    header("Location: ../../Admin/venues.php?error=" . urlencode("This venue already exists in that block."));
    exit;
}

$stmt = $conn->prepare("INSERT INTO venues (block, name, direction, created_by) VALUES (?, ?, ?, ?)");
$stmt->bind_param("sssi", $block, $name, $direction, $uid);

if (!$stmt->execute()) {
    $stmt->close();
    header("Location: ../../Admin/venues.php?error=" . urlencode("Could not save the venue."));
    exit;
}
$stmt->close();

header("Location: ../../Admin/venues.php?success=" . urlencode("Venue added successfully."));
exit;
