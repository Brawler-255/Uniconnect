<?php
$page_title = 'Payments | UniConnect';
$page_heading = 'Payment Verification';
require_once __DIR__ . "/../includes/admin_auth.php";
require_once __DIR__ . "/../php/db_con.php";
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
    <main class="content payment-page">
      <header class="topbar">
        <div>
          <span class="eyebrow">UNICONNECT ADMINISTRATION</span>
          <h1><?= htmlspecialchars($page_heading) ?></h1>
        </div>
        <div class="admin-user"><?= htmlspecialchars($_SESSION["admin_name"] ?? "Administrator") ?></div>
      </header>

      <?php
      $stmt = $conn->prepare("
SELECT
    py.*,

    u.name,
    u.email,
    u.status AS account_status,

    s.registration_number,
    s.payment_status,

    sp.name AS plan_name,
    sp.duration_label

FROM payments py

JOIN users u
    ON u.id = py.user_id

LEFT JOIN students s
    ON s.user_id = py.user_id

LEFT JOIN subscription_plans sp
    ON sp.id = py.subscription_plan_id

ORDER BY
    FIELD(
        py.status,
        'pending',
        'approved',
        'rejected'
    ),
    py.id DESC
");
      $stmt->execute();
      $payments = $stmt->get_result();
      ?>
      <section class="panel">
        <div class="panel-head">
          <div>
            <h2>Payment verification</h2>
            <p>Approve genuine payments. Approval also marks the student's payment status as paid.</p>
          </div>
        </div>
        <div class="payment-table-container">

    <!-- TABLE HEADER / ACTION BAR -->
    <div class="payment-table-header">

        <div>
            <h2>Payment Records</h2>
            <p>
                Review, verify and manage student payments.
            </p>
        </div>

        <button
            type="button"
            class="btn success"
            data-modal-open="recordPaymentModal"
        >
            + Record Payment
        </button>

    </div>


    <!-- PAYMENT TABLE -->
    <div class="table-wrap">

        <table class="payment-table">

            <thead>
                <tr>
                    <th>Student</th>
                    <th>Plan</th>
                    <th>Amount</th>
                    <th>Method</th>
                    <th>Reference</th>
                    <th>Date & Time</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>


            <tbody>

            <?php if ($payments->num_rows === 0): ?>

                <tr>
                    <td colspan="8" class="empty">

                        <div class="empty-payment">

                            <div class="empty-payment-icon">
                                Tzs
                            </div>

                            <strong>
                                No payments found
                            </strong>

                            <span>
                                There are currently no payment records.
                            </span>

                        </div>

                    </td>
                </tr>

            <?php else: ?>

                <?php while ($p = $payments->fetch_assoc()): ?>

                    <tr>

                        <!-- STUDENT -->
                        <td>

                            <div class="payment-student">

                                <div class="payment-student-avatar">

                                    <?= htmlspecialchars(
                                        strtoupper(
                                            substr(
                                                $p["name"],
                                                0,
                                                1
                                            )
                                        )
                                    ) ?>

                                </div>

                                <div class="payment-student-info">

                                    <strong>
                                        <?= htmlspecialchars(
                                            $p["name"]
                                        ) ?>
                                    </strong>

                                    <small>
                                        <?= htmlspecialchars(
                                            $p["email"]
                                        ) ?>
                                    </small>

                                    <span>
                                        <?= htmlspecialchars(
                                            $p["registration_number"] ?? "No registration number"
                                        ) ?>
                                    </span>

                                </div>

                            </div>

                        </td>


                        <!-- PLAN -->
                        <td>

                            <div class="payment-plan">

                                <strong>
                                    <?= htmlspecialchars(
                                        $p["plan_name"] ?? "No Plan"
                                    ) ?>
                                </strong>

                                <?php if (!empty($p["duration_label"])): ?>

                                    <small>
                                        <?= htmlspecialchars(
                                            $p["duration_label"]
                                        ) ?>
                                    </small>

                                <?php endif; ?>

                            </div>

                        </td>


                        <!-- AMOUNT -->
                        <td>

                            <div class="payment-amount">

                                <span>TZS</span>

                                <?= number_format(
                                    (float)$p["amount"],
                                    2
                                ) ?>

                            </div>

                        </td>


                        <!-- PAYMENT METHOD -->
                        <td>

                            <span class="payment-method">

                                <?= htmlspecialchars(
                                    ucfirst(
                                        $p["payment_method"]
                                    )
                                ) ?>

                            </span>

                        </td>


                        <!-- REFERENCE -->
                        <td>

                            <span class="payment-reference">

                                <?= htmlspecialchars(
                                    $p["reference"]
                                ) ?>

                            </span>

                        </td>


                        <!-- DATE AND TIME -->
                        <td>

                            <div class="payment-datetime">

                                <strong>
                                    <?= htmlspecialchars(
                                        $p["payment_date"] ?? "—"
                                    ) ?>
                                </strong>

                                <small>
                                    <?= htmlspecialchars(
                                        $p["payment_time"] ?? "—"
                                    ) ?>
                                </small>

                            </div>

                        </td>


                        <!-- STATUS -->
                        <td>

                            <span
                                class="payment-status <?= htmlspecialchars($p["status"]) ?>"
                            >

                                <?= htmlspecialchars(
                                    ucfirst(
                                        $p["status"]
                                    )
                                ) ?>

                            </span>

                        </td>


                        <!-- ACTION -->
                        <td>

                            <?php if ($p["status"] === "pending"): ?>

                                <div class="payment-actions">

                                    <form
                                        method="POST"
                                        action="../php/payment_action.php"
                                    >

                                        <input
                                            type="hidden"
                                            name="payment_id"
                                            value="<?= (int)$p["id"] ?>"
                                        >

                                        <button
                                            type="submit"
                                            class="btn approve small"
                                            name="action"
                                            value="approve"
                                            onclick="return confirm('Are you sure you want to approve this payment?')"
                                        >
                                            Approve
                                        </button>

                                        <button
                                            type="submit"
                                            class="btn reject small"
                                            name="action"
                                            value="reject"
                                            onclick="return confirm('Are you sure you want to reject this payment?')"
                                        >
                                            Reject
                                        </button>

                                    </form>

                                </div>

                            <?php else: ?>

                                <div class="verified-info">

                                    <span>
                                        <?= $p["status"] === "approved"
                                            ? "Verified"
                                            : "Rejected"
                                        ?>
                                    </span>

                                    <?php if (!empty($p["verified_at"])): ?>

                                        <small>
                                            <?= htmlspecialchars(
                                                $p["verified_at"]
                                            ) ?>
                                        </small>

                                    <?php endif; ?>

                                </div>

                            <?php endif; ?>

                        </td>

                    </tr>

                <?php endwhile; ?>

            <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>


<!-- =====================================================
     RECORD PAYMENT MODAL
     IMPORTANT: OUTSIDE THE TABLE
===================================================== -->

<div
    class="modal"
    id="recordPaymentModal"
>

    <div class="modal-content">

        <div class="modal-header">

            <div>

                <span class="eyebrow">
                    PAYMENT MANAGEMENT
                </span>

                <h2>
                    Record Student Payment
                </h2>

            </div>

            <button type="button" class="modal-close" data-modal-close>×</button>

        </div>


        <form
            method="POST"
            action="../php/create_payment.php"
            data-validate
            data-prevent-double
        >

            <!-- STUDENT -->

            <div class="form-group">

                <label for="payment_student">
                    Student
                </label>

                <select
                    id="payment_student"
                    name="user_id"
                    required
                >

                    <option value="">
                        Select student
                    </option>

                    <?php

                    $studentStmt = $conn->prepare("
                        SELECT
                            u.id,
                            u.name,
                            u.email,
                            s.registration_number

                        FROM users u

                        INNER JOIN students s
                            ON s.user_id = u.id

                        WHERE u.role = 'student'

                        ORDER BY u.name ASC
                    ");

                    $studentStmt->execute();

                    $studentResult =
                        $studentStmt->get_result();

                    while (
                        $student =
                        $studentResult->fetch_assoc()
                    ):

                    ?>

                        <option
                            value="<?= (int)$student["id"] ?>"
                        >

                            <?= htmlspecialchars(
                                $student["name"]
                            ) ?>

                            —

                            <?= htmlspecialchars(
                                $student["registration_number"] ?? ""
                            ) ?>

                        </option>

                    <?php endwhile; ?>

                    <?php
                    $studentStmt->close();
                    ?>

                </select>

            </div>


            <!-- AMOUNT -->

            <div class="form-group">

                <label for="payment_amount">
                    Amount (TZS)
                </label>

                <input
                    id="payment_amount"
                    type="number"
                    name="amount"
                    min="1"
                    step="0.01"
                    required
                    placeholder="50000"
                >

            </div>


            <!-- PAYMENT METHOD -->

            <div class="form-group">

                <label for="payment_method">
                    Payment Method
                </label>

                <select
                    id="payment_method"
                    name="payment_method"
                    required
                >

                    <option value="">
                        Select payment method
                    </option>

                    <option value="cash">
                        Cash
                    </option>

                    <option value="mpesa">
                        M-Pesa
                    </option>

                    <option value="bank">
                        Bank Transfer
                    </option>

                    <option value="card">
                        Card
                    </option>

                    <option value="other">
                        Other
                    </option>

                </select>

            </div>


            <!-- REFERENCE -->

            <div class="form-group">

                <label for="payment_reference">
                    Payment Reference
                </label>

                <input
                    id="payment_reference"
                    type="text"
                    name="reference"
                    maxlength="100"
                    required
                    placeholder="e.g. MPESA8A92KX"
                >

                <small class="form-help">
                    Enter the transaction/reference number from the
                    payment receipt.
                </small>

            </div>


            <!-- DATE + TIME -->

            <div class="form-row">

                <div class="form-group">

                    <label for="payment_date">
                        Payment Date
                    </label>

                    <input
                        id="payment_date"
                        type="date"
                        name="payment_date"
                        value="<?= date('Y-m-d') ?>"
                        required
                    >

                </div>


                <div class="form-group">

                    <label for="payment_time">
                        Payment Time
                    </label>

                    <input
                        id="payment_time"
                        type="time"
                        name="payment_time"
                        value="<?= date('H:i') ?>"
                        required
                    >

                </div>

            </div>


            <!-- NOTES -->

            <div class="form-group">

                <label for="payment_notes">
                    Notes
                </label>

                <textarea
                    id="payment_notes"
                    name="notes"
                    rows="3"
                    placeholder="Optional payment notes..."
                ></textarea>

            </div>


            <!-- FORM ACTIONS -->

            <div class="modal-actions">

                <button
                    type="button"
                    class="btn"
                    data-modal-close
                >
                    Cancel
                </button>

                <button
                    type="submit"
                    class="btn success"
                >
                    Record Payment
                </button>

            </div>

        </form>

    </div>

</div>
      </section>

    </main>
  </div>
  <script src="../js/app.js"></script>
  <script src="../js/auth.js"></script>
  <script src="../js/forms.js"></script>
  <script src="../js/alerts.js"></script>
  <script src="../js/modal.js"></script>
<script src="../js/session_timeout.js"></script>
</body>

</html>