<?php

session_start();

require_once __DIR__ . "/db_con.php";

/*
|--------------------------------------------------------------------------
| Only allow POST requests
|--------------------------------------------------------------------------
*/

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../login.php");
    exit;
}


/*
|--------------------------------------------------------------------------
| Get login details
|--------------------------------------------------------------------------
*/

$email = strtolower(trim($_POST["email"] ?? ""));
$password = $_POST["password"] ?? "";

if ($email === "" || $password === "") {

    header(
        "Location: ../login.php?error=" .
        urlencode("Please enter your email and password.")
    );

    exit;
}


/*
|--------------------------------------------------------------------------
| Find user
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

if (!$stmt) {
    header(
        "Location: ../login.php?error=" .
        urlencode("A system error occurred. Please try again.")
    );
    exit;
}

$stmt->bind_param("s", $email);
$stmt->execute();

$user = $stmt->get_result()->fetch_assoc();

$stmt->close();


/*
|--------------------------------------------------------------------------
| Check if user exists
|--------------------------------------------------------------------------
*/

if (!$user) {

    header(
        "Location: ../login.php?error=" .
        urlencode("The email entered does not exist.")
    );

    exit;
}


/*
|--------------------------------------------------------------------------
| Verify password
|--------------------------------------------------------------------------
*/

if (!password_verify($password, $user["password"])) {

    header(
        "Location: ../login.php?error=" .
        urlencode("Wrong password.")
    );

    exit;
}


/*
|--------------------------------------------------------------------------
| Check account status
|--------------------------------------------------------------------------
*/

if (strtolower($user["status"]) !== "active") {

    header(
        "Location: ../login.php?error=" .
        urlencode(
            "Your account is not active. Please contact the administrator."
        )
    );

    exit;
}


/*
|--------------------------------------------------------------------------
| Normalize role
|--------------------------------------------------------------------------
*/

$role = strtolower(trim($user["role"]));


/*
|--------------------------------------------------------------------------
| Regenerate session
|--------------------------------------------------------------------------
*/

session_regenerate_id(true);


/*
|--------------------------------------------------------------------------
| Common session information
|--------------------------------------------------------------------------
*/

$_SESSION["user_id"] = (int)$user["id"];
$_SESSION["user_name"] = $user["name"];
$_SESSION["user_email"] = $user["email"];
$_SESSION["role"] = $role;


/*
|--------------------------------------------------------------------------
| Redirect according to ROLE
|--------------------------------------------------------------------------
*/

switch ($role) {


    /*
    |--------------------------------------------------------------------------
    | STUDENT
    |--------------------------------------------------------------------------
    */

    case "student":

        $_SESSION["student_name"] = $user["name"];
        $_SESSION["student_email"] = $user["email"];

        header(
            "Location: ../Student/student_dashboard.php"
        );

        exit;


    /*
    |--------------------------------------------------------------------------
    | STATIONARY
    |--------------------------------------------------------------------------
    */

    case "stationery":

        $_SESSION["stationary_name"] = $user["name"];
        $_SESSION["stationary_email"] = $user["email"];

        header(
            "Location: ../Stationary/stationary_dashboard.php"
        );

        exit;


    /*
    |--------------------------------------------------------------------------
    | CLASS REPRESENTATIVE
    |--------------------------------------------------------------------------
    */

    case "cr":

        $_SESSION["cr_name"] = $user["name"];
        $_SESSION["cr_email"] = $user["email"];

        header(
            "Location: ../Cr/cr_dashboard.php"
        );

        exit;


    /*
    |--------------------------------------------------------------------------
    | ADMIN
    |--------------------------------------------------------------------------
    */

    case "admin":

        $_SESSION["admin_name"] = $user["name"];
        $_SESSION["admin_email"] = $user["email"];

        header(
            "Location: ../Admin/admin_dashboard.php"
        );

        exit;


    /*
    |--------------------------------------------------------------------------
    | UNKNOWN ROLE
    |--------------------------------------------------------------------------
    */
}

?>