<?php
include("../includes/auth_check.php");
include("../config/database.php");

$id = $_GET['id'];
$action = $_GET['action'];

$status = ($action == "approve") ? "Approved" : "Rejected";

$sql = "UPDATE clearance_requests 
SET status='$status' 
WHERE id='$id'";

mysqli_query($conn, $sql);

echo "Senate clearance updated successfully";
?>