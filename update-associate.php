<?php
session_start();
if (!isset($_SESSION['email'])) {
    $_SESSION['msg'] = "You must log in first";
    header('location: login.php');
    exit();
}
if (isset($_GET['logout'])) {
    session_destroy();
    unset($_SESSION['email']);
    header('location: login.php');
    exit();
}

require_once 'db_connect.php';
include 'header.php';

if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);

    // Fetch associate details
    $sql = "SELECT * FROM tbl_associate WHERE Id = $id";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);

        // Pre-fill form values
        $company_name = $row['company_name'];
        $location = $row['location'];
        $working_domain = $row['working_domain'];
        $working_technology = $row['working_technology'];
        $no_of_employee = $row['no_of_employee'];
        $contact_person = $row['contact_person'];
        $phone = $row['phone'];
        $email = $row['email'];
        $manager_name  = $row['manager_name'] ?? '';
        $manager_phone = $row['manager_phone'] ?? '';
        $manager_email = $row['manager_email'] ?? '';
        $pay_package_fresher = $row['pay_package_fresher'];
        $pay_package_experienced = $row['pay_package_experienced'];
        $sla_agreed = $row['sla_agreed'];
        $pay_for_fresher = $row['pay_for_fresher'];
        $pay_for_experienced = $row['pay_for_experienced'];
        $gst_number = $row['gst_number'] ?? '';
        $shipping_address = $row['shipping_address'] ?? '';
        $invoice_send_text = $row['invoice_send_text'] ?? '';
        $sla_document = $row['sla_document'] ?? '';

        // Auto-generate invoice_number if not set
        if (!empty($row['invoice_number'])) {
            $invoice_number = $row['invoice_number'];
        } else {
            $max1 = 0;
            $max2 = 0;

          
            $q2 = mysqli_query($conn, "SELECT MAX(CAST(invoice_number AS UNSIGNED)) AS max_no FROM tbl_gst_invoice WHERE invoice_number REGEXP '^[0-9]+$'");
            if ($q2 && mysqli_num_rows($q2) > 0) {
                $max2 = (int)mysqli_fetch_assoc($q2)['max_no'];
            }

            $invoice_number = max($max1, $max2) + 1;
        }

    } else {
        echo "No associate found with the given ID.";
        exit();
    }
} else {
    echo "ID parameter is missing.";
    exit();
}
?>
<style type="text/css">
    /*new form design*/
.form-glass {
    background: seashell;
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.2);
    border-radius: 20px;
    padding: 40px 30px;
    width: 100%;
    max-width: 900px;
    box-sizing: border-box;
  }

  .form-glass h2 {
    text-align: center;
    margin-bottom: 30px;
  }

  .form-row {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
  }

  .form-group {
    flex: 1 1 48%;
    display: flex;
    flex-direction: column;
    margin-bottom: 0;
  }

  .form-group.full-width {
    flex: 1 1 100%;
  }

  label {
    font-size: 15px;
    color: #333;
    margin-bottom: 6px;
  }

  input, select, textarea {
    padding: 12px;
    border-radius: 10px;
    border: 1px solid #734D26;
    background: #fff;
    font-size: 14px;
    transition: border 0.3s ease;
  }

  input:focus, select:focus, textarea:focus {
    border-color: #d9b38c;
    outline: none;
  }

  .hidden {
    display: none !important;
  }

  .w3layouts-main {
    background: none;
  }

  @media (max-width: 768px) {
    .w3layouts-main {
      margin-left: 0 !important;
      width: 100% !important;
      padding-left: 15px !important;
      padding-right: 15px !important;
      box-sizing: border-box;
    }
    .form-group {
      flex: 1 1 48%;
      display: flex;
      flex-direction: column;
    }

    .form-group.full-width {
      flex: 1 1 100%;
    }
  }

/*  end new design*/
</style>

<body>
<!-- Main content start -->
            <section id="main-content">
<div class="w3layouts-main" style="width:800px;">
   <form action="" method="post" class="form-glass" enctype="multipart/form-data">
                <h2>Update Associate</h2>
                <div class="form-row">
                    <input type="hidden" name="id" value="<?= htmlspecialchars($id); ?>">
                    <div class="form-group">
                    <label for="company_name">Company Name</label>    
                    <input type="text" name="company_name" required value="<?= htmlspecialchars($company_name); ?>"> 
                </div>
            
            <div class="form-group">
            <label for="location">Location</label>
            <input  type="text" name="location" required value="<?= htmlspecialchars($location); ?>">
        </div>
            
            <div class="form-group">
            <label for="working_domain">Working Domain</label>
            <input type="text" name="working_domain" required value="<?= htmlspecialchars($working_domain); ?>">
            </div>    
            
            <div class="form-group">
            <label for="working_technology">Working Technology</label>
            <input type="text" name="working_technology" required value="<?= htmlspecialchars($working_technology); ?>">
        </div>
            
            <div class="form-group">
            <label for="no_of_employee">No of Employee</label>
            <input type="text" name="no_of_employee" required value="<?= htmlspecialchars($no_of_employee); ?>">
            </div>

            <div class="form-group">
            <label for="contact_person">Contact Person</label>
            <input type="text" name="contact_person" required value="<?= htmlspecialchars($contact_person); ?>">
        </div>
            
            <div class="form-group">
            <label for="phone">Phone</label>
            <input type="phone" maxlength="10" name="phone" required value="<?= htmlspecialchars($phone); ?>">
        </div>
            
            <div class="form-group">
            <label for="email">Email</label>
            <input type="text" name="email" required value="<?= htmlspecialchars($email); ?>">
        </div>
        
        
        <div class="form-group">
    <label for="manager_name">Manager Name</label>
    <input type="text" name="manager_name" 
           value="<?= htmlspecialchars($manager_name); ?>">
</div>

<div class="form-group">
    <label for="manager_phone">Manager Phone</label>
    <input type="text" name="manager_phone" maxlength="10"
           value="<?= htmlspecialchars($manager_phone); ?>">
</div>

<div class="form-group">
    <label for="manager_email">Manager Email</label>
    <input type="text" name="manager_email"
           value="<?= htmlspecialchars($manager_email); ?>">
</div>


            <div class="form-group">
            <label for="pay_package_fresher">Pay Package Fresher</label>
            <input type="text" name="pay_package_fresher" required value="<?= htmlspecialchars($pay_package_fresher); ?>">
        </div>

            <div class="form-group">
            <label for="pay_package_experienced">Pay Package Experienced</label>
            <input type="text" name="pay_package_experienced" required value="<?= htmlspecialchars($pay_package_experienced); ?>">
        </div>

            <div class="form-group">
                    <label for="sla_agreed">SLA Agreed</label>
                    <select id="sla_agreed" name="sla_agreed" required>
                        <option value="YES" <?= ($sla_agreed == 'YES') ? 'selected' : ''; ?>>Yes</option>
                        <option value="NO" <?= ($sla_agreed == 'NO') ? 'selected' : ''; ?>>No</option>
                    </select>
                    </div>
                    
                    
                    <div class="form-group full-width">
                <label>SLA Document Upload</label>
                <input type="file" name="sla_document" accept=".pdf,.doc,.docx,.jpg,.png">

                <?php if (!empty($sla_document)) { ?>
                    <small>
                        Current File :
                        <a href="uploads/sla/<?= htmlspecialchars($sla_document); ?>" target="_blank">
                            View SLA
                        </a>
                    </small>
                <?php } ?>
            </div>
                    
            <div class="form-group">
            <label for="pay_for_fresher">Pay for Fresher</label>
            <input type="text" name="pay_for_fresher" required value="<?= htmlspecialchars($pay_for_fresher); ?>">
        </div>

            <div class="form-group">
            <label for="pay_for_experienced">Pay for Experienced</label>
            <input type="text" name="pay_for_experienced" required value="<?= htmlspecialchars($pay_for_experienced); ?>">
        </div>

        <div class="form-group">
            <label for="gst_number">Gst Number</label>
            <input type="text" name="gst_number" value="<?= htmlspecialchars($gst_number); ?>">
            </div>

           <div class="form-group">
            <label for="shipping_address">Shipping Address</label>
             <input type="text" name="shipping_address" value="<?= htmlspecialchars($shipping_address); ?>">
             </div>

             <div class="form-group">
            <label for="invoice_number">Invoice Number</label>
            <input type="text" name="invoice_number" value="<?= htmlspecialchars($invoice_number); ?>" readonly>
        </div>
        
        <div class="form-group full-width">
                <label>Invoice Send Text</label>
                <textarea name="invoice_send_text" rows="3"><?= htmlspecialchars($invoice_send_text) ?></textarea>
            </div>
    </div>
        <input type="submit" name="update" value="Update">
    </form>

    <?php
    if (isset($_POST['update'])) {
        $id = mysqli_real_escape_string($conn, $_POST['id']);
        $company_name = mysqli_real_escape_string($conn, $_POST['company_name']);
        $location = mysqli_real_escape_string($conn, $_POST['location']);
        $working_domain = mysqli_real_escape_string($conn, $_POST['working_domain']);
        $working_technology = mysqli_real_escape_string($conn, $_POST['working_technology']);
        $no_of_employee = mysqli_real_escape_string($conn, $_POST['no_of_employee']);
        $contact_person = mysqli_real_escape_string($conn, $_POST['contact_person']);
        $phone = mysqli_real_escape_string($conn, $_POST['phone']);
        $email = mysqli_real_escape_string($conn, $_POST['email']);
        $manager_name  = mysqli_real_escape_string($conn, $_POST['manager_name']);
        $manager_phone = mysqli_real_escape_string($conn, $_POST['manager_phone']);
        $manager_email = mysqli_real_escape_string($conn, $_POST['manager_email']);
        $pay_package_fresher = mysqli_real_escape_string($conn, $_POST['pay_package_fresher']);
        $pay_package_experienced = mysqli_real_escape_string($conn, $_POST['pay_package_experienced']);
        $sla_agreed = mysqli_real_escape_string($conn, $_POST['sla_agreed']);
        $pay_for_fresher = mysqli_real_escape_string($conn, $_POST['pay_for_fresher']);
        $pay_for_experienced = mysqli_real_escape_string($conn, $_POST['pay_for_experienced']);
        $gst_number = mysqli_real_escape_string($conn, $_POST['gst_number']);
        $shipping_address = mysqli_real_escape_string($conn, $_POST['shipping_address']);
        $invoice_number = mysqli_real_escape_string($conn, $_POST['invoice_number']);
        $invoice_send_text = mysqli_real_escape_string($conn, $_POST['invoice_send_text']);
        $sla_document_name = $sla_document; // old file keep by default
        
        if (!empty($_FILES['sla_document']['name'])) {

            $allowed_ext = ['pdf','doc','docx','jpg','png'];
            $file_ext = strtolower(pathinfo($_FILES['sla_document']['name'], PATHINFO_EXTENSION));

            if (in_array($file_ext, $allowed_ext)) {

                $sla_document_name = 'SLA_' . $id . '_' . time() . '.' . $file_ext;
                move_uploaded_file(
                    $_FILES['sla_document']['tmp_name'],
                    'uploads/sla/' . $sla_document_name
                );

            } else {
                echo "<script>alert('Invalid SLA file type');</script>";
            }
        }

        $sql = "UPDATE tbl_associate SET 
            company_name = '$company_name',
            location = '$location',
            working_domain = '$working_domain',
            working_technology = '$working_technology',
            no_of_employee = '$no_of_employee',
            contact_person = '$contact_person',
            phone = '$phone',
            email = '$email',
            manager_name = '$manager_name',
            manager_phone = '$manager_phone',
            manager_email = '$manager_email',
            pay_package_fresher = '$pay_package_fresher',
            pay_package_experienced = '$pay_package_experienced',
            sla_agreed = '$sla_agreed',
            pay_for_fresher = '$pay_for_fresher',
            pay_for_experienced = '$pay_for_experienced',
            gst_number = '$gst_number',
            shipping_address = '$shipping_address',
            invoice_number = '$invoice_number',
            invoice_send_text='$invoice_send_text',
            sla_document='$sla_document_name'
            WHERE Id = $id";

        if (mysqli_query($conn, $sql)) {
            echo "<script>alert('Updated Successfully'); window.location.href='view-associate.php';</script>";
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }
    ?>
</div>
</section>

<!--<?php include 'footer.php'; ?>-->

<script src="js/bootstrap.js"></script>
<script src="js/jquery.dcjqaccordion.2.7.js"></script>
<script src="js/scripts.js"></script>
<script src="js/jquery.slimscroll.js"></script>
<script src="js/jquery.nicescroll.js"></script>
<script src="js/jquery.scrollTo.js"></script>
</body>
</html>
