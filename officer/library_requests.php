<?php
include("../includes/auth_check.php");
include("../config/database.php");

$sql = "SELECT * FROM clearance_requests 
WHERE clearance_unit_id=1 AND status='Pending'";

$result = mysqli_query($conn, $sql);

while($row = mysqli_fetch_assoc($result)){
    echo "<p>Student ID: ".$row['student_id']."</p>";

    echo "<a href='library_action.php?id=".$row['id']."&action=approve'>Approve</a> | ";
    echo "<a href='library_action.php?id=".$row['id']."&action=reject'>Reject</a>";

    echo "<hr>";
}
?>