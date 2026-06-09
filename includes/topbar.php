<?php

$notif_count = 0;

if(isset($_SESSION['user_id']) && $_SESSION['role'] == "student"){

    $student_id = $_SESSION['user_id'];

    $notif_query = mysqli_query($conn, "
        SELECT * FROM notifications
        WHERE student_id='$student_id'
        AND is_read='0'
    ");

    $notif_count = mysqli_num_rows($notif_query);
}
?>

<div class="topbar">

    <div class="topbar-left">
        <img src="../assets/images/logo.png" class="topbar-logo">
        <span>OAU Clearance System</span>
    </div>
    
    <div class="welcome">
        <h2>Online Clearance Management System</h2>
    </div>

    <div class="top-icons" style="display:flex; align-items:center; gap:18px;">

        <!-- NOTIFICATION (STUDENT ONLY) -->
        <?php if($_SESSION['role'] == "student"){ ?>
        <div class="notif-bell">
            <a href="../student/notifications.php" style="color:white; text-decoration:none;">
                🔔
                <span class="notif-count"><?= $notif_count ?></span>
            </a>
        </div>
        <?php } ?>

        <!-- PROFILE + LINKS (STUDENT ONLY) -->
        <?php if($_SESSION['role'] == "student"){ ?>

            <div class="profile-icon">
                <i class="fa fa-user-circle" style="color:white; font-size:22px;"></i>
            </div>

            <a href="../student/profile.php" style="color:white; text-decoration:none;">Profile</a>
            <a href="../student/edit_profile.php" style="color:white; text-decoration:none;">Edit</a>
            <a href="../student/change_password.php" style="color:white; text-decoration:none;">Password</a>

        <?php } ?>

        <!-- LOGOUT (ALL ROLES) -->
        <a href="../auth/logout.php" style="color:#ffcccc; text-decoration:none; font-weight:bold;">
            Logout
        </a>

    </div>

</div>