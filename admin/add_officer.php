<?php
include("../includes/auth_check.php");
include("../config/database.php");
include("../includes/header.php");
include("../includes/layout_start.php");

/*
-----------------------------------
ONLY ADMIN CAN ACCESS
-----------------------------------
*/
if($_SESSION['role'] != "admin"){
    die("Access Denied");
}

if(isset($_POST['submit'])){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $unit_id = $_POST['role']; // IMPORTANT FIX (we map role → unit)

    /*
    DEFAULT PASSWORD (can later be reset system)
    */
    $password = password_hash("123456", PASSWORD_DEFAULT);

    /*
    INSERT OFFICER
    */
    $sql = "INSERT INTO officers
    (full_name, email, password, assigned_unit_id)
    VALUES
    ('$name', '$email', '$password', '$unit_id')";

    mysqli_query($conn, $sql);

    echo "<p style='color:green;'>Officer Added Successfully</p>";
}
?>

<div class="page-content">

    <div class="form-card">

        <h2>Add Officer</h2>

        <form method="POST">

            <input type="text" name="name" placeholder="Full Name" required>

            <input type="email" name="email" placeholder="Email" required>

            <select name="role" required>

                <option value="">Select Unit</option>
                <option value="1">Library Officer</option>
                <option value="2">Hostel Officer</option>
                <option value="3">Senate Officer</option>
                <option value="4">Department Officer</option>
                <option value="5">DSA Officer</option>

            </select>

            <button type="submit" name="submit" class="btn">
                Create Officer
            </button>

        </form>

    </div>

</div>

<?php include("../includes/layout_end.php"); ?>