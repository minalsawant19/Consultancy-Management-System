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

// Ensure the ID is provided and is valid
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: index.php'); // Redirect to a safe page if the ID is invalid
    exit();
}

$Id = intval($_GET['id']); // Sanitize the ID

// Fetch the record from tbl_delete
$sql = "SELECT * FROM tbl_delete2 WHERE Id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $Id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
} else {
    echo "<p>No record found.</p>";
    exit();
}
?>
<body>
    <section id="main-content">
        <section class="wrapper">
            <div class="panel panel-default">
                <div class="panel-heading">
                    View Requirement Details
                </div>
                <div class="panel-body">
                    <table class="table">
                        <tr><th>Company Name:</th>
                        <td><?=$row['company_name'];?></td>
                        </tr>
                        <tr><th>Location:</th>
                        <td><?=$row['location'];?></td>
                        </tr>
                        <tr><th>Education:</th>
                        <td><?=$row['education'];?></td>
                        </tr>
                         <tr><th>Job Profile:</th>
                        <td><?=$row['job_profile'];?></td>
                        </tr>
                        <tr><th>Position Level:</th>
                        <td><?=$row['position_level'];?></td>
                        </tr>
                        <tr><th>Years of Experience:</th>
                        <td><?=$row['years_of_experience'];?></td>
                        </tr>
                        <tr><th>No Of Positions:</th>
                        <td><?=$row['no_of_positions'];?></td>
                        </tr>
                        <tr><th>Job Description:</th>
                        <td><?=$row['job_description'];?></td>
                        </tr>
                        <tr><th>Skills Required:</th>
                        <td><?=$row['skills_required'];?></td>
                        </tr>
                        <tr><th>Open Date:</th>
                        <td><?=$row['open_date'];?></td>
                        </tr>
                        <tr><th>Close Date:</th>
                        <td><?=$row['close_date'];?></td>
                        </tr>
                        <tr><th>Select Candidate:</th>
                        <td><?=$row['select_candidate'];?></td>
                        </tr>
                    </table>
                    <a href="trash2.php" class="btn btn-primary">Back to List</a>
                </div>
            </div>
        </section>
    </section>
    <script src="js/bootstrap.js"></script>
    <script src="js/jquery.dcjqaccordion.2.7.js"></script>
    <script src="js/scripts.js"></script>
    <script src="js/jquery.slimscroll.js"></script>
    <script src="js/jquery.nicescroll.js"></script>
    <script src="js/jquery.scrollTo.js"></script>
</body>
</html>
<?php
$stmt->close();
$conn->close();
?>
