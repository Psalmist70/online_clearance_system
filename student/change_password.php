<?php
include("../includes/auth_check.php");
include("../config/database.php");
include("../includes/header.php");
include("../includes/layout_start.php");

$student_id = $_SESSION['user_id'];

$message = "";

if(isset($_POST['change'])){

    $current = $_POST['current_password'];
    $new = $_POST['new_password'];
    $confirm = $_POST['confirm_password'];

    $query = mysqli_query($conn, "
    SELECT password FROM students
    WHERE id='$student_id'
    ");

    $user = mysqli_fetch_assoc($query);

    if(!password_verify($current, $user['password'])){

        $message = "Current password is incorrect.";

    } elseif($new != $confirm){

        $message = "New passwords do not match.";

    } else {

        $hashed = password_hash($new, PASSWORD_DEFAULT);

        mysqli_query($conn, "
        UPDATE students
        SET password='$hashed'
        WHERE id='$student_id'
        ");

        $message = "Password changed successfully.";
    }
}
?>

<style>
.form-card input[type="password"]{
    height:55px;
    font-size:16px;
    padding:12px 15px;
    border-radius:8px;
}
</style>

<div style="
    max-width: 500px;
    margin: 120px auto 40px auto;
    padding: 20px;
">

    <div class="form-card">

        <h2>Change Password</h2>

        <?php if($message != "") { ?>
            <p style="color:#241965; margin-bottom:15px;">
                <?= $message ?>
            </p>
        <?php } ?>

        <form method="POST">

            <label>Current Password</label>
            <input type="password" name="current_password" required>

            <label>New Password</label>
            <input type="password" name="new_password" required>

            <label>Confirm New Password</label>
            <input type="password" name="confirm_password" required>

            <button type="submit" name="change" class="btn">
                Change Password
            </button>

        </form>

    </div>

</div>

<?php include("../includes/layout_end.php"); ?>
