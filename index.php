<?php include("config/database.php"); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>University Clearance System</title>

    <link rel="stylesheet" href="assets/css/index.css">
</head>

<body>

<!-- =========================
     TOPBAR
========================= -->
<header class="topbar">

    <div class="topbar-left">
        <img src="assets/images/logo.png" alt="Logo">
        <h2>Clearance System</h2>
    </div>

    <div class="topbar-right">
        <a href="auth/login.php" class="nav-btn">Login</a>
        <a href="auth/register.php" class="nav-btn secondary">Register</a>
    </div>

</header>


<!-- =========================
     HERO SECTION
========================= -->
<section class="hero">

    <div class="hero-content">

        <div class="hero-text">

            <span class="tag">
                Intelligent Academic Workflow Platform
            </span>

            <h1>
                University Clearance <br> Management System
            </h1>

            <p>
                A secure and automated digital ecosystem designed to simplify
                student clearance workflows across departments, improve transparency,
                and accelerate institutional approval processes.
            </p>

            <div class="hero-actions">
                <a href="auth/login.php" class="btn">Login</a>
                <a href="auth/register.php" class="btn btn-outline">
                    Get Started
                </a>
            </div>

        </div>

        <div class="hero-card">

            <img src="assets/images/logo.png" alt="Logo">

            <div class="hero-mini-grid">

                <div class="mini-card">
                    <h3>Secure</h3>
                    <p>Encrypted Authentication</p>
                </div>

                <div class="mini-card">
                    <h3>Fast</h3>
                    <p>Real-Time Workflow Engine</p>
                </div>

                <div class="mini-card">
                    <h3>Smart</h3>
                    <p>Sequential Approval Logic</p>
                </div>

                <div class="mini-card">
                    <h3>Digital</h3>
                    <p>Paperless Clearance Tracking</p>
                </div>

            </div>

        </div>

    </div>

</section>


<!-- =========================
     ABOUT SECTION
========================= -->
<section class="section white">

    <div class="section-header">
        <span>About The Institution</span>
        <h2>Obafemi Awolowo University</h2>
    </div>

    <div class="about-grid">

        <div class="about-card">
            <h3>Institutional Excellence</h3>

            <p>
                Obafemi Awolowo University is one of Nigeria’s leading academic
                institutions committed to innovation, research, and digital transformation.
            </p>
        </div>

        <div class="about-card gradient-card">
            <h3>Digital Clearance Innovation</h3>

            <p>
                This system modernizes the clearance lifecycle through intelligent
                automation, real-time monitoring, and centralized institutional workflow management.
            </p>
        </div>

    </div>

</section>


<!-- =========================
     OBJECTIVES
========================= -->
<section class="section soft">

    <div class="section-header">
        <span>Core Objectives</span>
        <h2>Project Goals</h2>
    </div>

    <div class="objective-grid">

        <div class="objective-card">
            Automate student clearance workflows
        </div>

        <div class="objective-card">
            Eliminate manual bottlenecks
        </div>

        <div class="objective-card">
            Improve transparency & accountability
        </div>

        <div class="objective-card">
            Enable real-time departmental tracking
        </div>

    </div>

</section>


<!-- =========================
     KPI SECTION
========================= -->
<section class="section white">

    <div class="section-header">
        <span>System Intelligence</span>
        <h2>Platform KPIs</h2>
    </div>

    <div class="kpi-grid">

        <div class="kpi-card">
            <h3>Clearance Engine</h3>
            <p>Multi-Stage Workflow System</p>
        </div>

        <div class="kpi-card">
            <h3>Processing Mode</h3>
            <p>Sequential Approval Logic</p>
        </div>

        <div class="kpi-card">
            <h3>System Security</h3>
            <p>Encrypted Authentication Layer</p>
        </div>

        <div class="kpi-card">
            <h3>Data Integrity</h3>
            <p>Role-Based Access Control</p>
        </div>

    </div>

</section>


<!-- =========================
     TIMELINE
========================= -->
<section class="timeline-section">

    <div class="section-header center white-text">
        <span>Clearance Workflow</span>
        <h2>Process Timeline</h2>
    </div>

    <div class="timeline">

        <div class="timeline-item">
            Fee Verification
        </div>

        <div class="timeline-item">
            Department Approval
        </div>

        <div class="timeline-item">
            Library Clearance
        </div>

        <div class="timeline-item">
            Hostel Verification
        </div>

        <div class="timeline-item">
            Senate Approval
        </div>

        <div class="timeline-item">
            Certificate Issuance
        </div>

    </div>

</section>


<!-- =========================
     STATUS MATRIX
========================= -->
<section class="section white">

    <div class="section-header">
        <span>Departmental Tracking</span>
        <h2>Real-Time Status Matrix</h2>
    </div>

    <div class="matrix-grid">

        <div class="matrix-card approved">
            <h3>Library</h3>
            <span class="badge green">Approved</span>
            <p>Cleared successfully</p>
        </div>

        <div class="matrix-card pending">
            <h3>Department</h3>
            <span class="badge yellow">Pending</span>
            <p>Awaiting officer review</p>
        </div>

        <div class="matrix-card rejected">
            <h3>Faculty Office</h3>
            <span class="badge red">Rejected</span>
            <p>Incorrect document uploaded</p>
        </div>

        <div class="matrix-card locked">
            <h3>Senate</h3>
            <span class="badge gray">Locked</span>
            <p>Previous stage incomplete</p>
        </div>

    </div>

</section>


<!-- =========================
     NOTICE BOARD
========================= -->
<section class="section soft">

    <div class="section-header">
        <span>Updates & Notifications</span>
        <h2>Dynamic Notice Board</h2>
    </div>

    <div class="notice-board">

        <div class="notice-card">
            <h3>📌 Clearance Deadline</h3>
            <p>Submission closes on July 30th</p>
        </div>

        <div class="notice-card">
            <h3>📌 Required Uploads</h3>
            <p>Ensure all institutional documents are uploaded correctly.</p>
        </div>

        <div class="notice-card">
            <h3>📌 Sequential Workflow</h3>
            <p>Departments unlock automatically after approval completion.</p>
        </div>

    </div>

</section>


<!-- =========================
     FOOTER
========================= -->
<footer class="footer">

    <div class="footer-content">

        <img src="assets/images/logo.png" alt="Logo">

        <h3>University Clearance System</h3>

        <p>
            Intelligent Institutional Workflow Platform
        </p>

        <small>
            © <?= date('Y') ?> All Rights Reserved
        </small>

    </div>

</footer>

</body>
</html>