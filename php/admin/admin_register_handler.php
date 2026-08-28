<?php

session_start();

require_once __DIR__ . "/../db_con.php";


/*
|--------------------------------------------------------------------------
| Only POST requests
|--------------------------------------------------------------------------
*/

if ($_SERVER["REQUEST_METHOD"] !== "POST") {

    header("Location: ../../Admin/register.php");
    exit;

}


/*
|--------------------------------------------------------------------------
| Get submitted data
|--------------------------------------------------------------------------
*/

$name = trim($_POST["name"] ?? "");
$email = strtolower(trim($_POST["email"] ?? ""));
$phone = trim($_POST["phone"] ?? "");

$password = $_POST["password"] ?? "";
$confirm_password = $_POST["confirm_password"] ?? "";


/*
|--------------------------------------------------------------------------
| Basic validation
|--------------------------------------------------------------------------
*/

if ($name === "" || $email === "" || $password === "") {

    header(
        "Location: ../../Admin/register.php?error=" .
        urlencode("Please complete all required fields.")
    );

    exit;
}


/*
|--------------------------------------------------------------------------
| Validate email
|--------------------------------------------------------------------------
*/

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

    header(
        "Location: ../../Admin/register.php?error=" .
        urlencode("Please enter a valid email address.")
    );

    exit;
}


/*
|--------------------------------------------------------------------------
| Password confirmation
|--------------------------------------------------------------------------
*/

if ($password !== $confirm_password) {

    header(
        "Location: ../../Admin/register.php?error=" .
        urlencode("Passwords do not match.")
    );

    exit;
}


/*
|--------------------------------------------------------------------------
| Password strength
|--------------------------------------------------------------------------
*/

if (strlen($password) < 8) {

    header(
        "Location: ../../Admin/register.php?error=" .
        urlencode("Password must contain at least 8 characters.")
    );

    exit;
}


if (!preg_match('/[A-Z]/', $password)) {

    header(
        "Location: ../../Admin/register.php?error=" .
        urlencode("Password must contain at least one uppercase letter.")
    );

    exit;
}


if (!preg_match('/[a-z]/', $password)) {

    header(
        "Location: ../../Admin/register.php?error=" .
        urlencode("Password must contain at least one lowercase letter.")
    );

    exit;
}


if (!preg_match('/[0-9]/', $password)) {

    header(
        "Location: ../../Admin/register.php?error=" .
        urlencode("Password must contain at least one number.")
    );

    exit;
}


/*
|--------------------------------------------------------------------------
| Check whether email already exists
|--------------------------------------------------------------------------
*/

$stmt = $conn->prepare("
    SELECT id
    FROM users
    WHERE email = ?
    LIMIT 1
");

$stmt->bind_param("s", $email);

$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows > 0) {

    $stmt->close();

    header(
        "Location: ../../Admin/register.php?error=" .
        urlencode("An account with this email already exists.")
    );

    exit;
}

$stmt->close();


/*
|--------------------------------------------------------------------------
| HASH PASSWORD
|--------------------------------------------------------------------------
|
| NEVER store administrator passwords as plain text.
|
*/

$hashed_password = password_hash(
    $password,
    PASSWORD_DEFAULT
);


/*
|--------------------------------------------------------------------------
| Create administrator
|--------------------------------------------------------------------------
*/

$role = "admin";
$status = "active";


$stmt = $conn->prepare("
    INSERT INTO users
    (
        name,
        email,
        phone,
        password,
        role,
        status
    )
    VALUES
    (
        ?,
        ?,
        ?,
        ?,
        ?,
        ?
    )
");


$stmt->bind_param(
    "ssssss",
    $name,
    $email,
    $phone,
    $hashed_password,
    $role,
    $status
);


if (!$stmt->execute()) {

    $stmt->close();

    header(
        "Location: ../../Admin/register.php?error=" .
        urlencode("Unable to create administrator account.")
    );

    exit;
}


$stmt->close();


/*
|--------------------------------------------------------------------------
| Success
|--------------------------------------------------------------------------
*/

header(
    "Location: ../../Admin/admin_login.php?success=" .
    urlencode("Administrator account created successfully. You can now login.")
);

exit;

?>