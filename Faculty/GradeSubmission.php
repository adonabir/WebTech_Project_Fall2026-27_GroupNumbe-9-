<?php
require "../includes/auth.php";
$userId = require_login("faculty");
// Server-side validation of this page (runs when the form is submitted)
require "../includes/validation.php";

$message = "";
$ok = false;

$StudentName = $StudentID = $CourseCode = $Score = $assessment = "";
$StudentNameError = $StudentIDError = $CourseCodeError = $ScoreError = $AssessmentError = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $StudentName = test_input($_POST["StudentName"] ?? "");
    $StudentID   = test_input($_POST["StudentID"] ?? "");
    $CourseCode  = strtoupper(test_input($_POST["CourseCode"] ?? ""));
    $Score       = test_input($_POST["Score"] ?? "");
    $assessment  = test_input($_POST["assessment"] ?? "");

    $StudentNameError = check_name($StudentName);
    $StudentIDError   = check_pattern($StudentID, "/^[0-9]{2}-[0-9]{5}-[0-9]$/", "Student ID");
    $CourseCodeError  = check_pattern($CourseCode, "/^[A-Z]{3}[0-9]{3}$/", "Course Code");
    $ScoreError       = check_number($Score, "Score", 0, 100);
    $AssessmentError  = check_choice($assessment, ["Quiz", "Midterm", "Final"], "Assessment type");

    $ok = !$StudentNameError && !$StudentIDError && !$CourseCodeError && !$ScoreError && !$AssessmentError;
    if ($ok) {
        $message = "Grade record for " . htmlspecialchars($StudentName) . " submitted successfully!";
    }
}
?>
<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grade Submission</title>
    <link rel="stylesheet" href="../Design/FacultyStyle.css">
    <script src="../JS/Common.js"></script>
    <script src="JS/GradeSubmission.js"></script>
</head>
<body>
    <div class="header">
        <h1>Student Grade Submission</h1>
    </div>
    <div class="topnav">
        <a href="../index.php">Home</a>
        <a href="FacultyLogin.php">Login</a>
        <a href="FacultyRegistration.php">Registration</a>
        <a href="PostAssignment.php">Assignment</a>
        <a href="SetSchedule.php">Schedule</a>
        <a href="LeaveApplication.php">Leave</a>
        <a href="GradeSubmission.php" class="active">Grades</a>
        <a href="<?php echo htmlspecialchars(logout_url()); ?>">Logout</a>
    </div>
    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" onsubmit="return validateGradeForm()" onreset="clearAllErrors()" novalidate>
        <fieldset>
            <legend>Evaluation Particulars</legend>
            <table>
                <tr>
                    <td><label for="StudentName">Student Name:</label></td>
                    <td><input type="text" id="StudentName" placeholder="Enter student name" name="StudentName" value="<?php echo htmlspecialchars($StudentName); ?>">
                        <p class="error" id="StudentNameError"><?php echo htmlspecialchars($StudentNameError); ?></p></td>
                </tr>
                <tr>
                    <td><label for="StudentID">Student ID:</label></td>
                    <td><input type="text" id="StudentID" placeholder="e.g. 23-50390-1" name="StudentID" value="<?php echo htmlspecialchars($StudentID); ?>">
                        <p class="error" id="StudentIDError"><?php echo htmlspecialchars($StudentIDError); ?></p></td>
                </tr>
                <tr>
                    <td><label for="CourseCode">Course Code:</label></td>
                    <td><input type="text" id="CourseCode" placeholder="e.g. CSE309" name="CourseCode" value="<?php echo htmlspecialchars($CourseCode); ?>">
                        <p class="error" id="CourseCodeError"><?php echo htmlspecialchars($CourseCodeError); ?></p></td>
                </tr>
                <tr>
                    <td><label for="Score">Marks Scored:</label></td>
                    <td><input type="number" id="Score" placeholder="0 - 100" name="Score" value="<?php echo htmlspecialchars($Score); ?>">
                        <p class="error" id="ScoreError"><?php echo htmlspecialchars($ScoreError); ?></p></td>
                </tr>
                <tr>
                    <td><label>Assessment Type:</label></td>
                    <td>
                        <label class="choice"><input type="radio" name="assessment" value="Quiz" <?php if ($assessment === "Quiz") echo "checked"; ?>> Quiz</label>
                        <label class="choice"><input type="radio" name="assessment" value="Midterm" <?php if ($assessment === "Midterm") echo "checked"; ?>> Midterm</label>
                        <label class="choice"><input type="radio" name="assessment" value="Final" <?php if ($assessment === "Final") echo "checked"; ?>> Final Exam</label>
                        <p class="error" id="AssessmentError"><?php echo htmlspecialchars($AssessmentError); ?></p>
                    </td>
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
            <input type="submit" id="submit" value="Submit Grade">
            <input type="reset" id="reset" value="Reset" onclick="window.location.href = window.location.pathname; return false;">
        </div>
    </form>
    <div class="footer">
        <h5>Faculty Portal Module</h5>
    </div>
</body>
</html>
