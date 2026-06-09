<?php
include("../includes/auth_check.php");
include("../includes/access_control.php");
include("../includes/header.php");
include("../includes/layout_start.php");

$student_id = $_SESSION['user_id'];

if(!enforceStageAccess($conn, $student_id, 3)){
    die("Access Denied: Hostel clearance must be approved first.");
}
?>

<div class="page-content">

    <div class="form-card">

        <h2>Senate Clearance (Financial Verification)</h2>

        <form action="senate_submit.php" method="POST" enctype="multipart/form-data">

            <label>Upload School Fee Receipt</label>

            <input type="file" name="receipt" accept="image/*"
                   onchange="previewImage(event, 'senatePreview')" required>

            <img id="senatePreview" class="preview">

            <button type="submit" class="btn">
                Submit Request
            </button>

        </form>

    </div>

</div>

<?php include("../includes/layout_end.php"); ?>