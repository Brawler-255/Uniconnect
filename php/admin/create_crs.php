<?php

session_start();

require_once __DIR__ . "/../db_con.php";


/*
|--------------------------------------------------------------------------
| ADMIN ONLY
|--------------------------------------------------------------------------
*/

if (
    !isset($_SESSION["user_id"]) ||
    ($_SESSION["role"] ?? "") !== "admin"
) {

    header("Location: ../../Admin/admin_login.php");
    exit;
}


/*
|--------------------------------------------------------------------------
| POST ONLY
|--------------------------------------------------------------------------
*/

if ($_SERVER["REQUEST_METHOD"] !== "POST") {

    header("Location: ../../Admin/add_crs.php");
    exit;
}


/*
|--------------------------------------------------------------------------
| Get form data
|--------------------------------------------------------------------------
*/

$name = trim($_POST["name"] ?? "");

$email = strtolower(
    trim($_POST["email"] ?? "")
);

$phone = trim(
    $_POST["phone"] ?? ""
);

$password = $_POST["password"] ?? "";

$confirm_password =
    $_POST["confirm_password"] ?? "";

$status =
    $_POST["status"] ?? "active";

$class_id =
    (int)($_POST["class_id"] ?? 0);

$academic_year_id =
    (int)($_POST["academic_year_id"] ?? 0);


/*
|--------------------------------------------------------------------------
| Validation
|--------------------------------------------------------------------------
*/

if (
    $name === "" ||
    $email === "" ||
    $password === "" ||
    $class_id <= 0 ||
    $academic_year_id <= 0
) {

    header(
        "Location: ../../Admin/add_crs.php?error=" .
        urlencode(
            "Please complete all required fields."
        )
    );

    exit;
}


/*
|--------------------------------------------------------------------------
| Validate email
|--------------------------------------------------------------------------
*/

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

    header(
        "Location: ../../Admin/add_crs.php?error=" .
        urlencode(
            "Please enter a valid email address."
        )
    );

    exit;
}


/*
|--------------------------------------------------------------------------
| Password length
|--------------------------------------------------------------------------
*/

if (strlen($password) < 8) {

    header(
        "Location: ../../Admin/add_crs.php?error=" .
        urlencode(
            "Password must contain at least 8 characters."
        )
    );

    exit;
}


/*
|--------------------------------------------------------------------------
| Confirm password
|--------------------------------------------------------------------------
*/

if ($password !== $confirm_password) {

    header(
        "Location: ../../Admin/add_crs.php?error=" .
        urlencode(
            "Passwords do not match."
        )
    );

    exit;
}


/*
|--------------------------------------------------------------------------
| Validate USER account status
|--------------------------------------------------------------------------
*/

if (
    !in_array(
        $status,
        ["active", "inactive"],
        true
    )
) {

    $status = "active";
}


/*
|--------------------------------------------------------------------------
| Verify class exists
|--------------------------------------------------------------------------
*/

$stmt = $conn->prepare("
    SELECT id
    FROM classes
    WHERE id = ?
    LIMIT 1
");

$stmt->bind_param(
    "i",
    $class_id
);

$stmt->execute();

$classExists =
    $stmt->get_result()->fetch_assoc();

$stmt->close();


if (!$classExists) {

    header(
        "Location: ../../Admin/add_crs.php?error=" .
        urlencode(
            "Selected class does not exist."
        )
    );

    exit;
}


/*
|--------------------------------------------------------------------------
| Verify academic year exists
|--------------------------------------------------------------------------
*/

$stmt = $conn->prepare("
    SELECT id
    FROM academic_years
    WHERE id = ?
    LIMIT 1
");

$stmt->bind_param(
    "i",
    $academic_year_id
);

$stmt->execute();

$yearExists =
    $stmt->get_result()->fetch_assoc();

$stmt->close();


if (!$yearExists) {

    header(
        "Location: ../../Admin/add_crs.php?error=" .
        urlencode(
            "Selected academic year does not exist."
        )
    );

    exit;
}


/*
|--------------------------------------------------------------------------
| Check duplicate email
|--------------------------------------------------------------------------
*/

$stmt = $conn->prepare("
    SELECT id
    FROM users
    WHERE email = ?
    LIMIT 1
");

$stmt->bind_param(
    "s",
    $email
);

$stmt->execute();

$existing =
    $stmt->get_result()->fetch_assoc();

$stmt->close();


if ($existing) {

    header(
        "Location: ../../Admin/add_crs.php?error=" .
        urlencode(
            "An account with this email already exists."
        )
    );

    exit;
}


/*
|--------------------------------------------------------------------------
| Hash password
|--------------------------------------------------------------------------
*/

$password_hash =
    password_hash(
        $password,
        PASSWORD_DEFAULT
    );


/*
|--------------------------------------------------------------------------
| START TRANSACTION
|--------------------------------------------------------------------------
|
| We must create:
|
| 1. users record
| 2. class_crs record
|
| If either fails, BOTH are cancelled.
|
|--------------------------------------------------------------------------
*/

$conn->begin_transaction();


try {


    /*
    |--------------------------------------------------------------------------
    | Create CRS USER
    |--------------------------------------------------------------------------
    */

    $stmt = $conn->prepare("
        INSERT INTO users
        (
            name,
            email,
            phone,
            password,
            role,
            status
        )
        VALUES
        (
            ?,
            ?,
            ?,
            ?,
            'cr',
            ?
        )
    ");

    $stmt->bind_param(
        "sssss",
        $name,
        $email,
        $phone,
        $password_hash,
        $status
    );

    if (!$stmt->execute()) {

        throw new Exception(
            "Unable to create CRS account."
        );
    }


    /*
    |--------------------------------------------------------------------------
    | IMPORTANT
    |--------------------------------------------------------------------------
    |
    | This is the ID from users.
    |
    */

    $cr_user_id =
        $conn->insert_id;

    $stmt->close();


    /*
    |--------------------------------------------------------------------------
    | Create CLASS → CRS Assignment
    |--------------------------------------------------------------------------
    */

    $stmt = $conn->prepare("
        INSERT INTO class_crs
        (
            class_id,
            cr_user_id,
            academic_year_id,
            status
        )
        VALUES
        (
            ?,
            ?,
            ?,
            'active'
        )
    ");

    $stmt->bind_param(
        "iii",
        $class_id,
        $cr_user_id,
        $academic_year_id
    );

    if (!$stmt->execute()) {

        throw new Exception(
            "CRS account was created but class assignment failed."
        );
    }

    $stmt->close();


    /*
    |--------------------------------------------------------------------------
    | Everything successful
    |--------------------------------------------------------------------------
    */

    $conn->commit();


    header(
        "Location: ../../Admin/add_crs.php?success=" .
        urlencode(
            "CRS account created and assigned to the selected class successfully."
        )
    );

    exit;


} catch (Exception $e) {


    /*
    |--------------------------------------------------------------------------
    | Rollback
    |--------------------------------------------------------------------------
    */

    $conn->rollback();


    header(
        "Location: ../../Admin/add_crs.php?error=" .
        urlencode(
            $e->getMessage()
        )
    );

    exit;
}

?>