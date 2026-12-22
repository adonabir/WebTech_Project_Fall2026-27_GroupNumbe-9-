<?php
require "../includes/auth.php";
$userId = require_login("student");
// Server-side validation of this page (runs when the form is submitted)
require "../includes/validation.php";

$message = "";
$ok = false;

$eventRules = [
    "Quiz"       => [1, 30],
    "Assignment" => [1, 60],
    "Project"    => [7, 120],
    "Midterm"    => [7, 90],
    "Final"      => [14, 150],
];

$StudentID = $CourseCode = $CourseTitle = $EventType = $EventDate = $EventTime = "";
$Marks = $priority = $Remind = $RemindDays = $Notes = "";
$StudentIDError = $CourseCodeError = $CourseTitleError = $EventTypeError = $EventDateError = "";
$EventTimeError = $MarksError = $PriorityError = $RemindDaysError = $NotesError = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $StudentID   = test_input($_POST["StudentID"] ?? "");
    $CourseCode  = strtoupper(test_input($_POST["CourseCode"] ?? ""));
    $CourseTitle = test_input($_POST["CourseTitle"] ?? "");
    $EventType   = test_input($_POST["EventType"] ?? "");
    $EventDate   = test_input($_POST["EventDate"] ?? "");
    $EventTime   = test_input($_POST["EventTime"] ?? "");
    $Marks       = test_input($_POST["Marks"] ?? "");
    $priority    = test_input($_POST["priority"] ?? "");
    $Remind      = test_input($_POST["Remind"] ?? "");
    $RemindDays  = test_input($_POST["RemindDays"] ?? "");
    $Notes       = test_input($_POST["Notes"] ?? "");

    $StudentIDError   = check_pattern($StudentID, "/^[0-9]{2}-[0-9]{5}-[0-9]$/", "Student ID", "22-12345-1");
    $CourseCodeError  = check_pattern($CourseCode, "/^[A-Z]{3} [0-9]{4}$/", "Course code", "CSC 3215");
    $CourseTitleError = check_length($CourseTitle, "Course title", 3, 50);
    $EventTypeError   = check_choice($EventType, array_keys($eventRules), "Type");

    [$min, $max]    = $eventRules[$EventType] ?? [0, 365];
    $EventDateError = check_date_window($EventDate, "Date", $min, $max);
    $EventTimeError = check_time($EventTime, "Time", "08:00", "23:59");
    $MarksError     = check_decimal($Marks, "Total marks", 1, 100);
    $PriorityError  = check_choice($priority, ["High", "Medium", "Low"], "Priority");

    if ($Remind !== "") {
        $RemindDaysError = check_choice($RemindDays, ["1", "2", "3", "7"], "Reminder days");
        if (!$RemindDaysError && is_date($EventDate) && $RemindDays >= days_from_today($EventDate)) {
            $RemindDaysError = "Only " . days_from_today($EventDate) . " day(s) left, so choose a shorter reminder";
        }
    }
    if ($Notes !== "") {
        $NotesError = check_length($Notes, "Notes", 1, 150);
    }

    $ok = !$StudentIDError && !$CourseCodeError && !$CourseTitleError && !$EventTypeError && !$EventDateError
        && !$EventTimeError && !$MarksError && !$PriorityError && !$RemindDaysError && !$NotesError;

    if ($ok) {
        $message = htmlspecialchars("$EventType of $CourseCode on $EventDate") . " ("
                 . days_from_today($EventDate) . " days from today) passed all validation checks!";
    }
}
?>
<!DOCTYPE html>
<html lang="en-US">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Exam and Deadline Tracker</title>
        <link rel="stylesheet" href="../Design/Style.css">
        <script src="../JS/Common.js"></script>
        <script src="JS/DeadlineTracker.js"></script>
    </head>

    <body class="student">
        <img src="../Images/logo.png" id="logo" alt="AIUB Logo">

        <div class="header">
            <h1>Exam &amp; Deadline Tracker</h1>
        </div>

        <div class="topnav">
            <a href="../index.php">Home</a>
            <a href="StudentLogin.php">Login</a>
            <a href="StudentRegistration.php">Registration</a>
            <a href="StudentDashboard.php">Dashboard</a>
            <a href="GpaCalculator.php">GPA Calculator</a>
            <a href="DeadlineTracker.php" class="active">Deadlines</a>
            <a href="Opportunity.php">Opportunities</a>
        <a href="<?php echo htmlspecialchars(logout_url()); ?>">Logout</a>
        </div>

        <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" onsubmit="return validateDeadlineForm()" onreset="resetDeadlineForm()" novalidate>

            <fieldset>
                <legend>Course</legend>
                <table>
                    <tr>
                        <td><label for="StudentID">Student ID:</label></td>
                        <td><input type="text" id="StudentID" placeholder="e.g. 22-12345-1" name="StudentID" value="<?php echo htmlspecialchars($StudentID); ?>">
                            <p class="error" id="StudentIDError"><?php echo htmlspecialchars($StudentIDError); ?></p></td>
                    </tr>
                    <tr>
                        <td><label for="CourseCode">Course Code:</label></td>
                        <td><input type="text" id="CourseCode" placeholder="e.g. CSC 3215" name="CourseCode" value="<?php echo htmlspecialchars($CourseCode); ?>">
                            <p class="error" id="CourseCodeError"><?php echo htmlspecialchars($CourseCodeError); ?></p></td>
                    </tr>
                    <tr>
                        <td><label for="CourseTitle">Course Title:</label></td>
                        <td><input type="text" id="CourseTitle" placeholder="e.g. Web Technologies" name="CourseTitle" value="<?php echo htmlspecialchars($CourseTitle); ?>">
                            <p class="error" id="CourseTitleError"><?php echo htmlspecialchars($CourseTitleError); ?></p></td>
                    </tr>
                </table>
            </fieldset>

            <fieldset>
                <legend>Exam / Deadline</legend>
                <table>
                    <tr>
                        <td><label for="EventType">Type:</label></td>
                        <td>
                            <!-- onchange writes the allowed date range under the date field -->
                            <select id="EventType" onchange="showDateHint()" name="EventType">
                                <option value="">-- Select Type --</option>
                                <option value="Quiz" <?php if ($EventType === "Quiz") echo "selected"; ?>>Quiz</option>
                                <option value="Assignment" <?php if ($EventType === "Assignment") echo "selected"; ?>>Assignment</option>
                                <option value="Project" <?php if ($EventType === "Project") echo "selected"; ?>>Project</option>
                                <option value="Midterm" <?php if ($EventType === "Midterm") echo "selected"; ?>>Midterm</option>
                                <option value="Final" <?php if ($EventType === "Final") echo "selected"; ?>>Final</option>
                            </select>
                            <p class="error" id="EventTypeError"><?php echo htmlspecialchars($EventTypeError); ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td><label for="EventDate">Date:</label></td>
                        <td><input type="date" id="EventDate" name="EventDate" value="<?php echo htmlspecialchars($EventDate); ?>">
                            <p class="hint" id="DateHint">Select the type first to see the allowed dates</p>
                            <p class="error" id="EventDateError"><?php echo htmlspecialchars($EventDateError); ?></p></td>
                    </tr>
                    <tr>
                        <td><label for="EventTime">Time:</label></td>
                        <td><input type="time" id="EventTime" name="EventTime" value="<?php echo htmlspecialchars($EventTime); ?>">
                            <p class="hint">Between 08:00 and 23:59</p>
                            <p class="error" id="EventTimeError"><?php echo htmlspecialchars($EventTimeError); ?></p></td>
                    </tr>
                    <tr>
                        <td><label for="Marks">Total Marks:</label></td>
                        <td><input type="text" id="Marks" placeholder="e.g. 20 or 7.5" name="Marks" value="<?php echo htmlspecialchars($Marks); ?>">
                            <p class="error" id="MarksError"><?php echo htmlspecialchars($MarksError); ?></p></td>
                    </tr>
                    <tr>
                        <td><label>Priority:</label></td>
                        <td>
                            <label class="choice"><input type="radio" name="priority" value="High" <?php if ($priority === "High") echo "checked"; ?>> High</label>
                            <label class="choice"><input type="radio" name="priority" value="Medium" <?php if ($priority === "Medium") echo "checked"; ?>> Medium</label>
                            <label class="choice"><input type="radio" name="priority" value="Low" <?php if ($priority === "Low") echo "checked"; ?>> Low</label>
                            <p class="error" id="PriorityError"><?php echo htmlspecialchars($PriorityError); ?></p>
                        </td>
                    </tr>
                </table>
            </fieldset>

            <fieldset>
                <legend>Reminder and Notes</legend>
                <table>
                    <tr>
                        <td></td>
                        <td><label class="choice"><input type="checkbox" id="Remind" onclick="toggleReminder()" name="Remind" <?php if ($Remind !== "") echo "checked"; ?>> Remind me before it starts</label></td>
                    </tr>
                    <tr id="ReminderRow" style="display: <?php echo $Remind !== "" ? "table-row" : "none"; ?>;">
                        <td><label for="RemindDays">Remind Me Before:</label></td>
                        <td>
                            <select id="RemindDays" name="RemindDays">
                                <option value="">-- Select Days --</option>
                                <option value="1" <?php if ($RemindDays === "1") echo "selected"; ?>>1 day</option>
                                <option value="2" <?php if ($RemindDays === "2") echo "selected"; ?>>2 days</option>
                                <option value="3" <?php if ($RemindDays === "3") echo "selected"; ?>>3 days</option>
                                <option value="7" <?php if ($RemindDays === "7") echo "selected"; ?>>7 days</option>
                            </select>
                            <p class="error" id="RemindDaysError"><?php echo htmlspecialchars($RemindDaysError); ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td><label for="Notes">Notes (optional):</label></td>
                        <td><textarea id="Notes" placeholder="Chapters, room number, anything to remember"
                                      oninput="showCharCount('Notes', 'NotesCount', 150)" name="Notes"><?php echo htmlspecialchars($Notes); ?></textarea>
                            <p class="hint" id="NotesCount">0 / 150 characters</p>
                            <p class="error" id="NotesError"><?php echo htmlspecialchars($NotesError); ?></p></td>
                    </tr>
                </table>
            </fieldset>

            <?php if ($message !== "") { ?>
            <p id="ResultText" class="<?php echo $ok ? "success" : "failed"; ?>"><?php echo $message; ?></p>
            <?php } elseif ($_SERVER["REQUEST_METHOD"] == "POST" && !$ok) { ?>
            <p id="ResultText" class="failed">Please fix the errors marked in red.</p>
            <?php } else { ?>
            <p id="ResultText"></p>
            <?php } ?>

            <input type="submit" id="submit" value="Save Deadline">
            <input type="reset" id="reset" value="Reset" onclick="window.location.href = window.location.pathname; return false;">
        </form>

        <div class="footer">
            <h5>Created By Tanim</h5>
        </div>
    </body>
</html>
