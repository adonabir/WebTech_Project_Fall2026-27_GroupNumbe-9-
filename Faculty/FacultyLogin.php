<?php
// Server-side validation of this page (runs when the form is submitted)
require "../includes/validation.php";
require "../includes/auth.php";

if (current_user("faculty") !== null) {
    header("Location: PostAssignment.php");   // already logged in
    exit;
}

$message = "";
$ok = false;

$FacultyID = $Password = "";
$FacultyIDError = $PasswordError = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $FacultyID = strtoupper(test_input($_POST["FacultyID"] ?? ""));
    $Password  = raw_input($_POST["Password"] ?? "");

    $FacultyIDError = check_pattern($FacultyID, "/^FAC-[0-9]{4}$/", "Faculty ID");
    $PasswordError  = check_password($Password);

    if (!$FacultyIDError && !$PasswordError) {
        if (attempt_login("faculty", $FacultyID, $Password, isset($_POST["Remember"]))) {
            header("Location: PostAssignment.php");
            exit;
        }
        $message = "&#9888; Wrong Faculty ID or password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faculty Login</title>
    <link rel="stylesheet" href="../Design/FacultyStyle.css">
    <script src="../JS/Common.js"></script>
    <script src="JS/FacultyLogin.js"></script>
</head>
<body>
    <div class="header">
        <h1>Faculty Login</h1>
    </div>
    <div class="topnav">
        <a href="../index.php">Home</a>
        <a href="FacultyLogin.php" class="active">Login</a>
        <a href="FacultyRegistration.php">Registration</a>
        <a href="PostAssignment.php">Assignment</a>
        <a href="SetSchedule.php">Schedule</a>
        <a href="LeaveApplication.php">Leave</a>
        <a href="GradeSubmission.php">Grades</a>
    </div>
    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" onsubmit="return validateFacultyLogin()" onreset="clearAllErrors()" novalidate>
        <fieldset>
            <legend>Sign In</legend>
            <table>
                <tr>
                    <td><label for="FacultyID">Faculty ID:</label></td>
                    <td><input type="text" id="FacultyID" placeholder="e.g. FAC-1234" name="FacultyID" value="<?php echo htmlspecialchars($FacultyID); ?>">
                        <p class="error" id="FacultyIDError"><?php echo htmlspecialchars($FacultyIDError); ?></p></td>
                </tr>
                <tr>
                    <td><label for="Password">Password:</label></td>
                    <td><input type="password" id="Password" placeholder="Enter password" name="Password">
                        <p class="error" id="PasswordError"><?php echo htmlspecialchars($PasswordError); ?></p></td>
                </tr>
            </table>
            <p><label class="choice"><input type="checkbox" id="Remember" name="Remember"> Remember me</label></p>
        </fieldset>
        <div class="form-actions">
            <?php if ($message !== "") { ?>
            <p id="ResultText" class="<?php echo $ok ? "success" : "failed"; ?>"><?php echo $message; ?></p>
            <?php } elseif ($_SERVER["REQUEST_METHOD"] == "POST" && !$ok) { ?>
            <p id="ResultText" class="failed">Please fix the errors marked in red.</p>
            <?php } else { ?>
            <p id="ResultText"></p>
            <?php } ?>
            <input type="submit" id="submit" value="Login">
            <input type="reset" id="reset" value="Reset" onclick="window.location.href = window.location.pathname; return false;">
        </div>
        <p style="text-align: center; font-size: 14px;">New faculty? <a href="FacultyRegistration.php" style="color: #0f4c81; font-weight: 600;">Register here</a></p>
    </form>
    <div class="footer">
        <h5>Faculty Portal Module</h5>
    </div>
</body>
</html>
