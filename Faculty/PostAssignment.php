<?php
require "../includes/auth.php";
$userId = require_login("faculty");
// Server-side validation of this page (runs when the form is submitted)
require "../includes/validation.php";

$message = "";
$ok = false;

$CourseCode = $AssignmentTitle = $TotalMarks = $Deadline = "";
$CourseCodeError = $TitleError = $MarksError = $DeadlineError = $FileError = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $CourseCode      = strtoupper(test_input($_POST["CourseCode"] ?? ""));
    $AssignmentTitle = test_input($_POST["AssignmentTitle"] ?? "");
    $TotalMarks      = test_input($_POST["TotalMarks"] ?? "");
    $Deadline        = test_input($_POST["Deadline"] ?? "");

    $CourseCodeError = check_pattern($CourseCode, "/^[A-Z]{3}[0-9]{3}$/", "Course Code");
    $TitleError      = check_length($AssignmentTitle, "Assignment title", 5, 50);
    $MarksError      = check_number($TotalMarks, "Total marks", 10, 100);
    $DeadlineError   = check_date_window($Deadline, "Deadline", 1, 60);
    $FileError       = check_file("Attachment", ["pdf"]);

    $ok = !$CourseCodeError && !$TitleError && !$MarksError && !$DeadlineError && !$FileError;
    if ($ok) {
        $message = "Assignment '" . htmlspecialchars($AssignmentTitle) . "' published successfully!";
    }
}
?>
<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Post Assignment</title>
    <link rel="stylesheet" href="../Design/FacultyStyle.css">
    <script src="../JS/Common.js"></script>
    <script src="JS/PostAssignment.js"></script>
</head>
<body>
    <div class="header">
        <h1>Post Course Assignment</h1>
    </div>
    <div class="topnav">
        <a href="../index.php">Home</a>
        <a href="FacultyLogin.php">Login</a>
        <a href="FacultyRegistration.php">Registration</a>
        <a href="PostAssignment.php" class="active">Assignment</a>
        <a href="SetSchedule.php">Schedule</a>
        <a href="LeaveApplication.php">Leave</a>
        <a href="GradeSubmission.php">Grades</a>
        <a href="<?php echo htmlspecialchars(logout_url()); ?>">Logout</a>
    </div>
    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" enctype="multipart/form-data" onsubmit="return validateAssignmentForm()" onreset="clearAllErrors()" novalidate>
        <fieldset>
            <legend>Assignment Details</legend>
            <table>
                <tr>
                    <td><label for="CourseCode">Course Code:</label></td>
                    <td><input type="text" id="CourseCode" placeholder="e.g. CSE309" name="CourseCode" value="<?php echo htmlspecialchars($CourseCode); ?>">
                        <p class="error" id="CourseCodeError"><?php echo htmlspecialchars($CourseCodeError); ?></p></td>
                </tr>
                <tr>
                    <td><label for="AssignmentTitle">Assignment Title:</label></td>
                    <td><input type="text" id="AssignmentTitle" placeholder="Enter title" name="AssignmentTitle" value="<?php echo htmlspecialchars($AssignmentTitle); ?>">
                        <p class="error" id="TitleError"><?php echo htmlspecialchars($TitleError); ?></p></td>
                </tr>
                <tr>
                    <td><label for="TotalMarks">Total Marks:</label></td>
                    <td><input type="number" id="TotalMarks" placeholder="10 - 100" name="TotalMarks" value="<?php echo htmlspecialchars($TotalMarks); ?>">
                        <p class="error" id="MarksError"><?php echo htmlspecialchars($MarksError); ?></p></td>
                </tr>
                <tr>
                    <td><label for="Deadline">Deadline Date:</label></td>
                    <td><input type="date" id="Deadline" name="Deadline" value="<?php echo htmlspecialchars($Deadline); ?>">
                        <p class="error" id="DeadlineError"><?php echo htmlspecialchars($DeadlineError); ?></p></td>
                </tr>
                <tr>
                    <td><label for="Attachment">Syllabus File (PDF):</label></td>
                    <td><input type="file" id="Attachment" name="Attachment">
                        <p class="error" id="FileError"><?php echo htmlspecialchars($FileError); ?></p></td>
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
            <input type="submit" id="submit" value="Post Assignment">
            <input type="reset" id="reset" value="Reset" onclick="window.location.href = window.location.pathname; return false;">
        </div>
    </form>
    <div class="footer">
        <h5>Faculty Portal Module</h5>
    </div>
</body>
</html>
