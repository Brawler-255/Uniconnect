<?php
session_start();
if (isset($_SESSION["user_id"]) && ($_SESSION["role"] ?? "") === "admin") {
    header("Location: admin_dashboard.php");
    exit;
}
$error = $_GET["error"] ?? "";
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Admin Login | UniConnect</title>
<link rel="stylesheet" href="../Css/admin_css/admin.css">
    <?php include __DIR__ . "/../includes/pwa_head_sub.php"; ?>
</head>
<body class="login-body">
<div class="login-card">
    <img src="../images/Uniconnect.png" alt="UniConnect" class="login-logo">
    <span class="eyebrow">UNICONNECT</span>
    <h1>Administrator Login</h1>
    <p>Sign in to manage students, payments and academic services.</p>

    <?php if ($error): ?>
        <div class="alert error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

   <form method="POST" action="../php/admin/admin_login_handler.php">

    <label>Email Address</label>
    <input 
        type="email" 
        name="email" 
        required
    >

    <label>Password</label>
    <input 
        type="password" 
        name="password" 
        required
    >

    <button class="btn primary" type="submit">
        Sign In
    </button>

</form>
</div>
<script src="../js/app.js"></script>
<script src="../js/auth.js"></script>
<script src="../js/forms.js"></script>
<script src="../js/alerts.js"></script>
</body>
</html>
