<?php

require_once __DIR__ . '/../includes/stationary_auth.php';

$id = (int) ($_GET['id'] ?? 0);

$stmt = $conn->prepare("
    SELECT po.*,
           m.code AS module_code, m.name AS module_name,
           s.full_name AS student_name, s.registration_number AS student_reg,
           s.class_id AS student_class_id,
           u.name AS cr_name,
           cc.registration_number AS cr_reg,
           cc.class_id AS cr_class_id
    FROM print_orders po
    LEFT JOIN modules m ON m.id = po.module_id
    LEFT JOIN students s ON s.id = po.student_id
    LEFT JOIN users u ON u.id = po.cr_id
    LEFT JOIN class_crs cc ON cc.cr_user_id = po.cr_id AND cc.status = 'active'
    WHERE po.id = ?
    LIMIT 1
");
$stmt->bind_param('i', $id);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$order) {
    http_response_code(404);
    echo "Print order not found.";
    exit;
}

$is_student = $order['student_id'] !== null;
$requester_name = $is_student ? $order['student_name'] : $order['cr_name'];
$requester_reg = $is_student ? $order['student_reg'] : $order['cr_reg'];
$class_id = $is_student ? $order['student_class_id'] : $order['cr_class_id'];

// Programme / course name, auto-derived from the requester's class.
$program_name = '';
$facilitator_name = 'Not assigned';

if ($class_id) {
    $stmt = $conn->prepare("
        SELECT p.name AS program_name
        FROM classes c
        INNER JOIN programs p ON p.id = c.program_id
        WHERE c.id = ?
        LIMIT 1
    ");
    $stmt->bind_param('i', $class_id);
    $stmt->execute();
    $classRow = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    $program_name = $classRow['program_name'] ?? '';
}

// Facilitator (lecturer), auto-derived from the module.
if ($order['module_id']) {
    $stmt = $conn->prepare("
        SELECT l.name
        FROM module_lecturers ml
        INNER JOIN lecturers l ON l.id = ml.lecturer_id
        WHERE ml.module_id = ?
        LIMIT 1
    ");
    $stmt->bind_param('i', $order['module_id']);
    $stmt->execute();
    $lecRow = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    if ($lecRow) {
        $facilitator_name = $lecRow['name'];
    }
}

$group_members = [];
if ($order['work_type'] === 'group' && !empty($order['group_members'])) {
    $decoded = json_decode($order['group_members'], true);
    if (is_array($decoded)) {
        $group_members = $decoded;
    }
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Cover Page - <?= htmlspecialchars($order['title']) ?></title>
<link rel="stylesheet" href="../Css/stationary.css">
    <?php include __DIR__ . "/../includes/pwa_head_sub.php"; ?>
</head>
<body>

<div class="stn-print-actions">
    <button class="stn-btn" onclick="window.print()">Print Cover Page</button>
    <a class="stn-btn stn-btn-secondary" href="stationary_dashboard.php">Back to Queue</a>
</div>

<div class="stn-cover-page">
    <div class="stn-cover-header">
        <img src="../images/Uniconnect.png" alt="University Logo">
        <h1>UniConnect</h1>
        <h2>Assignment / Printing Cover Page</h2>
    </div>

    <table class="stn-cover-details">
        <tr><td>Programme:</td><td><?= htmlspecialchars($program_name ?: 'N/A') ?></td></tr>
        <tr><td>Module Name:</td><td><?= htmlspecialchars($order['module_name'] ?? 'N/A') ?></td></tr>
        <tr><td>Module Code:</td><td><?= htmlspecialchars($order['module_code'] ?? 'N/A') ?></td></tr>
        <tr><td>Facilitator:</td><td><?= htmlspecialchars($facilitator_name) ?></td></tr>
        <tr><td>Assignment Title:</td><td><?= htmlspecialchars($order['title']) ?></td></tr>
        <tr><td>Work Type:</td><td><?= htmlspecialchars(ucfirst($order['work_type'])) ?></td></tr>

        <?php if ($order['work_type'] === 'individual'): ?>
            <tr><td>Name:</td><td><?= htmlspecialchars($requester_name ?? 'N/A') ?></td></tr>
            <tr><td>Registration No:</td><td><?= htmlspecialchars($requester_reg ?? 'N/A') ?></td></tr>
        <?php else: ?>
            <tr><td>Group No:</td><td>&nbsp;</td></tr>
            <tr><td>Submitted By:</td><td><?= htmlspecialchars($requester_name ?? 'N/A') ?></td></tr>
        <?php endif; ?>
    </table>

    <?php if ($order['work_type'] === 'group'): ?>
        <table class="stn-signature-table">
            <thead>
                <tr><th style="width:40px;">#</th><th>Name</th><th>Reg No</th><th>Signature</th></tr>
            </thead>
            <tbody>
                <?php if (empty($group_members)): ?>
                    <tr><td>1</td><td class="stn-sig-cell"></td><td class="stn-sig-cell"></td><td class="stn-sig-cell"></td></tr>
                <?php else: foreach ($group_members as $i => $member): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td><?= htmlspecialchars($member['name'] ?? '') ?></td>
                        <td><?= htmlspecialchars($member['reg_no'] ?? '') ?></td>
                        <td class="stn-sig-cell"></td>
                    </tr>
                <?php endforeach; endif; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

</body>
</html>
