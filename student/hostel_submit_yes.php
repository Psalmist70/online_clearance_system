<?php
include("../includes/auth_check.php");
include("../config/database.php");
include("../includes/header.php");
include("../includes/layout_start.php");

$student_id = $_SESSION['user_id'];
$unit_id = 2;

$sql = "INSERT INTO clearance_requests 
(student_id, clearance_unit_id, status)
VALUES 
('$student_id','$unit_id','Pending')";

mysqli_query($conn, $sql);

echo "Hostel Clearance Submitted (YES Path)";

include("../includes/layout_end.php");
?>