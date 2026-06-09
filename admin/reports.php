<?php
include("../includes/auth_check.php");
include("../config/database.php");

$approved = mysqli_num_rows(mysqli_query($conn,
"SELECT * FROM clearance_requests WHERE status='Approved'"));

$pending = mysqli_num_rows(mysqli_query($conn,
"SELECT * FROM clearance_requests WHERE status='Pending'"));

$rejected = mysqli_num_rows(mysqli_query($conn,
"SELECT * FROM clearance_requests WHERE status='Rejected'"));
?>

<h2>System Reports</h2>

<p>Approved Requests: <?php echo $approved; ?></p>

<p>Pending Requests: <?php echo $pending; ?></p>

<p>Rejected Requests: <?php echo $rejected; ?></p>