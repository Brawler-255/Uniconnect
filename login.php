<?php
session_start();

if (isset($_SESSION["user_id"]) && ($_SESSION["role"] ?? "") === "student") {
    header("Location: Student/student_dashboard.php");
    exit;
}

$error = $_GET["error"] ?? "";
$success = $_GET["success"] ?? "";
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Student Login | UniConnect</title>
    <link rel="stylesheet" href="Css/auth.css">
    <?php include __DIR__ . "/includes/pwa_head_root.php"; ?>
</head>

<body>

<div class="auth-shell">

    <div class="auth-brand-panel">
        <div class="brand-content">
            <img src="images/Uniconnect.png" alt="UniConnect Logo" class="logo">

            <h1>UniConnect</h1>
            <p>Student Portal</p>

            <div class="brand-message">
                <h2>Everything you need, in one place.</h2>
                <p>
                    Access your timetable, notes, announcements,
                    printing records and student support.
                </p>
            </div>
        </div>
    </div>

    <div class="auth-form-panel">

        <div class="auth-card">

            <div class="mobile-logo">
                <img src="images/Uniconnect.png" alt="UniConnect Logo">
            </div>

            <div class="form-heading">
                <span class="eyebrow">STUDENT PORTAL</span>
                <h2>Welcome back</h2>
                <p>Sign in to continue to your dashboard.</p>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-error">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="alert alert-success">
                    <?php echo htmlspecialchars($success); ?>
                </div>
            <?php endif; ?>

            <form action="php/login_handler.php" method="POST" autocomplete="on">

                <div class="form-group">
                    <label for="email">Email Address</label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="student@example.com"
                        autocomplete="username"
                        required
                    >
                </div>

                <div class="form-group">
                    <div class="label-row">
                        <label for="password">Password</label>
                        <a href="#" class="forgot-link">Forgot password?</a>
                    </div>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Enter your password"
                        autocomplete="current-password"
                        required
                    >
                </div>

                <button type="submit" class="primary-btn">
                    Sign In
                </button>

            </form>

            <div class="auth-footer">
                <span>Don't have an account?</span>
                <a href="register.php">Create an account</a>
            </div>

        </div>

    </div>

</div>
<script src="js/app.js"></script>
<script src="js/auth.js"></script>
<script src="js/forms.js"></script>
<script src="js/alerts.js"></script>
</body>
</html>
