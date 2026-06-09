<?php
include("../config/database.php");
session_start();

$request_id = $_POST['request_id'];
$action = $_POST['action'];
$remarks = $_POST['remarks'];

$status = ($action == "approve") ? "Approved" : "Rejected";

/*
-----------------------------------
GET STUDENT ID
-----------------------------------
*/
$q = mysqli_query($conn, "
SELECT student_id FROM clearance_requests WHERE id='$request_id'
");

$data = mysqli_fetch_assoc($q);
$student_id = $data['student_id'];

/*
-----------------------------------
UPDATE REQUEST
-----------------------------------
*/
mysqli_query($conn, "
UPDATE clearance_requests
SET status='$status', remarks='$remarks'
WHERE id='$request_id'
");

/*
-----------------------------------
CREATE NOTIFICATION
-----------------------------------
*/
$message = "Your clearance has been $status.";

mysqli_query($conn, "
INSERT INTO notifications
(student_id, message, is_read)
VALUES
('$student_id', '$message', '0')
");

header("Location: dashboard.php");
exit();
?>