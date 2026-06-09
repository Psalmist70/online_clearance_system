<?php
include("../includes/auth_check.php");
include("../config/database.php");
include("../includes/header.php");
include("../includes/layout_start.php");


$result = mysqli_query($conn, "SELECT * FROM officers");
?>

<h2>Manage Officers</h2>

<a href="add_officer.php">Add Officer</a>

<hr>

<?php while($row = mysqli_fetch_assoc($result)) { ?>

    <p>
        <?php echo $row['full_name']; ?>
        -
        <?php echo $row['role']; ?>
    </p>

<?php } include("../includes/layout_end.php"); ?>