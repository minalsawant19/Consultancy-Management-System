
<?php

session_start();

if (!isset($_SESSION['email'])) {
    $_SESSION['msg'] = "You must log in first";
    header('Location: login.php');
    exit();
}

if (isset($_GET['logout'])) {
    session_destroy();
    unset($_SESSION['email']);
    header('Location: login.php');
    exit();
}

require_once 'db_connect.php';
include 'header.php';


/* =========================================================
   TODAY & TOMORROW
========================================================= */

$today = date('Y-m-d');

$tomorrow = date(
    'Y-m-d',
    strtotime('+1 day')
);


/* =========================================================
   FETCH INTERVIEWS
========================================================= */

$sql = "
    SELECT p.*,
           a.name AS candidate_name
    FROM tbl_placement p
    JOIN tbl_agreement a
        ON p.candidate_id = a.Id
    WHERE p.interview_status IN ('Scheduled', 'Rescheduled')
      AND p.interview_date IN ('$today', '$tomorrow')
    ORDER BY interview_date ASC, interview_time ASC
";


$result = mysqli_query($conn, $sql);


if (!$result) {
    die("Query failed: " . mysqli_error($conn));
}


/* =========================================================
   TOTAL RECORDS
========================================================= */

$total_records = mysqli_num_rows($result);

?>





<section id="main-content">

    <section class="wrapper">

        <div class="view-clients-page">


            <!-- =================================================
                 PAGE HEADER
            ================================================== -->

            <div class="view-clients-header">

                <div class="view-clients-title-wrap">

                    <h1 class="view-clients-title">

                        <span class="view-clients-title-icon">
                            📅
                        </span>

                        Interviews Today & Tomorrow

                    </h1>


                    <p class="view-clients-subtitle">

                        View today's and tomorrow's scheduled interviews

                    </p>

                </div>


                <!-- RECORD COUNT -->

                <span class="view-clients-count">

                    <?= $total_records; ?>

                    <?= ($total_records == 1)
                        ? 'record'
                        : 'records';
                    ?>

                </span>

            </div>


            <!-- =================================================
                 CARD
            ================================================== -->

            <div class="view-clients-card">


                <!-- =================================================
                     SEARCH + BUTTON
                ================================================== -->

                <div class="view-clients-filter">


                    <!-- SEARCH -->

                    <div class="view-client-search-wrap">

                        <span class="view-client-search-icon">
                            🔍
                        </span>


                        <input
                            type="text"
                            id="txt_searchall"
                            class="view-client-search"
                            placeholder="Search candidate, company, position..."
                            autocomplete="off"
                        >

                    </div>


                    <!-- BACK TO SCHEDULE -->

                    <div
                        class="view-client-action-buttons"
                        style="display:flex; gap:8px; flex-wrap:wrap;"
                    >

                        <a
                            href="view-interview-schedule-student.php"
                            class="btn btn-primary"
                        >

                            <i class="fa fa-calendar"></i>

                           Back

                        </a>

                    </div>

                </div>


                <!-- =================================================
                     TABLE
                ================================================== -->

                <div
                    class="view-clients-table-wrapper"
                    id="scrollable-content"
                >

                    <table
                        class="view-clients-table"
                        id="interviewTable"
                    >

                        <thead>

                            <tr>

                                <th>#</th>

                                <th>Candidate Name</th>

                                <th>Company Name</th>

                                <th>Position</th>

                                <th>Interview Date</th>

                                <th>Interview Time</th>

                                <th>Managed By</th>

                                <th>Remark</th>

                                <th>Round</th>

                                <th>Action</th>

                            </tr>

                        </thead>


                        <tbody>

                        <?php

                        if ($total_records > 0) {

                            $sr = 1;


                            while (
                                $row =
                                mysqli_fetch_assoc($result)
                            ) {


                                /* =========================
                                   ROW COLOR
                                ========================= */

                                $rowClass = '';

                                if (
                                    $row['interview_date']
                                    == $today
                                ) {

                                    $rowClass =
                                        'view-client-today-row';

                                } elseif (
                                    $row['interview_date']
                                    == $tomorrow
                                ) {

                                    $rowClass =
                                        'view-client-tomorrow-row';

                                }

                                ?>

                                <tr
                                    class="<?= $rowClass; ?>"
                                >


                                    <!-- SR NO -->

                                    <td
                                        class="view-client-sr"
                                    >

                                        <?= $sr++; ?>

                                    </td>


                                    <!-- CANDIDATE -->

                                    <td
                                        class="view-client-name"
                                    >

                                        <?= htmlspecialchars(
                                            $row['candidate_name'] ?? '',
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ); ?>

                                    </td>


                                    <!-- COMPANY -->

                                    <td>

                                        <?= htmlspecialchars(
                                            $row['company_name'] ?? '',
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ); ?>

                                    </td>


                                    <!-- POSITION -->

                                    <td>

                                        <?= htmlspecialchars(
                                            $row['position'] ?? '',
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ); ?>

                                    </td>


                                    <!-- DATE -->

                                    <td>

                                        <?php

                                        if (
                                            $row['interview_date']
                                            == $today
                                        ) {

                                            ?>

                                            <span
                                                class="view-client-today-badge"
                                            >

                                                Today

                                            </span>

                                            <?php

                                        } elseif (
                                            $row['interview_date']
                                            == $tomorrow
                                        ) {

                                            ?>

                                            <span
                                                class="view-client-tomorrow-badge"
                                            >

                                                Tomorrow

                                            </span>

                                            <?php

                                        }

                                        ?>

                                        <br>

                                        <?= htmlspecialchars(
                                            $row['interview_date'] ?? '',
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ); ?>

                                    </td>


                                    <!-- TIME -->

                                    <td>

                                        <?= htmlspecialchars(
                                            $row['interview_time'] ?? '',
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ); ?>

                                    </td>


                                    <!-- MANAGED BY -->

                                    <td>

                                        <?= htmlspecialchars(
                                            $row['hr_name'] ?? '',
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ); ?>

                                    </td>


                                    <!-- REMARK -->

                                    <td>

                                        <?= htmlspecialchars(
                                            $row['remark'] ?? '',
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ); ?>

                                    </td>


                                    <!-- ROUND -->

                                    <td
                                        class="interview-round"
                                    >

                                        Round

                                        <?= htmlspecialchars(
                                            $row['interview_round'] ?? '',
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ); ?>

                                    </td>


                                    <!-- ACTION -->

                                    <td>

                                        <div
                                            class="action-toggle-container"
                                        >


                                            <!-- MAIN ACTION -->

                                            <button
                                                type="button"
                                                class="btn btn-primary btn-sm"
                                                onclick="toggleActions(this)"
                                            >

                                                Action

                                            </button>


                                            <!-- ACTION OPTIONS -->

                                            <div
                                                class="action-buttons"
                                                style="display:none;"
                                            >


                                                <!-- UPDATE -->

                                                <a
                                                    href="update-interview.php?id=<?= (int)$row['interview_id']; ?>"
                                                    class="btn btn-sm btn-info"
                                                >

                                                    <i class="fa fa-edit"></i>

                                                    Update

                                                </a>


                                                <!-- PLACED -->

                                                <a
                                                    href="placed-candidate.php?id=<?= (int)$row['interview_id']; ?>&status=Placed"
                                                    class="btn btn-sm btn-success"
                                                    onclick="return confirm('Mark candidate as Placed?');"
                                                >

                                                    <i class="fa fa-check-circle"></i>

                                                    Placed

                                                </a>


                                                <!-- REJECTED -->

                                                <a
                                                    href="rejected-candidate.php?id=<?= (int)$row['interview_id']; ?>&status=Rejected"
                                                    class="btn btn-sm btn-danger"
                                                    onclick="return confirm('Mark candidate as Rejected?');"
                                                >

                                                    <i class="fa fa-times-circle"></i>

                                                    Rejected

                                                </a>


                                            </div>

                                        </div>

                                    </td>


                                </tr>

                                <?php

                            }

                        } else {

                            ?>


                            <tr>

                                <td
                                    colspan="10"
                                    class="view-client-no-data"
                                >

                                    No interviews scheduled for today
                                    or tomorrow.

                                </td>

                            </tr>


                            <?php

                        }

                        ?>

                        </tbody>

                    </table>

                </div>


                <!-- =================================================
                     BOTTOM HORIZONTAL SCROLLBAR
                ================================================== -->

                <div
                    class="view-client-bottom-scroll"
                    id="viewClientBottomScroll"
                >

                    <div
                        class="view-client-bottom-scroll-inner"
                        id="viewClientBottomScrollInner"
                    ></div>

                </div>


            </div>

        </div>

    </section>

</section>


<!-- =========================================================
     ACTION BUTTON JAVASCRIPT
========================================================= -->

<script>

function toggleActions(button) {

    const container =
        button.nextElementSibling;


    if (
        container.style.display === "none" ||
        container.style.display === ""
    ) {

        container.style.display =
            "flex";

        button.textContent =
            "Close Actions";

    } else {

        container.style.display =
            "none";

        button.textContent =
            "Action";

    }

}

</script>


<!-- =========================================================
     SEARCH
========================================================= -->

<script>

document.addEventListener(
    "DOMContentLoaded",
    function () {

        const searchInput =
            document.getElementById(
                "txt_searchall"
            );


        const table =
            document.getElementById(
                "interviewTable"
            );


        if (
            !searchInput ||
            !table
        ) {

            return;

        }


        const tbody =
            table.querySelector(
                "tbody"
            );


        function filterRows() {

            const filter =
                searchInput.value
                    .toLowerCase()
                    .trim();


            const rows =
                tbody.querySelectorAll(
                    "tr"
                );


            rows.forEach(
                function (row) {

                    const noData =
                        row.querySelector(
                            ".view-client-no-data"
                        );


                    if (noData) {

                        return;

                    }


                    const rowText =
                        row.innerText
                            .toLowerCase();


                    if (
                        filter === "" ||
                        rowText.includes(filter)
                    ) {

                        row.style.display =
                            "";

                    } else {

                        row.style.display =
                            "none";

                    }

                }
            );

        }


        searchInput.addEventListener(
            "input",
            filterRows
        );

    }
);

</script>


<!-- =========================================================
     BOTTOM SCROLLBAR SYNC
========================================================= -->

<script>

document.addEventListener(
    "DOMContentLoaded",
    function () {


        const bottomScroll =
            document.getElementById(
                "viewClientBottomScroll"
            );


        const bottomInner =
            document.getElementById(
                "viewClientBottomScrollInner"
            );


        const tableWrapper =
            document.querySelector(
                ".view-clients-table-wrapper"
            );


        if (
            !bottomScroll ||
            !bottomInner ||
            !tableWrapper
        ) {

            return;

        }


        function updateScrollWidth() {

            bottomInner.style.width =
                tableWrapper.scrollWidth + "px";

        }


        updateScrollWidth();


        window.addEventListener(
            "resize",
            updateScrollWidth
        );


        bottomScroll.addEventListener(
            "scroll",
            function () {

                tableWrapper.scrollLeft =
                    bottomScroll.scrollLeft;

            }
        );


        tableWrapper.addEventListener(
            "scroll",
            function () {

                bottomScroll.scrollLeft =
                    tableWrapper.scrollLeft;

            }
        );


    }
);

</script>


<!-- =========================================================
     JS FILES
========================================================= -->

<script src="js/bootstrap.js"></script>
<script src="js/jquery.dcjqaccordion.2.7.js"></script>
<script src="js/scripts.js"></script>
<script src="js/jquery.slimscroll.js"></script>
<script src="js/jquery.nicescroll.js"></script>
<script src="js/jquery.scrollTo.js"></script>
<script src="js/search.js"></script>


</body>
</html>


<?php

mysqli_close($conn);

?>

