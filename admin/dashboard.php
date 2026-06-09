<?php
include("../includes/auth_check.php");
include("../config/database.php");
include("../includes/header.php");
include("../includes/layout_start.php");

/*
-----------------------------------
STATS
-----------------------------------
*/
$students = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM students"));
$officers = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM officers"));

$pending = mysqli_num_rows(mysqli_query($conn,
"SELECT * FROM clearance_requests WHERE status='Pending'"));

$approved = mysqli_num_rows(mysqli_query($conn,
"SELECT * FROM clearance_requests WHERE status='Approved'"));

$rejected = mysqli_num_rows(mysqli_query($conn,
"SELECT * FROM clearance_requests WHERE status='Rejected'"));
?>

<div class="page-content">

    <h1>Admin Control Center</h1>

    <!-- STATS CARDS -->
    <div class="cards">

        <div class="card">
            <h3>Students</h3>
            <p><?= $students ?></p>
        </div>

        <div class="card">
            <h3>Officers</h3>
            <p><?= $officers ?></p>
        </div>

        <div class="card">
            <h3>Pending Requests</h3>
            <p><?= $pending ?></p>
        </div>

        <div class="card">
            <h3>Approved</h3>
            <p><?= $approved ?></p>
        </div>

        <div class="card">
            <h3>Rejected</h3>
            <p><?= $rejected ?></p>
        </div>

    </div>

    <!-- QUICK ACTIONS -->
    <div class="form-card">

        <h2>Quick Actions</h2>

        <div class="actions">

            <a href="add_officer.php" class="btn">➕ Add Officer</a>
            <a href="officers.php" class="btn">👮 Manage Officers</a>
            <a href="students.php" class="btn">🎓 View Students</a>
            <a href="requests.php" class="btn">📄 Clearance Requests</a>
            <a href="reports.php" class="btn">📊 Reports</a>

        </div>

    </div>

    <!-- RECENT ACTIVITY -->
    <div class="form-card">

        <h2>Recent Clearance Activity</h2>

        <?php
        $logs = mysqli_query($conn, "
        SELECT cr.*, s.full_name
        FROM clearance_requests cr
        JOIN students s ON s.id = cr.student_id
        ORDER BY cr.id DESC LIMIT 5
        ");

        while($row = mysqli_fetch_assoc($logs)){ ?>
            <p>
                <b><?= $row['full_name'] ?></b>
                - <?= $row['status'] ?>
            </p>
        <?php } ?>

    </div>

</div>

<?php include("../includes/layout_end.php"); ?>