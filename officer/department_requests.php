<?php
include("../includes/auth_check.php");
include("../config/database.php");

// Get pending departmental requests
$sql = "SELECT * FROM departmental_approvals 
WHERE status='Pending'
ORDER BY id ASC";

$result = mysqli_query($conn, $sql);

while($row = mysqli_fetch_assoc($result)){

    echo "<p>Student ID: ".$row['student_id']."</p>";
    echo "<p>Stage: ".$row['approval_stage']."</p>";

    echo "<a href='department_action.php?id=".$row['id']."&action=approve'>Approve</a> | ";
    echo "<a href='department_action.php?id=".$row['id']."&action=reject'>Reject</a>";

    echo "<hr>";
}
?>