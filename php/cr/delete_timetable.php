<?php

session_start();

require_once __DIR__ . "/../db_con.php";


/*
|--------------------------------------------------------------------------
| ONLY POST
|--------------------------------------------------------------------------
*/

if ($_SERVER["REQUEST_METHOD"] !== "POST") {

    header(
        "Location: ../../Cr/timetable.php"
    );

    exit;
}


/*
|--------------------------------------------------------------------------
| CR LOGIN CHECK
|--------------------------------------------------------------------------
*/

if (
    !isset($_SESSION["user_id"]) ||
    ($_SESSION["role"] ?? "") !== "cr"
) {

    header(
        "Location: ../../Cr/cr_dashboard.php?error=" .
        urlencode("Please login first.")
    );

    exit;
}


$user_id = (int)$_SESSION["user_id"];

$timetable_id =
    (int)($_POST["timetable_id"] ?? 0);


if ($timetable_id <= 0) {

    header(
        "Location: ../../Cr/timetable.php?error=" .
        urlencode("Invalid timetable entry.")
    );

    exit;
}


/*
|--------------------------------------------------------------------------
| DELETE ONLY FROM CR'S ASSIGNED CLASS
|--------------------------------------------------------------------------
*/

$stmt = $conn->prepare("
    DELETE t
    FROM timetables t

    INNER JOIN class_crs cc
        ON cc.class_id = t.class_id

    WHERE
        t.id = ?
        AND cc.cr_user_id = ?
        AND cc.status = 'active'
");

$stmt->bind_param(
    "ii",
    $timetable_id,
    $user_id
);


if (!$stmt->execute()) {

    $stmt->close();

    header(
        "Location: ../../Cr/timetable.php?error=" .
        urlencode("Unable to remove timetable entry.")
    );

    exit;
}


$deleted = $stmt->affected_rows;

$stmt->close();


if ($deleted === 0) {

    header(
        "Location: ../../Cr/timetable.php?error=" .
        urlencode("Timetable entry was not found or you are not authorized to remove it.")
    );

    exit;
}


header(
    "Location: ../../Cr/timetable.php?success=" .
    urlencode("Timetable entry removed successfully.")
);

exit;