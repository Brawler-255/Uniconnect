<?php
session_start();
require_once __DIR__ . "/db_con.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../register.php");
    exit;
}

$name = trim($_POST["name"] ?? "");
$email = strtolower(trim($_POST["email"] ?? ""));
$phone = trim($_POST["phone"] ?? "");
$registration_number = strtoupper(trim($_POST["registration_number"] ?? ""));
$college_id = (int) ($_POST["college_id"] ?? 0);
$department_id = (int) ($_POST["department_id"] ?? 0);
$program_id = (int) ($_POST["program_id"] ?? 0);
$password = $_POST["password"] ?? "";
$confirm_password = $_POST["confirm_password"] ?? "";

$errors = [];

if ($name === "" || strlen($name) < 3) {
    $errors[] = "Please enter your full name.";
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Please enter a valid email address.";
}

if ($phone === "") {
    $errors[] = "Please enter your phone number.";
}

if ($registration_number === "") {
    $errors[] = "Please enter your registration number.";
}

if ($college_id <= 0 || $department_id <= 0 || $program_id <= 0) {
    $errors[] = "Please select your college, department and program.";
}

if (strlen($password) < 8) {
    $errors[] = "Password must contain at least 8 characters.";
}

if ($password !== $confirm_password) {
    $errors[] = "Passwords do not match.";
}

if ($errors) {
    $_SESSION["register_errors"] = $errors;
    $_SESSION["old_register"] = [
        "name" => $name,
        "email" => $email,
        "phone" => $phone,
        "registration_number" => $registration_number,
        "college_id" => $college_id,
        "department_id" => $department_id,
        "program_id" => $program_id
    ];

    header("Location: ../register.php");
    exit;
}

/*
 * Never accept role from the browser.
 * Every account created by this public registration page is a student.
 */
$check = $conn->prepare("
    SELECT id
    FROM users
    WHERE email = ?
    LIMIT 1
");
$check->bind_param("s", $email);
$check->execute();
$check->store_result();

if ($check->num_rows > 0) {
    $check->close();

    $_SESSION["register_errors"] = ["An account with this email already exists."];
    $_SESSION["old_register"] = [
        "name" => $name,
        "email" => $email,
        "phone" => $phone,
        "registration_number" => $registration_number,
        "college_id" => $college_id,
        "department_id" => $department_id,
        "program_id" => $program_id
    ];

    header("Location: ../register.php");
    exit;
}
$check->close();

$check = $conn->prepare("
    SELECT id
    FROM students
    WHERE registration_number = ?
    LIMIT 1
");
$check->bind_param("s", $registration_number);
$check->execute();
$check->store_result();

if ($check->num_rows > 0) {
    $check->close();

    $_SESSION["register_errors"] = ["That registration number is already registered."];
    $_SESSION["old_register"] = [
        "name" => $name,
        "email" => $email,
        "phone" => $phone,
        "registration_number" => $registration_number,
        "college_id" => $college_id,
        "department_id" => $department_id,
        "program_id" => $program_id
    ];

    header("Location: ../register.php");
    exit;
}
$check->close();

/*
 * Confirm the chosen program actually exists, is active, and belongs
 * to the submitted department/college chain (the client-side cascading
 * dropdowns already enforce this, but never trust the browser alone).
 */
$check = $conn->prepare("
    SELECT p.id
    FROM programs p
    INNER JOIN departments d ON d.id = p.department_id
    WHERE p.id = ?
      AND p.department_id = ?
      AND d.college_id = ?
      AND p.status = 'active'
      AND d.status = 'active'
    LIMIT 1
");
$check->bind_param("iii", $program_id, $department_id, $college_id);
$check->execute();
$check->store_result();

if ($check->num_rows === 0) {
    $check->close();

    $_SESSION["register_errors"] = ["Please select a valid college, department and program."];
    $_SESSION["old_register"] = [
        "name" => $name,
        "email" => $email,
        "phone" => $phone,
        "registration_number" => $registration_number,
        "college_id" => $college_id,
        "department_id" => $department_id,
        "program_id" => $program_id
    ];

    header("Location: ../register.php");
    exit;
}
$check->close();

$hashed_password = password_hash($password, PASSWORD_DEFAULT);

$conn->begin_transaction();

try {
    /*
     * New public registrations are pending.
     * Admin must approve/activate the account before login is allowed.
     */
    $stmt = $conn->prepare("
        INSERT INTO users
            (name, email, phone, password, role, status)
        VALUES
            (?, ?, ?, ?, 'student', 'pending')
    ");
    $stmt->bind_param("ssss", $name, $email, $phone, $hashed_password);
    $stmt->execute();

    $user_id = $conn->insert_id;
    $stmt->close();

    /*
     * class_id is NULL initially - Admin assigns the specific class
     * (which also carries level + academic year) at approval time.
     * program_id is captured now, straight from what the student chose.
     */
    $student_status = "inactive";
    $payment_status = "unpaid";

    $stmt = $conn->prepare("
        INSERT INTO students
            (user_id, class_id, program_id, registration_number, full_name, status, payment_status)
        VALUES
            (?, NULL, ?, ?, ?, ?, ?)
    ");
    $stmt->bind_param(
        "iissss",
        $user_id,
        $program_id,
        $registration_number,
        $name,
        $student_status,
        $payment_status
    );
    $stmt->execute();
    $stmt->close();

    $conn->commit();

    unset($_SESSION["register_errors"], $_SESSION["old_register"]);

    header("Location: ../login.php?success=" . urlencode("Registration submitted. Your account will be available after administrator approval."));
    exit;

} catch (Throwable $e) {
    $conn->rollback();

    error_log("UniConnect registration error: " . $e->getMessage());

    $_SESSION["register_errors"] = ["Registration could not be completed. Please try again."];
    $_SESSION["old_register"] = [
        "name" => $name,
        "email" => $email,
        "phone" => $phone,
        "registration_number" => $registration_number,
        "college_id" => $college_id,
        "department_id" => $department_id,
        "program_id" => $program_id
    ];

    header("Location: ../register.php");
    exit;
}
?>
