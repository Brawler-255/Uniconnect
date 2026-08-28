<?php

require_once __DIR__ . "/../includes/cr_auth.php";

$success = $_GET['success'] ?? '';
$error = $_GET['error'] ?? '';
?>

<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>My Profile | UniConnect</title>
<link rel="stylesheet" href="../Css/cr.css">
    <?php include __DIR__ . "/../includes/pwa_head_sub.php"; ?>
</head>

<body data-timeout-seconds="90" data-logout-url="../php/logout.php">
<div class="crs-layout">
<?php include "../includes/cr_sidebar.php"; ?>

<main class="crs-content">
    <header class="crs-topbar">
        <div>
            <span class="crs-eyebrow">ACCOUNT</span>
            <h1>My Profile</h1>
            <p>View and update your CR account information.</p>
        </div>
    </header>

    <?php if ($success): ?><div class="crs-alert success"><?= htmlspecialchars($success) ?></div><?php endif; ?>
    <?php if ($error): ?><div class="crs-alert error"><?= htmlspecialchars($error) ?></div><?php endif; ?>

    <section class="crs-card">
        <h2>Personal Information</h2>
        <div class="crs-table-wrap">
            <table class="crs-table">
                <tr><th>Name</th><td><?= htmlspecialchars($crs_name) ?></td></tr>
                <tr><th>Email</th><td><?= htmlspecialchars($crs_email) ?></td></tr>
                <tr><th>Class</th><td><?= htmlspecialchars($crs_course) ?></td></tr>
                <tr><th>Academic Year</th><td><?= htmlspecialchars($crs_year) ?></td></tr>
                <tr><th>Position</th><td>Course Representative</td></tr>
            </table>
        </div>
    </section>

    <section class="crs-card">
        <h2>Update Profile</h2>
        <form action="../php/cr/update_profile.php" method="POST">
            <div class="crs-form-group">
                <label for="registration_number">Registration Number</label>
                <input type="text" name="registration_number" id="registration_number"
                       value="<?= htmlspecialchars($crs_registration) ?>" maxlength="50" required>
                <small>Stored against your class assignment record.</small>
            </div>
            <div class="crs-form-group">
                <label for="phone">Phone Number</label>
                <input type="text" name="phone" id="phone" value="<?= htmlspecialchars($crs_phone) ?>" maxlength="30">
            </div>
            <button type="submit" class="crs-btn crs-btn-primary">Save Changes</button>
        </form>
    </section>
</main>
</div>
<script src="../js/app.js"></script>
<script src="../js/session_timeout.js"></script>
</body>
</html>
