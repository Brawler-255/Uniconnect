<div
    class="modal"
    id="recordPaymentModal"
>

    <div class="modal-content">

        <div class="modal-header">

            <h2>Record Student Payment</h2>

            <button
                type="button"
                data-modal-close
            >
                ×
            </button>

        </div>


        <form
            method="POST"
            action="php/create_payment.php"
            data-validate
            data-prevent-double
        >


            <div class="form-group">

                <label>
                    Student
                </label>

                <select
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

                    <?php $studentStmt->close(); ?>

                </select>

            </div>


            <div class="form-group">

                <label>
                    Amount (TZS)
                </label>

                <input
                    type="number"
                    name="amount"
                    min="1"
                    step="0.01"
                    required
                    placeholder="50000"
                >

            </div>


            <div class="form-group">

                <label>
                    Payment Method
                </label>

                <select
                    name="payment_method"
                    required
                >

                    <option value="">
                        Select method
                    </option>

                    <option value="cash">
                        Cash
                    </option>

                    <option value="mpesa">
                        M-Pesa
                    </option>

                    <option value="bank">
                        Bank
                    </option>

                    <option value="card">
                        Card
                    </option>

                    <option value="other">
                        Other
                    </option>

                </select>

            </div>


            <div class="form-group">

                <label>
                    Payment Reference
                </label>

                <input
                    type="text"
                    name="reference"
                    required
                    maxlength="100"
                    placeholder="e.g. MPESA8A92KX"
                >

            </div>


            <div class="form-row">

                <div class="form-group">

                    <label>
                        Payment Date
                    </label>

                    <input
                        type="date"
                        name="payment_date"
                        value="<?= date('Y-m-d') ?>"
                        required
                    >

                </div>


                <div class="form-group">

                    <label>
                        Payment Time
                    </label>

                    <input
                        type="time"
                        name="payment_time"
                        value="<?= date('H:i') ?>"
                        required
                    >

                </div>

            </div>


            <div class="form-group">

                <label>
                    Notes
                </label>

                <textarea
                    name="notes"
                    rows="3"
                    placeholder="Optional notes..."
                ></textarea>

            </div>


            <button
                type="submit"
                class="btn success"
            >

                Record Payment

            </button>


        </form>

    </div>

</div>