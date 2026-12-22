<?php
// Server-side validation of this page (runs when the form is submitted)
require "../includes/validation.php";
require "../includes/db.php";

$message = "";
$ok = false;

// The validated data is kept in one object (Week 09, "After Validation")
class Student
{
    public function __construct(
        public string $name,
        public string $id,
        public string $email,
        public string $department,
        public string $program
    ) {
    }
}

$StudentName = $StudentID = $StudentEmail = $StudentPhone = $gender = $DOB = $Address = "";
$Department = $program = $Semester = $GuardianPhone = $UserName = $Password = $ConfirmPassword = $Terms = "";
$resource = [];

$NameError = $StudentIDError = $EmailError = $PhoneError = $GenderError = $DOBError = $AddressError = "";
$DepartmentError = $ProgramError = $SemesterError = $ResourceError = $GuardianError = $PhotoError = "";
$UserNameError = $PasswordError = $ConfirmError = $TermsError = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $StudentName     = test_input($_POST["StudentName"] ?? "");
    $StudentID       = test_input($_POST["StudentID"] ?? "");
    $StudentEmail    = test_input($_POST["StudentEmail"] ?? "");
    $StudentPhone    = test_input($_POST["StudentPhone"] ?? "");
    $gender          = test_input($_POST["gender"] ?? "");
    $DOB             = test_input($_POST["DOB"] ?? "");
    $Address         = test_input($_POST["Address"] ?? "");
    $Department      = test_input($_POST["Department"] ?? "");
    $program         = test_input($_POST["program"] ?? "");
    $Semester        = test_input($_POST["Semester"] ?? "");
    $GuardianPhone   = test_input($_POST["GuardianPhone"] ?? "");
    $UserName        = test_input($_POST["UserName"] ?? "");
    $Password        = raw_input($_POST["Password"] ?? "");
    $ConfirmPassword = raw_input($_POST["ConfirmPassword"] ?? "");
    $Terms           = test_input($_POST["Terms"] ?? "");
    $resource        = is_array($_POST["resource"] ?? null) ? $_POST["resource"] : [];

    $NameError      = check_name($StudentName);
    $StudentIDError = check_pattern($StudentID, "/^[0-9]{2}-[0-9]{5}-[0-9]$/", "Student ID", "22-12345-1");
    $EmailError     = check_email($StudentEmail);
    if (!$EmailError && !preg_match("/\.edu(\.[a-z]{2})?$/i", $StudentEmail)) {
        $EmailError = "Please use your university email (example: name@aiub.edu)";
    }
    $PhoneError   = check_phone($StudentPhone);
    $GenderError  = check_choice($gender, ["Male", "Female", "Other"], "Gender");
    $ProgramError = check_choice($program, ["Undergraduate", "Graduate"], "Program");
    $DOBError     = check_dob($DOB, $program === "Graduate" ? 21 : 16);
    $AddressError = check_length($Address, "Address", 10);
    $DepartmentError = check_choice($Department, ["CSE", "EEE", "BBA", "English", "Architecture"], "Department");
    $SemesterError   = check_number($Semester, "Semester", 1, 12);

    $allowedResources = ["Reference Books", "Notes", "Formulas", "Programming"];
    if (count(array_filter($resource, fn($r) => in_array($r, $allowedResources, true))) < 1) {
        $ResourceError = "Please select at least one resource";
    }
    $GuardianError = check_phone($GuardianPhone);
    if (!$GuardianError && $GuardianPhone === $StudentPhone) {
        $GuardianError = "Guardian phone must be different from the student's phone";
    }
    $PhotoError    = check_file("Photo", ["jpg", "jpeg", "png"], false);
    $UserNameError = check_username($UserName);
    $PasswordError = check_password($Password);
    $ConfirmError  = check_confirm($Password, $ConfirmPassword);
    $TermsError    = check_checkbox($Terms, "Please agree to the platform rules");

    $ok = !$NameError && !$StudentIDError && !$EmailError && !$PhoneError && !$GenderError && !$ProgramError
        && !$DOBError && !$AddressError && !$DepartmentError && !$SemesterError && !$ResourceError
        && !$GuardianError && !$PhotoError && !$UserNameError && !$PasswordError && !$ConfirmError && !$TermsError;

    if ($ok) {
        $profile = ["phone" => $StudentPhone, "gender" => $gender, "dob" => $DOB, "address" => $Address,
            "department" => $Department, "program" => $program, "semester" => $Semester,
            "guardian_phone" => $GuardianPhone, "resources" => $resource];
        $ok = create_user("student", $StudentID, $StudentEmail, $UserName, $StudentName, $Password, $profile);
        if (!$ok) {
            $message = "Student ID, email or username is already registered.";
        }
    }
    if ($ok) {
        $student = new Student($StudentName, $StudentID, $StudentEmail, $Department, $program);
        // the object holds raw text, so it is escaped here, on output
        $message = "Student " . htmlspecialchars($student->name) . " registered successfully!<br>"
                 . "ID: " . htmlspecialchars($student->id) . " | Email: " . htmlspecialchars($student->email) . "<br>"
                 . htmlspecialchars($student->program) . ", " . htmlspecialchars($student->department)
                 . '<br><a href="StudentLogin.php?registered=1">Go to Login</a>';
    }
}
?>
<!DOCTYPE html>
<html lang="en-US">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Student Registration</title>
        <link rel="stylesheet" href="../Design/Style.css">
        <script src="../JS/Common.js"></script>
        <script src="JS/StudentRegistration.js"></script>
    </head>

    <body class="student">
        <img src="../Images/logo.png" id="logo" alt="AIUB Logo">

        <div class="header">
            <h1>Student Registration Form</h1>
        </div>

        <div class="topnav">
            <a href="../index.php">Home</a>
            <a href="StudentLogin.php">Login</a>
            <a href="StudentRegistration.php" class="active">Registration</a>
            <a href="StudentDashboard.php">Dashboard</a>
            <a href="GpaCalculator.php">GPA Calculator</a>
            <a href="DeadlineTracker.php">Deadlines</a>
            <a href="Opportunity.php">Opportunities</a>
        </div>

        <!-- novalidate turns off the browser's own checks, so our JavaScript does all the validation -->
        <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" enctype="multipart/form-data" onsubmit="return validateStudentForm()" onreset="clearAllErrors()" novalidate>

            <fieldset>
                <legend>Student Personal Information</legend>
                <table>
                    <tr>
                        <td><label for="StudentName">Student Name:</label></td>
                        <td><input type="text" id="StudentName" placeholder="Enter full name" name="StudentName" value="<?php echo htmlspecialchars($StudentName); ?>">
                            <p class="error" id="NameError"><?php echo htmlspecialchars($NameError); ?></p></td>
                    </tr>
                    <tr>
                        <td><label for="StudentID">Student ID:</label></td>
                        <td><input type="text" id="StudentID" placeholder="e.g. 22-12345-1" name="StudentID" value="<?php echo htmlspecialchars($StudentID); ?>">
                            <p class="error" id="StudentIDError"><?php echo htmlspecialchars($StudentIDError); ?></p></td>
                    </tr>
                    <tr>
                        <td><label for="StudentEmail">University Email:</label></td>
                        <td><input type="email" id="StudentEmail" placeholder="e.g. name@aiub.edu" name="StudentEmail" value="<?php echo htmlspecialchars($StudentEmail); ?>">
                            <p class="hint">Must end with .edu</p>
                            <p class="error" id="EmailError"><?php echo htmlspecialchars($EmailError); ?></p></td>
                    </tr>
                    <tr>
                        <td><label for="StudentPhone">Phone:</label></td>
                        <td><input type="tel" id="StudentPhone" placeholder="e.g. 01712345678" name="StudentPhone" value="<?php echo htmlspecialchars($StudentPhone); ?>">
                            <p class="error" id="PhoneError"><?php echo htmlspecialchars($PhoneError); ?></p></td>
                    </tr>
                    <tr>
                        <td><label>Gender:</label></td>
                        <td>
                            <label class="choice"><input type="radio" name="gender" value="Male" <?php if ($gender === "Male") echo "checked"; ?>> Male</label>
                            <label class="choice"><input type="radio" name="gender" value="Female" <?php if ($gender === "Female") echo "checked"; ?>> Female</label>
                            <label class="choice"><input type="radio" name="gender" value="Other" <?php if ($gender === "Other") echo "checked"; ?>> Other</label>
                            <p class="error" id="GenderError"><?php echo htmlspecialchars($GenderError); ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td><label for="DOB">Date of Birth:</label></td>
                        <td><input type="date" id="DOB" name="DOB" value="<?php echo htmlspecialchars($DOB); ?>">
                            <p class="hint">At least 16 years old (21 for graduate program)</p>
                            <p class="error" id="DOBError"><?php echo htmlspecialchars($DOBError); ?></p></td>
                    </tr>
                    <tr>
                        <td><label for="Address">Address:</label></td>
                        <td><textarea id="Address" placeholder="Enter your address" name="Address"><?php echo htmlspecialchars($Address); ?></textarea>
                            <p class="error" id="AddressError"><?php echo htmlspecialchars($AddressError); ?></p></td>
                    </tr>
                </table>
            </fieldset>

            <fieldset>
                <legend>Academic Information</legend>
                <table>
                    <tr>
                        <td><label for="Department">Department:</label></td>
                        <td>
                            <select id="Department" name="Department">
                                <option value="">-- Select Department --</option>
                                <option value="CSE" <?php if ($Department === "CSE") echo "selected"; ?>>Computer Science &amp; Engineering</option>
                                <option value="EEE" <?php if ($Department === "EEE") echo "selected"; ?>>Electrical &amp; Electronic Engineering</option>
                                <option value="BBA" <?php if ($Department === "BBA") echo "selected"; ?>>Business Administration</option>
                                <option value="English" <?php if ($Department === "English") echo "selected"; ?>>English</option>
                                <option value="Architecture" <?php if ($Department === "Architecture") echo "selected"; ?>>Architecture</option>
                            </select>
                            <p class="error" id="DepartmentError"><?php echo htmlspecialchars($DepartmentError); ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td><label>Program:</label></td>
                        <td>
                            <label class="choice"><input type="radio" name="program" value="Undergraduate" <?php if ($program === "Undergraduate") echo "checked"; ?>> Undergraduate</label>
                            <label class="choice"><input type="radio" name="program" value="Graduate" <?php if ($program === "Graduate") echo "checked"; ?>> Graduate</label>
                            <p class="error" id="ProgramError"><?php echo htmlspecialchars($ProgramError); ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td><label for="Semester">Current Semester:</label></td>
                        <td><input type="number" id="Semester" placeholder="1 - 12" name="Semester" value="<?php echo htmlspecialchars($Semester); ?>">
                            <p class="error" id="SemesterError"><?php echo htmlspecialchars($SemesterError); ?></p></td>
                    </tr>
                    <tr>
                        <td><label>Resources I Need:</label></td>
                        <td>
                            <label class="choice"><input type="checkbox" name="resource[]" value="Reference Books" <?php if (in_array("Reference Books", $resource)) echo "checked"; ?>> Reference Books</label>
                            <label class="choice"><input type="checkbox" name="resource[]" value="Notes" <?php if (in_array("Notes", $resource)) echo "checked"; ?>> Notes</label>
                            <label class="choice"><input type="checkbox" name="resource[]" value="Formulas" <?php if (in_array("Formulas", $resource)) echo "checked"; ?>> Formulas</label>
                            <label class="choice"><input type="checkbox" name="resource[]" value="Programming" <?php if (in_array("Programming", $resource)) echo "checked"; ?>> Programming</label>
                            <p class="error" id="ResourceError"><?php echo htmlspecialchars($ResourceError); ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td><label for="GuardianPhone">Guardian Phone:</label></td>
                        <td><input type="tel" id="GuardianPhone" placeholder="e.g. 01812345678" name="GuardianPhone" value="<?php echo htmlspecialchars($GuardianPhone); ?>">
                            <p class="error" id="GuardianError"><?php echo htmlspecialchars($GuardianError); ?></p></td>
                    </tr>
                    <tr>
                        <td><label for="Photo">Profile Photo (optional):</label></td>
                        <td><input type="file" id="Photo" name="Photo">
                            <p class="hint">JPG or PNG, up to 2 MB</p>
                            <p class="error" id="PhotoError"><?php echo htmlspecialchars($PhotoError); ?></p></td>
                    </tr>
                </table>
            </fieldset>

            <fieldset>
                <legend>User Profile</legend>
                <table>
                    <tr>
                        <td><label for="UserName">Username:</label></td>
                        <td><input type="text" id="UserName" placeholder="4 - 15 characters" name="UserName" value="<?php echo htmlspecialchars($UserName); ?>">
                            <p class="error" id="UserNameError"><?php echo htmlspecialchars($UserNameError); ?></p></td>
                    </tr>
                    <tr>
                        <td><label for="Password">Password:</label></td>
                        <td><input type="password" id="Password" placeholder="Enter password" name="Password">
                            <p class="hint">At least 8 characters with an uppercase letter, a lowercase letter and a number</p>
                            <p class="error" id="PasswordError"><?php echo htmlspecialchars($PasswordError); ?></p></td>
                    </tr>
                    <tr>
                        <td><label for="ConfirmPassword">Confirm Password:</label></td>
                        <td><input type="password" id="ConfirmPassword" placeholder="Re-enter password" name="ConfirmPassword">
                            <p class="error" id="ConfirmError"><?php echo htmlspecialchars($ConfirmError); ?></p></td>
                    </tr>
                    <tr>
                        <td></td>
                        <td><label class="choice"><input type="checkbox" id="Terms" name="Terms" <?php if ($Terms !== "") echo "checked"; ?>> I agree to the platform rules</label>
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

            <input type="submit" id="submit" value="Register">
            <input type="reset" id="reset" value="Reset" onclick="window.location.href = window.location.pathname; return false;">
            <p class="hint">Already registered? <a href="StudentLogin.php">Login here</a></p>
        </form>

        <div class="footer">
            <h5>Created By Tanim</h5>
        </div>
    </body>
</html>
