<?php
include("../includes/auth_check.php");
include("../config/database.php");

$id = $_GET['id'];
$action = $_GET['action'];

$status = ($action == "approve") ? "Approved" : "Rejected";

mysqli_query($conn, "UPDATE clearance_requests 
SET status='$status' 
WHERE id='$id'");

echo "DSA Clearance Updated Successfully";
?>