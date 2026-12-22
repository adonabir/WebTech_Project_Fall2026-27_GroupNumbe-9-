<?php
require "../includes/auth.php";
$userId = require_login("admin");
// Server-side validation of this page (runs when the form is submitted)
require "../includes/validation.php";
require_once "../includes/db.php";

$message = "";
$ok = false;

$FacultyName = $FacultyEmail = $FacultyPhone = $gender = $Department = $Designation = "";
$UserName = $Password = $ConfirmPassword = $ConfirmBox = "";
$FacultyNameError = $FacultyEmailError = $FacultyPhoneError = $GenderError = $DepartmentError = "";
$DesignationError = $UserNameError = $PasswordError = $ConfirmPasswordError = $ConfirmBoxError = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $FacultyName     = test_input($_POST["FacultyName"] ?? "");
    $FacultyEmail    = test_input($_POST["FacultyEmail"] ?? "");
    $FacultyPhone    = test_input($_POST["FacultyPhone"] ?? "");
    $gender          = test_input($_POST["gender"] ?? "");
    $Department      = test_input($_POST["Department"] ?? "");
    $Designation     = test_input($_POST["Designation"] ?? "");
    $UserName        = test_input($_POST["UserName"] ?? "");
    $Password        = raw_input($_POST["Password"] ?? "");
    $ConfirmPassword = raw_input($_POST["ConfirmPassword"] ?? "");
    $ConfirmBox      = test_input($_POST["ConfirmBox"] ?? "");

    $FacultyNameError  = check_name($FacultyName);
    $FacultyEmailError = check_email($FacultyEmail);
    $FacultyPhoneError = check_phone($FacultyPhone);
    $GenderError       = check_choice($gender, ["Male", "Female", "Other"], "Gender");
    $DepartmentError   = check_choice($Department, ["CSE", "EEE", "BBA", "English", "Mathematics"], "Department");
    $DesignationError  = check_choice($Designation, ["Lecturer", "Assistant Professor", "Associate Professor", "Professor"], "Designation");
    $UserNameError     = check_username($UserName);
    $PasswordError     = check_password($Password);
    $ConfirmPasswordError = check_confirm($Password, $ConfirmPassword);
    $ConfirmBoxError   = check_checkbox($ConfirmBox, "Please tick the confirmation box");

    $ok = !$FacultyNameError && !$FacultyEmailError && !$FacultyPhoneError && !$GenderError && !$DepartmentError
        && !$DesignationError && !$UserNameError && !$PasswordError && !$ConfirmPasswordError && !$ConfirmBoxError;
    if ($ok) {
        $profile = ["phone" => $FacultyPhone, "gender" => $gender, "department" => $Department, "designation" => $Designation];
        $newId = create_faculty($FacultyEmail, $UserName, $FacultyName, $Password, $profile);
        $ok = $newId !== null;
        $message = $ok
            ? "Faculty account created successfully for " . htmlspecialchars($FacultyName) . ".<br>Login Faculty ID: <b>" . $newId . "</b>"
            : "Email or username is already registered.";
    }
}
?>
<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Faculty Account</title>
    <link rel="stylesheet" href="../Design/AdminStyle.css">
    <script src="../JS/Common.js"></script>
    <script src="JS/AdminCommon.js"></script>
    <script src="JS/CreateFaculty.js"></script>
</head>
<body>
    <div class="header">
        <img src="../Images/logo.png" alt="University Logo" class="logo" onerror="this.style.display='none'">
        <h1>Create Faculty Account</h1>
    </div>
    <div class="topnav">
        <a href="../index.php">Home</a>
        <a href="AdminDashboard.php">Dashboard</a>
        <a href="CreateFaculty.php" class="active">Faculty</a>
        <a href="AssignRole.php">Roles</a>
        <a href="ManageUsers.php">Users</a>
        <a href="ApproveResource.php">Approve</a>
        <a href="ManageResources.php">Resources</a>
        <a href="ManageContent.php">Content</a>
        <a href="ManageCourses.php">Courses</a>
        <a href="ManageCategory.php">Categories</a>
        <a href="<?php echo htmlspecialchars(logout_url()); ?>">Logout</a>
    </div>
    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" onsubmit="return validateCreateFaculty()" onreset="clearAllErrors()" novalidate>
        <fieldset>
            <legend>Faculty Information</legend>
            <table>
                <tr>
                    <td><label for="FacultyName">Full Name:</label></td>
                    <td><input type="text" id="FacultyName" placeholder="Enter full name" name="FacultyName" value="<?php echo htmlspecialchars($FacultyName); ?>">
                        <p class="error" id="FacultyNameError"><?php echo htmlspecialchars($FacultyNameError); ?></p></td>
                </tr>
                <tr>
                    <td><label for="FacultyEmail">Email:</label></td>
                    <td><input type="email" id="FacultyEmail" placeholder="Enter email address" name="FacultyEmail" value="<?php echo htmlspecialchars($FacultyEmail); ?>">
                        <p class="error" id="FacultyEmailError"><?php echo htmlspecialchars($FacultyEmailError); ?></p></td>
                </tr>
                <tr>
                    <td><label for="FacultyPhone">Phone:</label></td>
                    <td><input type="tel" id="FacultyPhone" placeholder="Enter phone number" name="FacultyPhone" value="<?php echo htmlspecialchars($FacultyPhone); ?>">
                     
                        <p class="error" id="FacultyPhoneError"><?php echo htmlspecialchars($FacultyPhoneError); ?></p></td>
                </tr>
                <tr>
                    <td>Gender:</td>
                    <td><label class="choice"><input type="radio" name="gender" value="Male" <?php if ($gender === "Male") echo "checked"; ?>> Male</label><label class="choice"><input type="radio" name="gender" value="Female" <?php if ($gender === "Female") echo "checked"; ?>> Female</label><label class="choice"><input type="radio" name="gender" value="Other" <?php if ($gender === "Other") echo "checked"; ?>> Other</label>
                        <p class="error" id="GenderError"><?php echo htmlspecialchars($GenderError); ?></p></td>
                </tr>
                <tr>
                    <td><label for="Department">Department:</label></td>
                    <td><select id="Department" name="Department"><option value="">-- Select --</option><option <?php if ($Department === "CSE") echo "selected"; ?>>CSE</option><option <?php if ($Department === "EEE") echo "selected"; ?>>EEE</option><option <?php if ($Department === "BBA") echo "selected"; ?>>BBA</option><option <?php if ($Department === "English") echo "selected"; ?>>English</option><option <?php if ($Department === "Mathematics") echo "selected"; ?>>Mathematics</option></select>
                        <p class="error" id="DepartmentError"><?php echo htmlspecialchars($DepartmentError); ?></p></td>
                </tr>
                <tr>
                    <td><label for="Designation">Designation:</label></td>
                    <td><select id="Designation" name="Designation"><option value="">-- Select --</option><option <?php if ($Designation === "Lecturer") echo "selected"; ?>>Lecturer</option><option <?php if ($Designation === "Assistant Professor") echo "selected"; ?>>Assistant Professor</option><option <?php if ($Designation === "Associate Professor") echo "selected"; ?>>Associate Professor</option><option <?php if ($Designation === "Professor") echo "selected"; ?>>Professor</option></select>
                        <p class="error" id="DesignationError"><?php echo htmlspecialchars($DesignationError); ?></p></td>
                </tr>
                <tr>
                    <td><label for="UserName">Username:</label></td>
                    <td><input type="text" id="UserName" placeholder="Enter username" name="UserName" value="<?php echo htmlspecialchars($UserName); ?>">
                        <p class="hint">Start with a letter; letters, numbers, underscore</p>
                        <p class="error" id="UserNameError"><?php echo htmlspecialchars($UserNameError); ?></p></td>
                </tr>
                <tr>
                    <td><label for="Password">Password:</label></td>
                    <td><input type="password" id="Password" name="Password">
                        <p class="hint">At least 8 characters, with uppercase, lowercase and a number</p>
                        <p class="error" id="PasswordError"><?php echo htmlspecialchars($PasswordError); ?></p></td>
                </tr>
                <tr>
                    <td><label for="ConfirmPassword">Confirm Password:</label></td>
                    <td><input type="password" id="ConfirmPassword" name="ConfirmPassword">
                        <p class="error" id="ConfirmPasswordError"><?php echo htmlspecialchars($ConfirmPasswordError); ?></p></td>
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
            <input type="submit" class="btn" value="Create Account">
            <input type="reset" class="btn btn-gray" value="Reset" onclick="window.location.href = window.location.pathname; return false;">
        </div>
    </form>
</body>
</html>
