<?php

include("../includes/auth_check.php");
include("../includes/access_control.php");
include("../config/database.php");
include("../includes/header.php");
include("../includes/layout_start.php");

$student_id = $_SESSION['user_id'];

if(!enforceStageAccess($conn, $student_id, 4)){
    die("Access Denied: Senate clearance must be approved first.");
}
?>


<div class="page-content">

    <div class="form-card">

        <h2>Department Clearance Form</h2>

        <p style="color:#666; margin-bottom:15px;">
            Complete your academic verification details and upload your digital signature.
        </p>

        <form action="department_submit.php" method="POST" enctype="multipart/form-data">

            <label>Full Name</label>
            <input type="text" name="full_name" class="form-control" required>

            <label>Matric Number</label>
            <input type="text" name="matric_number" class="form-control" required>

            <label>Year of Admission</label>
            <input type="text" name="admission_year" class="form-control" required>

            <label>Year of Graduation</label>
            <input type="text" name="graduation_year" class="form-control" required>

            <label>Upload Signature</label>
            <input type="file" name="signature" accept="image/*"
                   onchange="previewImage(event, 'signaturePreview')" required>

            <img id="signaturePreview" class="preview">

            <button type="submit" class="btn">
                Submit Department Clearance
            </button>

        </form>

    </div>

</div>

<?php include("../includes/layout_end.php"); ?>