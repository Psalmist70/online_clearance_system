<?php
include("../includes/auth_check.php");
include("../config/database.php");
include("../includes/header.php");
include("../includes/layout_start.php");

$result = mysqli_query($conn, "SELECT * FROM departments");
?>

<h2>Departments</h2>

<?php while($row = mysqli_fetch_assoc($result)) { ?>

    <p><?php echo $row['department_name']; ?></p>

<?php } include("../includes/layout_end.php"); ?>