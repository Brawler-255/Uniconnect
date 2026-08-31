<?php
session_start();
require_once __DIR__ . "/php/db_con.php";

if (isset($_SESSION["user_id"]) && ($_SESSION["role"] ?? "") === "student") {
    header("Location: Student/student_dashboard.php");
    exit;
}

$errors = $_SESSION["register_errors"] ?? [];
$old = $_SESSION["old_register"] ?? [];

unset($_SESSION["register_errors"], $_SESSION["old_register"]);

// Full academic hierarchy, embedded once and filtered client-side -
// no extra network round-trips needed for the cascading dropdowns.
$structure_rows = $conn->query("
    SELECT
        c.id AS college_id, c.name AS college_name,
        d.id AS department_id, d.name AS department_name,
        p.id AS program_id, p.name AS program_name, p.code AS program_code
    FROM colleges c
    INNER JOIN departments d ON d.college_id = c.id AND d.status = 'active'
    INNER JOIN programs p ON p.department_id = d.id AND p.status = 'active'
    WHERE c.status = 'active'
    ORDER BY c.name ASC, d.name ASC, p.name ASC
");

$colleges = [];
$departments = [];
$programs = [];

while ($row = $structure_rows->fetch_assoc()) {
    $colleges[$row['college_id']] = $row['college_name'];
    $departments[$row['department_id']] = ['name' => $row['department_name'], 'college_id' => (int) $row['college_id']];
    $programs[$row['program_id']] = [
        'name' => $row['program_name'] . ' (' . $row['program_code'] . ')',
        'department_id' => (int) $row['department_id'],
    ];
}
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

                <div class="form-group">
                    <label for="college_id">College</label>

                    <select id="college_id" name="college_id" required>
                        <option value="">Select your college</option>
                        <?php foreach ($colleges as $id => $name): ?>
                            <option value="<?php echo (int) $id; ?>" <?php echo (($old['college_id'] ?? '') == $id) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($name); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <?php if (empty($colleges)): ?>
                        <small style="color:#b42318;">No colleges/programs are set up yet — contact administration.</small>
                    <?php endif; ?>
                </div>

                <div class="two-column">

                    <div class="form-group">
                        <label for="department_id">Department</label>
                        <select id="department_id" name="department_id" required disabled>
                            <option value="">Select college first</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="program_id">Program</label>
                        <select id="program_id" name="program_id" required disabled>
                            <option value="">Select department first</option>
                        </select>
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
                        verifies and activates your student account. After payement of the semester fee which is 5000 Tsh <br>
                        NB: make sure the phone number written above is the one making the payment.  After payment   cames after 5 min your account will be verified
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
<script>
(function () {
    var DEPARTMENTS = <?php echo json_encode($departments, JSON_HEX_TAG | JSON_HEX_AMP); ?>;
    var PROGRAMS = <?php echo json_encode($programs, JSON_HEX_TAG | JSON_HEX_AMP); ?>;

    var collegeSelect = document.getElementById('college_id');
    var departmentSelect = document.getElementById('department_id');
    var programSelect = document.getElementById('program_id');

    var oldDepartmentId = <?php echo json_encode($old['department_id'] ?? ''); ?>;
    var oldProgramId = <?php echo json_encode($old['program_id'] ?? ''); ?>;

    function fillDepartments(collegeId, preselect) {
        departmentSelect.innerHTML = '';
        programSelect.innerHTML = '';

        if (!collegeId) {
            departmentSelect.disabled = true;
            programSelect.disabled = true;
            departmentSelect.appendChild(new Option('Select college first', ''));
            programSelect.appendChild(new Option('Select department first', ''));
            return;
        }

        departmentSelect.disabled = false;
        departmentSelect.appendChild(new Option('Select department', ''));

        var found = false;
        Object.keys(DEPARTMENTS).forEach(function (id) {
            var dept = DEPARTMENTS[id];
            if (String(dept.college_id) === String(collegeId)) {
                var opt = new Option(dept.name, id);
                if (preselect && String(preselect) === String(id)) {
                    opt.selected = true;
                    found = true;
                }
                departmentSelect.appendChild(opt);
            }
        });

        programSelect.disabled = true;
        programSelect.appendChild(new Option('Select department first', ''));

        if (found) {
            fillPrograms(preselect, oldProgramId);
        }
    }

    function fillPrograms(departmentId, preselect) {
        programSelect.innerHTML = '';

        if (!departmentId) {
            programSelect.disabled = true;
            programSelect.appendChild(new Option('Select department first', ''));
            return;
        }

        programSelect.disabled = false;
        programSelect.appendChild(new Option('Select program', ''));

        Object.keys(PROGRAMS).forEach(function (id) {
            var prog = PROGRAMS[id];
            if (String(prog.department_id) === String(departmentId)) {
                var opt = new Option(prog.name, id);
                if (preselect && String(preselect) === String(id)) {
                    opt.selected = true;
                }
                programSelect.appendChild(opt);
            }
        });
    }

    collegeSelect.addEventListener('change', function () {
        fillDepartments(this.value, null);
    });

    departmentSelect.addEventListener('change', function () {
        fillPrograms(this.value, null);
    });

    // Restore previous selections after a validation error round-trip.
    if (collegeSelect.value) {
        fillDepartments(collegeSelect.value, oldDepartmentId);
    }
})();
</script>
</body>
</html>
