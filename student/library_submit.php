<?php
include("../includes/auth_check.php");
include("../config/database.php");
include("../includes/header.php");
include("../includes/layout_start.php");

$student_id = $_SESSION['user_id'];
$unit_id = 1; // Library

// FILE UPLOAD
$card = $_FILES['library_card']['name'];
$ticket = $_FILES['borrower_ticket']['name'];

move_uploaded_file($_FILES['library_card']['tmp_name'], "../uploads/library/".$card);
move_uploaded_file($_FILES['borrower_ticket']['tmp_name'], "../uploads/library/".$ticket);

// CHECK IF REQUEST EXISTS
$check = mysqli_query($conn, "SELECT * FROM clearance_requests 
WHERE student_id='$student_id' AND clearance_unit_id='$unit_id'");

if(mysqli_num_rows($check) > 0){

    // UPDATE
    $sql = "UPDATE clearance_requests 
    SET status='Pending' 
    WHERE student_id='$student_id' AND clearance_unit_id='$unit_id'";

} else {

    // INSERT
    $sql = "INSERT INTO clearance_requests 
    (student_id, clearance_unit_id, status)
    VALUES 
    ('$student_id','$unit_id','Pending')";
}

mysqli_query($conn, $sql);

echo "Library Clearance Submitted Successfully";

include("../includes/layout_end.php");
?>