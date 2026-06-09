<?php 
include("../includes/auth_check.php"); 
include("../includes/header.php");
include("../includes/layout_start.php");

?>

<h2>Hostel Condition Form</h2>

<form method="POST" action="hostel_submit_yes.php">

    <label>Have you returned the key?</label>
    <input type="text" name="key_returned" required><br>

    <label>Is the room clean?</label>
    <input type="text" name="room_clean" required><br>

    <label>Any damages?</label>
    <input type="text" name="damage_report" required><br>

    <button type="submit">Submit</button>

</form>

<?php include("../includes/layout_end.php"); ?>