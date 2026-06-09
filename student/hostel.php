<?php
include("../includes/auth_check.php");
include("../config/database.php");
include("../includes/access_control.php");
include("../includes/header.php");
include("../includes/layout_start.php");

$student_id = $_SESSION['user_id'];

if(!enforceStageAccess($conn, $student_id, 2)){
    die("Access Denied: Library clearance must be approved first.");
}
?>


<div class="page-content">

    <div class="form-card">

        <h2>Hostel Clearance</h2>

        <form action="hostel_submit.php" method="POST">

            <label>Did you stay in the hostel?</label>

            <select name="hostel_status" id="hostel_status" class="form-control" required>
                <option value="">Select Option</option>
                <option value="YES">YES</option>
                <option value="NO">NO</option>
            </select>

            <!-- YES SECTION -->
            <div id="yesSection" style="display:none; margin-top:20px;">

                <label>Room Condition (Upload Evidence)</label>
                <input type="file" name="room_evidence" accept="image/*"
                       onchange="previewImage(event, 'hostel1')">

                <img id="hostel1" class="preview">

                <label>Did you return the room key?</label>
                <select name="key_returned" class="form-control">
                    <option value="YES">YES</option>
                    <option value="NO">NO</option>
                </select>

                <label>Is the room clean?</label>
                <select name="room_clean" class="form-control">
                    <option value="YES">YES</option>
                    <option value="NO">NO</option>
                </select>

            </div>

            <!-- NO SECTION -->
            <div id="noSection" style="display:none; margin-top:20px;">

                <p class="notification">
                    You selected NO hostel usage. Proceeding with exemption request.
                </p>

            </div>

            <br>

            <button type="submit" class="btn">
                Submit Request
            </button>

        </form>

    </div>

</div>

<script>
document.getElementById("hostel_status").addEventListener("change", function(){

    let value = this.value;

    document.getElementById("yesSection").style.display = (value === "YES") ? "block" : "none";
    document.getElementById("noSection").style.display = (value === "NO") ? "block" : "none";

});
</script>

<?php include("../includes/layout_end.php"); ?>