<?php
session_start();

$error = $_GET["error"] ?? "";
$success = $_GET["success"] ?? "";
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Register Administrator | UniConnect</title>

    <link rel="stylesheet" href="../Css/admin_css/admin.css">

    <style>
        .password-rules {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 12px;
            margin-bottom: 15px;
            font-size: 12px;
            color: #667085;
        }

        .password-rules ul {
            margin: 7px 0 0 18px;
        }

        .password-rules li {
            margin-bottom: 3px;
        }
    </style>
    <?php include __DIR__ . "/../includes/pwa_head_sub.php"; ?>
</head>

<body class="login-body">

<div class="login-card">

    <img
        src="../images/Uniconnect.png"
        alt="UniConnect"
        class="login-logo"
    >

    <span class="eyebrow">UNICONNECT</span>

    <h1>Create Administrator</h1>

    <p>
        Create an administrator account for the UniConnect management system.
    </p>

    <?php if ($error): ?>

        <div class="alert error">
            <?= htmlspecialchars($error) ?>
        </div>

    <?php endif; ?>

    <?php if ($success): ?>

        <div class="alert success">
            <?= htmlspecialchars($success) ?>
        </div>

    <?php endif; ?>


    <form method="POST" action="../php/admin/admin_register_handler.php">

        <label>Full Name</label>

        <input
            type="text"
            name="name"
            placeholder="Administrator name"
            required
            autocomplete="name"
        >


        <label>Email Address</label>

        <input
            type="email"
            name="email"
            placeholder="admin@example.com"
            required
            autocomplete="email"
        >


        <label>Phone Number</label>

        <input
            type="text"
            name="phone"
            placeholder="Phone number"
            autocomplete="tel"
        >


        <label>Password</label>

        <input
            type="password"
            name="password"
            placeholder="Create password"
            required
            autocomplete="new-password"
        >


        <label>Confirm Password</label>

        <input
            type="password"
            name="confirm_password"
            placeholder="Repeat password"
            required
            autocomplete="new-password"
        >


        <div class="password-rules">

            <strong>Password requirements:</strong>

            <ul>
                <li>At least 8 characters</li>
                <li>One uppercase letter</li>
                <li>One lowercase letter</li>
                <li>One number</li>
            </ul>

        </div>


        <button
            type="submit"
            class="btn primary"
            style="width:100%;"
        >
            Create Administrator
        </button>

    </form>


    <div style="margin-top:20px;text-align:center;">

        <a
            href="admin_login.php"
            style="
                color:#1388d8;
                font-size:13px;
                text-decoration:none;
                font-weight:700;
            "
        >
            ← Back to Admin Login
        </a>

    </div>

</div>

</body>
</html>