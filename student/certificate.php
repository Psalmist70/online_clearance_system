<?php
include("../includes/auth_check.php");
include("../config/database.php");
include("../includes/header.php");
include("../includes/layout_start.php");

$student_id = $_SESSION['user_id'];

// check status
function checkStatus($conn, $student_id, $unit_id){

    $sql = "SELECT status FROM clearance_requests 
            WHERE student_id='$student_id' 
            AND clearance_unit_id='$unit_id'";

    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);

    return $row ? $row['status'] : "Locked";
}

$library = checkStatus($conn, $student_id, 1);
$hostel  = checkStatus($conn, $student_id, 2);
$senate  = checkStatus($conn, $student_id, 3);
$dept    = checkStatus($conn, $student_id, 4);
$dsa     = checkStatus($conn, $student_id, 5);

$completed = (
    $library == "Approved" &&
    $hostel == "Approved" &&
    $senate == "Approved" &&
    $dept == "Approved" &&
    $dsa == "Approved"
);
?>


<div style="
    max-width: 700px;
    margin: 120px auto 40px auto;
    padding: 20px;
">

    <div class="page-content">

        <div class="form-card" style="text-align:center;">

            <?php if($completed){ ?>

                <h2 style="color:green;">🎉 Clearance Completed</h2>

                <p>You have successfully completed all clearance stages.</p>

                <a href="download_certificate.php" class="btn">
                    Download Certificate
                </a>

            <?php } else { ?>

                <h2 style="color:#A81F48;">Clearance In Progress</h2>

                <p>Please complete all clearance stages before certificate generation.</p>

                <div style="margin-top:20px; text-align:left;">

                    <p>Library: <b><?= $library ?></b></p>
                    <p>Hostel: <b><?= $hostel ?></b></p>
                    <p>Senate: <b><?= $senate ?></b></p>
                    <p>Department: <b><?= $dept ?></b></p>
                    <p>DSA: <b><?= $dsa ?></b></p>

                </div>

            <?php } ?>

        </div>

    </div>

</div>

<?php include("../includes/layout_end.php"); ?>