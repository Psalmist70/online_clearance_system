<?php
include("../includes/auth_check.php");
include("../config/database.php");

$student_id = $_SESSION['user_id'];
$unit_id = 2;
$reason = $_POST['reason'];

$sql = "INSERT INTO clearance_requests 
(student_id, clearance_unit_id, status)
VALUES 
('$student_id','$unit_id','Pending')";

mysqli_query($conn, $sql);

echo "Hostel Exemption Submitted";
?>