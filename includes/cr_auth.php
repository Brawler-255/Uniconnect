<?php

/*
|--------------------------------------------------------------------------
| CRS AUTHENTICATION
|--------------------------------------------------------------------------
*/

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/../php/db_con.php";


/*
|--------------------------------------------------------------------------
| CHECK LOGIN
|--------------------------------------------------------------------------
*/

if (
    !isset($_SESSION["user_id"]) ||
    empty($_SESSION["user_id"]) ||
    ($_SESSION["role"] ?? "") !== "cr"
) {

    header(
        "Location: ../login.php?error=" .
        urlencode("Please login first.")
    );

    exit;
}


$user_id = (int) $_SESSION["user_id"];


/*
|--------------------------------------------------------------------------
| CHECK CRS USER ACCOUNT
|--------------------------------------------------------------------------
*/

$stmt = $conn->prepare("
    SELECT
        id,
        name,
        email,
        phone,
        status
    FROM users
    WHERE
        id = ?
        AND role = 'cr'
        AND status = 'active'
    LIMIT 1
");

$stmt->bind_param("i", $user_id);

$stmt->execute();

$user = $stmt->get_result()->fetch_assoc();

$stmt->close();


/*
|--------------------------------------------------------------------------
| CRS ACCOUNT DOES NOT EXIST / IS INACTIVE
|--------------------------------------------------------------------------
*/

if (!$user) {

    session_unset();
    session_destroy();

    header(
        "Location: ../login.php?error=" .
        urlencode("Your CRS account is inactive or no longer exists.")
    );

    exit;
}


/*
|--------------------------------------------------------------------------
| GET CRS CLASS ASSIGNMENT
|--------------------------------------------------------------------------
|
| class_crs connects:
|
| class_id
| cr_user_id
| academic_year_id
|
|--------------------------------------------------------------------------
*/

$stmt = $conn->prepare("
    SELECT
        cc.id AS class_crs_id,

        cc.class_id,

        cc.cr_user_id,

        cc.registration_number,

        cc.academic_year_id,

        cc.status AS assignment_status,

        c.name AS class_name,

        ay.name AS academic_year

    FROM class_crs cc

    INNER JOIN classes c
        ON c.id = cc.class_id

    INNER JOIN academic_years ay
        ON ay.id = cc.academic_year_id

    WHERE
        cc.cr_user_id = ?
        AND cc.status = 'active'

    ORDER BY cc.id DESC

    LIMIT 1
");

$stmt->bind_param("i", $user_id);

$stmt->execute();

$assignment = $stmt->get_result()->fetch_assoc();

$stmt->close();


/*
|--------------------------------------------------------------------------
| NO ACTIVE CLASS ASSIGNMENT
|--------------------------------------------------------------------------
*/

if (!$assignment) {

    // NOTE: do not redirect to Cr/cr_dashboard.php here - that page
    // also includes this file, so a CR with no active class
    // assignment would be caught in an infinite redirect loop.
    session_unset();
    session_destroy();

    header(
        "Location: ../login.php?error=" .
        urlencode("Your CRS account has not been assigned to an active class. Contact administration.")
    );

    exit;
}


/*
|--------------------------------------------------------------------------
| CRS INFORMATION
|--------------------------------------------------------------------------
*/

$crs_id = $user_id;

$crs_name = $user["name"];

$crs_email = $user["email"];

$crs_phone = $user["phone"] ?? "";

$crs_course = $assignment["class_name"];

$crs_year = $assignment["academic_year"];

$crs_class_id = (int)$assignment["class_id"];

$crs_registration = $assignment["registration_number"] ?? "";

$crs_class_name = $assignment["class_name"];

$crs_academic_year_id =
    (int)$assignment["academic_year_id"];

$crs_academic_year =
    $assignment["academic_year"];

$crs_assignment_id =
    (int)$assignment["class_crs_id"];

/*
|--------------------------------------------------------------------------
| 90-second inactivity timeout (shared across all roles)
|--------------------------------------------------------------------------
*/

$login_redirect = '../login.php';
require_once __DIR__ . '/session_timeout.php';

?>