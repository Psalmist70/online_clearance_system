<?php include("../includes/auth_check.php"); ?>


<h2>Hostel Exemption Request</h2>

<form method="POST" action="hostel_submit_no.php">

    <label>Reason for exemption</label><br>
    <textarea name="reason" required></textarea><br>

    <button type="submit">Submit</button>

</form>