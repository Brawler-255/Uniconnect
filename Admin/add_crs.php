<?php

require_once __DIR__ . "/../includes/admin_auth.php";
require_once __DIR__ . "/../php/db_con.php";

$success = $_GET["success"] ?? "";
$error   = $_GET["error"] ?? "";


/*
|--------------------------------------------------------------------------
| FETCH CLASSES
|--------------------------------------------------------------------------
*/

$classes = [];

$classStmt = $conn->prepare("
    SELECT id, name
    FROM classes
    ORDER BY name ASC
");

if ($classStmt) {
    $classStmt->execute();
    $classResult = $classStmt->get_result();

    while ($row = $classResult->fetch_assoc()) {
        $classes[] = $row;
    }

    $classStmt->close();
}


/*
|--------------------------------------------------------------------------
| FETCH ACADEMIC YEARS
|--------------------------------------------------------------------------
*/

$academicYears = [];

$yearStmt = $conn->prepare("
    SELECT id, name,status
    FROM academic_years
    ORDER BY status DESC
");

if ($yearStmt) {
    $yearStmt->execute();
    $yearResult = $yearStmt->get_result();

    while ($row = $yearResult->fetch_assoc()) {
        $academicYears[] = $row;
    }

    $yearStmt->close();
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

<title>Add CRS | UniConnect</title>

<link
    rel="stylesheet"
    href="../Css/admin_css/admin.css"
>

<style>

/* =========================================================
   CRS PAGE
========================================================= */

.crs-page {
    max-width: 1050px;
}


/* =========================================================
   FORM CARD
========================================================= */

.crs-form-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    padding: 28px;
    box-shadow: 0 5px 20px rgba(9, 43, 76, 0.04);
}


/* =========================================================
   FORM GRID
========================================================= */

.form-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 20px;
}


/* =========================================================
   FORM GROUP
========================================================= */

.form-group {
    display: flex;
    flex-direction: column;
}

.form-group.full {
    grid-column: 1 / -1;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    font-size: 13px;
    font-weight: 750;
    color: #344054;
}

.form-group label span {
    color: #c9362f;
}


/* =========================================================
   INPUTS
========================================================= */

.form-group input,
.form-group select {

    width: 100%;
    height: 46px;

    padding: 0 13px;

    border: 1px solid #d9e0e8;

    border-radius: 9px;

    background: #fff;

    color: #17212b;

    font-size: 13px;

    outline: none;

    transition:
        border-color .2s ease,
        box-shadow .2s ease;

}

.form-group input:focus,
.form-group select:focus {

    border-color: #1388d8;

    box-shadow:
        0 0 0 3px rgba(19, 136, 216, .10);

}


/* =========================================================
   HELP TEXT
========================================================= */

.form-help {

    margin-top: 7px;

    color: #718096;

    font-size: 11px;

    line-height: 1.5;

}


/* =========================================================
   SECTION TITLE
========================================================= */

.form-section {

    margin-bottom: 24px;

    padding-bottom: 18px;

    border-bottom: 1px solid #edf1f5;

}

.form-section:last-of-type {

    border-bottom: 0;

}

.form-section h3 {

    margin-bottom: 5px;

    color: #092b4c;

    font-size: 15px;

}

.form-section p {

    color: #718096;

    font-size: 12px;

}


/* =========================================================
   PASSWORD STRENGTH
========================================================= */

.password-note {

    margin-top: 7px;

    font-size: 11px;

    color: #718096;

}


/* =========================================================
   ACTIONS
========================================================= */

.form-actions {

    display: flex;

    align-items: center;

    gap: 10px;

    margin-top: 25px;

    padding-top: 20px;

    border-top: 1px solid #edf1f5;

}


/* =========================================================
   REQUIRED NOTICE
========================================================= */

.required-note {

    margin-top: 18px;

    font-size: 11px;

    color: #718096;

}


/* =========================================================
   EMPTY STATE
========================================================= */

.empty-option {

    color: #718096;

}


/* =========================================================
   RESPONSIVE
========================================================= */

@media(max-width: 700px) {

    .form-grid {

        grid-template-columns: 1fr;

    }

    .form-group.full {

        grid-column: auto;

    }

    .crs-form-card {

        padding: 20px;

    }

    .form-actions {

        flex-direction: column;

        align-items: stretch;

    }

    .form-actions .btn {

        text-align: center;

    }

}

</style>

    <?php include __DIR__ . "/../includes/pwa_head_sub.php"; ?>
</head>


<body data-timeout-seconds="90" data-logout-url="../Admin/admin_logout.php">

<div class="layout">


<?php require __DIR__ . "/../includes/admin_sidebar.php"; ?>


<main class="content crs-page">


<!-- =====================================================
     TOP BAR
===================================================== -->

<header class="topbar">

<div>

<span class="eyebrow">
UNICONNECT ADMINISTRATION
</span>

<h1>Add CRS</h1>

</div>

<div class="admin-user">

<?= htmlspecialchars(
    $_SESSION["admin_name"] ?? "Administrator"
) ?>

</div>

</header>


<!-- =====================================================
     ALERTS
===================================================== -->

<?php if ($success): ?>

<div class="alert success">

    <?= htmlspecialchars($success) ?>

    <button
        type="button"
        class="alert-close"
        onclick="this.parentElement.remove()"
    >
        ×
    </button>

</div>

<?php endif; ?>


<?php if ($error): ?>

<div class="alert danger">

    <?= htmlspecialchars($error) ?>

    <button
        type="button"
        class="alert-close"
        onclick="this.parentElement.remove()"
    >
        ×
    </button>

</div>

<?php endif; ?>


<!-- =====================================================
     FORM
===================================================== -->

<section class="crs-form-card">


<div class="panel-head">

<div>

<h2>
Create Course Representative
</h2>

<p>
Create a CRS account and assign the representative
to a class and academic year.
</p>

</div>

</div>


<form
    method="POST"
    action="../php/admin/create_crs.php"
    data-validate
    data-prevent-double
>


<!-- =====================================================
     PERSONAL INFORMATION
===================================================== -->

<div class="form-section">

<h3>Personal Information</h3>

<p>
Enter the basic information of the course representative.
</p>

</div>


<div class="form-grid">


<!-- NAME -->

<div class="form-group">

<label for="name">
Full Name <span>*</span>
</label>

<input
    type="text"
    id="name"
    name="name"
    required
    maxlength="100"
    autocomplete="name"
    placeholder="Enter CRS full name"
>

</div>


<!-- EMAIL -->

<div class="form-group">

<label for="email">
Email Address <span>*</span>
</label>

<input
    type="email"
    id="email"
    name="email"
    required
    maxlength="150"
    autocomplete="email"
    placeholder="crs@example.com"
>

</div>


<!-- PHONE -->

<div class="form-group">

<label for="phone">
Phone Number
</label>

<input
    type="text"
    id="phone"
    name="phone"
    maxlength="30"
    autocomplete="tel"
    placeholder="+255 XXX XXX XXX"
>

</div>


<!-- STATUS -->

<div class="form-group">

<label for="status">
Account Status <span>*</span>
</label>

<select
    id="status"
    name="status"
    required
>

<option value="active">
Active
</option>

<option value="inactive">
Inactive
</option>

</select>

</div>


</div>


<!-- =====================================================
     CLASS ASSIGNMENT
===================================================== -->

<div
    class="form-section"
    style="margin-top:30px;"
>

<h3>Academic Assignment</h3>

<p>
Select the class and academic year that this CRS represents.
</p>

</div>


<div class="form-grid">


<!-- CLASS -->

<div class="form-group">

<label for="class_id">
Class <span>*</span>
</label>

<select
    id="class_id"
    name="class_id"
    required
>

<option value="">
Select class
</option>

<?php if (!$classes): ?>

<option value="" disabled>
No classes available
</option>

<?php else: ?>

<?php foreach ($classes as $class): ?>

<option
    value="<?= (int)$class["id"] ?>"
>

<?= htmlspecialchars($class["name"]) ?>

</option>

<?php endforeach; ?>

<?php endif; ?>

</select>

<div class="form-help">
The CRS will represent this class.
</div>

</div>


<!-- ACADEMIC YEAR -->

<div class="form-group">

<label for="academic_year_id">
Academic Year <span>*</span>
</label>

<select
    id="academic_year_id"
    name="academic_year_id"
    required
>

<option value="">
Select academic year
</option>

<?php if (!$academicYears): ?>

<option value="" disabled>
No academic years available
</option>

<?php else: ?>

<?php foreach ($academicYears as $year): ?>

<option
    value="<?= (int)$year["id"] ?>"
>

<?= htmlspecialchars($year["name"]) ?>

<?php if (!empty($year["status"])): ?>

— <?= htmlspecialchars(ucfirst($year["status"])) ?>

<?php endif; ?>

</option>

<?php endforeach; ?>

<?php endif; ?>

</select>

<div class="form-help">
The academic year for this CRS assignment.
</div>

</div>


</div>


<!-- =====================================================
     SECURITY
===================================================== -->

<div
    class="form-section"
    style="margin-top:30px;"
>

<h3>Account Security</h3>

<p>
Create the initial password for the CRS account.
</p>

</div>


<div class="form-grid">


<!-- PASSWORD -->

<div class="form-group">

<label for="password">
Password <span>*</span>
</label>

<input
    type="password"
    id="password"
    name="password"
    required
    minlength="8"
    autocomplete="new-password"
    placeholder="Minimum 8 characters"
>

<div class="password-note">
Use at least 8 characters.
</div>

</div>


<!-- CONFIRM PASSWORD -->

<div class="form-group">

<label for="confirm_password">
Confirm Password <span>*</span>
</label>

<input
    type="password"
    id="confirm_password"
    name="confirm_password"
    required
    minlength="8"
    autocomplete="new-password"
    placeholder="Repeat password"
>

</div>


</div>


<!-- =====================================================
     ACTIONS
===================================================== -->

<div class="form-actions">


<button
    type="submit"
    class="btn success"
>

Create CRS Account

</button>


<a
    href="crs.php"
    class="btn"
>

Cancel

</a>


</div>


<div class="required-note">

<span>*</span> Required fields.

</div>


</form>

</section>


</main>

</div>


<!-- =====================================================
     JAVASCRIPT
===================================================== -->

<script src="../js/app.js"></script>

<script src="../js/auth.js"></script>

<script src="../js/forms.js"></script>

<script>

document.addEventListener("DOMContentLoaded", function () {

    const password =
        document.getElementById("password");

    const confirmPassword =
        document.getElementById("confirm_password");


    function checkPasswords() {

        if (
            confirmPassword.value !== "" &&
            password.value !== confirmPassword.value
        ) {

            confirmPassword.setCustomValidity(
                "Passwords do not match."
            );

        } else {

            confirmPassword.setCustomValidity("");

        }

    }


    password.addEventListener(
        "input",
        checkPasswords
    );

    confirmPassword.addEventListener(
        "input",
        checkPasswords
    );

});

</script>

<script src="../js/session_timeout.js"></script>
</body>

</html>