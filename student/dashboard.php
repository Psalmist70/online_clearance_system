<?php

include("../includes/auth_check.php");
include("../config/database.php");

include("../includes/header.php");
include("../includes/layout_start.php");

$student_id = $_SESSION['user_id'];

$sql = "SELECT full_name FROM students WHERE id='$student_id'";
$result = mysqli_query($conn, $sql);
$data = mysqli_fetch_assoc($result);

$full_name = $data['full_name'];

/*
-----------------------------------
CHECK CLEARANCE STATUS
-----------------------------------
*/
$total_units = 5;
$completed = 0;

for($i = 1; $i <= $total_units; $i++){

    $sql = "SELECT status FROM clearance_requests 
            WHERE student_id='$student_id' 
            AND clearance_unit_id='$i'";

    $res = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($res);

    if($row && $row['status'] == "Approved"){
        $completed++;
    }
}

$progress = ($completed / $total_units) * 100;

/*
-----------------------------------
START STATUS
-----------------------------------
*/
$q = mysqli_query($conn, "
SELECT has_started_clearance 
FROM students 
WHERE id='$student_id'
");

$data = mysqli_fetch_assoc($q);
$started = $data['has_started_clearance'];

/*
-----------------------------------
NOTIFICATIONS
-----------------------------------
*/
$notif = mysqli_query($conn,
"SELECT * FROM notifications 
WHERE student_id='$student_id' 
ORDER BY id DESC LIMIT 5");

?>

<div class="page-content">

<?php if($started == 0){ ?>

    <div class="card" style="text-align:center; padding:50px;">

        <h2>OnlineClearance System</h2>

        <p style="margin:15px 0;">
            You have not started your clearance process yet.
        </p>

        <form method="POST" action="start_clearance.php">
            <button class="btn">Start Clearance</button>
        </form>

    </div>

<?php } else { ?>

    <div class="welcome-card">
        <h1>Welcome, <?php echo $full_name; ?> 👋</h1>
        <p>Track your clearance progress and complete all required stages.</p>
    </div>

    <div class="progress-container">
        <h3>Clearance Progress</h3>
        <div class="progress-bar">
            <div class="progress-fill" style="width: <?php echo $progress; ?>%;"></div>
        </div>
        <p><?php echo round($progress); ?>% Completed</p>
    </div>

    <div class="stats">

        <div class="stat-card">
            <h2><?php echo $completed; ?></h2>
            <p>Completed</p>
        </div>

        <div class="stat-card">
            <h2><?php echo ($total_units - $completed); ?></h2>
            <p>Remaining</p>
        </div>

        <div class="stat-card">
            <h2><?php echo $total_units; ?></h2>
            <p>Total Units</p>
        </div>

    </div>

    <div class="timeline">

        <h3>Clearance Timeline</h3>

        <ul>
            <li class="<?php echo ($completed >= 1) ? 'done' : ''; ?>">Library Clearance</li>
            <li class="<?php echo ($completed >= 2) ? 'done' : ''; ?>">Hostel Clearance</li>
            <li class="<?php echo ($completed >= 3) ? 'done' : ''; ?>">Senate Clearance</li>
            <li class="<?php echo ($completed >= 4) ? 'done' : ''; ?>">Department Clearance</li>
            <li class="<?php echo ($completed >= 5) ? 'done' : ''; ?>">DSA Clearance</li>
        </ul>

    </div>

    <div class="form-card">

        <h3>Recent Notifications</h3>

        <?php if(mysqli_num_rows($notif) > 0){ ?>
            
            <?php while($n = mysqli_fetch_assoc($notif)){ ?>

                <div style="padding:12px; margin-bottom:10px; background:#f5f5f5; border-left:4px solid #6A2B76; border-radius:6px;">
                    <p style="margin:0;"><?= htmlspecialchars($n['message']) ?></p>
                    <small style="color:gray;"><?= $n['created_at'] ?></small>
                </div>

            <?php } ?>

        <?php } else { ?>

            <p>No notifications yet.</p>

        <?php } ?>

    </div>

<?php } ?>

</div>

<?php include("../includes/layout_end.php"); ?>