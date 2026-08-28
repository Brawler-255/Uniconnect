<?php

session_start();

require_once __DIR__ . "/../db_con.php";


/*
|--------------------------------------------------------------------------
| POST ONLY
|--------------------------------------------------------------------------
*/

if ($_SERVER["REQUEST_METHOD"] !== "POST") {

    header("Location: ../../Admin/admin_login.php");
    exit;
}


/*
|--------------------------------------------------------------------------
| GET FORM DATA
|--------------------------------------------------------------------------
*/

$email = strtolower(trim($_POST["email"] ?? ""));
$password = $_POST["password"] ?? "";


if ($email === "" || $password === "") {

    header(
        "Location: ../../Admin/admin_login.php?error=" .
        urlencode("Please enter your email and password.")
    );

    exit;
}


/*
|--------------------------------------------------------------------------
| FIND USER
|--------------------------------------------------------------------------
*/

$stmt = $conn->prepare("
    SELECT
        id,
        name,
        email,
        password,
        role,
        status
    FROM users
    WHERE email = ?
    LIMIT 1
");

$stmt->bind_param("s", $email);

$stmt->execute();

$user = $stmt
    ->get_result()
    ->fetch_assoc();

$stmt->close();


/*
|--------------------------------------------------------------------------
| USER DOES NOT EXIST
|--------------------------------------------------------------------------
*/

if (!$user) {

    header(
        "Location: ../../Admin/admin_login.php?error=" .
        urlencode("The email entered does not exist.")
    );

    exit;
}


/*
|--------------------------------------------------------------------------
| WRONG PASSWORD
|--------------------------------------------------------------------------
*/

if (!password_verify($password, $user["password"])) {

    header(
        "Location: ../../Admin/admin_login.php?error=" .
        urlencode("Wrong email or password.")
    );

    exit;
}


/*
|--------------------------------------------------------------------------
| ADMIN ONLY
|--------------------------------------------------------------------------
*/

if ($user["role"] !== "admin") {

    header(
        "Location: ../../Admin/admin_login.php?error=" .
        urlencode("This account does not have administrator access.")
    );

    exit;
}


/*
|--------------------------------------------------------------------------
| ACTIVE ACCOUNT
|--------------------------------------------------------------------------
*/

if ($user["status"] !== "active") {

    header(
        "Location: ../../Admin/admin_login.php?error=" .
        urlencode("Your administrator account is not active.")
    );

    exit;
}


/*
|--------------------------------------------------------------------------
| CREATE SECURE SESSION
|--------------------------------------------------------------------------
*/

session_regenerate_id(true);


/*
|--------------------------------------------------------------------------
| ADMIN SESSION
|--------------------------------------------------------------------------
*/

$_SESSION["user_id"] = (int)$user["id"];

$_SESSION["user_name"] = $user["name"];
$_SESSION["user_email"] = $user["email"];

$_SESSION["admin_name"] = $user["name"];
$_SESSION["admin_email"] = $user["email"];

$_SESSION["role"] = "admin";


/*
|--------------------------------------------------------------------------
| REDIRECT
|--------------------------------------------------------------------------
*/

header("Location: ../../Admin/admin_dashboard.php");

exit;

?>