<?php
include("../includes/auth_check.php");
include("../config/database.php");
include("../includes/header.php");
include("../includes/layout_start.php");

$student_id = $_SESSION['user_id'];
$unit_id = 3;

$file = $_FILES['receipt']['name'];
$tmp = $_FILES['receipt']['tmp_name'];

move_uploaded_file($tmp, "../uploads/senate/".$file);

// check if record exists
$check = mysqli_query($conn, "SELECT * FROM clearance_requests 
WHERE student_id='$student_id' AND clearance_unit_id='$unit_id'");

if(mysqli_num_rows($check) > 0){

    $sql = "UPDATE clearance_requests 
    SET status='Pending' 
    WHERE student_id='$student_id' AND clearance_unit_id='$unit_id'";

} else {

    $sql = "INSERT INTO clearance_requests 
    (student_id, clearance_unit_id, status)
    VALUES 
    ('$student_id','$unit_id','Pending')";
}

mysqli_query($conn, $sql);

echo "Senate Clearance Submitted Successfully";

include("../includes/layout_end.php"); ?>