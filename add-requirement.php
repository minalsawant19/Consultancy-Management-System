<?php
session_start();

if (!isset($_SESSION['email'])) {
    $_SESSION['msg'] = "You must log in first";
    header('location:login.php');
    exit();
}

if (isset($_GET['logout'])) {
    session_destroy();
    unset($_SESSION['email']);
    header('location:login.php');
    exit();
}

require_once 'db_connect.php';
include 'header.php';
?>

<!-- main content start -->
<section id="main-content">
    <section class="wrapper">

        <div class="reg-w3">

            <div class="refollowup-card">

                <!-- Header -->
                <div class="refollowup-header">
                    <div class="refollowup-title">
                        <span class="phone-icon">💼</span>
                        <div>
                            <h2>Requirements</h2>
                            <p>Add new job requirement details</p>
                        </div>
                    </div>
                </div>

                <!-- Form -->
                <form action="" method="post" class="refollowup-form">

                    <!-- Company Name + Location -->
                    <div class="form-row">

                        <div class="form-group">
                            <label>Company Name</label>
                            <input
                                type="text"
                                name="company_name"
                                placeholder="COMPANY NAME"
                                required
                                value=""
                            >
                        </div>

                        <div class="form-group">
                            <label>Location</label>
                            <input
                                type="text"
                                name="location"
                                placeholder="Location"
                                required
                                value=""
                            >
                        </div>

                    </div>


                    <!-- Position Level + Experience -->
                    <div class="form-row">

                        <div class="form-group">
                            <label>Position Level</label>

                            <select
                                id="position_level"
                                name="position_level"
                                required
                            >
                                <option value="">Select Position Level</option>
                                <option value="Fresher">Fresher</option>
                                <option value="Experienced">Experienced</option>
                            </select>
                        </div>


                        <div class="form-group" id="experience-container" style="display:none;">

                            <label>Years of Experience</label>

                            <input
                                type="text"
                                name="years_of_experience"
                                placeholder="YEARS OF EXPERIENCE"
                                min="0"
                                value=""
                            >

                        </div>

                    </div>


                    <!-- Number of Positions + Job Profile -->
                    <div class="form-row">

                        <div class="form-group">
                            <label>Number of Positions</label>

                            <input
                                type="number"
                                name="no_of_positions"
                                placeholder="NUMBER OF POSITIONS"
                                required
                                min="1"
                                value=""
                            >
                        </div>


                        <div class="form-group">
                            <label>Job Profile</label>

                            <input
                                type="text"
                                name="job_profile"
                                placeholder="JOB PROFILE"
                                required
                                value=""
                            >
                        </div>

                    </div>


                    <!-- Job Description -->
                    <div class="form-row">

                        <div class="form-group full-width">

                            <label>Job Description</label>

                            <textarea
                                name="job_description"
                                placeholder="JOB DESCRIPTION"
                                required
                                rows="5"
                            ></textarea>

                        </div>

                    </div>


                    <!-- Skills + Education -->
                    <div class="form-row">

                        <div class="form-group">
                            <label>Skills Required</label>

                            <input
                                type="text"
                                name="skills_required"
                                placeholder="SKILLS REQUIRED"
                                required
                                value=""
                            >
                        </div>


                        <div class="form-group">
                            <label>Education</label>

                            <input
                                type="text"
                                name="education"
                                placeholder="Education"
                                required
                                value=""
                            >
                        </div>

                    </div>


                    <!-- Open Date -->
                    <div class="form-row">

                        <div class="form-group">
                            <label>Open Date</label>

                            <input
                                type="date"
                                name="open_date"
                                required
                            >
                        </div>

                    </div>


                    <!-- Submit -->
                    <button
                        type="submit"
                        name="submit"
                        class="submit-btn"
                    >
                        <span>💼</span> Submit
                    </button>

                </form>


                <?php

                if (isset($_POST['submit'])) {

                    $company_name = $_POST['company_name'];
                    $location = $_POST['location'];
                    $position_level = $_POST['position_level'];
                    $no_of_positions = $_POST['no_of_positions'];
                    $job_profile = $_POST['job_profile'];
                    $job_description = $_POST['job_description'];
                    $skills_required = $_POST['skills_required'];
                    $education = $_POST['education'];
                    $open_date = $_POST['open_date'];

                    // Handle optional years_of_experience field
                    $years_of_experience = isset($_POST['years_of_experience'])
                        ? $_POST['years_of_experience']
                        : null;


                    $sql = "INSERT INTO tbl_requirement
                            (
                                company_name,
                                location,
                                position_level,
                                no_of_positions,
                                job_profile,
                                job_description,
                                skills_required,
                                education,
                                open_date,
                                years_of_experience
                            )
                            VALUES
                            (
                                '$company_name',
                                '$location',
                                '$position_level',
                                '$no_of_positions',
                                '$job_profile',
                                '$job_description',
                                '$skills_required',
                                '$education',
                                '$open_date',
                                '$years_of_experience'
                            )";


                    if (mysqli_query($conn, $sql)) {
                        ?>

                        <script>
                            alert("Added Successfully");
                            window.location.href = 'view-requirement.php';
                        </script>

                        <?php
                    } else {

                        echo "Error: " . $sql . "<br>" . mysqli_error($conn);

                    }
                }

                mysqli_close($conn);

                ?>

            </div>

        </div>

    </section>
</section>
<!-- main content end -->


<!-- Existing JS -->
<script src="js/bootstrap.js"></script>
<script src="js/jquery.dcjqaccordion.2.7.js"></script>
<script src="js/scripts.js"></script>
<script src="js/jquery.slimscroll.js"></script>
<script src="js/jquery.nicescroll.js"></script>

<!--[if lte IE 8]>
<script
    language="javascript"
    type="text/javascript"
    src="js/flot-chart/excanvas.min.js">
</script>
<![endif]-->

<script src="js/jquery.scrollTo.js"></script>


<script>
document.getElementById('position_level').addEventListener('change', function () {

    var experienceContainer =
        document.getElementById('experience-container');

    if (this.value === 'Experienced') {

        experienceContainer.style.display = 'block';

    } else {

        experienceContainer.style.display = 'none';

    }

});
</script>

</body>
</html>