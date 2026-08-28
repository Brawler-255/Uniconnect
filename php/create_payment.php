<?php

session_start();

require_once __DIR__ . "/db_con.php";

if (!isset($_SESSION["user_id"]) || ($_SESSION["role"] ?? "") !== "admin") {
    header("Location: ../login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../Admin/payments.php");
    exit;
}

$user_id = (int) ($_POST["user_id"] ?? 0);
$amount = (float) ($_POST["amount"] ?? 0);
$payment_method = trim($_POST["payment_method"] ?? "");
$reference = trim($_POST["reference"] ?? "");
$payment_date = trim($_POST["payment_date"] ?? date('Y-m-d'));
$payment_time = trim($_POST["payment_time"] ?? date('H:i:s'));
$notes = trim($_POST["notes"] ?? "");
$subscription_plan_id = (int) ($_POST["subscription_plan_id"] ?? 0);

if ($user_id <= 0 || $amount <= 0 || $payment_method === '' || $reference === '') {
    header("Location: ../Admin/payments.php?error=" . urlencode("Please complete all required payment fields."));
    exit;
}

// Confirm the target account is actually a student.
$stmt = $conn->prepare("SELECT id FROM users WHERE id = ? AND role = 'student' LIMIT 1");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$exists = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$exists) {
    header("Location: ../Admin/payments.php?error=" . urlencode("Selected student account was not found."));
    exit;
}

$plan_id_param = $subscription_plan_id > 0 ? $subscription_plan_id : null;

// Recorded by an admin directly, so it is entered as already pending
// verification -- the admin still approves it from the payments list
// (this keeps a consistent audit trail: created_at vs verified_at/by).
$stmt = $conn->prepare("
    INSERT INTO payments
        (user_id, subscription_plan_id, amount, payment_method, reference, status, payment_date, payment_time, notes, created_at)
    VALUES
        (?, ?, ?, ?, ?, 'pending', ?, ?, ?, NOW())
");
$stmt->bind_param(
    "iidsssss",
    $user_id,
    $plan_id_param,
    $amount,
    $payment_method,
    $reference,
    $payment_date,
    $payment_time,
    $notes
);

if (!$stmt->execute()) {
    $stmt->close();
    header("Location: ../Admin/payments.php?error=" . urlencode("Unable to record payment. Please try again."));
    exit;
}
$stmt->close();

header("Location: ../Admin/payments.php?success=" . urlencode("Payment recorded. Approve it from the list to activate the student."));
exit;
