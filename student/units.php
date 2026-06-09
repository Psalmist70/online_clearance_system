<?php

include("../includes/auth_check.php");
include("../config/database.php");

include("../includes/header.php");
include("../includes/layout_start.php");

$student_id = $_SESSION['user_id'];

/*
-----------------------------------
GET CLEARANCE STATUS FUNCTION
-----------------------------------
*/
function getStatus($conn, $student_id, $unit_id) {

    $sql = "SELECT status FROM clearance_requests 
            WHERE student_id='$student_id' 
            AND clearance_unit_id='$unit_id'";

    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);

    return $row ? $row['status'] : "Locked";
}

/*
-----------------------------------
ACCESS CONTROL FUNCTION
-----------------------------------
*/
function isUnlocked($conn, $student_id, $unit_id){

    // dependency rules
    $rules = [
        1 => [],      // Library
        2 => [1],     // Hostel
        3 => [2],     // Senate
        4 => [3],     // Department
        5 => [4]      // DSA
    ];

    if(!isset($rules[$unit_id])) return false;

    foreach($rules[$unit_id] as $req){

        $sql = "SELECT status FROM clearance_requests 
                WHERE student_id='$student_id' 
                AND clearance_unit_id='$req'";

        $result = mysqli_query($conn, $sql);
        $row = mysqli_fetch_assoc($result);

        if(!$row || $row['status'] != "Approved"){
            return false;
        }
    }

    return true;
}

?>

<div class="page-content">

    <h2 style="margin-bottom:20px;">Clearance Units</h2>

    <div class="cards">

        <!-- LIBRARY -->
        <?php $lib = getStatus($conn, $student_id, 1); ?>

        <a href="library.php" class="card">
            <h3>Library Clearance</h3>
            <p>Status:
                <span class="status-<?php echo strtolower($lib); ?>">
                    <?php echo $lib; ?>
                </span>
            </p>
        </a>

        <!-- HOSTEL -->
        <?php $hostel = getStatus($conn, $student_id, 2); ?>

        <?php if(isUnlocked($conn, $student_id, 2)){ ?>
            <a href="hostel.php" class="card">
        <?php } else { ?>
            <div class="card locked">
        <?php } ?>

            <h3>Hostel Clearance</h3>
            <p>Status:
                <span class="status-<?php echo strtolower($hostel); ?>">
                    <?php echo $hostel; ?>
                </span>
            </p>

        <?php if(isUnlocked($conn, $student_id, 2)){ ?>
            </a>
        <?php } else { ?>
            </div>
        <?php } ?>


        <!-- SENATE -->
        <?php $senate = getStatus($conn, $student_id, 3); ?>

        <?php if(isUnlocked($conn, $student_id, 3)){ ?>
            <a href="senate.php" class="card">
        <?php } else { ?>
            <div class="card locked">
        <?php } ?>

            <h3>Senate Clearance</h3>
            <p>Status:
                <span class="status-<?php echo strtolower($senate); ?>">
                    <?php echo $senate; ?>
                </span>
            </p>

        <?php if(isUnlocked($conn, $student_id, 3)){ ?>
            </a>
        <?php } else { ?>
            </div>
        <?php } ?>


        <!-- DEPARTMENT -->
        <?php $dept = getStatus($conn, $student_id, 4); ?>

        <?php if(isUnlocked($conn, $student_id, 4)){ ?>
            <a href="department.php" class="card">
        <?php } else { ?>
            <div class="card locked">
        <?php } ?>

            <h3>Department Clearance</h3>
            <p>Status:
                <span class="status-<?php echo strtolower($dept); ?>">
                    <?php echo $dept; ?>
                </span>
            </p>

        <?php if(isUnlocked($conn, $student_id, 4)){ ?>
            </a>
        <?php } else { ?>
            </div>
        <?php } ?>


        <!-- DSA -->
        <?php $dsa = getStatus($conn, $student_id, 5); ?>

        <?php if(isUnlocked($conn, $student_id, 5)){ ?>
            <a href="dsa.php" class="card">
        <?php } else { ?>
            <div class="card locked">
        <?php } ?>

            <h3>DSA Clearance</h3>
            <p>Status:
                <span class="status-<?php echo strtolower($dsa); ?>">
                    <?php echo $dsa; ?>
                </span>
            </p>

        <?php if(isUnlocked($conn, $student_id, 5)){ ?>
            </a>
        <?php } else { ?>
            </div>
        <?php } ?>

    </div>

</div>

<?php include("../includes/layout_end.php"); ?>