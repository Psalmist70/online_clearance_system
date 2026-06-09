<?php
include("../includes/auth_check.php");
include("../config/database.php");
include("../includes/header.php");
include("../includes/layout_start.php");
?>


        <div class="page-content">

            <div class="form-card">

                <h2>Notifications</h2>

                <?php

                $student_id = $_SESSION['user_id'];
                mysqli_query($conn, "
                UPDATE notifications
                SET is_read='1'
                WHERE student_id='$student_id'
                ");

                $sql = mysqli_query($conn, "
                SELECT * FROM notifications
                WHERE student_id='$student_id'
                ORDER BY id DESC
                ");

                if(mysqli_num_rows($sql) > 0){

                    while($row = mysqli_fetch_assoc($sql)){
                ?>

                    <div style="
                        padding:15px;
                        margin-bottom:15px;
                        border-left:5px solid #241965;
                        background:#f9f9f9;
                        border-radius:8px;
                    ">

                        <p style="margin:0;">
                            <?= htmlspecialchars($row['message']) ?>
                        </p>

                        <small style="color:gray;">
                            <?= $row['created_at'] ?>
                        </small>

                    </div>

                <?php
                    }

                } else {

                    echo "
                    <p style='text-align:center;'>
                        No notifications available.
                    </p>
                    ";

                }
                ?>

            </div>

        </div>

        <?php include("../includes/layout_end.php"); ?>

    </div>

</div>