<?php
include("../includes/auth_check.php");
include("../config/database.php");
include("../includes/header.php");
include("../includes/layout_start.php");

$student_id = $_SESSION['user_id'];

$message = "";

if(isset($_POST['update'])){

    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $matric = $_POST['matric_number'];

    $sql = "
    UPDATE students 
    SET full_name='$full_name',
        email='$email',
        matric_number='$matric'
    WHERE id='$student_id'
    ";

    if(mysqli_query($conn, $sql)){
        $message = "Profile updated successfully.";
    } else {
        $message = "Update failed.";
    }
}

$query = mysqli_query($conn, "
SELECT * FROM students WHERE id='$student_id'
");

$user = mysqli_fetch_assoc($query);
?>


<div style="
    max-width: 500px;
    margin: 120px auto 40px auto;
    padding: 20px;
">
    <div class="form-card">

        <h2>Edit Profile</h2>

        <?php if($message != ""){ ?>
            <p style="color:green; margin-bottom:15px;">
                <?= $message ?>
            </p>
        <?php } ?>

        <form method="POST">

            <label>Full Name</label>
            <input type="text" name="full_name" value="<?= $user['full_name'] ?>" required>

            <label>Email</label>
            <input type="email" name="email" value="<?= $user['email'] ?>" required>

            <label>Matric Number</label>
            <input type="text" name="matric_number" value="<?= $user['matric_number'] ?>" required>

            <button type="submit" name="update" class="btn">
                Update Profile
            </button>

        </form>

    </div>
</div>

<?php include("../includes/layout_end.php"); ?>