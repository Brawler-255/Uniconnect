<?php
require_once '../includes/student_auth.php';

$orders = [];

$stmt = $conn->prepare("
    SELECT
        po.id, po.title, po.work_type, po.copies, po.pages, po.file_path,
        po.status, po.rejection_reason, po.price, po.created_at, po.completed_at,
        m.code AS module_code, m.name AS module_name,
        l.name AS lecturer_name
    FROM print_orders po
    LEFT JOIN modules m ON m.id = po.module_id
    LEFT JOIN lecturers l ON l.id = po.lecturer_id
    WHERE po.student_id = ?
    ORDER BY po.created_at DESC
");
$stmt->bind_param('i', $student_id);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $orders[] = $row;
}
$stmt->close();

$module_stmt = $conn->prepare("SELECT id, code, name FROM modules ORDER BY code ASC");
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
    <link rel="stylesheet" href="../Css/student_dashboard.css">
    <?php include __DIR__ . "/../includes/pwa_head_sub.php"; ?>
</head>
<body data-timeout-seconds="90" data-logout-url="../php/logout.php">
<div class="layout">
    <?php include '../includes/student_sidebar.php'; ?>

    <main class="content">
        <header class="topbar">
            <div>
                <h1>Printing</h1>
                <p>Upload your document and send it to the stationary for printing.</p>
            </div>
        </header>

        <?php if ($success): ?>
            <div class="alert success"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <!-- NEW PRINTING REQUEST -->
        <section class="card">
            <h2 style="margin-bottom:6px;">Submit Printing Request</h2>
            <p style="color:#6b7280;font-size:14px;margin-bottom:22px;">
                A cover page is generated automatically from these details — individual jobs get a
                single-name cover page, group jobs get a cover page with a name / reg no / signature table.
            </p>

            <form action="../php/printing_handler.php" method="POST" enctype="multipart/form-data" data-validate data-prevent-double>

                <div class="form-group">
                    <label for="document">Upload Document</label>
                    <input type="file" name="document" id="document" accept=".pdf,.doc,.docx"
                           data-file-upload="document-preview" data-max-size="10" required>
                    <small id="document-preview">Allowed files: PDF, DOC, DOCX. Maximum size: 10MB.</small>
                </div>

                <div class="form-group">
                    <label for="title">Document Title</label>
                    <input type="text" name="title" id="title" maxlength="160" placeholder="Example: IT Assignment" required>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="work_type">Work Type</label>
                        <select name="work_type" id="work_type" required>
                            <option value="">Select work type</option>
                            <option value="individual">Individual</option>
                            <option value="group">Group</option>
                        </select>
                        <small>Group jobs need a member list for the cover page signature table.</small>
                    </div>

                    <div class="form-group">
                        <label for="copies">Copies</label>
                        <input type="number" name="copies" id="copies" min="1" max="100" value="1" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="pages">Number of Pages</label>
                        <input type="number" name="pages" id="pages" min="1" max="1000" placeholder="Number of pages" required>
                    </div>

                    <div class="form-group">
                        <label for="module_id">Module</label>
                        <select name="module_id" id="module_id" required>
                            <option value="">Select module</option>
                            <?php while ($module = $modules->fetch_assoc()): ?>
                                <option value="<?= (int) $module['id'] ?>">
                                    <?= htmlspecialchars($module['code']) ?> - <?= htmlspecialchars($module['name']) ?>
                                </option>
                            <?php endwhile; $module_stmt->close(); ?>
                        </select>
                    </div>
                </div>

                <!-- GROUP MEMBERS: shown only when Work Type = Group -->
                <div class="form-group" id="group-members-wrap">
                    <label>Group Members (for the cover page signature table)</label>
                    <table class="group-members-table" id="group-members-table">
                        <thead>
                            <tr>
                                <th style="text-align:left;">Name</th>
                                <th style="text-align:left;">Reg No</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><input type="text" class="member-name" placeholder="Full name"></td>
                                <td><input type="text" class="member-regno" placeholder="Registration number"></td>
                                <td><button type="button" class="remove-row">Remove</button></td>
                            </tr>
                        </tbody>
                    </table>
                    <button type="button" class="btn btn-secondary" id="add-member-row">+ Add member</button>
                    <input type="hidden" name="group_members" id="group_members_json">
                </div>

                <div class="form-group">
                    <label for="instructions">Additional Instructions</label>
                    <textarea name="instructions" id="instructions" rows="4" maxlength="500"
                              placeholder="Example: Please staple the pages..."></textarea>
                </div>

                <button type="submit" class="btn btn-block">Upload &amp; Submit Printing Request</button>
            </form>
        </section>

        <!-- PRINTING HISTORY -->
        <section class="card">
            <h2 style="margin-bottom:6px;">My Printing Requests</h2>
            <p style="color:#6b7280;font-size:14px;">View the status and details of your submitted printing requests.</p>

            <?php if (!$orders): ?>
                <div class="empty-state">
                    <div class="icon">🖨️</div>
                    <h3>No printing records yet</h3>
                    <p>Requests you submit will appear here with their status.</p>
                </div>
            <?php else: ?>
                <div class="table-wrap">
                    <table class="data-table">
                        <thead>
                        <tr>
                            <th>Document</th>
                            <th>Type</th>
                            <th>Module</th>
                            <th>Copies</th>
                            <th>Pages</th>
                            <th>Price</th>
                            <th>Status</th>
                            <th>Date</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($orders as $o): ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($o['title']) ?></strong></td>
                                <td><?= htmlspecialchars(ucfirst($o['work_type'])) ?></td>
                                <td><?= htmlspecialchars($o['module_code'] ?? 'N/A') ?></td>
                                <td><?= (int) $o['copies'] ?></td>
                                <td><?= (int) $o['pages'] ?></td>
                                <td>TZS <?= number_format((float) $o['price'], 2) ?></td>
                                <td>
                                    <span class="status <?= htmlspecialchars(strtolower($o['status'])) ?>">
                                        <?= htmlspecialchars(ucfirst($o['status'])) ?>
                                    </span>
                                    <?php if ($o['rejection_reason']): ?>
                                        <br><small style="color:#b91c1c;"><?= htmlspecialchars($o['rejection_reason']) ?></small>
                                    <?php endif; ?>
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
<script src="../js/uploads.js"></script>
<script src="../js/session_timeout.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const workType = document.getElementById('work_type');
    const groupWrap = document.getElementById('group-members-wrap');
    const table = document.getElementById('group-members-table').querySelector('tbody');
    const addBtn = document.getElementById('add-member-row');
    const hiddenField = document.getElementById('group_members_json');
    const form = workType.closest('form');

    function toggleGroupSection() {
        groupWrap.classList.toggle('active', workType.value === 'group');
    }
    workType.addEventListener('change', toggleGroupSection);
    toggleGroupSection();

    function addRow() {
        const tr = document.createElement('tr');
        tr.innerHTML =
            '<td><input type="text" class="member-name" placeholder="Full name"></td>' +
            '<td><input type="text" class="member-regno" placeholder="Registration number"></td>' +
            '<td><button type="button" class="remove-row">Remove</button></td>';
        table.appendChild(tr);
    }
    addBtn.addEventListener('click', addRow);

    table.addEventListener('click', function (e) {
        if (e.target.classList.contains('remove-row')) {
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
            const name = row.querySelector('.member-name').value.trim();
            const regNo = row.querySelector('.member-regno').value.trim();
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
