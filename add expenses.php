<?php
session_start();

/* =========================
   LOGIN CHECK
========================= */
if (!isset($_SESSION['email'])) {
    $_SESSION['msg'] = "You must log in first";
    header('Location: login.php');
    exit;
}

/* =========================
   LOGOUT
========================= */
if (isset($_GET['logout'])) {
    session_destroy();
    unset($_SESSION['email']);
    header('Location: login.php');
    exit;
}

/* =========================
   DATABASE
========================= */
require_once 'db_connect.php';
include 'header.php';
?>

<!-- =========================================
     MAIN CONTENT
========================================= -->

<section id="main-content">

    <section class="wrapper">

        <div class="reg-w3">

            <div class="expense-card">

                <!-- =================================
                     HEADER
                ================================== -->

                <div class="expense-header">

                    <div class="expense-title">

                        <span class="expense-icon">💰</span>

                        <div>

                            <h2>Add Expenses</h2>

                            <p>
                                Add and manage your expense details
                            </p>

                        </div>

                    </div>

                </div>


                <!-- =================================
                     FORM
                ================================== -->

                <form
                    action="expenses.php"
                    method="post"
                    class="expense-form"
                >

                    <!-- BRANCH -->

                    <div class="form-group">

                        <label>
                            Branch <span>*</span>
                        </label>

                        <select
                            id="branch"
                            name="branch"
                            required
                        >

                            <option value="">
                                Select Branch
                            </option>

                            <option value="Nagpur">
                                Nagpur
                            </option>

                            <option value="Bramhapuri">
                                Bramhapuri
                            </option>

                            <option value="Chandrapur">
                                Chandrapur
                            </option>

                        </select>

                    </div>


                    <!-- SERVICE -->

                    <div class="form-group">

                        <label>
                            Service <span>*</span>
                        </label>

                        <input
                            type="text"
                            name="services"
                            placeholder="Enter service"
                            required
                        >

                    </div>


                    <!-- EXPENSE -->

                    <div class="form-group">

                        <label>
                            Expense <span>*</span>
                        </label>

                        <input
                            type="text"
                            name="expenses"
                            placeholder="Enter expense"
                            required
                        >

                    </div>


                    <!-- AMOUNT + DATE -->

                    <div class="form-row">

                        <!-- AMOUNT -->

                        <div class="form-group">

                            <label>
                                Amount <span>*</span>
                            </label>

                            <input
                                type="number"
                                step="0.01"
                                name="amount"
                                placeholder="Enter amount"
                                required
                            >

                        </div>


                        <!-- DATE -->

                        <div class="form-group">

                            <label>
                                Date <span>*</span>
                            </label>

                            <input
                                type="date"
                                name="date"
                                value="<?= date('Y-m-d'); ?>"
                                required
                            >

                        </div>

                    </div>


                    <!-- PAYMENT GATEWAY -->

                    <div class="form-group">

                        <label>
                            Payment Gateway <span>*</span>
                        </label>

                        <select
                            name="payment_gateway"
                            required
                        >

                            <option value="">
                                -- Select Payment Gateway --
                            </option>

                            <option value="Cash">
                                Cash
                            </option>

                            <option value="UPI">
                                UPI
                            </option>

                            <option value="NEFT">
                                NEFT
                            </option>

                            <option value="Cheque">
                                Cheque
                            </option>

                            <option value="IMPS">
                                IMPS
                            </option>

                            <option value="Other">
                                Other
                            </option>

                        </select>

                    </div>


                    <!-- SUBMIT -->

                    <button
                        type="submit"
                        name="submit"
                        class="submit-btn"
                    >

                        <span>💰</span>

                        Submit

                    </button>

                </form>

            </div>

        </div>

    </section>

</section>


<!-- =========================================
     COMMON CSS
========================================= -->

<style>

/* ================================
   EXPENSE PAGE
================================ */

.reg-w3 {
    width: 100%;
    min-height: calc(100vh - 70px);

    background: #f3f6fb;

    display: flex;
    justify-content: center;
    align-items: flex-start;

    padding: 30px 20px 40px;

    box-sizing: border-box;
}


/* ================================
   MAIN CARD
================================ */

.expense-card {

    width: 100%;
    max-width: 405px;

    background: #ffffff;

    border-radius: 15px;

    overflow: hidden;

    border: 3px solid #294bd4;

    box-shadow:
        0 12px 30px rgba(37, 65, 150, 0.15);
}


/* ================================
   HEADER
================================ */

.expense-header {

    min-height: 78px;

    background: linear-gradient(
        110deg,
        #1749cf 0%,
        #3946dc 48%,
        #7135e8 100%
    );

    color: #fff;

    display: flex;

    align-items: center;

    justify-content: center;

    padding: 12px 20px;

    box-sizing: border-box;
}


/* ================================
   TITLE
================================ */

.expense-title {

    width: 100%;

    display: flex;

    align-items: center;

    justify-content: center;

    gap: 10px;

    text-align: center;
}


.expense-icon {

    font-size: 21px;

    line-height: 1;
}


.expense-header h2 {

    margin: 0;

    padding: 0;

    color: #fff;

    font-size: 20px;

    font-weight: 700;

    line-height: 25px;

    text-align: center;
}


.expense-header p {

    margin: 1px 0 0;

    color: rgba(255,255,255,0.95);

    font-size: 10px;

    font-weight: 400;

    text-align: center;
}


/* ================================
   FORM
================================ */

.expense-form {

    padding: 12px 22px 20px;

    background: #fff;
}


/* ================================
   FORM GROUP
================================ */

.form-group {

    margin-bottom: 10px;

    padding: 8px 10px;

    background: #f7f9fc;

    border: 1px solid #e5eaf2;

    border-radius: 9px;

    box-sizing: border-box;
}


/* ================================
   LABEL
================================ */

.form-group label {

    display: block;

    margin-bottom: 4px;

    color: #52627a;

    font-size: 9px;

    font-weight: 700;

    letter-spacing: 0.3px;

    text-transform: uppercase;
}


.form-group label span {

    color: #e33b3b;
}


/* ================================
   INPUT + SELECT
================================ */

.form-group input,
.form-group select {

    width: 100%;

    height: 28px;

    display: block;

    box-sizing: border-box;

    border: 1px solid #d4dce8;

    border-radius: 7px;

    background: #fff;

    color: #14264d;

    font-family: Arial, sans-serif;

    font-size: 11px;

    outline: none;

    transition: all 0.2s ease;
}


/* INPUT */

.form-group input {

    padding: 5px 9px;
}


/* SELECT */

.form-group select {

    padding: 5px 9px;

    cursor: pointer;
}


/* ================================
   FOCUS
================================ */

.form-group input:focus,
.form-group select:focus {

    border-color: #4656df;

    box-shadow:
        0 0 0 2px rgba(70, 86, 223, 0.10);
}


/* ================================
   TWO COLUMN
================================ */

.form-row {

    display: grid;

    grid-template-columns: 1fr 1fr;

    gap: 7px;
}


.form-row .form-group {

    min-width: 0;
}


/* ================================
   DATE
================================ */

.form-group input[type="date"] {

    color: #657187;

    cursor: pointer;
}


.form-group input[type="date"]::-webkit-calendar-picker-indicator {

    cursor: pointer;

    opacity: 0.8;
}


/* ================================
   SUBMIT BUTTON
================================ */

.submit-btn {

    width: 100%;

    height: 34px;

    border: 0;

    border-radius: 8px;

    background: linear-gradient(
        100deg,
        #4b3de4,
        #194fd4
    );

    color: #fff;

    font-size: 11px;

    font-weight: 700;

    cursor: pointer;

    box-shadow:
        0 5px 12px rgba(50, 66, 210, 0.22);

    transition: all 0.2s ease;

    margin-top: 5px;
}


.submit-btn span {

    margin-right: 5px;
}


.submit-btn:hover {

    transform: translateY(-1px);

    box-shadow:
        0 7px 16px rgba(50, 66, 210, 0.30);
}


.submit-btn:active {

    transform: translateY(0);
}


/* ================================
   RESPONSIVE
================================ */

@media (max-width: 600px) {

    .reg-w3 {

        padding: 15px 10px 30px;
    }


    .expense-card {

        max-width: 100%;
    }


    .expense-form {

        padding: 12px 14px 18px;
    }


    .form-row {

        grid-template-columns: 1fr;

        gap: 0;
    }


    .expense-header h2 {

        font-size: 18px;
    }

}

</style>


<!-- =========================================
     JAVASCRIPT
========================================= -->

<script src="js/bootstrap.js"></script>

<script src="js/jquery.dcjqaccordion.2.7.js"></script>

<script src="js/scripts.js"></script>

<script src="js/jquery.slimscroll.js"></script>

<script src="js/jquery.nicescroll.js"></script>

<script src="js/jquery.scrollTo.js"></script>

</body>
</html>
