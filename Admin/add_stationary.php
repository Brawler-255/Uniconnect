<?php
$page_title = 'Add Stationary Staff | UniConnect';
$page_heading = 'Stationary Staff';
require_once __DIR__ . "/../includes/admin_auth.php";
require_once __DIR__ . "/../php/db_con.php";

$success = $_GET['success'] ?? '';
$error = $_GET['error'] ?? '';

$staff = $conn->query("SELECT id, name, email, phone, status, created_at FROM users WHERE role = 'stationery' ORDER BY created_at DESC");
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= htmlspecialchars($page_title) ?></title>
<link rel="stylesheet" href="../Css/admin_css/admin.css">
    <?php include __DIR__ . "/../includes/pwa_head_sub.php"; ?>
</head>
<body data-timeout-seconds="90" data-logout-url="../Admin/admin_logout.php">
<div class="layout">
<?php require __DIR__ . "/../includes/admin_sidebar.php"; ?>
<main class="content">
<header class="topbar">
  <div>
    <span class="eyebrow">UNICONNECT ADMINISTRATION</span>
    <h1><?= htmlspecialchars($page_heading) ?></h1>
  </div>
  <div class="admin-user"><?= htmlspecialchars($_SESSION["admin_name"] ?? "Administrator") ?></div>
</header>

<?php if ($success): ?><div class="alert success"><?= htmlspecialchars($success) ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>

<div class="two-panels">
<section class="panel">
    <h2>Create Stationary Account</h2>
    <p style="color:#8a93a3;font-size:12px;margin-bottom:15px;">
        This account will be able to log in through the normal login page and manage the printing queue.
    </p>
    <form method="POST" action="../php/admin/create_stationary.php">
        <label>Full Name</label>
        <input type="text" name="name" placeholder="Staff member name" required autocomplete="name">

        <label>Email Address</label>
        <input type="email" name="email" placeholder="stationary@example.com" required autocomplete="email">

        <label>Phone Number</label>
        <input type="text" name="phone" placeholder="Phone number" autocomplete="tel">

        <label>Password</label>
        <input type="password" name="password" placeholder="Create password" required autocomplete="new-password">

        <label>Confirm Password</label>
        <input type="password" name="confirm_password" placeholder="Repeat password" required autocomplete="new-password">

        <div class="password-rules" style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:8px;padding:12px;margin:12px 0;font-size:12px;color:#667085;">
            <strong>Password requirements:</strong>
            <ul style="margin:7px 0 0 18px;">
                <li>At least 8 characters</li>
                <li>One uppercase, one lowercase, one number</li>
            </ul>
        </div>

        <button type="submit" class="btn primary" style="width:100%;">Create Stationary Account</button>
    </form>
</section>

<section class="panel">
    <h2>Stationary Staff Accounts</h2>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>Status</th><th>Created</th></tr></thead>
            <tbody>
            <?php if ($staff->num_rows === 0): ?>
                <tr><td colspan="5" style="text-align:center;padding:24px;color:#8a93a3;">No stationary accounts yet.</td></tr>
            <?php else: while ($s = $staff->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($s["name"]) ?></td>
                    <td><?= htmlspecialchars($s["email"]) ?></td>
                    <td><?= htmlspecialchars($s["phone"] ?? "—") ?></td>
                    <td><span class="badge"><?= htmlspecialchars($s["status"]) ?></span></td>
                    <td><?= htmlspecialchars($s["created_at"]) ?></td>
                </tr>
            <?php endwhile; endif; ?>
            </tbody>
        </table>
    </div>
</section>
</div>

</main>
</div>
<script src="../js/session_timeout.js"></script>
</body>
</html>
