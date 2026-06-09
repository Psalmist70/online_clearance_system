<?php
session_start();
include("../config/database.php");

$student_id = $_SESSION['user_id'];

mysqli_query($conn, "
UPDATE students 
SET has_started_clearance = 1 
WHERE id='$student_id'
");

header("Location: dashboard.php");
exit();
?>