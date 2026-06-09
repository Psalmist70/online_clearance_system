<?php
require_once(__DIR__ . "/../config/database.php");

/*
----------------------------------------------------
CHECK IF A CLEARANCE UNIT IS APPROVED
----------------------------------------------------
*/
function checkAccess($conn, $student_id, $required_unit_id){

    $stmt = $conn->prepare("
        SELECT status 
        FROM clearance_requests 
        WHERE student_id = ? 
        AND clearance_unit_id = ?
        LIMIT 1
    ");

    $stmt->bind_param("ii", $student_id, $required_unit_id);
    $stmt->execute();

    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    return ($row && $row['status'] === "Approved");
}


/*
----------------------------------------------------
ENFORCE SEQUENTIAL ACCESS RULES
----------------------------------------------------
*/
function enforceStageAccess($conn, $student_id, $current_stage){

    // clearance flow rules (VERY IMPORTANT)
    $rules = [
        1 => [],      // Library
        2 => [1],     // Hostel requires Library
        3 => [2],     // Senate requires Hostel
        4 => [3],     // Department requires Senate
        5 => [4]      // DSA requires Department
    ];

    if(!isset($rules[$current_stage])){
        return false;
    }

    foreach($rules[$current_stage] as $required){

        if(!checkAccess($conn, $student_id, $required)){
            return false;
        }
    }

    return true;
}


/*
----------------------------------------------------
BLOCK ACCESS IF NOT ALLOWED (PAGE GUARD)
----------------------------------------------------
*/
function blockIfNotAllowed($conn, $student_id, $stage){

    if(!enforceStageAccess($conn, $student_id, $stage)){

        echo "
        <div style='text-align:center;margin-top:80px;font-family:Arial;'>
            <h2 style='color:red;'>ACCESS DENIED</h2>
            <p>You must complete previous clearance stages before accessing this page.</p>
        </div>
        ";

        exit();
    }
}
?>