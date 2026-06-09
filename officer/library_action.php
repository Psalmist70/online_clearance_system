<?php
include("../includes/auth_check.php");
include("../config/database.php");

$id = $_GET['id'];
$action = $_GET['action'];

if($action == "approve"){
    $status = "Approved";
    sendNotification($conn, $student_id, "Your Library Clearance has been APPROVED");
}
else{

    $status = "Rejected";

    sendNotification($conn, $student_id, "Your Library Clearance was REJECTED. Please resubmit.");
}

$sql = "UPDATE clearance_requests 
SET status='$status' 
WHERE id='$id'";

mysqli_query($conn, $sql);

echo "Action completed";
?>