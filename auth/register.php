<?php include("../config/database.php"); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register • Clearance System</title>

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
                Intelligent institutional workflow platform built to automate
                and simplify academic clearance operations securely.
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
                    <span>Processing Model</span>
                    <small>Sequential Approval Logic</small>
                </div>
            </div>

            <div class="kpi">
                <div>
                    <span>Data Security</span>
                    <small>Encrypted Role-Based Access</small>
                </div>
            </div>

            <div class="kpi">
                <div>
                    <span>System Integrity</span>
                    <small>Real-Time Tracking Enabled</small>
                </div>
            </div>

        </div>

    </div>

    <!-- =========================
         RIGHT PANEL
    ========================== -->
    <div class="auth-right">

        <div class="auth-card register-card">

            <!-- HEADER -->
            <div class="auth-header">

                <h2>Create Account</h2>

                <p>
                    Register to begin your institutional clearance process
                    and access your student dashboard.
                </p>

            </div>

            <!-- FORM -->
            <form method="POST"
                  action="auth_process.php"
                  id="registerForm">

                <!-- FULL NAME -->
                <div class="input-group">

                    <label>Full Name</label>

                    <input type="text"
                           name="full_name"
                           placeholder="Enter your full name"
                           required>

                </div>

                <!-- GRID -->
                <div class="form-grid">

                    <!-- MATRIC -->
                    <div class="input-group">

                        <label>Matric Number</label>

                        <input type="text"
                               name="matric_number"
                               placeholder="CSC/2017/168"
                               required>

                    </div>

                    <!-- SESSION -->
                    <div class="input-group">

                        <label>Session</label>

                        <input type="text"
                               name="session"
                               placeholder="2024/2025"
                               required>

                    </div>

                </div>

                <!-- EMAIL -->
                <div class="input-group">

                    <label>Email Address</label>

                    <input type="email"
                           name="email"
                           placeholder="Enter your email"
                           required>

                </div>

                <!-- PHONE -->
                <div class="input-group">

                    <label>Phone Number</label>

                    <input type="text"
                           name="phone"
                           placeholder="Enter phone number"
                           required>

                </div>

                <!-- GRID -->
                <div class="form-grid">

                    <!-- DEPARTMENT -->
                    <div class="input-group">

                        <label>Department</label>

                        <input type="text"
                               name="department"
                               placeholder="Computer Science"
                               required>

                    </div>

                    <!-- FACULTY -->
                    <div class="input-group">

                        <label>Faculty</label>

                        <input type="text"
                               name="faculty"
                               placeholder="Technology"
                               required>

                    </div>

                </div>

                <!-- PASSWORD -->
                <div class="input-group">

                    <label>Password</label>

                    <input type="password"
                           name="password"
                           placeholder="Create secure password"
                           required>

                    <small class="hint">
                        Password should be secure and confidential.
                    </small>

                </div>

                <!-- TERMS -->
                <div class="auth-options">

                    <label class="remember-wrap">

                        <input type="checkbox" required>

                        <span>
                            I agree to the Terms of Use & Privacy Policy
                        </span>

                    </label>

                </div>

                <!-- HIDDEN -->
                <input type="hidden"
                       name="action"
                       value="register_student">

                <!-- BUTTON -->
                <button type="submit"
                        class="auth-btn"
                        id="registerBtn">

                    <span id="registerText">
                        🚀 Create Account
                    </span>

                </button>

                <!-- LOADER -->
                <div class="loader-mini"
                     id="registerLoader"></div>

            </form>

            <!-- FOOTER -->
            <div class="auth-footer">

                <a href="login.php">
                    Already have an account? Login
                </a>

                <p class="security-note">
                    🔒 Your data is encrypted and securely protected
                </p>

            </div>

        </div>

    </div>

</div>

<script>
document.getElementById("registerForm").addEventListener("submit", function(){

    const btn = document.getElementById("registerBtn");
    const loader = document.getElementById("registerLoader");
    const text = document.getElementById("registerText");

    btn.disabled = true;
    btn.style.opacity = "0.8";

    text.innerText = "Creating Account...";
    loader.style.display = "block";

});
</script>

</body>
</html>