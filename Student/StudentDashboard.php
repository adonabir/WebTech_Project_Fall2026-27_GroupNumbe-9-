<?php
require "../includes/auth.php";
$userId = require_login("student");
?>
<!DOCTYPE html>
<html lang="en-US">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Student Dashboard</title>
        <link rel="stylesheet" href="../Design/Style.css">
        <script src="JS/StudentDashboard.js"></script>
    </head>

    <body class="student">
        <img src="../Images/logo.png" id="logo" alt="AIUB Logo">

        <div class="header">
            <h1>Student Dashboard</h1>
        </div>

        <div class="topnav">
            <a href="../index.php">Home</a>
            <a href="StudentDashboard.php" class="active">Dashboard</a>
            <a href="GpaCalculator.php">GPA Calculator</a>
            <a href="DeadlineTracker.php">Deadlines</a>
            <a href="Opportunity.php">Opportunities</a>
            <a href="<?php echo htmlspecialchars(logout_url()); ?>">Logout</a>
        </div>

        <div class="page">
            <p id="WelcomeText" class="welcome">Welcome, <?php echo htmlspecialchars($userId); ?>. Choose an option below.</p>

            <div class="role-row student">
                <div class="role-badge">G</div>
                <div class="role-info">
                    <h2>GPA &amp; CGPA Calculator</h2>
                    <p>Add this semester's courses and find your new CGPA.</p>
                </div>
                <a href="GpaCalculator.php" class="user-btn">Open</a>
            </div>

            <div class="role-row student">
                <div class="role-badge">D</div>
                <div class="role-info">
                    <h2>Exam &amp; Deadline Tracker</h2>
                    <p>Save quizzes, assignments, midterms and finals with a reminder.</p>
                </div>
                <a href="DeadlineTracker.php" class="user-btn">Open</a>
            </div>

            <div class="role-row student">
                <div class="role-badge">O</div>
                <div class="role-info">
                    <h2>Scholarships &amp; Internships</h2>
                    <p>Apply for a scholarship or an internship.</p>
                </div>
                <a href="Opportunity.php" class="user-btn">Open</a>
            </div>
        </div>

        <div class="footer">
            <h5>Created By Tanim</h5>
        </div>
    </body>
</html>
