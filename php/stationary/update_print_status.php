<?php

require_once __DIR__ . '/../../includes/stationary_auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../../Stationary/stationary_dashboard.php');
    exit;
}

$id = (int) ($_POST['id'] ?? 0);
$status = trim($_POST['status'] ?? '');
$reason = trim($_POST['rejection_reason'] ?? '');
$price = $_POST['price'] ?? null;

$allowed = ['submitted', 'processing', 'printing', 'ready', 'delivered', 'cancelled', 'rejected'];

if ($id <= 0 || !in_array($status, $allowed, true)) {
    header('Location: ../../Stationary/stationary_dashboard.php?error=' . urlencode('Invalid update request.'));
    exit;
}

if ($price !== null && $price !== '') {
    $price = (float) $price;
    if ($status === 'delivered') {
        $stmt = $conn->prepare("UPDATE print_orders SET status = ?, rejection_reason = ?, price = ?, completed_at = NOW() WHERE id = ?");
        $stmt->bind_param('ssdi', $status, $reason, $price, $id);
    } else {
        $stmt = $conn->prepare("UPDATE print_orders SET status = ?, rejection_reason = ?, price = ? WHERE id = ?");
        $stmt->bind_param('ssdi', $status, $reason, $price, $id);
    }
} else {
    if ($status === 'delivered') {
        $stmt = $conn->prepare("UPDATE print_orders SET status = ?, rejection_reason = ?, completed_at = NOW() WHERE id = ?");
    } else {
        $stmt = $conn->prepare("UPDATE print_orders SET status = ?, rejection_reason = ? WHERE id = ?");
    }
    $stmt->bind_param('ssi', $status, $reason, $id);
}

$stmt->execute();
$stmt->close();

header('Location: ../../Stationary/stationary_dashboard.php?success=' . urlencode('Print order updated.'));
exit;
