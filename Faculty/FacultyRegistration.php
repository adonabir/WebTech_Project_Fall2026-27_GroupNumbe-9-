<?php
// Server-side validation of this page (runs when the form is submitted)
require "../includes/validation.php";
require_once "../includes/db.php";

$message = "";
$ok = false;

class Faculty
{
    public function __construct(
        public string $name,
        public string $email,
        public string $department,
        public string $designation
    ) {
    }
}

$FacultyName = $FacultyEmail = $FacultyPhone = $gender = $emptype = "";
$Department = $Designation = $UserName = $Password = $ConfirmPassword = "";
$NameError = $EmailError = $PhoneError = $GenderError = $EmpTypeError = "";
$DeptError = $DesignationError = $UserNameError = $PasswordError = $ConfirmError = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $FacultyName     = test_input($_POST["FacultyName"] ?? "");
    $FacultyEmail    = test_input($_POST["FacultyEmail"] ?? "");
    $FacultyPhone    = test_input($_POST["FacultyPhone"] ?? "");
    $gender          = test_input($_POST["gender"] ?? "");
    $emptype         = test_input($_POST["emptype"] ?? "");
    $Department      = test_input($_POST["Department"] ?? "");
    $Designation     = test_input($_POST["Designation"] ?? "");
    $UserName        = test_input($_POST["UserName"] ?? "");
    $Password        = raw_input($_POST["Password"] ?? "");
    $ConfirmPassword = raw_input($_POST["ConfirmPassword"] ?? "");

    $NameError        = check_name($FacultyName);
    $EmailError       = check_email($FacultyEmail);
    $PhoneError       = check_phone($FacultyPhone);
    $GenderError      = check_choice($gender, ["Male", "Female"], "Gender");
    $EmpTypeError     = check_choice($emptype, ["Full-Time", "Part-Time"], "Employment Type");
    $DeptError        = check_choice($Department, ["CSE", "EEE", "BBA", "Archi"], "Department");
    $DesignationError = check_choice($Designation, ["Professor", "Associate Professor", "Assistant Professor", "Lecturer"], "Designation");
    $UserNameError    = check_username($UserName);
    $PasswordError    = check_password($Password);
    $ConfirmError     = check_confirm($Password, $ConfirmPassword);

    $ok = !$NameError && !$EmailError && !$PhoneError && !$GenderError && !$EmpTypeError && !$DeptError
        && !$DesignationError && !$UserNameError && !$PasswordError && !$ConfirmError;

    if ($ok) {
        $profile = ["phone" => $FacultyPhone, "gender" => $gender, "employment" => $emptype, "department" => $Department, "designation" => $Designation];
        $newId = create_faculty($FacultyEmail, $UserName, $FacultyName, $Password, $profile);
        $ok = $newId !== null;
        $message = $ok
            ? "Registration successful for " . htmlspecialchars($FacultyName) . ".<br>Login Faculty ID: <b>" . $newId . "</b>"
            : "Email or username is already registered.";
    }
}
?>
<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faculty Registration</title>
    <link rel="stylesheet" href="../Design/FacultyStyle.css">
    <script src="../JS/Common.js"></script>
    <script src="JS/FacultyRegistration.js"></script>
</head>
<body>
    <div class="header">
        <h1>Faculty Registration</h1>
    </div>
    <div class="topnav">
        <a href="../index.php">Home</a>
        <a href="FacultyLogin.php">Login</a>
        <a href="FacultyRegistration.php" class="active">Registration</a>
        <a href="PostAssignment.php">Assignment</a>
        <a href="SetSchedule.php">Schedule</a>
        <a href="LeaveApplication.php">Leave</a>
        <a href="GradeSubmission.php">Grades</a>
    </div>
    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" onsubmit="return validateFacultyForm()" onreset="clearAllErrors()" novalidate>
        <fieldset>
            <legend>Personal Information</legend>
            <table>
                <tr>
                    <td><label for="FacultyName">Full Name:</label></td>
                    <td><input type="text" id="FacultyName" placeholder="Enter full name" name="FacultyName" value="<?php echo htmlspecialchars($FacultyName); ?>">
                        <p class="error" id="NameError"><?php echo htmlspecialchars($NameError); ?></p></td>
                </tr>
                <tr>
                    <td><label for="FacultyEmail">Email:</label></td>
                    <td><input type="email" id="FacultyEmail" placeholder="Enter email" name="FacultyEmail" value="<?php echo htmlspecialchars($FacultyEmail); ?>">
                        <p class="error" id="EmailError"><?php echo htmlspecialchars($EmailError); ?></p></td>
                </tr>
                <tr>
                    <td><label for="FacultyPhone">Phone:</label></td>
                    <td><input type="tel" id="FacultyPhone" placeholder="01xxxxxxxxx" name="FacultyPhone" value="<?php echo htmlspecialchars($FacultyPhone); ?>">
                        <p class="error" id="PhoneError"><?php echo htmlspecialchars($PhoneError); ?></p></td>
                </tr>
                <tr>
                    <td><label>Gender:</label></td>
                    <td>
                        <label class="choice"><input type="radio" name="gender" value="Male" <?php if ($gender === "Male") echo "checked"; ?>> Male</label>
                        <label class="choice"><input type="radio" name="gender" value="Female" <?php if ($gender === "Female") echo "checked"; ?>> Female</label>
                        <p class="error" id="GenderError"><?php echo htmlspecialchars($GenderError); ?></p>
                    </td>
                </tr>
                <tr>
                    <td><label>Employment Type:</label></td>
                    <td>
                        <label class="choice"><input type="radio" name="emptype" value="Full-Time" <?php if ($emptype === "Full-Time") echo "checked"; ?>> Full-Time</label>
                        <label class="choice"><input type="radio" name="emptype" value="Part-Time" <?php if ($emptype === "Part-Time") echo "checked"; ?>> Part-Time</label>
                        <p class="error" id="EmpTypeError"><?php echo htmlspecialchars($EmpTypeError); ?></p>
                    </td>
                </tr>
                <tr>
                    <td><label for="Department">Department:</label></td>
                    <td>
                        <select id="Department" name="Department">
                            <option value="">-- Select Department --</option>
                            <option value="CSE" <?php if ($Department === "CSE") echo "selected"; ?>>Computer Science & Engineering</option>
                            <option value="EEE" <?php if ($Department === "EEE") echo "selected"; ?>>Electrical & Electronic Engineering</option>
                            <option value="BBA" <?php if ($Department === "BBA") echo "selected"; ?>>Business Administration</option>
                            <option value="Archi" <?php if ($Department === "Archi") echo "selected"; ?>>Architecture</option>
                        </select>
                        <p class="error" id="DeptError"><?php echo htmlspecialchars($DeptError); ?></p>
                    </td>
                </tr>
                <tr>
                    <td><label for="Designation">Academic Rank:</label></td>
                    <td>
                        <select id="Designation" name="Designation">
                            <option value="">-- Select Rank --</option>
                            <option value="Professor" <?php if ($Designation === "Professor") echo "selected"; ?>>Professor</option>
                            <option value="Associate Professor" <?php if ($Designation === "Associate Professor") echo "selected"; ?>>Associate Professor</option>
                            <option value="Assistant Professor" <?php if ($Designation === "Assistant Professor") echo "selected"; ?>>Assistant Professor</option>
                            <option value="Lecturer" <?php if ($Designation === "Lecturer") echo "selected"; ?>>Lecturer</option>
                        </select>
                        <p class="error" id="DesignationError"><?php echo htmlspecialchars($DesignationError); ?></p>
                    </td>
                </tr>
            </table>
        </fieldset>
        <fieldset>
            <legend>Account Credentials</legend>
            <table>
                <tr>
                    <td><label for="UserName">Username:</label></td>
                    <td><input type="text" id="UserName" placeholder="Enter username" name="UserName" value="<?php echo htmlspecialchars($UserName); ?>">
                        <p class="error" id="UserNameError"><?php echo htmlspecialchars($UserNameError); ?></p></td>
                </tr>
                <tr>
                    <td><label for="Password">Password:</label></td>
                    <td><input type="password" id="Password" placeholder="Enter password" name="Password">
                        <p class="error" id="PasswordError"><?php echo htmlspecialchars($PasswordError); ?></p></td>
                </tr>
                <tr>
                    <td><label for="ConfirmPassword">Confirm Password:</label></td>
                    <td><input type="password" id="ConfirmPassword" placeholder="Re-enter password" name="ConfirmPassword">
                        <p class="error" id="ConfirmError"><?php echo htmlspecialchars($ConfirmError); ?></p></td>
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
            <input type="submit" id="submit" value="Register">
            <input type="reset" id="reset" value="Reset" onclick="window.location.href = window.location.pathname; return false;">
        </div>
        <p style="text-align: center; font-size: 14px;">Already registered? <a href="FacultyLogin.php" style="color: #0f4c81; font-weight: 600;">Login here</a></p>
    </form>
    <div class="footer">
        <h5>Faculty Portal Module</h5>
    </div>
</body>
</html>
