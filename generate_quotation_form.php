<?php
session_start();

if (!isset($_SESSION['email'])) {
    $_SESSION['msg'] = "You must log in first";
    header('location:login.php');
    exit();
}

require_once 'db_connect.php';
include 'header.php';

/* =========================
   INVOICE NUMBER
========================= */

$starting_invoice_no = 2089;
$starting_gst_invoice_no = 175;

$invoice_no = $starting_invoice_no;
$gst_invoice_no = $starting_gst_invoice_no;

/* Normal Invoice Number */
$sql = "SELECT MAX(invoice_no) AS max_invoice FROM tbl_client";
$result = mysqli_query($conn, $sql);

if ($result && $row = mysqli_fetch_assoc($result)) {
    $max_invoice = $row['max_invoice'];

    if ($max_invoice && $max_invoice >= $starting_invoice_no) {
        $invoice_no = $max_invoice + 1;
    }
}

/* GST Invoice Number */
$sql_gst = "SELECT MAX(gst_invoice_no) AS max_gst_invoice
            FROM tbl_client
            WHERE gst_invoice_no IS NOT NULL";

$result_gst = mysqli_query($conn, $sql_gst);

if ($result_gst && $row_gst = mysqli_fetch_assoc($result_gst)) {

    $max_gst_invoice = $row_gst['max_gst_invoice'];

    if ($max_gst_invoice && $max_gst_invoice >= $starting_gst_invoice_no) {
        $gst_invoice_no = $max_gst_invoice + 1;
    }
}


/* =========================
   GET CUSTOMER
========================= */

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$customer = null;

$stmt = $conn->prepare("
    SELECT i.*, c.operator_name
    FROM tbl_inquiry i
    LEFT JOIN tbl_client c
        ON c.client_Id = i.id
    WHERE i.id = ?
");

$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();

if ($result && $result->num_rows > 0) {
    $customer = $result->fetch_assoc();
}

$stmt->close();

?>

<?php if ($customer) { ?>

<section id="main-content">
    <section class="wrapper">

        <div class="quotation-card">

            <!-- =========================
                 HEADER
            ========================== -->

            <div class="quotation-header">

                <div class="quotation-title">

                    <div class="quotation-icon">
                        🧾
                    </div>

                    <div>
                        <h2>Generate Quotation</h2>

                        <p>
                            Customer:
                            <?= htmlspecialchars($customer['cust_name']); ?>
                        </p>
                    </div>

                </div>

            </div>


            <!-- =========================
                 FORM
            ========================== -->

            <form
                action="generate_quotation.php?id=<?= $id ?>"
                method="POST"
                class="quotation-form"
            >

                <!-- =========================
                     CUSTOMER INFORMATION
                ========================== -->

                <div class="section-title">
                    Customer Information
                </div>


                <div class="form-row">

                    <div class="form-group">

                        <label>
                            Customer Name
                        </label>

                        <input
                            type="text"
                            name="cust_name"
                            value="<?= htmlspecialchars($customer['cust_name']); ?>"
                            required
                        >

                    </div>


                    <div class="form-group">

                        <label>
                            Phone
                        </label>

                        <input
                            type="text"
                            name="cust_phone"
                            value="<?= htmlspecialchars($customer['cust_phone']); ?>"
                            required
                        >

                    </div>


                    <div class="form-group full-width">

                        <label>
                            Address
                        </label>

                        <input
                            type="text"
                            name="cust_address"
                            value="<?= htmlspecialchars($customer['cust_address']); ?>"
                            required
                        >

                    </div>


                    <div class="form-group">

                        <label>
                            Quotation Date
                        </label>

                        <input
                            type="date"
                            name="quotation_date"
                            value="<?= date('Y-m-d'); ?>"
                            required
                        >

                    </div>


                    <div class="form-group">

                        <label>
                            Invoice No
                        </label>

                        <input
                            type="text"
                            name="invoice_no"
                            value="<?= htmlspecialchars($invoice_no); ?>"
                            readonly
                        >

                    </div>

                </div>


                <!-- =========================
                     SERVICE SECTION
                ========================== -->

                <div class="section-title service-title">
                    Service Details
                </div>


                <div id="serviceRows">

                    <div class="service-row">

                        <!-- Service -->

                        <div class="form-group">

                            <label>
                                Select Service
                            </label>

                            <select
                                class="form-select"
                                name="service[]"
                                required
                            >

                                <option value="">
                                    -- Select Service --
                                </option>

                                <option>Anti-Termite</option>

                                <option>
                                    Anti Termite Pre Column & Plinth
                                </option>

                                <option>
                                    Anti-Termite (Pre-Plinth)
                                </option>

                                <option>
                                    Anti-Termite (Pre-Column)
                                </option>

                                <option>
                                    Anti Termite 3 Step
                                </option>

                                <option>
                                    Anti-Termite (Drilling)
                                </option>

                                <option>
                                    Anti-Termite (Plinth-Drilling)
                                </option>

                                <option>
                                    Mosquito Control
                                </option>

                                <option>
                                    General Pest Control
                                </option>

                                <option>
                                    Rodent Control
                                </option>

                                <option>
                                    Bedbug Control
                                </option>

                                <option>
                                    Prophylactic Spray Treatment
                                </option>

                                <option>
                                    Cockroach Control
                                </option>

                                <option>
                                    Ply Sheet
                                </option>

                            </select>

                        </div>


                        <!-- Pest -->

                        <div class="form-group">

                            <label>
                                Pest Covered
                            </label>

                            <input
                                type="text"
                                name="pest[]"
                                required
                            >

                        </div>


                        <!-- Chemical -->

                        <div class="form-group">

                            <label>
                                Chemical Used
                            </label>

                            <input
                                type="text"
                                name="chemical[]"
                                required
                            >

                        </div>


                        <!-- Warranty -->

                        <div class="form-group">

                            <label>
                                Warranty
                            </label>

                            <input
                                type="text"
                                name="warranty[]"
                                required
                            >

                        </div>


                        <!-- Area -->

                        <div class="form-group area-field">

                            <label class="area-label">
                                Area / Qty
                            </label>

                            <input
                                type="text"
                                name="area[]"
                            >

                        </div>


                        <!-- Charges -->

                        <div class="form-group charges-field">

                            <label>
                                Service Charges (₹)
                            </label>

                            <input
                                type="number"
                                class="charges"
                                name="charges[]"
                                min="0"
                                step="0.01"
                                required
                            >

                        </div>


                        <!-- Discount -->

                        <div class="form-group">

                            <label>
                                Special Discount (₹)
                            </label>

                            <input
                                type="number"
                                class="discount"
                                name="discount[]"
                                value="0"
                                min="0"
                                step="0.01"
                            >

                        </div>


                        <!-- Total -->

                        <div class="form-group">

                            <label>
                                Total Amount (₹)
                            </label>

                            <input
                                type="number"
                                class="total"
                                name="total[]"
                                readonly
                                required
                            >

                        </div>

                    </div>

                </div>


                <!-- =========================
                     ADD SERVICE
                ========================== -->

                <button
                    type="button"
                    id="addRow"
                    class="add-service-btn"
                >
                    + Add Service
                </button>


                <!-- =========================
                     PAYMENT TERMS
                ========================== -->

                <div class="section-title">
                    Payment Information
                </div>


                <div class="form-group full-width">

                    <label>
                        Payment Terms
                    </label>

                    <textarea
                        name="payment_terms"
                        rows="4"
                        placeholder="Enter payment terms here..."
                    ></textarea>

                </div>


                <!-- =========================
                     MERGE CHARGES
                ========================== -->

                <label class="merge-charges">

                    <input
                        type="checkbox"
                        name="merge_charges"
                        value="1"
                    >

                    <span>
                        Merge Service Charges
                        (Show single total in center)
                    </span>

                </label>


                <!-- =========================
                     SOURCE
                ========================== -->

                <div class="form-row">

                    <div class="form-group">

                        <label>
                            Source
                        </label>

                        <select
                            id="source"
                            name="source_select"
                        >

                            <option value="">
                                Select Source
                            </option>

                            <option value="Old Customer">
                                Old Customer
                            </option>

                            <option value="Customer Reference">
                                Customer Reference
                            </option>

                            <option value="BNI">
                                BNI
                            </option>

                            <option value="Whatsapp">
                                Whatsapp
                            </option>

                            <option value="Brochure">
                                Brochure
                            </option>

                            <option value="Banner">
                                Banner
                            </option>

                            <option value="JD">
                                JD
                            </option>

                            <option value="Architect">
                                Architect
                            </option>

                            <option value="Other">
                                Other
                            </option>

                        </select>


                        <input
                            type="text"
                            id="source_other"
                            name="source_other"
                            class="hidden"
                            placeholder="Please specify other source"
                        >

                        <input
                            type="hidden"
                            id="final_source"
                            name="source"
                        >

                    </div>


                    <div class="form-group">

                        <label>
                            Service Date
                        </label>

                        <input
                            type="date"
                            name="due_date"
                            required
                        >

                    </div>


                    <div class="form-group">

                        <label>
                            Operator Name
                        </label>

                        <input
                            type="text"
                            name="operator_name"
                            value="<?= isset($customer['operator_name']) ? htmlspecialchars($customer['operator_name']) : ''; ?>"
                        >

                    </div>

                </div>


                <!-- =========================
                     SUBMIT
                ========================== -->

                <div class="form-actions">

                    <button
                        type="submit"
                        class="generate-btn"
                    >
                        Generate Quotation PDF
                    </button>

                </div>

            </form>

        </div>

    </section>
</section>


<?php } else { ?>

<section id="main-content">

    <section class="wrapper">

        <div class="quotation-card">

            <div class="no-data">
                Customer record not found.
            </div>

        </div>

    </section>

</section>

<?php } ?>


<!-- =========================
     JAVASCRIPT
========================= -->

<script>

document.addEventListener("DOMContentLoaded", function () {


    /* ==========================================
       ADD SERVICE ROW
    ========================================== */

    document.getElementById("addRow").addEventListener("click", function () {

        const firstRow =
            document.querySelector(".service-row");

        const clone =
            firstRow.cloneNode(true);


        /* Clear all inputs */

        clone.querySelectorAll("input").forEach(function (input) {

            if (input.classList.contains("discount")) {

                input.value = "0";

            } else {

                input.value = "";

            }

        });


        /* Reset select */

        const select =
            clone.querySelector("select");

        if (select) {

            select.value = "";

        }


        /* Reset area */

        const areaField =
            clone.querySelector(".area-field");

        areaField.style.display = "block";


        /* Reset area label */

        const areaLabel =
            clone.querySelector(".area-label");

        areaLabel.innerText =
            "Area / Qty";


        /* Reset charges label */

        const chargesLabel =
            clone.querySelector(".charges-field label");

        chargesLabel.innerText =
            "Service Charges (₹)";


        document
            .getElementById("serviceRows")
            .appendChild(clone);

    });



    /* ==========================================
       SERVICE CHANGE
    ========================================== */

    document.addEventListener("change", function (e) {

        if (
            e.target.matches(
                'select[name="service[]"]'
            )
        ) {

            const row =
                e.target.closest(".service-row");


            const areaLabel =
                row.querySelector(".area-label");


            const chargesLabel =
                row.querySelector(
                    ".charges-field label"
                );


            if (
                e.target.value.toLowerCase()
                === "ply sheet"
            ) {

                areaLabel.innerText =
                    "Qty (Sheets)";

                chargesLabel.innerText =
                    "Amount (₹)";

            } else {

                areaLabel.innerText =
                    "Area / Qty";

                chargesLabel.innerText =
                    "Service Charges (₹)";

            }

        }

    });



    /* ==========================================
       CALCULATE TOTAL
    ========================================== */

    document.addEventListener("input", function (e) {

        if (
            e.target.classList.contains("charges") ||
            e.target.classList.contains("discount")
        ) {

            const row =
                e.target.closest(".service-row");


            const charges =
                parseFloat(
                    row.querySelector(".charges").value
                ) || 0;


            const discount =
                parseFloat(
                    row.querySelector(".discount").value
                ) || 0;


            let total =
                charges - discount;


            if (total < 0) {

                total = 0;

            }


            row.querySelector(".total").value =
                total.toFixed(2);

        }

    });



    /* ==========================================
       SOURCE
    ========================================== */

    const sourceSelect =
        document.getElementById("source");

    const sourceInput =
        document.getElementById("source_other");

    const finalSource =
        document.getElementById("final_source");


    sourceSelect.addEventListener(
        "change",
        function () {

            if (this.value === "Other") {

                this.classList.add("hidden");

                sourceInput.classList.remove(
                    "hidden"
                );

                sourceInput.required = true;

                sourceInput.focus();

                finalSource.value = "";

            } else {

                sourceInput.classList.add(
                    "hidden"
                );

                sourceInput.required = false;

                finalSource.value =
                    this.value;

            }

        }
    );


    sourceInput.addEventListener(
        "input",
        function () {

            finalSource.value =
                this.value.trim();

        }
    );


});

</script>


<script src="js/bootstrap.js"></script>
<script src="js/jquery.dcjqaccordion.2.7.js"></script>
<script src="js/scripts.js"></script>
<script src="js/jquery.slimscroll.js"></script>
<script src="js/jquery.nicescroll.js"></script>
<script src="js/jquery.scrollTo.js"></script>
<script src="js/search.js"></script>

</body>
</html>
