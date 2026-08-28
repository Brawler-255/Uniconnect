<?php

require_once __DIR__ . "/../includes/cr_auth.php";


/*
|--------------------------------------------------------------------------
| CLASS STUDENT COUNT
|--------------------------------------------------------------------------
*/

$stmt = $conn->prepare("SELECT COUNT(*) AS total FROM students WHERE class_id = ?");
$stmt->bind_param('i', $crs_class_id);
$stmt->execute();
$student_count = (int) $stmt->get_result()->fetch_assoc()['total'];
$stmt->close();


/*
|--------------------------------------------------------------------------
| ANNOUNCEMENT COUNT (for this class, or sent to everyone)
|--------------------------------------------------------------------------
*/

$stmt = $conn->prepare("SELECT COUNT(*) AS total FROM announcements WHERE class_id IS NULL OR class_id = ?");
$stmt->bind_param('i', $crs_class_id);
$stmt->execute();
$announcement_count = (int) $stmt->get_result()->fetch_assoc()['total'];
$stmt->close();


/*
|--------------------------------------------------------------------------
| NOTES COUNT (modules belonging to this class's programme)
|--------------------------------------------------------------------------
*/

$stmt = $conn->prepare("
    SELECT COUNT(*) AS total
    FROM notes n
    INNER JOIN modules m ON m.id = n.module_id
    INNER JOIN classes c ON c.program_id = m.program_id
    WHERE c.id = ?
");
$stmt->bind_param('i', $crs_class_id);
$stmt->execute();
$notes_count = (int) $stmt->get_result()->fetch_assoc()['total'];
$stmt->close();


/*
|--------------------------------------------------------------------------
| MY FEEDBACK / REPORT COUNT (sent to admin)
|--------------------------------------------------------------------------
*/

$stmt = $conn->prepare("SELECT COUNT(*) AS total FROM feedback WHERE user_id = ?");
$stmt->bind_param('i', $user_id);
$stmt->execute();
$report_count = (int) $stmt->get_result()->fetch_assoc()['total'];
$stmt->close();


/*
|--------------------------------------------------------------------------
| MY PRINTING REQUEST COUNT
|--------------------------------------------------------------------------
*/

$stmt = $conn->prepare("SELECT COUNT(*) AS total FROM print_orders WHERE cr_id = ?");
$stmt->bind_param('i', $user_id);
$stmt->execute();
$printing_count = (int) $stmt->get_result()->fetch_assoc()['total'];
$stmt->close();

?>

<!doctype html>

<html lang="en">

<head>

<meta charset="utf-8">

<meta
    name="viewport"
    content="width=device-width, initial-scale=1"
>

<title>
    CRS Dashboard | UniConnect
</title>

<link
    rel="stylesheet"
    href="../Css/cr.css"
>

    <?php include __DIR__ . "/../includes/pwa_head_sub.php"; ?>
</head>


<body data-timeout-seconds="90" data-logout-url="../php/logout.php">


<div class="crs-layout">


<?php include "../includes/cr_sidebar.php"; ?>


<main class="crs-content">


<header class="crs-topbar">

    <div>

        <span class="crs-eyebrow">
            UNICONNECT CRS PORTAL
        </span>

        <h1>
            Welcome, <?= htmlspecialchars($crs_name) ?>
        </h1>

        <p>
            Manage your class communication and represent
            your fellow students.
        </p>

    </div>


    <div class="crs-user">

        <?= htmlspecialchars($crs_course) ?>

        <br>

        <small>
            <?= htmlspecialchars($crs_year) ?>
        </small>

    </div>

</header>


<!-- STATISTICS -->

<section class="crs-stat-grid">


    <div class="crs-stat">

        <span>
            CLASS STUDENTS
        </span>

        <strong>
            <?= $student_count ?>
        </strong>

    </div>


    <div class="crs-stat">

        <span>
            ANNOUNCEMENTS
        </span>

        <strong>
            <?= $announcement_count ?>
        </strong>

    </div>


    <div class="crs-stat">

        <span>
            SHARED NOTES
        </span>

        <strong>
            <?= $notes_count ?>
        </strong>

    </div>


    <div class="crs-stat">

        <span>
            CLASS REPORTS
        </span>

        <strong>
            <?= $report_count ?>
        </strong>

    </div>


    <div class="crs-stat">

        <span>
            PRINTING REQUESTS
        </span>

        <strong>
            <?= $printing_count ?>
        </strong>

    </div>


</section>


<!-- WELCOME -->

<section class="crs-card">

    <h2>
        CRS Responsibilities
    </h2>

    <p>
        As a Course Representative, you are responsible
        for helping communicate academic information between
        students and administration.
    </p>

    <br>

    <p>
        You can share important announcements, distribute
        academic notes, view class information, access the
        timetable and submit reports to administration.
    </p>

</section>


</main>

</div>


<script src="../js/app.js"></script>
<script src="../js/session_timeout.js"></script>
</body>

</html>