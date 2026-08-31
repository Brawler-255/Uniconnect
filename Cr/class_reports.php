<?php

require_once "../includes/cr_auth.php";

$success = $_GET["success"] ?? "";
$error = $_GET["error"] ?? "";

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
    Class Reports | UniConnect
</title>

<link
    rel="stylesheet"
    href="../Css/cr.css"
>

</head>


<body>

<div class="crs-layout">

<?php include "../includes/cr_sidebar.php"; ?>


<main class="crs-content">


<header class="crs-topbar">

<div>

<span class="crs-eyebrow">
    CLASS MANAGEMENT
</span>

<h1>
    Class Reports
</h1>

<p>
    Report academic or class issues to administration.
</p>

</div>

</header>


<?php if ($success): ?>

<div class="crs-alert success">

<?= htmlspecialchars($success) ?>

</div>

<?php endif; ?>


<?php if ($error): ?>

<div class="crs-alert error">

<?= htmlspecialchars($error) ?>

</div>

<?php endif; ?>


<section class="crs-card">


<h2>
    Submit Class Report
</h2>

<p>
    Use this form to communicate important class issues
    to administration.
</p>


<br>


<form
    method="POST"
    action="../php/crs_report_handler.php"
>


<div class="crs-form-group">

<label>
    Report Type
</label>

<select
    name="report_type"
    required
>

<option value="">
    Select report type
</option>

<option value="academic">
    Academic Issue
</option>

<option value="lecturer">
    Lecturer Issue
</option>

<option value="timetable">
    Timetable Issue
</option>

<option value="student">
    Student Issue
</option>

<option value="facility">
    Facility Issue
</option>

<option value="other">
    Other
</option>

</select>

</div>


<div class="crs-form-group">

<label>
    Subject
</label>

<input
    type="text"
    name="subject"
    maxlength="160"
    required
    placeholder="e.g. Missing lecture on timetable"
>

</div>


<div class="crs-form-group">

<label>
    Report
</label>

<textarea
    name="message"
    rows="7"
    required
    placeholder="Explain the issue clearly..."
></textarea>

</div>


<button
    type="submit"
    class="crs-btn crs-btn-primary"
>

Submit Report

</button>


</form>


</section>


</main>

</div>

</body>

</html>