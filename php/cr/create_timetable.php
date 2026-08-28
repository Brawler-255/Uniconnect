<?php

session_start();

require_once __DIR__ . "/../db_con.php";


/*
|--------------------------------------------------------------------------
| Only POST
|--------------------------------------------------------------------------
*/

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../../Cr/timetable.php");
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


/*
|--------------------------------------------------------------------------
| INPUT
|--------------------------------------------------------------------------
*/

$module_id   = (int)($_POST["module_id"] ?? 0);
$lecturer_id = (int)($_POST["lecturer_id"] ?? 0);

$day_of_week = trim(
    $_POST["day_of_week"] ?? ""
);

$start_time = trim(
    $_POST["start_time"] ?? ""
);

$end_time = trim(
    $_POST["end_time"] ?? ""
);

$room = trim(
    $_POST["room"] ?? ""
);

$venue_id = ($_POST["venue_id"] ?? "") === "" ? null : (int) $_POST["venue_id"];


/*
|--------------------------------------------------------------------------
| VALIDATE
|--------------------------------------------------------------------------
*/

$allowed_days = [
    "Monday",
    "Tuesday",
    "Wednesday",
    "Thursday",
    "Friday",
    "Saturday"
];


if (
    $module_id <= 0 ||
    $day_of_week === "" ||
    $start_time === "" ||
    $end_time === ""
) {

    header(
        "Location: ../../Cr/timetable.php?error=" .
        urlencode("Please complete all required timetable fields.")
    );

    exit;
}


if (!in_array($day_of_week, $allowed_days, true)) {

    header(
        "Location: ../../Cr/timetable.php?error=" .
        urlencode("Invalid day selected.")
    );

    exit;
}


/*
|--------------------------------------------------------------------------
| CHECK TIME
|--------------------------------------------------------------------------
*/

if ($start_time >= $end_time) {

    header(
        "Location: ../../Cr/timetable.php?error=" .
        urlencode("End time must be later than start time.")
    );

    exit;
}


/*
|--------------------------------------------------------------------------
| GET CR'S ACTIVE CLASS
|--------------------------------------------------------------------------
*/

$classStmt = $conn->prepare("
    SELECT
        class_id,
        academic_year_id
    FROM class_crs
    WHERE cr_user_id = ?
      AND status = 'active'
    LIMIT 1
");

$classStmt->bind_param(
    "i",
    $user_id
);

$classStmt->execute();

$class = $classStmt
    ->get_result()
    ->fetch_assoc();

$classStmt->close();


if (!$class) {

    header(
        "Location: ../../Cr/timetable.php?error=" .
        urlencode("You are not assigned to an active class.")
    );

    exit;
}


$class_id = (int)$class["class_id"];


/*
|--------------------------------------------------------------------------
| VERIFY MODULE BELONGS TO CLASS PROGRAM
|--------------------------------------------------------------------------
*/

$moduleStmt = $conn->prepare("
    SELECT
        m.id
    FROM modules m
    INNER JOIN classes c
        ON c.program_id = m.program_id
    WHERE
        m.id = ?
        AND c.id = ?
    LIMIT 1
");

$moduleStmt->bind_param(
    "ii",
    $module_id,
    $class_id
);

$moduleStmt->execute();

$moduleExists = $moduleStmt
    ->get_result()
    ->fetch_assoc();

$moduleStmt->close();


if (!$moduleExists) {

    header(
        "Location: ../../Cr/timetable.php?error=" .
        urlencode("The selected module does not belong to your class.")
    );

    exit;
}


/*
|--------------------------------------------------------------------------
| VALIDATE LECTURER
|--------------------------------------------------------------------------
*/

if ($lecturer_id > 0) {

    $lecturerStmt = $conn->prepare("
        SELECT id
        FROM lecturers
        WHERE id = ?
          AND status = 'active'
        LIMIT 1
    ");

    $lecturerStmt->bind_param(
        "i",
        $lecturer_id
    );

    $lecturerStmt->execute();

    $lecturerExists = $lecturerStmt
        ->get_result()
        ->fetch_assoc();

    $lecturerStmt->close();


    if (!$lecturerExists) {

        header(
            "Location: ../../Cr/timetable.php?error=" .
            urlencode("Selected lecturer is not active.")
        );

        exit;
    }

} else {

    $lecturer_id = null;
}


/*
|--------------------------------------------------------------------------
| VALIDATE VENUE (if selected, fill room text from it automatically)
|--------------------------------------------------------------------------
*/

if ($venue_id !== null) {

    $venueStmt = $conn->prepare("SELECT name FROM venues WHERE id = ? LIMIT 1");
    $venueStmt->bind_param("i", $venue_id);
    $venueStmt->execute();
    $venueRow = $venueStmt->get_result()->fetch_assoc();
    $venueStmt->close();

    if (!$venueRow) {
        header(
            "Location: ../../Cr/timetable.php?error=" .
            urlencode("Selected venue was not found.")
        );
        exit;
    }

    $room = $venueRow["name"];
}


/*
|--------------------------------------------------------------------------
| CHECK TIME CONFLICT
|--------------------------------------------------------------------------
|
| Prevent two classes from occupying the same time slot.
|
*/

$conflictStmt = $conn->prepare("
    SELECT id
    FROM timetables
    WHERE class_id = ?
      AND day_of_week = ?
      AND (
            start_time < ?
            AND end_time > ?
          )
    LIMIT 1
");

$conflictStmt->bind_param(
    "isss",
    $class_id,
    $day_of_week,
    $end_time,
    $start_time
);

$conflictStmt->execute();

$conflict = $conflictStmt
    ->get_result()
    ->fetch_assoc();

$conflictStmt->close();


if ($conflict) {

    header(
        "Location: ../../Cr/timetable.php?error=" .
        urlencode("There is already a timetable entry during this time.")
    );

    exit;
}


/*
|--------------------------------------------------------------------------
| INSERT TIMETABLE
|--------------------------------------------------------------------------
*/

if ($lecturer_id === null) {

    $stmt = $conn->prepare("
        INSERT INTO timetables
        (
            class_id,
            module_id,
            lecturer_id,
            day_of_week,
            start_time,
            end_time,
            room,
            venue_id,
            created_by
        )
        VALUES
        (?, ?, NULL, ?, ?, ?, ?, ?, ?)
    ");

    $stmt->bind_param(
        "iissssii",
        $class_id,
        $module_id,
        $day_of_week,
        $start_time,
        $end_time,
        $room,
        $venue_id,
        $user_id
    );

} else {

    $stmt = $conn->prepare("
        INSERT INTO timetables
        (
            class_id,
            module_id,
            lecturer_id,
            day_of_week,
            start_time,
            end_time,
            room,
            venue_id,
            created_by
        )
        VALUES
        (?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");

    $stmt->bind_param(
        "iiissssii",
        $class_id,
        $module_id,
        $lecturer_id,
        $day_of_week,
        $start_time,
        $end_time,
        $room,
        $venue_id,
        $user_id
    );
}


if (!$stmt->execute()) {

    $stmt->close();

    header(
        "Location: ../../Cr/timetable.php?error=" .
        urlencode("Unable to save timetable entry.")
    );

    exit;
}


$stmt->close();


/*
|--------------------------------------------------------------------------
| SUCCESS
|--------------------------------------------------------------------------
*/

header(
    "Location: ../../Cr/timetable.php?success=" .
    urlencode("Timetable entry added successfully.")
);

exit;