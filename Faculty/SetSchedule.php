<?php
require "../includes/auth.php";
$userId = require_login("faculty");
// Server-side validation of this page (runs when the form is submitted)
require "../includes/validation.php";

$message = "";
$ok = false;

$RoomNo = $Day = $StartTime = $EndTime = "";
$RoomError = $DayError = $StartError = $EndError = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $RoomNo    = strtoupper(test_input($_POST["RoomNo"] ?? ""));
    $Day       = test_input($_POST["Day"] ?? "");
    $StartTime = test_input($_POST["StartTime"] ?? "");
    $EndTime   = test_input($_POST["EndTime"] ?? "");

    $RoomError  = check_pattern($RoomNo, "/^R-[0-9]{3}$/", "Office Room No");
    $DayError   = check_choice($Day, ["Saturday", "Sunday", "Monday", "Tuesday", "Wednesday", "Thursday"], "Day");
    $StartError = check_time($StartTime, "Start time", "08:00", "20:00");
    $EndError   = check_time($EndTime, "End time", "09:00", "21:00");
    if (!$StartError && !$EndError && $EndTime <= $StartTime) {
        $EndError = "End time must be after the start time";
    }

    $ok = !$RoomError && !$DayError && !$StartError && !$EndError;
    if ($ok) {
        $message = "Consultation schedule for " . htmlspecialchars($Day) . " saved successfully!";
    }
}
?>
<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Set Schedule</title>
    <link rel="stylesheet" href="../Design/FacultyStyle.css">
    <script src="../JS/Common.js"></script>
    <script src="JS/SetSchedule.js"></script>
</head>
<body>
    <div class="header">
        <h1>Set Consultation Schedule</h1>
    </div>
    <div class="topnav">
        <a href="../index.php">Home</a>
        <a href="FacultyLogin.php">Login</a>
        <a href="FacultyRegistration.php">Registration</a>
        <a href="PostAssignment.php">Assignment</a>
        <a href="SetSchedule.php" class="active">Schedule</a>
        <a href="LeaveApplication.php">Leave</a>
        <a href="GradeSubmission.php">Grades</a>
        <a href="<?php echo htmlspecialchars(logout_url()); ?>">Logout</a>
    </div>
    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" onsubmit="return validateScheduleForm()" onreset="clearAllErrors()" novalidate>
        <fieldset>
            <legend>Consultation Hours</legend>
            <table>
                <tr>
                    <td><label for="RoomNo">Office Room No:</label></td>
                    <td><input type="text" id="RoomNo" placeholder="e.g. R-402" name="RoomNo" value="<?php echo htmlspecialchars($RoomNo); ?>">
                        <p class="error" id="RoomError"><?php echo htmlspecialchars($RoomError); ?></p></td>
                </tr>
                <tr>
                    <td><label for="Day">Day:</label></td>
                    <td>
                        <select id="Day" name="Day">
                            <option value="">-- Select Day --</option>
                            <option value="Saturday" <?php if ($Day === "Saturday") echo "selected"; ?>>Saturday</option>
                            <option value="Sunday" <?php if ($Day === "Sunday") echo "selected"; ?>>Sunday</option>
                            <option value="Monday" <?php if ($Day === "Monday") echo "selected"; ?>>Monday</option>
                            <option value="Tuesday" <?php if ($Day === "Tuesday") echo "selected"; ?>>Tuesday</option>
                            <option value="Wednesday" <?php if ($Day === "Wednesday") echo "selected"; ?>>Wednesday</option>
                            <option value="Thursday" <?php if ($Day === "Thursday") echo "selected"; ?>>Thursday</option>
                        </select>
                        <p class="error" id="DayError"><?php echo htmlspecialchars($DayError); ?></p>
                    </td>
                </tr>
                <tr>
                    <td><label for="StartTime">Start Time:</label></td>
                    <td><input type="time" id="StartTime" name="StartTime" value="<?php echo htmlspecialchars($StartTime); ?>">
                        <p class="error" id="StartError"><?php echo htmlspecialchars($StartError); ?></p></td>
                </tr>
                <tr>
                    <td><label for="EndTime">End Time:</label></td>
                    <td><input type="time" id="EndTime" name="EndTime" value="<?php echo htmlspecialchars($EndTime); ?>">
                        <p class="error" id="EndError"><?php echo htmlspecialchars($EndError); ?></p></td>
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
            <input type="submit" id="submit" value="Save Schedule">
            <input type="reset" id="reset" value="Reset" onclick="window.location.href = window.location.pathname; return false;">
        </div>
    </form>
    <div class="footer">
        <h5>Faculty Portal Module</h5>
    </div>
</body>
</html>
