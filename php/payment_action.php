<?php

session_start();

require_once __DIR__ . "/db_con.php";


/*
|--------------------------------------------------------------------------
| ADMIN AUTHORIZATION
|--------------------------------------------------------------------------
*/

if (
    !isset($_SESSION["user_id"]) ||
    ($_SESSION["role"] ?? "") !== "admin"
) {

    header("Location: ../login.php");
    exit;
}


if ($_SERVER["REQUEST_METHOD"] !== "POST") {

    header("Location: ../Admin/payments.php");
    exit;
}


$payment_id = (int)($_POST["payment_id"] ?? 0);

$action = $_POST["action"] ?? "";


if ($payment_id <= 0) {

    header(
        "Location: ../Admin/payments.php?error=" .
        urlencode("Invalid payment.")
    );

    exit;
}


if (!in_array($action, ["approve", "reject"], true)) {

    header(
        "Location: ../Admin/payments.php?error=" .
        urlencode("Invalid payment action.")
    );

    exit;
}


/*
|--------------------------------------------------------------------------
| Start transaction
|--------------------------------------------------------------------------
*/

$conn->begin_transaction();


try {

    /*
    |--------------------------------------------------------------------------
    | Get payment + student
    |--------------------------------------------------------------------------
    */

    $stmt = $conn->prepare("
        SELECT
            py.id,
            py.user_id,
            py.status,
            py.amount,
            py.reference,
            u.status AS account_status,
            s.id AS student_id
        FROM payments py

        INNER JOIN users u
            ON u.id = py.user_id

        LEFT JOIN students s
            ON s.user_id = py.user_id

        WHERE py.id = ?

        FOR UPDATE
    ");

    $stmt->bind_param("i", $payment_id);

    $stmt->execute();

    $payment = $stmt->get_result()->fetch_assoc();

    $stmt->close();


    if (!$payment) {

        throw new Exception(
            "Payment record was not found."
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Don't process twice
    |--------------------------------------------------------------------------
    */

    if ($payment["status"] !== "pending") {

        throw new Exception(
            "This payment has already been processed."
        );
    }


    /*
    |--------------------------------------------------------------------------
    | APPROVE
    |--------------------------------------------------------------------------
    */

    if ($action === "approve") {


        /*
        | Payment
        */

        $stmt = $conn->prepare("
            UPDATE payments

            SET
                status = 'approved',
                verified_at = NOW(),
                verified_by = ?

            WHERE id = ?
        ");

        $stmt->bind_param(
            "ii",
            $_SESSION["user_id"],
            $payment_id
        );

        if (!$stmt->execute()) {

            throw new Exception(
                "Could not approve payment."
            );
        }

        $stmt->close();


        /*
        | Student payment status
        */

        if (!empty($payment["student_id"])) {

            $stmt = $conn->prepare("
                UPDATE students

                SET payment_status = 'paid'

                WHERE id = ?
            ");

            $stmt->bind_param(
                "i",
                $payment["student_id"]
            );

            if (!$stmt->execute()) {

                throw new Exception(
                    "Could not update student payment status."
                );
            }

            $stmt->close();

        }


        /*
        | Activate user account
        */

        $stmt = $conn->prepare("
            UPDATE users

            SET status = 'active'

            WHERE id = ?
        ");

        $stmt->bind_param(
            "i",
            $payment["user_id"]
        );

        if (!$stmt->execute()) {

            throw new Exception(
                "Could not activate student account."
            );
        }

        $stmt->close();


        $conn->commit();


        header(
            "Location: ../Admin/payments.php?success=" .
            urlencode(
                "Payment approved. Student payment status is now PAID and the account is ACTIVE."
            )
        );

        exit;
    }


    /*
    |--------------------------------------------------------------------------
    | REJECT
    |--------------------------------------------------------------------------
    */

    if ($action === "reject") {


        /*
        | Payment
        */

        $stmt = $conn->prepare("
            UPDATE payments

            SET
                status = 'rejected',
                verified_at = NOW(),
                verified_by = ?

            WHERE id = ?
        ");

        $stmt->bind_param(
            "ii",
            $_SESSION["user_id"],
            $payment_id
        );

        if (!$stmt->execute()) {

            throw new Exception(
                "Could not reject payment."
            );
        }

        $stmt->close();


        /*
        | Student payment status
        */

        if (!empty($payment["student_id"])) {

            $stmt = $conn->prepare("
                UPDATE students

                SET payment_status = 'rejected'

                WHERE id = ?
            ");

            $stmt->bind_param(
                "i",
                $payment["student_id"]
            );

            if (!$stmt->execute()) {

                throw new Exception(
                    "Could not update student payment status."
                );
            }

            $stmt->close();

        }


        /*
        | Keep account inactive
        */

        $stmt = $conn->prepare("
            UPDATE users

            SET status = 'inactive'

            WHERE id = ?
        ");

        $stmt->bind_param(
            "i",
            $payment["user_id"]
        );

        if (!$stmt->execute()) {

            throw new Exception(
                "Could not deactivate account."
            );
        }

        $stmt->close();


        $conn->commit();


        header(
            "Location: ../Admin/payments.php?success=" .
            urlencode(
                "Payment rejected. Student account remains inactive."
            )
        );

        exit;
    }


} catch (Throwable $e) {

    $conn->rollback();

    header(
        "Location: ../Admin/payments.php?error=" .
        urlencode($e->getMessage())
    );

    exit;
}

?>