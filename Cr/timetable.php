<?php

require_once "../includes/cr_auth.php";
require_once "../php/db_con.php";

$success = $_GET["success"] ?? "";
$error   = $_GET["error"] ?? "";

$venue_rows = $conn->query("SELECT id, block, name FROM venues ORDER BY block ASC, name ASC");
$venues_by_block = [];
while ($v = $venue_rows->fetch_assoc()) {
    $venues_by_block[$v["block"]][] = $v;
}


/*
|--------------------------------------------------------------------------
| GET CLASS ASSIGNED TO THIS CR
|--------------------------------------------------------------------------
*/

$classStmt = $conn->prepare("
    SELECT
        cc.id AS class_crs_id,
        cc.class_id,
        cc.cr_user_id,
        cc.registration_number,
        cc.academic_year_id,
        c.name AS class_name,
        c.program_id
    FROM class_crs cc
    INNER JOIN classes c
        ON c.id = cc.class_id
    WHERE cc.cr_user_id = ?
      AND cc.status = 'active'
    LIMIT 1
");

$classStmt->bind_param("i", $user_id);
$classStmt->execute();

$class = $classStmt->get_result()->fetch_assoc();

$classStmt->close();


if (!$class) {

    $error = "You are not currently assigned to an active class.";

    $class_id = 0;
    $academic_year_id = 0;
    $program_id = 0;

} else {

    $class_id = (int)$class["class_id"];
    $academic_year_id = (int)$class["academic_year_id"];
    $program_id = (int)$class["program_id"];
}


/*
|--------------------------------------------------------------------------
| GET MODULES FOR THIS CLASS
|--------------------------------------------------------------------------
|
| IMPORTANT:
| modules.program_id must match classes.program_id.
|
*/

$modules = [];

if ($class_id > 0) {

    $moduleStmt = $conn->prepare("
        SELECT
            m.id,
            m.code,
            m.name
        FROM modules m
        WHERE m.program_id = ?
        ORDER BY m.code ASC
    ");

    $moduleStmt->bind_param("i", $program_id);
    $moduleStmt->execute();

    $moduleResult = $moduleStmt->get_result();

    while ($row = $moduleResult->fetch_assoc()) {
        $modules[] = $row;
    }

    $moduleStmt->close();
}


/*
|--------------------------------------------------------------------------
| GET ACTIVE LECTURERS
|--------------------------------------------------------------------------
*/

$lecturers = [];

$lecturerStmt = $conn->prepare("
    SELECT
        id,
        name
    FROM lecturers
    WHERE status = 'active'
    ORDER BY name ASC
");

$lecturerStmt->execute();

$lecturerResult = $lecturerStmt->get_result();

while ($row = $lecturerResult->fetch_assoc()) {
    $lecturers[] = $row;
}

$lecturerStmt->close();


/*
|--------------------------------------------------------------------------
| GET TIMETABLE
|--------------------------------------------------------------------------
*/

$timetables = [];

if ($class_id > 0) {

    $timeStmt = $conn->prepare("
        SELECT
            t.id,
            t.day_of_week,
            t.start_time,
            t.end_time,
            t.room,
            t.venue_id,

            v.block AS venue_block,
            v.name AS venue_name,
            v.direction AS venue_direction,

            m.code AS module_code,
            m.name AS module_name,

            l.name AS lecturer_name

        FROM timetables t

        INNER JOIN modules m
            ON m.id = t.module_id

        LEFT JOIN lecturers l
            ON l.id = t.lecturer_id

        LEFT JOIN venues v
            ON v.id = t.venue_id

        WHERE t.class_id = ?

        ORDER BY
            FIELD(
                t.day_of_week,
                'Monday',
                'Tuesday',
                'Wednesday',
                'Thursday',
                'Friday',
                'Saturday'
            ),
            t.start_time ASC
    ");

    $timeStmt->bind_param("i", $class_id);
    $timeStmt->execute();

    $timeResult = $timeStmt->get_result();

    while ($row = $timeResult->fetch_assoc()) {
        $timetables[] = $row;
    }

    $timeStmt->close();
}

?>

<!doctype html>

<html lang="en">

<head>

<meta charset="utf-8">

<meta
    name="viewport"
    content="width=device-width, initial-scale=1"
>

<title>Timetable | UniConnect</title>

<link
    rel="stylesheet"
    href="../Css/cr.css"
>

<style>

.timetable-form {
    margin-top: 20px;
}

.form-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 18px;
}

.form-group {
    display: flex;
    flex-direction: column;
}

.form-group.full {
    grid-column: 1 / -1;
}

.form-group label {
    margin-bottom: 7px;
    font-size: 13px;
    font-weight: 700;
    color: #344054;
}

.form-group input,
.form-group select {

    width: 100%;
    min-height: 45px;

    padding: 10px 12px;

    border: 1px solid #d9e1ea;
    border-radius: 9px;

    background: #fff;

    font: inherit;
    font-size: 13px;

    outline: none;

    transition: .2s;
}

.form-group input:focus,
.form-group select:focus {

    border-color: #1388d8;

    box-shadow:
        0 0 0 3px rgba(19,136,216,.10);
}

.form-help {

    margin-top: -8px;
    margin-bottom: 5px;

    font-size: 11px;
    color: #718096;
}

.form-actions {

    margin-top: 20px;

    display: flex;
    gap: 10px;

    align-items: center;
}

.timetable-table {

    width: 100%;

    border-collapse: collapse;

    margin-top: 15px;
}

.timetable-table th,
.timetable-table td {

    padding: 13px 12px;

    border-bottom:
        1px solid #edf1f5;

    text-align: left;

    vertical-align: middle;
}

.timetable-table th {

    background: #f7f9fb;

    color: #718096;

    font-size: 11px;

    text-transform: uppercase;

    letter-spacing: .6px;
}

.timetable-table td {

    font-size: 13px;
}

.timetable-table td small {

    color: #718096;
}

.day-badge {

    display: inline-block;

    padding: 6px 10px;

    background: #eaf4fb;

    color: #1769aa;

    border-radius: 7px;

    font-weight: 700;

    font-size: 12px;
}

.time-badge {

    display: inline-block;

    padding: 6px 9px;

    background: #f4f7fb;

    border-radius: 7px;

    color: #344054;

    font-weight: 700;

    white-space: nowrap;
}

.delete-btn {

    border: 0;

    padding: 7px 10px;

    border-radius: 7px;

    background: #fff0ef;

    color: #b42318;

    cursor: pointer;

    font-size: 11px;

    font-weight: 700;
}

.delete-btn:hover {

    background: #fde2df;
}

.alert {

    padding: 13px 16px;

    border-radius: 9px;

    margin-bottom: 18px;

    font-size: 13px;
}

.alert.success {

    background: #e8f7ee;

    color: #137333;

    border: 1px solid #b9e5c9;
}

.alert.danger {

    background: #fff0ef;

    color: #b42318;

    border: 1px solid #f1bcbc;
}

.class-info {

    display: grid;

    grid-template-columns:
        repeat(3, 1fr);

    gap: 12px;

    margin-top: 18px;
}

.class-info-item {

    background: #f8fafc;

    border-radius: 9px;

    padding: 14px;
}

.class-info-item span {

    display: block;

    font-size: 11px;

    color: #718096;

    margin-bottom: 5px;
}

.class-info-item strong {

    font-size: 14px;

    color: #092b4c;
}

.empty {

    text-align: center;

    padding: 35px;

    color: #718096;
}

.table-wrap {

    overflow-x: auto;
}

@media(max-width: 800px) {

    .form-grid {
        grid-template-columns: 1fr;
    }

    .form-group.full {
        grid-column: auto;
    }

    .class-info {
        grid-template-columns: 1fr;
    }

    .timetable-table {
        min-width: 850px;
    }
}

</style>

    <?php include __DIR__ . "/../includes/pwa_head_sub.php"; ?>
</head>


<body data-timeout-seconds="90" data-logout-url="../php/logout.php">

<div class="crs-layout">

<?php include "../includes/cr_sidebar.php"; ?>


<main class="crs-content">


<header class="crs-topbar">

<div>

<span class="crs-eyebrow">
CLASS MANAGEMENT
</span>

<h1>
Timetable
</h1>

<p>
Create and manage the timetable for your assigned class.
</p>

</div>

</header>


<?php if ($success): ?>

<div class="alert success">
<?= htmlspecialchars($success) ?>
</div>

<?php endif; ?>


<?php if ($error): ?>

<div class="alert danger">
<?= htmlspecialchars($error) ?>
</div>

<?php endif; ?>


<?php if ($class): ?>


<!-- CLASS INFORMATION -->

<section class="crs-card">

<h2>
Assigned Class
</h2>

<div class="class-info">

<div class="class-info-item">

<span>
Class
</span>

<strong>
<?= htmlspecialchars($class["class_name"]) ?>
</strong>

</div>


<div class="class-info-item">

<span>
CR Registration Number
</span>

<strong>
<?= htmlspecialchars(
    $class["registration_number"] ?? "Not set"
) ?>
</strong>

</div>


<div class="class-info-item">

<span>
Academic Year
</span>

<strong>
<?= (int)$class["academic_year_id"] ?>
</strong>

</div>

</div>

</section>


<!-- ADD TIMETABLE -->

<section class="crs-card timetable-form">

<h2>
Add Timetable Entry
</h2>

<p>
Select the module, lecturer, day, venue and class time.
</p>


<form
    method="POST"
    action="../php/cr/create_timetable.php"
>


<input
    type="hidden"
    name="class_id"
    value="<?= $class_id ?>"
>


<div class="form-grid">


<!-- MODULE -->

<div class="form-group full">

<label>
Course / Module
</label>

<select
    name="module_id"
    required
>

<option value="">
Select course/module
</option>

<?php foreach ($modules as $module): ?>

<option
    value="<?= (int)$module["id"] ?>"
>

<?= htmlspecialchars($module["code"]) ?>
—
<?= htmlspecialchars($module["name"]) ?>

</option>

<?php endforeach; ?>

</select>

<div class="form-help">
Course code and course name are automatically taken from the module.
</div>

</div>


<!-- LECTURER -->

<div class="form-group">

<label>
Lecturer
</label>

<select
    name="lecturer_id"
>

<option value="">
Select lecturer
</option>

<?php foreach ($lecturers as $lecturer): ?>

<option
    value="<?= (int)$lecturer["id"] ?>"
>

<?= htmlspecialchars($lecturer["name"]) ?>

</option>

<?php endforeach; ?>

</select>

</div>


<!-- DAY -->

<div class="form-group">

<label>
Day
</label>

<select
    name="day_of_week"
    required
>

<option value="">
Select day
</option>

<option value="Monday">Monday</option>
<option value="Tuesday">Tuesday</option>
<option value="Wednesday">Wednesday</option>
<option value="Thursday">Thursday</option>
<option value="Friday">Friday</option>
<option value="Saturday">Saturday</option>

</select>

</div>


<!-- ROOM -->

<div class="form-group">

<label>
Room / Venue
</label>

<select name="venue_id">
<option value="">Not set / type below instead</option>
<?php foreach ($venues_by_block as $block => $items): ?>
<optgroup label="<?= htmlspecialchars($block) ?>">
<?php foreach ($items as $v): ?>
<option value="<?= (int) $v["id"] ?>"><?= htmlspecialchars($v["name"]) ?></option>
<?php endforeach; ?>
</optgroup>
<?php endforeach; ?>
</select>
<small style="display:block;margin-top:6px;color:#8a93a3;font-size:12px;">
Pick a venue so it becomes clickable with directions for your class. Don't see it listed? Ask admin to add it to the Venue Directory, or type a room name below as a fallback.
</small>

<input
    type="text"
    name="room"
    maxlength="60"
    placeholder="Fallback room name if no venue selected"
    style="margin-top:8px;"
>

</div>


<!-- START -->

<div class="form-group">

<label>
Start Time
</label>

<input
    type="time"
    name="start_time"
    required
>

</div>


<!-- END -->

<div class="form-group">

<label>
End Time
</label>

<input
    type="time"
    name="end_time"
    required
>

</div>


</div>


<div class="form-actions">

<button
    type="submit"
    class="btn primary"
>

+ Add Timetable Entry

</button>

</div>

</form>

</section>


<!-- CURRENT TIMETABLE -->

<section class="crs-card">

<h2>
Current Timetable
</h2>

<p>
Timetable entries for your assigned class.
</p>


<?php if (!$timetables): ?>

<div class="empty">

No timetable entries have been created yet.

</div>

<?php else: ?>


<div class="table-wrap">

<table class="timetable-table">

<thead>

<tr>

<th>
Day
</th>

<th>
Time
</th>

<th>
Course Code
</th>

<th>
Module
</th>

<th>
Lecturer
</th>

<th>
Venue
</th>

<th>
Action
</th>

</tr>

</thead>


<tbody>

<?php foreach ($timetables as $t): ?>

<tr>


<td>

<span class="day-badge">

<?= htmlspecialchars(
    $t["day_of_week"]
) ?>

</span>

</td>


<td>

<span class="time-badge">

<?= date(
    "H:i",
    strtotime($t["start_time"])
) ?>

—

<?= date(
    "H:i",
    strtotime($t["end_time"])
) ?>

</span>

</td>


<td>

<strong>
<?= htmlspecialchars(
    $t["module_code"]
) ?>
</strong>

</td>


<td>

<?= htmlspecialchars(
    $t["module_name"]
) ?>

</td>


<td>

<?= htmlspecialchars(
    $t["lecturer_name"]
    ?? "Not assigned"
) ?>

</td>


<td>

<?php if (!empty($t["venue_id"])): ?>
<a href="#" class="crs-venue-link" data-modal-open="crs-venue-modal-<?= (int) $t["id"] ?>"><?= htmlspecialchars($t["venue_name"]) ?></a>
<div class="modal" id="crs-venue-modal-<?= (int) $t["id"] ?>">
<div class="modal-content">
<div class="modal-header"><h2><?= htmlspecialchars($t["venue_name"]) ?></h2><button class="modal-close" data-modal-close>&times;</button></div>
<p><strong>Block:</strong> <?= htmlspecialchars($t["venue_block"]) ?></p>
<p style="margin-top:10px;"><strong>Direction:</strong><br><?= nl2br(htmlspecialchars($t["venue_direction"])) ?></p>
</div>
</div>
<?php else: ?>
<?= htmlspecialchars(
    $t["room"]
    ?? "Not specified"
) ?>
<?php endif; ?>

</td>


<td>

<form
    method="POST"
    action="../php/cr/delete_timetable.php"
    onsubmit="return confirm('Remove this timetable entry?');"
>

<input
    type="hidden"
    name="timetable_id"
    value="<?= (int)$t["id"] ?>"
>

<button
    type="submit"
    class="delete-btn"
>

Remove

</button>

</form>

</td>


</tr>

<?php endforeach; ?>

</tbody>

</table>

</div>

<?php endif; ?>


</section>


<?php endif; ?>


</main>

</div>

<script src="../js/modal.js"></script>
<script src="../js/session_timeout.js"></script>
</body>

</html>