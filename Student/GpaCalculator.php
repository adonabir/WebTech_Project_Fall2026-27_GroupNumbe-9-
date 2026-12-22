<?php
require "../includes/auth.php";
$userId = require_login("student");
// Server-side validation of this page (runs when the form is submitted)
require "../includes/validation.php";

$message = "";
$ok = false;

$StudentID = $PrevCredits = $PrevCGPA = "";
$StudentIDError = $PrevCreditsError = $PrevCGPAError = $CoursesError = "";

for ($i = 1; $i <= 5; $i++) {
    ${"Credit$i"} = ${"Grade$i"} = ${"CourseError$i"} = "";
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $StudentID   = test_input($_POST["StudentID"] ?? "");
    $PrevCredits = test_input($_POST["PrevCredits"] ?? "");
    $PrevCGPA    = test_input($_POST["PrevCGPA"] ?? "");

    $StudentIDError   = check_pattern($StudentID, "/^[0-9]{2}-[0-9]{5}-[0-9]$/", "Student ID", "22-12345-1");
    $PrevCreditsError = check_number($PrevCredits, "Credits completed", 0, 160);
    $PrevCGPAError    = check_decimal($PrevCGPA, "CGPA", 0, 4);
    if (!$PrevCreditsError && !$PrevCGPAError && $PrevCredits == 0 && $PrevCGPA > 0) {
        $PrevCGPAError = "CGPA must be 0 when no credit is completed";
    }

    $creditList = ["1", "1.5", "2", "3", "4"];
    $gradeList  = ["4.00", "3.75", "3.50", "3.25", "3.00", "2.75", "2.50", "2.25", "0.00"];
    $points = $credits = 0;
    $rowsOk = true;

    for ($i = 1; $i <= 5; $i++) {
        $c = ${"Credit$i"} = test_input($_POST["Credit$i"] ?? "");
        $g = ${"Grade$i"}  = test_input($_POST["Grade$i"] ?? "");

        if ($c === "" && $g === "") {
            continue;   // empty row
        }
        if (!in_array($c, $creditList, true) || !in_array($g, $gradeList, true)) {
            ${"CourseError$i"} = "Select both the credit and the grade of course $i";
            $rowsOk = false;
        } else {
            $points  += $c * $g;
            $credits += $c;
        }
    }

    if ($rowsOk && $credits == 0) {
        $CoursesError = "Please enter at least one course";
    } elseif ($rowsOk && $credits > 18) {
        $CoursesError = "Total credits cannot be more than 18 (you entered $credits)";
    }

    $ok = !$StudentIDError && !$PrevCreditsError && !$PrevCGPAError && !$CoursesError && $rowsOk;

    if ($ok) {
        $newCGPA = ($PrevCGPA * $PrevCredits + $points) / ($PrevCredits + $credits);
        $message = "Semester GPA: " . number_format($points / $credits, 2) . " ($credits credits)<br>"
                 . "New CGPA: " . number_format($newCGPA, 2) . " (" . ($PrevCredits + $credits) . " credits in total)";
        if ($newCGPA < 2.00) {
            $message .= "<br>Warning: your CGPA is below 2.00";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en-US">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>GPA Calculator</title>
        <link rel="stylesheet" href="../Design/Style.css">
        <script src="../JS/Common.js"></script>
        <script src="JS/GpaCalculator.js"></script>
    </head>

    <body class="student">
        <img src="../Images/logo.png" id="logo" alt="AIUB Logo">

        <div class="header">
            <h1>GPA &amp; CGPA Calculator</h1>
        </div>

        <div class="topnav">
            <a href="../index.php">Home</a>
            <a href="StudentLogin.php">Login</a>
            <a href="StudentRegistration.php">Registration</a>
            <a href="StudentDashboard.php">Dashboard</a>
            <a href="GpaCalculator.php" class="active">GPA Calculator</a>
            <a href="DeadlineTracker.php">Deadlines</a>
            <a href="Opportunity.php">Opportunities</a>
        <a href="<?php echo htmlspecialchars(logout_url()); ?>">Logout</a>
        </div>

        <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" onsubmit="return validateGpaForm()" onreset="clearAllErrors()" novalidate>

            <fieldset>
                <legend>Previous Record</legend>
                <table>
                    <tr>
                        <td><label for="StudentID">Student ID:</label></td>
                        <td><input type="text" id="StudentID" placeholder="e.g. 22-12345-1" name="StudentID" value="<?php echo htmlspecialchars($StudentID); ?>">
                            <p class="error" id="StudentIDError"><?php echo htmlspecialchars($StudentIDError); ?></p></td>
                    </tr>
                    <tr>
                        <td><label for="PrevCredits">Credits Completed:</label></td>
                        <td><input type="number" id="PrevCredits" placeholder="0 - 160 (0 if first semester)" name="PrevCredits" value="<?php echo htmlspecialchars($PrevCredits); ?>">
                            <p class="error" id="PrevCreditsError"><?php echo htmlspecialchars($PrevCreditsError); ?></p></td>
                    </tr>
                    <tr>
                        <td><label for="PrevCGPA">Current CGPA:</label></td>
                        <td><input type="text" id="PrevCGPA" placeholder="0 - 4.00 (0 if first semester)" name="PrevCGPA" value="<?php echo htmlspecialchars($PrevCGPA); ?>">
                            <p class="error" id="PrevCGPAError"><?php echo htmlspecialchars($PrevCGPAError); ?></p></td>
                    </tr>
                </table>
            </fieldset>

            <fieldset>
                <legend>This Semester's Courses</legend>
                <p class="hint">Fill at least one course. Leave the unused rows empty. Maximum 18 credits.</p>
                <table>
                    <tr>
                        <td><label>Course 1:</label></td>
                        <td>
                            <select id="Credit1" class="half" name="Credit1">
                                <option value="">Credit</option>
                                <option value="1" <?php if ($Credit1 === "1") echo "selected"; ?>>1</option>
                                <option value="1.5" <?php if ($Credit1 === "1.5") echo "selected"; ?>>1.5</option>
                                <option value="2" <?php if ($Credit1 === "2") echo "selected"; ?>>2</option>
                                <option value="3" <?php if ($Credit1 === "3") echo "selected"; ?>>3</option>
                                <option value="4" <?php if ($Credit1 === "4") echo "selected"; ?>>4</option>
                            </select>
                            <select id="Grade1" class="half" name="Grade1">
                                <option value="">Grade</option>
                                <option value="4.00" <?php if ($Grade1 === "4.00") echo "selected"; ?>>A+ (4.00)</option>
                                <option value="3.75" <?php if ($Grade1 === "3.75") echo "selected"; ?>>A (3.75)</option>
                                <option value="3.50" <?php if ($Grade1 === "3.50") echo "selected"; ?>>B+ (3.50)</option>
                                <option value="3.25" <?php if ($Grade1 === "3.25") echo "selected"; ?>>B (3.25)</option>
                                <option value="3.00" <?php if ($Grade1 === "3.00") echo "selected"; ?>>C+ (3.00)</option>
                                <option value="2.75" <?php if ($Grade1 === "2.75") echo "selected"; ?>>C (2.75)</option>
                                <option value="2.50" <?php if ($Grade1 === "2.50") echo "selected"; ?>>D+ (2.50)</option>
                                <option value="2.25" <?php if ($Grade1 === "2.25") echo "selected"; ?>>D (2.25)</option>
                                <option value="0.00" <?php if ($Grade1 === "0.00") echo "selected"; ?>>F (0.00)</option>
                            </select>
                            <p class="error" id="CourseError1"><?php echo htmlspecialchars($CourseError1); ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td><label>Course 2:</label></td>
                        <td>
                            <select id="Credit2" class="half" name="Credit2">
                                <option value="">Credit</option>
                                <option value="1" <?php if ($Credit2 === "1") echo "selected"; ?>>1</option>
                                <option value="1.5" <?php if ($Credit2 === "1.5") echo "selected"; ?>>1.5</option>
                                <option value="2" <?php if ($Credit2 === "2") echo "selected"; ?>>2</option>
                                <option value="3" <?php if ($Credit2 === "3") echo "selected"; ?>>3</option>
                                <option value="4" <?php if ($Credit2 === "4") echo "selected"; ?>>4</option>
                            </select>
                            <select id="Grade2" class="half" name="Grade2">
                                <option value="">Grade</option>
                                <option value="4.00" <?php if ($Grade2 === "4.00") echo "selected"; ?>>A+ (4.00)</option>
                                <option value="3.75" <?php if ($Grade2 === "3.75") echo "selected"; ?>>A (3.75)</option>
                                <option value="3.50" <?php if ($Grade2 === "3.50") echo "selected"; ?>>B+ (3.50)</option>
                                <option value="3.25" <?php if ($Grade2 === "3.25") echo "selected"; ?>>B (3.25)</option>
                                <option value="3.00" <?php if ($Grade2 === "3.00") echo "selected"; ?>>C+ (3.00)</option>
                                <option value="2.75" <?php if ($Grade2 === "2.75") echo "selected"; ?>>C (2.75)</option>
                                <option value="2.50" <?php if ($Grade2 === "2.50") echo "selected"; ?>>D+ (2.50)</option>
                                <option value="2.25" <?php if ($Grade2 === "2.25") echo "selected"; ?>>D (2.25)</option>
                                <option value="0.00" <?php if ($Grade2 === "0.00") echo "selected"; ?>>F (0.00)</option>
                            </select>
                            <p class="error" id="CourseError2"><?php echo htmlspecialchars($CourseError2); ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td><label>Course 3:</label></td>
                        <td>
                            <select id="Credit3" class="half" name="Credit3">
                                <option value="">Credit</option>
                                <option value="1" <?php if ($Credit3 === "1") echo "selected"; ?>>1</option>
                                <option value="1.5" <?php if ($Credit3 === "1.5") echo "selected"; ?>>1.5</option>
                                <option value="2" <?php if ($Credit3 === "2") echo "selected"; ?>>2</option>
                                <option value="3" <?php if ($Credit3 === "3") echo "selected"; ?>>3</option>
                                <option value="4" <?php if ($Credit3 === "4") echo "selected"; ?>>4</option>
                            </select>
                            <select id="Grade3" class="half" name="Grade3">
                                <option value="">Grade</option>
                                <option value="4.00" <?php if ($Grade3 === "4.00") echo "selected"; ?>>A+ (4.00)</option>
                                <option value="3.75" <?php if ($Grade3 === "3.75") echo "selected"; ?>>A (3.75)</option>
                                <option value="3.50" <?php if ($Grade3 === "3.50") echo "selected"; ?>>B+ (3.50)</option>
                                <option value="3.25" <?php if ($Grade3 === "3.25") echo "selected"; ?>>B (3.25)</option>
                                <option value="3.00" <?php if ($Grade3 === "3.00") echo "selected"; ?>>C+ (3.00)</option>
                                <option value="2.75" <?php if ($Grade3 === "2.75") echo "selected"; ?>>C (2.75)</option>
                                <option value="2.50" <?php if ($Grade3 === "2.50") echo "selected"; ?>>D+ (2.50)</option>
                                <option value="2.25" <?php if ($Grade3 === "2.25") echo "selected"; ?>>D (2.25)</option>
                                <option value="0.00" <?php if ($Grade3 === "0.00") echo "selected"; ?>>F (0.00)</option>
                            </select>
                            <p class="error" id="CourseError3"><?php echo htmlspecialchars($CourseError3); ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td><label>Course 4:</label></td>
                        <td>
                            <select id="Credit4" class="half" name="Credit4">
                                <option value="">Credit</option>
                                <option value="1" <?php if ($Credit4 === "1") echo "selected"; ?>>1</option>
                                <option value="1.5" <?php if ($Credit4 === "1.5") echo "selected"; ?>>1.5</option>
                                <option value="2" <?php if ($Credit4 === "2") echo "selected"; ?>>2</option>
                                <option value="3" <?php if ($Credit4 === "3") echo "selected"; ?>>3</option>
                                <option value="4" <?php if ($Credit4 === "4") echo "selected"; ?>>4</option>
                            </select>
                            <select id="Grade4" class="half" name="Grade4">
                                <option value="">Grade</option>
                                <option value="4.00" <?php if ($Grade4 === "4.00") echo "selected"; ?>>A+ (4.00)</option>
                                <option value="3.75" <?php if ($Grade4 === "3.75") echo "selected"; ?>>A (3.75)</option>
                                <option value="3.50" <?php if ($Grade4 === "3.50") echo "selected"; ?>>B+ (3.50)</option>
                                <option value="3.25" <?php if ($Grade4 === "3.25") echo "selected"; ?>>B (3.25)</option>
                                <option value="3.00" <?php if ($Grade4 === "3.00") echo "selected"; ?>>C+ (3.00)</option>
                                <option value="2.75" <?php if ($Grade4 === "2.75") echo "selected"; ?>>C (2.75)</option>
                                <option value="2.50" <?php if ($Grade4 === "2.50") echo "selected"; ?>>D+ (2.50)</option>
                                <option value="2.25" <?php if ($Grade4 === "2.25") echo "selected"; ?>>D (2.25)</option>
                                <option value="0.00" <?php if ($Grade4 === "0.00") echo "selected"; ?>>F (0.00)</option>
                            </select>
                            <p class="error" id="CourseError4"><?php echo htmlspecialchars($CourseError4); ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td><label>Course 5:</label></td>
                        <td>
                            <select id="Credit5" class="half" name="Credit5">
                                <option value="">Credit</option>
                                <option value="1" <?php if ($Credit5 === "1") echo "selected"; ?>>1</option>
                                <option value="1.5" <?php if ($Credit5 === "1.5") echo "selected"; ?>>1.5</option>
                                <option value="2" <?php if ($Credit5 === "2") echo "selected"; ?>>2</option>
                                <option value="3" <?php if ($Credit5 === "3") echo "selected"; ?>>3</option>
                                <option value="4" <?php if ($Credit5 === "4") echo "selected"; ?>>4</option>
                            </select>
                            <select id="Grade5" class="half" name="Grade5">
                                <option value="">Grade</option>
                                <option value="4.00" <?php if ($Grade5 === "4.00") echo "selected"; ?>>A+ (4.00)</option>
                                <option value="3.75" <?php if ($Grade5 === "3.75") echo "selected"; ?>>A (3.75)</option>
                                <option value="3.50" <?php if ($Grade5 === "3.50") echo "selected"; ?>>B+ (3.50)</option>
                                <option value="3.25" <?php if ($Grade5 === "3.25") echo "selected"; ?>>B (3.25)</option>
                                <option value="3.00" <?php if ($Grade5 === "3.00") echo "selected"; ?>>C+ (3.00)</option>
                                <option value="2.75" <?php if ($Grade5 === "2.75") echo "selected"; ?>>C (2.75)</option>
                                <option value="2.50" <?php if ($Grade5 === "2.50") echo "selected"; ?>>D+ (2.50)</option>
                                <option value="2.25" <?php if ($Grade5 === "2.25") echo "selected"; ?>>D (2.25)</option>
                                <option value="0.00" <?php if ($Grade5 === "0.00") echo "selected"; ?>>F (0.00)</option>
                            </select>
                            <p class="error" id="CourseError5"><?php echo htmlspecialchars($CourseError5); ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td></td>
                        <td><p class="error" id="CoursesError"><?php echo htmlspecialchars($CoursesError); ?></p></td>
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

            <input type="submit" id="submit" value="Calculate">
            <input type="reset" id="reset" value="Reset" onclick="window.location.href = window.location.pathname; return false;">
            <p class="hint">Grade scale: A+ 4.00, A 3.75, B+ 3.50, B 3.25, C+ 3.00, C 2.75, D+ 2.50, D 2.25, F 0.00</p>
        </form>

        <div class="footer">
            <h5>Created By Tanim</h5>
        </div>
    </body>
</html>
