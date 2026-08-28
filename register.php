<?php
session_start();

if (isset($_SESSION["user_id"]) && ($_SESSION["role"] ?? "") === "student") {
    header("Location: Student/student_dashboard.php");
    exit;
}

$errors = $_SESSION["register_errors"] ?? [];
$old = $_SESSION["old_register"] ?? [];

unset($_SESSION["register_errors"], $_SESSION["old_register"]);
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Student Registration | UniConnect</title>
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
                <h2>Join your student community.</h2>
                <p>
                    Register once and access your academic information,
                    announcements, notes and student services.
                </p>
            </div>
        </div>
    </div>

    <div class="auth-form-panel">

        <div class="auth-card register-card">

            <div class="mobile-logo">
                <img src="images/Uniconnect.png" alt="UniConnect Logo">
            </div>

            <div class="form-heading">
                <span class="eyebrow">NEW STUDENT ACCOUNT</span>
                <h2>Create your account</h2>
                <p>Your account will be reviewed by the administrator before access is activated.</p>
            </div>

            <?php if ($errors): ?>
                <div class="alert alert-error">
                    <ul>
                        <?php foreach ($errors as $error): ?>
                            <li><?php echo htmlspecialchars($error); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form action="php/register_handler.php" method="POST" autocomplete="on">

                <div class="two-column">

                    <div class="form-group">
                        <label for="name">Full Name</label>

                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="<?php echo htmlspecialchars($old["name"] ?? ""); ?>"
                            placeholder="Your full name"
                            autocomplete="name"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="registration_number">Registration Number</label>

                        <input
                            type="text"
                            id="registration_number"
                            name="registration_number"
                            value="<?php echo htmlspecialchars($old["registration_number"] ?? ""); ?>"
                            placeholder="DIST/2026/0001"
                            required
                        >
                    </div>

                </div>

                <div class="two-column">

                    <div class="form-group">
                        <label for="email">Email Address</label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="<?php echo htmlspecialchars($old["email"] ?? ""); ?>"
                            placeholder="student@example.com"
                            autocomplete="email"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="phone">Phone Number</label>

                        <input
                            type="tel"
                            id="phone"
                            name="phone"
                            value="<?php echo htmlspecialchars($old["phone"] ?? ""); ?>"
                            placeholder="07XXXXXXXX"
                            autocomplete="tel"
                            required
                        >
                    </div>

                </div>

                <div class="two-column">

                    <div class="form-group">
                        <label for="password">Password</label>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Minimum 8 characters"
                            autocomplete="new-password"
                            minlength="8"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="confirm_password">Confirm Password</label>

                        <input
                            type="password"
                            id="confirm_password"
                            name="confirm_password"
                            placeholder="Repeat password"
                            autocomplete="new-password"
                            minlength="8"
                            required
                        >
                    </div>

                </div>

                <div class="notice">
                    <strong>Account approval</strong>
                    <span>
                        Your registration will remain pending until an administrator
                        verifies and activates your student account.
                    </span>
                </div>

                <button type="submit" class="primary-btn">
                    Create Student Account
                </button>

            </form>

            <div class="auth-footer">
                <span>Already have an account?</span>
                <a href="login.php">Sign in</a>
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
