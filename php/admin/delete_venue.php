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

$id = (int) ($_POST["id"] ?? 0);

if ($id > 0) {
    // timetables.venue_id is ON DELETE SET NULL, so any timetable
    // entries pointing at this venue simply fall back to plain text
    // (their existing `room` value) instead of breaking.
    $stmt = $conn->prepare("DELETE FROM venues WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
}

header("Location: ../../Admin/venues.php?success=" . urlencode("Venue removed."));
exit;
