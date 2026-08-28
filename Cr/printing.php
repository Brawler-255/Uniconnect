<?php

require_once "../includes/cr_auth.php";

$orders = [];
$stmt = $conn->prepare("
    SELECT po.id, po.title, po.work_type, po.copies, po.pages, po.status, po.rejection_reason, po.price, po.created_at,
           m.code AS module_code
    FROM print_orders po
    LEFT JOIN modules m ON m.id = po.module_id
    WHERE po.cr_id = ?
    ORDER BY po.created_at DESC
");
$stmt->bind_param('i', $user_id);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $orders[] = $row;
}
$stmt->close();

$module_stmt = $conn->prepare("
    SELECT m.id, m.code, m.name
    FROM modules m
    INNER JOIN classes c ON c.program_id = m.program_id
    WHERE c.id = ?
    ORDER BY m.code ASC
");
$module_stmt->bind_param('i', $crs_class_id);
$module_stmt->execute();
$modules = $module_stmt->get_result();

$success = $_GET['success'] ?? '';
$error = $_GET['error'] ?? '';
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Printing | UniConnect</title>
<link rel="stylesheet" href="../Css/cr.css">
    <?php include __DIR__ . "/../includes/pwa_head_sub.php"; ?>
</head>

<body data-timeout-seconds="90" data-logout-url="../php/logout.php">
<div class="crs-layout">
<?php include "../includes/cr_sidebar.php"; ?>

<main class="crs-content">
    <header class="crs-topbar">
        <div>
            <span class="crs-eyebrow">SERVICES</span>
            <h1>Printing</h1>
            <p>Upload your document and send it to the stationary for printing.</p>
        </div>
    </header>

    <?php if ($success): ?><div class="crs-alert success"><?= htmlspecialchars($success) ?></div><?php endif; ?>
    <?php if ($error): ?><div class="crs-alert error"><?= htmlspecialchars($error) ?></div><?php endif; ?>

    <section class="crs-card">
        <h2>Submit Printing Request</h2>
        <form action="../php/cr/create_print_order.php" method="POST" enctype="multipart/form-data" id="cr-printing-form">
            <div class="crs-form-group">
                <label for="document">Upload Document</label>
                <input type="file" name="document" id="document" accept=".pdf,.doc,.docx" required>
                <small>Allowed files: PDF, DOC, DOCX. Maximum size: 10MB.</small>
            </div>
            <div class="crs-form-group">
                <label for="title">Document Title</label>
                <input type="text" name="title" id="title" maxlength="160" required>
            </div>
            <div class="crs-form-group">
                <label for="work_type">Work Type</label>
                <select name="work_type" id="work_type" required>
                    <option value="">Select work type</option>
                    <option value="individual">Individual</option>
                    <option value="group">Group</option>
                </select>
            </div>
            <div class="crs-form-group">
                <label for="copies">Copies</label>
                <input type="number" name="copies" id="copies" min="1" max="100" value="1" required>
            </div>
            <div class="crs-form-group">
                <label for="pages">Number of Pages</label>
                <input type="number" name="pages" id="pages" min="1" max="1000" required>
            </div>
            <div class="crs-form-group">
                <label for="module_id">Module</label>
                <select name="module_id" id="module_id" required>
                    <option value="">Select module</option>
                    <?php while ($m = $modules->fetch_assoc()): ?>
                        <option value="<?= (int) $m['id'] ?>"><?= htmlspecialchars($m['code']) ?> - <?= htmlspecialchars($m['name']) ?></option>
                    <?php endwhile; $module_stmt->close(); ?>
                </select>
            </div>

            <div class="crs-form-group" id="crs-group-members-wrap">
                <label>Group Members (for the cover page signature table)</label>
                <table class="crs-members-table" id="crs-group-members-table">
                    <thead><tr><th>Name</th><th>Reg No</th><th></th></tr></thead>
                    <tbody>
                        <tr>
                            <td><input type="text" class="crs-member-name" placeholder="Full name"></td>
                            <td><input type="text" class="crs-member-regno" placeholder="Registration number"></td>
                            <td><button type="button" class="crs-remove-row">Remove</button></td>
                        </tr>
                    </tbody>
                </table>
                <button type="button" class="crs-btn" id="crs-add-member-row">+ Add member</button>
                <input type="hidden" name="group_members" id="crs_group_members_json">
            </div>

            <div class="crs-form-group">
                <label for="instructions">Additional Instructions</label>
                <textarea name="instructions" id="instructions" rows="4" maxlength="500"></textarea>
            </div>

            <button type="submit" class="crs-btn crs-btn-primary">Upload &amp; Submit</button>
        </form>
    </section>

    <section class="crs-card">
        <h2>My Printing Requests</h2>
        <?php if (!$orders): ?>
            <div class="crs-empty">No printing records yet.</div>
        <?php else: ?>
            <div class="crs-table-wrap">
                <table class="crs-table">
                    <thead><tr><th>Document</th><th>Type</th><th>Module</th><th>Copies</th><th>Pages</th><th>Price</th><th>Status</th><th>Date</th></tr></thead>
                    <tbody>
                    <?php foreach ($orders as $o): ?>
                        <tr>
                            <td><?= htmlspecialchars($o['title']) ?></td>
                            <td><?= htmlspecialchars(ucfirst($o['work_type'])) ?></td>
                            <td><?= htmlspecialchars($o['module_code'] ?? 'N/A') ?></td>
                            <td><?= (int) $o['copies'] ?></td>
                            <td><?= (int) $o['pages'] ?></td>
                            <td>TZS <?= number_format((float) $o['price'], 2) ?></td>
                            <td>
                                <?= htmlspecialchars(ucfirst($o['status'])) ?>
                                <?php if ($o['rejection_reason']): ?><br><small><?= htmlspecialchars($o['rejection_reason']) ?></small><?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($o['created_at']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
</main>
</div>
<script src="../js/app.js"></script>
<script src="../js/session_timeout.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const workType = document.getElementById('work_type');
    const groupWrap = document.getElementById('crs-group-members-wrap');
    const table = document.getElementById('crs-group-members-table').querySelector('tbody');
    const addBtn = document.getElementById('crs-add-member-row');
    const hiddenField = document.getElementById('crs_group_members_json');
    const form = document.getElementById('cr-printing-form');

    function toggleGroupSection() {
        groupWrap.classList.toggle('active', workType.value === 'group');
    }
    workType.addEventListener('change', toggleGroupSection);
    toggleGroupSection();

    addBtn.addEventListener('click', function () {
        const tr = document.createElement('tr');
        tr.innerHTML =
            '<td><input type="text" class="crs-member-name" placeholder="Full name"></td>' +
            '<td><input type="text" class="crs-member-regno" placeholder="Registration number"></td>' +
            '<td><button type="button" class="crs-remove-row">Remove</button></td>';
        table.appendChild(tr);
    });

    table.addEventListener('click', function (e) {
        if (e.target.classList.contains('crs-remove-row')) {
            const rows = table.querySelectorAll('tr');
            if (rows.length > 1) {
                e.target.closest('tr').remove();
            }
        }
    });

    form.addEventListener('submit', function () {
        if (workType.value !== 'group') {
            hiddenField.value = '';
            return;
        }
        const members = [];
        table.querySelectorAll('tr').forEach(function (row) {
            const name = row.querySelector('.crs-member-name').value.trim();
            const regNo = row.querySelector('.crs-member-regno').value.trim();
            if (name || regNo) {
                members.push({ name: name, reg_no: regNo });
            }
        });
        hiddenField.value = JSON.stringify(members);
    });
});
</script>
</body>
</html>
