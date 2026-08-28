<?php

require_once __DIR__ . "/../includes/cr_auth.php";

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
    My Class | UniConnect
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
    CLASS MANAGEMENT
</span>

<h1>
    My Class
</h1>

<p>
    Students assigned to your class.
</p>

</div>

</header>


<section class="crs-card">

<h2>
    <?= htmlspecialchars($crs_course) ?>
</h2>

<p>
    <?= htmlspecialchars($crs_year) ?>
</p>


<br>


<div class="crs-table-wrap">

<table class="crs-table">

<thead>

<tr>

<th>
    Student
</th>

<th>
    Registration Number
</th>

<th>
    Email
</th>

<th>
    Payment
</th>

</tr>

</thead>


<tbody>

<?php

$stmt = $conn->prepare("
    SELECT
        u.name,
        u.email,
        s.registration_number,
        s.payment_status,
        s.status AS student_status

    FROM students s

    INNER JOIN users u
        ON u.id = s.user_id

    WHERE s.class_id = ?
      AND u.status = 'active'

    ORDER BY u.name ASC
");

$stmt->bind_param("i", $crs_class_id);
$stmt->execute();
$result = $stmt->get_result();

while ($student = $result->fetch_assoc()):

?>

<tr>

<td>
    <strong>
        <?= htmlspecialchars($student["name"]) ?>
    </strong>
</td>

<td>
    <?= htmlspecialchars(
        $student["registration_number"]
    ) ?>
</td>

<td>
    <?= htmlspecialchars(
        $student["email"]
    ) ?>
</td>

<td>
    <?= htmlspecialchars(ucfirst($student["payment_status"])) ?>
</td>

</tr>

<?php endwhile;

if ($result->num_rows === 0): ?>
<tr><td colspan="4" style="text-align:center;padding:24px;color:#718096;">No students are assigned to your class yet.</td></tr>
<?php endif; ?>


</tbody>

</table>

</div>

</section>


</main>

</div>

<script src="../js/session_timeout.js"></script>
</body>

</html>