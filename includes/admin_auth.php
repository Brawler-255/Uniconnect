<?php

/*
|--------------------------------------------------------------------------
| ADMIN AUTHENTICATION
|--------------------------------------------------------------------------
*/

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


/*
|--------------------------------------------------------------------------
| Check whether administrator is logged in
|--------------------------------------------------------------------------
*/

if (
    !isset($_SESSION["user_id"]) ||
    empty($_SESSION["user_id"]) ||
    ($_SESSION["role"] ?? "") !== "admin"
) {

    header(
        "Location: ../Admin/admin_login.php?error=" .
        urlencode("Please login first.")
    );

    exit;
}


/*
|--------------------------------------------------------------------------
| 90-second inactivity timeout (shared across all roles)
|--------------------------------------------------------------------------
*/

$login_redirect = '../Admin/admin_login.php';
require_once __DIR__ . '/session_timeout.php';


/*
|--------------------------------------------------------------------------
| Optional: make sure admin name exists
|--------------------------------------------------------------------------
*/

if (!isset($_SESSION["admin_name"])) {
    $_SESSION["admin_name"] = "Administrator";
}

?>