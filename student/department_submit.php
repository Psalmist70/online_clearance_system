<?php
include("../includes/auth_check.php");
include("../config/database.php");
include("../includes/header.php");
include("../includes/layout_start.php");

$student_id = $_SESSION['user_id'];
$unit_id = 4;

$signature = $_FILES['signature']['name'];
$tmp = $_FILES['signature']['tmp_name'];

move_uploaded_file($tmp, "../uploads/signatures/".$signature);

// create clearance request entry
$sql = "INSERT INTO clearance_requests 
(student_id, clearance_unit_id, status)
VALUES 
('$student_id','$unit_id','Pending')";

mysqli_query($conn, $sql);

echo "Department Clearance Submitted";

include("../includes/layout_end.php");
?>