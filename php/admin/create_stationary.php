<?php

session_start();

require_once __DIR__ . "/../db_con.php";


/*
|--------------------------------------------------------------------------
| ADMIN ONLY
|--------------------------------------------------------------------------
*/

if (
    !isset($_SESSION["user_id"]) ||
    ($_SESSION["role"] ?? "") !== "admin"
) {
    header("Location: ../../Admin/admin_login.php");
    exit;
}


/*
|--------------------------------------------------------------------------
| POST ONLY
|--------------------------------------------------------------------------
*/

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../../Admin/add_stationary.php");
    exit;
}


/*
|--------------------------------------------------------------------------
| Get form data
|--------------------------------------------------------------------------
*/

$name = trim($_POST["name"] ?? "");
$email = strtolower(trim($_POST["email"] ?? ""));
$phone = trim($_POST["phone"] ?? "");
$password = $_POST["password"] ?? "";
$confirm_password = $_POST["confirm_password"] ?? "";


/*
|--------------------------------------------------------------------------
| Validate
|--------------------------------------------------------------------------
*/

if ($name === "" || $email === "" || $password === "") {
    header(
        "Location: ../../Admin/add_stationary.php?error=" .
        urlencode("Please complete all required fields.")
    );
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header(
        "Location: ../../Admin/add_stationary.php?error=" .
        urlencode("Please enter a valid email address.")
    );
    exit;
}

if ($password !== $confirm_password) {
    header(
        "Location: ../../Admin/add_stationary.php?error=" .
        urlencode("Passwords do not match.")
    );
    exit;
}

if (strlen($password) < 8) {
    header(
        "Location: ../../Admin/add_stationary.php?error=" .
        urlencode("Password must contain at least 8 characters.")
    );
    exit;
}

if (!preg_match('/[A-Z]/', $password) || !preg_match('/[a-z]/', $password) || !preg_match('/[0-9]/', $password)) {
    header(
        "Location: ../../Admin/add_stationary.php?error=" .
        urlencode("Password must contain uppercase, lowercase and a number.")
    );
    exit;
}


/*
|--------------------------------------------------------------------------
| Check whether email already exists
|--------------------------------------------------------------------------
*/

$stmt = $conn->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
$stmt->bind_param("s", $email);
$stmt->execute();
$exists = $stmt->get_result()->fetch_assoc();
$stmt->close();

if ($exists) {
    header(
        "Location: ../../Admin/add_stationary.php?error=" .
        urlencode("An account with this email already exists.")
    );
    exit;
}


/*
|--------------------------------------------------------------------------
| Create the stationary account
|--------------------------------------------------------------------------
|
| users.role enum stores 'stationery' (the DB spelling) even though the
| UI/folder names use "Stationary" for readability.
|
*/

$hashed_password = password_hash($password, PASSWORD_DEFAULT);
$role = "stationery";
$status = "active";

$stmt = $conn->prepare("
    INSERT INTO users (name, email, phone, password, role, status)
    VALUES (?, ?, ?, ?, ?, ?)
");
$stmt->bind_param("ssssss", $name, $email, $phone, $hashed_password, $role, $status);

if (!$stmt->execute()) {
    $stmt->close();
    header(
        "Location: ../../Admin/add_stationary.php?error=" .
        urlencode("Unable to create stationary account.")
    );
    exit;
}
$stmt->close();

header(
    "Location: ../../Admin/add_stationary.php?success=" .
    urlencode("Stationary account created successfully.")
);
exit;
