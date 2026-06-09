<?php
include("../includes/auth_check.php");
include("../config/database.php");

$id = $_GET['id'];
$action = $_GET['action'];

// get current record
$get = mysqli_query($conn, "SELECT * FROM departmental_approvals WHERE id='$id'");
$data = mysqli_fetch_assoc($get);

$student_id = $data['student_id'];
$current_stage = $data['approval_stage'];

if($action == "approve"){

    // mark current stage as approved
    mysqli_query($conn, "UPDATE departmental_approvals 
    SET status='Approved' 
    WHERE id='$id'");

    // move to next stage
    if($current_stage == "Supervisor"){
        $next = "Department Library";
    }
    elseif($current_stage == "Department Library"){
        $next = "Laboratory";
    }
    elseif($current_stage == "Laboratory"){
        $next = "Part Adviser";
    }
    elseif($current_stage == "Part Adviser"){
        $next = "HOD";
    }
    else{
        $next = null;
    }

    // insert next stage if exists
    if($next != null){

        mysqli_query($conn, "INSERT INTO departmental_approvals 
        (student_id, approval_stage, officer_id, status)
        VALUES 
        ('$student_id','$next','0','Pending')");
    }

} else {

    mysqli_query($conn, "UPDATE departmental_approvals 
    SET status='Rejected' 
    WHERE id='$id'");
}

echo "Action completed";
?>