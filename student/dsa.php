<?php
include("../includes/auth_check.php");
include("../includes/access_control.php");
include("../includes/header.php");
include("../includes/layout_start.php");

$student_id = $_SESSION['user_id'];

if(!enforceStageAccess($conn, $student_id, 5)){
    die("Access Denied: Complete all previous clearances first.");
}
?>

<div class="main">
<div class="page-content">

    <div class="form-card">

        <h2>DSA Clearance</h2>

        <p style="margin-bottom:15px; color:#666;">
            Final verification stage. Upload proof of all completed clearances.
        </p>

        <form action="dsa_submit.php" method="POST" enctype="multipart/form-data">

            <label>Upload Proof of Previous Clearances</label>

            <input type="file" name="proof" accept="image/*"
                   onchange="previewImage(event, 'dsaPreview')" required>

            <img id="dsaPreview" class="preview">

            <button type="submit" class="btn">
                Submit Final Clearance
            </button>

        </form>

    </div>

</div>

<?php include("../includes/layout_end.php"); ?>