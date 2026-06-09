<div class="sidebar">

    <div class="sidebar-logo">
        <img src="../assets/images/logo.png" alt="Logo">
        <h3>Clearance System</h3>
    </div>

    <ul>

        <?php if($_SESSION['role'] == 'student'){ ?>

            <li>
                <a href="dashboard.php">
                    <i class="fa fa-home"></i>
                    Dashboard
                </a>
            </li>

            <li>
                <a href="units.php">
                    <i class="fa fa-layer-group"></i>
                    Clearance Units
                </a>
            </li>

            <li>
                <a href="notifications.php">
                    <i class="fa fa-bell"></i>
                    Notifications
                </a>
            </li>

            <li>
                <a href="certificate.php">
                    <i class="fa fa-certificate"></i>
                    Certificate
                </a>
            </li>

        <?php } ?>

        <?php if($_SESSION['role'] == 'admin' || $_SESSION['role'] == 'officer'){ ?>

            <li>
                <a href="dashboard.php">
                    <i class="fa fa-home"></i>
                    Dashboard
                </a>
            </li>

        <?php } ?>

        <li>
            <a href="../auth/logout.php">
                <i class="fa fa-sign-out-alt"></i>
                Logout
            </a>
        </li>

    </ul>
</div>