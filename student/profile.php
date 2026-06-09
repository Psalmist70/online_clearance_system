<?php
include("../includes/auth_check.php");
include("../config/database.php");
include("../includes/header.php");
include("../includes/layout_start.php");

$student_id = $_SESSION['user_id'];

$data = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT * FROM students WHERE id='$student_id'
"));
?>

<style>
.page-content{
    display:flex;
    justify-content:center;
    align-items:flex-start;
    padding-top:30px;
}

.profile-card{
    background:#fff;
    padding:35px;
    border-radius:15px;
    box-shadow:0 5px 20px rgba(0,0,0,0.08);
    width:100%;
    max-width:900px;
}

.profile-card h2{
    margin-bottom:30px;
    color:#241965;
}

.profile-item{
    padding:18px 20px;
    border:1px solid #e5e5e5;
    border-radius:10px;
    margin-bottom:18px;
    background:#fafafa;
}

.profile-item b{
    display:block;
    color:#241965;
    margin-bottom:8px;
    font-size:15px;
}

.profile-item span{
    font-size:16px;
    color:#333;
}
</style>

<div class="page-content">

    <div class="profile-card">

        <h2>My Profile</h2>

        <div class="profile-item">
            <b>Full Name</b>
            <span><?= $data['full_name'] ?></span>
        </div>

        <div class="profile-item">
            <b>Matric Number</b>
            <span><?= $data['matric_number'] ?></span>
        </div>

        <div class="profile-item">
            <b>Email</b>
            <span><?= $data['email'] ?></span>
        </div>

        <div class="profile-item">
            <b>Department</b>
            <span><?= $data['department'] ?></span>
        </div>

        <div class="profile-item">
            <b>Faculty</b>
            <span><?= $data['faculty'] ?></span>
        </div>

    </div>

</div>

<?php include("../includes/layout_end.php"); ?>
