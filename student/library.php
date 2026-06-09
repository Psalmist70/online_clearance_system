<?php
include("../includes/auth_check.php");
include("../config/database.php");
include("../includes/header.php");
include("../includes/layout_start.php");
?>



    <div class="form-card">

        <h2>Library Clearance</h2>

        <form action="library_submit.php" method="POST" enctype="multipart/form-data">

            <label>Library Card</label>
            <input type="file" name="library_card" accept="image/*"
                   onchange="previewImage(event, 'lib1')" required>

            <img id="lib1" class="preview" style="display:none; max-width:100%; margin-top:10px;">

            <label>Borrower’s Ticket</label>
            <input type="file" name="borrower_ticket" accept="image/*"
                   onchange="previewImage(event, 'lib2')" required>

            <img id="lib2" class="preview" style="display:none; max-width:100%; margin-top:10px;">

            <button type="submit" class="btn">
                Submit Request
            </button>

        </form>

    </div>

<?php include("../includes/layout_end.php"); ?>