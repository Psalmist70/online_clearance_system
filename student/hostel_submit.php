<?php
include("../includes/auth_check.php");
include("../config/database.php");
include("../includes/header.php");
include("../includes/layout_start.php");

$student_id = $_SESSION['user_id'];
$unit_id = 2;

$hostel_used = $_POST['hostel_used'];

if($hostel_used == "yes"){
    header("Location: hostel_yes.php");
} else {
    header("Location: hostel_no.php");
}

include("../includes/layout_end.php");
?>