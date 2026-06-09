<?php include("../config/database.php"); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login • Clearance System</title>

    <link rel="stylesheet" href="../assets/css/auth.css">
</head>

<body>

<div class="auth-wrapper">

    <!-- =========================
         LEFT PANEL
    ========================== -->
    <div class="auth-left">

        <!-- BRAND -->
        <div class="auth-brand">

            <div class="auth-logo">
                <img src="../assets/images/logo.png" alt="Logo">
            </div>

            <h1>University Clearance System</h1>

            <p>
                Intelligent academic workflow automation platform for secure
                and transparent institutional clearance management.
            </p>

        </div>

        <!-- KPI SECTION -->
        <div class="kpi-box">

            <h4>System Intelligence</h4>

            <div class="kpi">
                <div>
                    <span>Clearance Engine</span>
                    <small>Multi-Stage Workflow System</small>
                </div>
            </div>

            <div class="kpi">
                <div>
                    <span>Processing Mode</span>
                    <small>Sequential Approval Logic</small>
                </div>
            </div>

            <div class="kpi">
                <div>
                    <span>System Security</span>
                    <small>Encrypted Authentication Layer</small>
                </div>
            </div>

            <div class="kpi">
                <div>
                    <span>Data Integrity</span>
                    <small>Role-Based Access Control</small>
                </div>
            </div>

        </div>

    </div>

    <!-- =========================
         RIGHT PANEL
    ========================== -->
    <div class="auth-right">

        <div class="auth-card">

            <!-- HEADER -->
            <div class="auth-header">

                <h2>Welcome Back</h2>

                <p>
                    Login to continue your clearance process and access
                    your institutional dashboard.
                </p>

            </div>

            <!-- FORM -->
            <form method="POST"
                  action="auth_process.php"
                  id="loginForm">

                <!-- EMAIL -->
                <div class="input-group">

                    <label>Email Address</label>

                    <input type="email"
                           name="email"
                           placeholder="Enter your email"
                           required>

                </div>

                <!-- PASSWORD -->
                <div class="input-group">

                    <label>Password</label>

                    <input type="password"
                           name="password"
                           placeholder="Enter your password"
                           required>

                </div>

                <!-- ROLE -->
                <div class="input-group">

                    <label>User Role</label>

                    <select name="role" required>

                        <option value="">Select Role</option>
                        <option value="student">Student</option>
                        <option value="officer">Officer</option>
                        <option value="admin">Admin</option>

                    </select>

                </div>

                <!-- OPTIONS -->
                <div class="auth-options">

                    <label class="remember-wrap">

                        <input type="checkbox" name="remember">

                        <span>Remember me</span>

                    </label>

                    <a href="#" class="forgot-link">
                        Forgot Password?
                    </a>

                </div>

                <!-- HIDDEN -->
                <input type="hidden"
                       name="action"
                       value="login_user">

                <!-- ERROR -->
                <?php if(isset($_GET['error'])){ ?>

                    <div class="error-box">
                        Invalid login credentials. Please try again.
                    </div>

                <?php } ?>

                <!-- BUTTON -->
                <button type="submit"
                        class="auth-btn"
                        id="loginBtn">

                    <span id="btnText">🔐 Login</span>

                </button>

                <!-- LOADER -->
                <div class="loader-mini"
                     id="loginLoader"></div>

            </form>

            <!-- FOOT -->
            <div class="auth-footer">

                <a href="register.php">
                    Don’t have an account? Register
                </a>

                <p class="security-note">
                    🔒 Protected by encrypted institutional authentication
                </p>

            </div>

        </div>

    </div>

</div>

<script>
document.getElementById("loginForm").addEventListener("submit", function(){

    const btn = document.getElementById("loginBtn");
    const loader = document.getElementById("loginLoader");
    const btnText = document.getElementById("btnText");

    btn.disabled = true;
    btn.style.opacity = "0.8";

    btnText.innerText = "Logging in...";
    loader.style.display = "block";

});
</script>

</body>
</html>