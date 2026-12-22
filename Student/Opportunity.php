<?php
require "../includes/auth.php";
$userId = require_login("student");
// Server-side validation of this page (runs when the form is submitted)
require "../includes/validation.php";

$message = "";
$ok = false;

$minimumCGPA = ["Merit-based" => 3.50, "Research" => 3.25, "Need-based" => 2.50, "Sports" => 2.00];

$StudentID = $CGPA = $kind = $Title = $Deadline = $Category = $Statement = "";
$Field = $Duration = $mode = $Portfolio = $Terms = "";
$StudentIDError = $CGPAError = $KindError = $TitleError = $DeadlineError = $CategoryError = "";
$StatementError = $FieldError = $DurationError = $ModeError = $ResumeError = $PortfolioError = $TermsError = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $StudentID = test_input($_POST["StudentID"] ?? "");
    $CGPA      = test_input($_POST["CGPA"] ?? "");
    $kind      = test_input($_POST["kind"] ?? "");
    $Title     = test_input($_POST["Title"] ?? "");
    $Deadline  = test_input($_POST["Deadline"] ?? "");
    $Category  = test_input($_POST["Category"] ?? "");
    $Statement = test_input($_POST["Statement"] ?? "");
    $Field     = test_input($_POST["Field"] ?? "");
    $Duration  = test_input($_POST["Duration"] ?? "");
    $mode      = test_input($_POST["mode"] ?? "");
    $Portfolio = test_input($_POST["Portfolio"] ?? "");
    $Terms     = test_input($_POST["Terms"] ?? "");

    $StudentIDError = check_pattern($StudentID, "/^[0-9]{2}-[0-9]{5}-[0-9]$/", "Student ID", "22-12345-1");
    $CGPAError      = check_decimal($CGPA, "CGPA", 0, 4);
    $KindError      = check_choice($kind, ["Scholarship", "Internship"], "Opportunity type");
    $TitleError     = check_length($Title, "Title", 5, 80);
    $DeadlineError  = check_date_window($Deadline, "Deadline", 0, 365);

    // only the chosen section is checked
    if ($kind === "Scholarship") {
        $CategoryError = check_choice($Category, array_keys($minimumCGPA), "Category");
        if (!$CategoryError && !$CGPAError && $CGPA < $minimumCGPA[$Category]) {
            $CategoryError = "$Category scholarship needs a CGPA of at least " . number_format($minimumCGPA[$Category], 2);
        }
        $StatementError = check_length($Statement, "Statement", 50, 400);
    } elseif ($kind === "Internship") {
        $FieldError    = check_choice($Field, ["Web Development", "Software Testing", "Data Analysis", "Networking", "Other"], "Field");
        $DurationError = check_number($Duration, "Duration", 1, 6);
        $ModeError     = check_choice($mode, ["On-site", "Remote", "Hybrid"], "Work mode");
        $ResumeError   = check_file("Resume", ["pdf"]);
        if ($Portfolio !== "" && (!filter_var($Portfolio, FILTER_VALIDATE_URL) || !preg_match("/^https?:\/\//i", $Portfolio))) {
            $PortfolioError = "Link must start with http:// or https:// (example: https://github.com/yourname)";
        }
    }
    $TermsError = check_checkbox($Terms, "Please confirm before applying");

    $ok = !$StudentIDError && !$CGPAError && !$KindError && !$TitleError && !$DeadlineError && !$CategoryError
        && !$StatementError && !$FieldError && !$DurationError && !$ModeError && !$ResumeError
        && !$PortfolioError && !$TermsError;

    if ($ok) {
        $message = htmlspecialchars("$kind application for \"$Title\"") . " passed all validation checks!";
    }
}
?>
<!DOCTYPE html>
<html lang="en-US">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Scholarships and Internships</title>
        <link rel="stylesheet" href="../Design/Style.css">
        <script src="../JS/Common.js"></script>
        <script src="JS/Opportunity.js"></script>
    </head>

    <body class="student">
        <img src="../Images/logo.png" id="logo" alt="AIUB Logo">

        <div class="header">
            <h1>Scholarships &amp; Internships</h1>
        </div>

        <div class="topnav">
            <a href="../index.php">Home</a>
            <a href="StudentLogin.php">Login</a>
            <a href="StudentRegistration.php">Registration</a>
            <a href="StudentDashboard.php">Dashboard</a>
            <a href="GpaCalculator.php">GPA Calculator</a>
            <a href="DeadlineTracker.php">Deadlines</a>
            <a href="Opportunity.php" class="active">Opportunities</a>
        <a href="<?php echo htmlspecialchars(logout_url()); ?>">Logout</a>
        </div>

        <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" enctype="multipart/form-data" onsubmit="return validateOpportunityForm()" onreset="resetOpportunityForm()" novalidate>

            <fieldset>
                <legend>Opportunity</legend>
                <table>
                    <tr>
                        <td><label for="StudentID">Student ID:</label></td>
                        <td><input type="text" id="StudentID" placeholder="e.g. 22-12345-1" name="StudentID" value="<?php echo htmlspecialchars($StudentID); ?>">
                            <p class="error" id="StudentIDError"><?php echo htmlspecialchars($StudentIDError); ?></p></td>
                    </tr>
                    <tr>
                        <td><label for="CGPA">Your CGPA:</label></td>
                        <td><input type="text" id="CGPA" placeholder="e.g. 3.45" name="CGPA" value="<?php echo htmlspecialchars($CGPA); ?>">
                            <p class="error" id="CGPAError"><?php echo htmlspecialchars($CGPAError); ?></p></td>
                    </tr>
                    <tr>
                        <td><label>Apply For:</label></td>
                        <td>
                            <!-- onclick shows the matching section below -->
                            <label class="choice"><input type="radio" name="kind" value="Scholarship" onclick="showOpportunitySection()" <?php if ($kind === "Scholarship") echo "checked"; ?>> Scholarship</label>
                            <label class="choice"><input type="radio" name="kind" value="Internship" onclick="showOpportunitySection()" <?php if ($kind === "Internship") echo "checked"; ?>> Internship</label>
                            <p class="error" id="KindError"><?php echo htmlspecialchars($KindError); ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td><label for="Title">Opportunity Title:</label></td>
                        <td><input type="text" id="Title" placeholder="e.g. Merit Scholarship 2027" name="Title" value="<?php echo htmlspecialchars($Title); ?>">
                            <p class="error" id="TitleError"><?php echo htmlspecialchars($TitleError); ?></p></td>
                    </tr>
                    <tr>
                        <td><label for="Deadline">Application Deadline:</label></td>
                        <td><input type="date" id="Deadline" name="Deadline" value="<?php echo htmlspecialchars($Deadline); ?>">
                            <p class="hint">Today up to 365 days ahead</p>
                            <p class="error" id="DeadlineError"><?php echo htmlspecialchars($DeadlineError); ?></p></td>
                    </tr>
                </table>
            </fieldset>

            <!-- shown only for Scholarship -->
            <fieldset id="ScholarshipSection" style="display: <?php echo $kind === "Scholarship" ? "block" : "none"; ?>;">
                <legend>Scholarship Details</legend>
                <table>
                    <tr>
                        <td><label for="Category">Category:</label></td>
                        <td>
                            <select id="Category" name="Category">
                                <option value="">-- Select Category --</option>
                                <option value="Merit-based" <?php if ($Category === "Merit-based") echo "selected"; ?>>Merit-based (CGPA 3.50+)</option>
                                <option value="Research" <?php if ($Category === "Research") echo "selected"; ?>>Research (CGPA 3.25+)</option>
                                <option value="Need-based" <?php if ($Category === "Need-based") echo "selected"; ?>>Need-based (CGPA 2.50+)</option>
                                <option value="Sports" <?php if ($Category === "Sports") echo "selected"; ?>>Sports (CGPA 2.00+)</option>
                            </select>
                            <p class="error" id="CategoryError"><?php echo htmlspecialchars($CategoryError); ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td><label for="Statement">Statement of Purpose:</label></td>
                        <td><textarea id="Statement" placeholder="Why should you get this scholarship?"
                                      oninput="showCharCount('Statement', 'StatementCount', 400)" name="Statement"><?php echo htmlspecialchars($Statement); ?></textarea>
                            <p class="hint" id="StatementCount">0 / 400 characters</p>
                            <p class="hint">At least 50 characters</p>
                            <p class="error" id="StatementError"><?php echo htmlspecialchars($StatementError); ?></p></td>
                    </tr>
                </table>
            </fieldset>

            <!-- shown only for Internship -->
            <fieldset id="InternshipSection" style="display: <?php echo $kind === "Internship" ? "block" : "none"; ?>;">
                <legend>Internship Details</legend>
                <table>
                    <tr>
                        <td><label for="Field">Preferred Field:</label></td>
                        <td>
                            <select id="Field" name="Field">
                                <option value="">-- Select Field --</option>
                                <option value="Web Development" <?php if ($Field === "Web Development") echo "selected"; ?>>Web Development</option>
                                <option value="Software Testing" <?php if ($Field === "Software Testing") echo "selected"; ?>>Software Testing</option>
                                <option value="Data Analysis" <?php if ($Field === "Data Analysis") echo "selected"; ?>>Data Analysis</option>
                                <option value="Networking" <?php if ($Field === "Networking") echo "selected"; ?>>Networking</option>
                                <option value="Other" <?php if ($Field === "Other") echo "selected"; ?>>Other</option>
                            </select>
                            <p class="error" id="FieldError"><?php echo htmlspecialchars($FieldError); ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td><label for="Duration">Duration (months):</label></td>
                        <td><input type="number" id="Duration" placeholder="1 - 6" name="Duration" value="<?php echo htmlspecialchars($Duration); ?>">
                            <p class="error" id="DurationError"><?php echo htmlspecialchars($DurationError); ?></p></td>
                    </tr>
                    <tr>
                        <td><label>Work Mode:</label></td>
                        <td>
                            <label class="choice"><input type="radio" name="mode" value="On-site" <?php if ($mode === "On-site") echo "checked"; ?>> On-site</label>
                            <label class="choice"><input type="radio" name="mode" value="Remote" <?php if ($mode === "Remote") echo "checked"; ?>> Remote</label>
                            <label class="choice"><input type="radio" name="mode" value="Hybrid" <?php if ($mode === "Hybrid") echo "checked"; ?>> Hybrid</label>
                            <p class="error" id="ModeError"><?php echo htmlspecialchars($ModeError); ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td><label for="Resume">Resume:</label></td>
                        <td><input type="file" id="Resume" name="Resume">
                            <p class="hint">PDF only, up to 2 MB</p>
                            <p class="error" id="ResumeError"><?php echo htmlspecialchars($ResumeError); ?></p></td>
                    </tr>
                    <tr>
                        <td><label for="Portfolio">Portfolio Link (optional):</label></td>
                        <td><input type="text" id="Portfolio" placeholder="https://github.com/yourname" name="Portfolio" value="<?php echo htmlspecialchars($Portfolio); ?>">
                            <p class="error" id="PortfolioError"><?php echo htmlspecialchars($PortfolioError); ?></p></td>
                    </tr>
                </table>
            </fieldset>

            <fieldset>
                <legend>Confirm</legend>
                <table>
                    <tr>
                        <td></td>
                        <td><label class="choice"><input type="checkbox" id="Terms" name="Terms" <?php if ($Terms !== "") echo "checked"; ?>> I confirm that all the information is correct</label>
                            <p class="error" id="TermsError"><?php echo htmlspecialchars($TermsError); ?></p></td>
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

            <input type="submit" id="submit" value="Apply">
            <input type="reset" id="reset" value="Reset" onclick="window.location.href = window.location.pathname; return false;">
            <p class="hint">Practice form only: nothing is sent anywhere.</p>
        </form>

        <div class="footer">
            <h5>Created By Tanim</h5>
        </div>
    </body>
</html>
