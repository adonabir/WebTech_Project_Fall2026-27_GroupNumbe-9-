<?php
require "../includes/auth.php";
$userId = require_login("admin");
// Server-side validation of this page (runs when the form is submitted)
require "../includes/validation.php";

$message = "";
$ok = false;

$CourseCode = $CourseTitle = $Credits = $Department = $action = $ConfirmBox = "";
$CourseCodeError = $CourseTitleError = $CreditsError = $DepartmentError = $ActionError = $ConfirmBoxError = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $CourseCode  = strtoupper(test_input($_POST["CourseCode"] ?? ""));
    $CourseTitle = test_input($_POST["CourseTitle"] ?? "");
    $Credits     = test_input($_POST["Credits"] ?? "");
    $Department  = test_input($_POST["Department"] ?? "");
    $action      = test_input($_POST["action"] ?? "");
    $ConfirmBox  = test_input($_POST["ConfirmBox"] ?? "");

    $CourseCodeError  = check_pattern($CourseCode, "/^[A-Z]{3} ?[0-9]{3,4}$/", "Course Code");
    $CourseTitleError = check_length($CourseTitle, "Course title", 5, 50);
    $CreditsError     = check_number($Credits, "Credits", 1, 6);
    $DepartmentError  = check_choice($Department, ["CSE", "EEE", "BBA", "English", "Mathematics"], "Department");
    $ActionError      = check_choice($action, ["Add", "Update", "Delete"], "Action");
    $ConfirmBoxError  = check_checkbox($ConfirmBox, "Please tick the confirmation box");

    $ok = !$CourseCodeError && !$CourseTitleError && !$CreditsError && !$DepartmentError && !$ActionError && !$ConfirmBoxError;
    if ($ok) {
        $message = htmlspecialchars("Course $CourseCode: $action completed successfully!");
    }
}
?>
<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Courses</title>
    <link rel="stylesheet" href="../Design/AdminStyle.css">
    <script src="../JS/Common.js"></script>
    <script src="JS/AdminCommon.js"></script>
    <script src="JS/ManageCourses.js"></script>
</head>
<body>
    <div class="header">
        <img src="../Images/logo.png" alt="University Logo" class="logo" onerror="this.style.display='none'">
        <h1>Manage Courses</h1>
    </div>
    <div class="topnav">
        <a href="../index.php">Home</a>
        <a href="AdminDashboard.php">Dashboard</a>
        <a href="CreateFaculty.php">Faculty</a>
        <a href="AssignRole.php">Roles</a>
        <a href="ManageUsers.php">Users</a>
        <a href="ApproveResource.php">Approve</a>
        <a href="ManageResources.php">Resources</a>
        <a href="ManageContent.php">Content</a>
        <a href="ManageCourses.php" class="active">Courses</a>
        <a href="ManageCategory.php">Categories</a>
        <a href="<?php echo htmlspecialchars(logout_url()); ?>">Logout</a>
    </div>
    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" onsubmit="return validateManageCourses()" onreset="clearAllErrors()" novalidate>
        <fieldset>
            <legend>Course Details</legend>
            <table>
                <tr>
                    <td><label for="CourseCode">Course Code:</label></td>
                    <td><input type="text" id="CourseCode" placeholder="e.g. CSC 3215" name="CourseCode" value="<?php echo htmlspecialchars($CourseCode); ?>">
                        <p class="error" id="CourseCodeError"><?php echo htmlspecialchars($CourseCodeError); ?></p></td>
                </tr>
                <tr>
                    <td><label for="CourseTitle">Course Title:</label></td>
                    <td><input type="text" id="CourseTitle" placeholder="enter course title" name="CourseTitle" value="<?php echo htmlspecialchars($CourseTitle); ?>">
                        <p class="error" id="CourseTitleError"><?php echo htmlspecialchars($CourseTitleError); ?></p></td>
                </tr>
                <tr>
                    <td><label for="Credits">Credits:</label></td>
                    <td><input type="number" id="Credits" placeholder="1 - 6" name="Credits" value="<?php echo htmlspecialchars($Credits); ?>">
                        <p class="error" id="CreditsError"><?php echo htmlspecialchars($CreditsError); ?></p></td>
                </tr>
                <tr>
                    <td><label for="Department">Department:</label></td>
                    <td><select id="Department" name="Department"><option value="">-- Select --</option><option <?php if ($Department === "CSE") echo "selected"; ?>>CSE</option><option <?php if ($Department === "EEE") echo "selected"; ?>>EEE</option><option <?php if ($Department === "BBA") echo "selected"; ?>>BBA</option><option <?php if ($Department === "English") echo "selected"; ?>>English</option><option <?php if ($Department === "Mathematics") echo "selected"; ?>>Mathematics</option></select>
                        <p class="error" id="DepartmentError"><?php echo htmlspecialchars($DepartmentError); ?></p></td>
                </tr>
                <tr>
                    <td>Action:</td>
                    <td><label class="choice"><input type="radio" name="action" value="Add" <?php if ($action === "Add") echo "checked"; ?>> Add</label><label class="choice"><input type="radio" name="action" value="Update" <?php if ($action === "Update") echo "checked"; ?>> Update</label><label class="choice"><input type="radio" name="action" value="Delete" <?php if ($action === "Delete") echo "checked"; ?>> Delete</label>
                        <p class="error" id="ActionError"><?php echo htmlspecialchars($ActionError); ?></p></td>
                </tr>
            </table>
        </fieldset>
        <fieldset>
            <legend>Confirm</legend>
            <table>
                <tr>
                    <td></td>
                    <td><label class="choice"><input type="checkbox" id="ConfirmBox" name="ConfirmBox" <?php if ($ConfirmBox !== "") echo "checked"; ?>> please confirm</label>
                        <p class="error" id="ConfirmBoxError"><?php echo htmlspecialchars($ConfirmBoxError); ?></p></td>
                </tr>
            </table>
        </fieldset>
        <div class="form-actions">
            <?php if ($message !== "") { ?>
            <p id="ResultText" class="<?php echo $ok ? "success" : "failed"; ?>"><?php echo $message; ?></p>
            <?php } elseif ($_SERVER["REQUEST_METHOD"] == "POST" && !$ok) { ?>
            <p id="ResultText" class="failed">Please fix the errors marked in red.</p>
            <?php } else { ?>
            <p id="ResultText"></p>
            <?php } ?>
            <input type="submit" class="btn" value="Save Course">
            <input type="reset" class="btn btn-gray" value="Reset" onclick="window.location.href = window.location.pathname; return false;">
        </div>
    </form>
</body>
</html>
