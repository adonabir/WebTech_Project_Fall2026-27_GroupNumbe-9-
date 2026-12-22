<?php
require "../includes/auth.php";
$userId = require_login("admin");
?>
<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../Design/AdminStyle.css">
    <script src="../JS/Common.js"></script>
    <script src="JS/AdminCommon.js"></script>
    <script src="JS/AdminDashboard.js"></script>
</head>
<body>
    <div class="header">
        <img src="../Images/logo.png" alt="University Logo" class="logo" onerror="this.style.display='none'">
        <h1>Admin Dashboard</h1>
    </div>
    <div class="topnav">
        <a href="../index.php">Home</a>
        <a href="AdminDashboard.php" class="active">Dashboard</a>
        <a href="CreateFaculty.php">Faculty</a>
        <a href="AssignRole.php">Roles</a>
        <a href="ManageUsers.php">Users</a>
        <a href="ApproveResource.php">Approve</a>
        <a href="ManageResources.php">Resources</a>
        <a href="ManageContent.php">Content</a>
        <a href="ManageCourses.php">Courses</a>
        <a href="ManageCategory.php">Categories</a>
        <a href="<?php echo htmlspecialchars(logout_url()); ?>">Logout</a>
    </div>
    <form>
        <fieldset>
            <legend>Welcome</legend>
            <p id="WelcomeText">Welcome, Administrator <?php echo htmlspecialchars($userId); ?>. Choose an option below.</p>
        </fieldset>
        <fieldset>
            <legend>User Management</legend>
            <div class="menu">
                <a href="CreateFaculty.php" class="btn">Create Faculty Account</a>
                <a href="AssignRole.php" class="btn">Assign / Change Roles</a>
                <a href="ManageUsers.php" class="btn">Suspend / Deactivate Accounts</a>
            </div>
        </fieldset>
        <fieldset>
            <legend>Resources and Content</legend>
            <div class="menu">
                <a href="ApproveResource.php" class="btn">Approve / Reject Resources</a>
                <a href="ManageResources.php" class="btn">Manage Academic Resources</a>
                <a href="ManageContent.php" class="btn">Manage All Content</a>
            </div>
        </fieldset>
        <fieldset>
            <legend>Academic Setup</legend>
            <div class="menu">
                <a href="ManageCourses.php" class="btn">Manage Courses</a>
                <a href="ManageCategory.php" class="btn">Manage Categories</a>
            </div>
        </fieldset>
        <fieldset>
            <legend>Faculty Dashboard</legend>
            <div class="menu">
                <a href="../Faculty/FacultyLogin.php" class="btn btn-gray">Faculty Login</a>
                <a href="../Faculty/PostAssignment.php" class="btn btn-gray">Assignment</a>
                <a href="../Faculty/SetSchedule.php" class="btn btn-gray">Schedule</a>
                <a href="../Faculty/LeaveApplication.php" class="btn btn-gray">Leave</a>
                <a href="../Faculty/GradeSubmission.php" class="btn btn-gray">Grades</a>
            </div>
        </fieldset>
        <fieldset>
            <legend>Student Dashboard</legend>
            <div class="menu">
                <a href="../Student/GpaCalculator.php" class="btn btn-gray">GPA Calculator</a>
                <a href="../Student/DeadlineTracker.php" class="btn btn-gray">Deadlines</a>
                <a href="../Student/Opportunity.php" class="btn btn-gray">Opportunities</a>
            </div>
        </fieldset>
        <p><a href="<?php echo htmlspecialchars(logout_url()); ?>" class="btn">Logout</a></p>
    </form>
</body>
</html>
