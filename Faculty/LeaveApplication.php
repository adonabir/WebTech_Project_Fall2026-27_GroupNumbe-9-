<?php
require "../includes/auth.php";
$userId = require_login("faculty");
// Server-side validation of this page (runs when the form is submitted)
require "../includes/validation.php";

$message = "";
$ok = false;

$LeaveType = $FromDate = $ToDate = $Reason = "";
$LeaveTypeError = $FromError = $ToError = $ReasonError = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $LeaveType = test_input($_POST["LeaveType"] ?? "");
    $FromDate  = test_input($_POST["FromDate"] ?? "");
    $ToDate    = test_input($_POST["ToDate"] ?? "");
    $Reason    = test_input($_POST["Reason"] ?? "");

    $LeaveTypeError = check_choice($LeaveType, ["Casual", "Sick", "Annual"], "Leave type");
    $FromError      = check_date_window($FromDate, "From date", 0, 90);
    $ToError        = check_date_window($ToDate, "To date", 0, 120);
    if (!$FromError && !$ToError && $ToDate < $FromDate) {
        $ToError = "To date cannot be before the from date";
    }
    $ReasonError = check_length($Reason, "Reason", 10, 200);

    $ok = !$LeaveTypeError && !$FromError && !$ToError && !$ReasonError;
    if ($ok) {
        $message = htmlspecialchars($LeaveType) . " leave application submitted successfully!";
    }
}
?>
<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Leave Application</title>
    <link rel="stylesheet" href="../Design/FacultyStyle.css">
    <script src="../JS/Common.js"></script>
    <script src="JS/LeaveApplication.js"></script>
</head>
<body>
    <div class="header">
        <h1>Faculty Leave Application</h1>
    </div>
    <div class="topnav">
        <a href="../index.php">Home</a>
        <a href="FacultyLogin.php">Login</a>
        <a href="FacultyRegistration.php">Registration</a>
        <a href="PostAssignment.php">Assignment</a>
        <a href="SetSchedule.php">Schedule</a>
        <a href="LeaveApplication.php" class="active">Leave</a>
        <a href="GradeSubmission.php">Grades</a>
        <a href="<?php echo htmlspecialchars(logout_url()); ?>">Logout</a>
    </div>
    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" onsubmit="return validateLeaveForm()" onreset="clearAllErrors()" novalidate>
        <fieldset>
            <legend>Leave Details</legend>
            <table>
                <tr>
                    <td><label for="LeaveType">Leave Type:</label></td>
                    <td>
                        <select id="LeaveType" name="LeaveType">
                            <option value="">-- Select Type --</option>
                            <option value="Casual" <?php if ($LeaveType === "Casual") echo "selected"; ?>>Casual Leave</option>
                            <option value="Sick" <?php if ($LeaveType === "Sick") echo "selected"; ?>>Sick Leave</option>
                            <option value="Annual" <?php if ($LeaveType === "Annual") echo "selected"; ?>>Annual Leave</option>
                        </select>
                        <p class="error" id="LeaveTypeError"><?php echo htmlspecialchars($LeaveTypeError); ?></p>
                    </td>
                </tr>
                <tr>
                    <td><label for="FromDate">From Date:</label></td>
                    <td><input type="date" id="FromDate" name="FromDate" value="<?php echo htmlspecialchars($FromDate); ?>">
                        <p class="error" id="FromError"><?php echo htmlspecialchars($FromError); ?></p></td>
                </tr>
                <tr>
                    <td><label for="ToDate">To Date:</label></td>
                    <td><input type="date" id="ToDate" name="ToDate" value="<?php echo htmlspecialchars($ToDate); ?>">
                        <p class="error" id="ToError"><?php echo htmlspecialchars($ToError); ?></p></td>
                </tr>
                <tr>
                    <td><label for="Reason">Reason:</label></td>
                    <td><textarea id="Reason" placeholder="State reason for leave" name="Reason"><?php echo htmlspecialchars($Reason); ?></textarea>
                        <p class="error" id="ReasonError"><?php echo htmlspecialchars($ReasonError); ?></p></td>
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
            <input type="submit" id="submit" value="Apply Leave">
            <input type="reset" id="reset" value="Reset" onclick="window.location.href = window.location.pathname; return false;">
        </div>
    </form>
    <div class="footer">
        <h5>Faculty Portal Module</h5>
    </div>
</body>
</html>
