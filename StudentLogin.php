<?php
// Server-side validation of this page (runs when the form is submitted)
require "../includes/validation.php";
require "../includes/auth.php";

if (current_user("student") !== null) {
    header("Location: StudentDashboard.php");   // already logged in
    exit;
}

$message = "";
$ok = false;

$LoginID = $Password = $Remember = "";
$LoginIDError = $PasswordError = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $LoginID  = test_input($_POST["LoginID"] ?? "");
    $Password = raw_input($_POST["Password"] ?? "");
    $Remember = test_input($_POST["Remember"] ?? "");

    // Student ID (22-12345-1) OR university email (.edu)
    $isID    = preg_match("/^[0-9]{2}-[0-9]{5}-[0-9]$/", $LoginID);
    $isEmail = preg_match("/^[^\s@]+@[^\s@]+\.edu(\.[a-z]{2})?$/i", $LoginID);

    if ($LoginID === "") {
        $LoginIDError = "Please enter your student ID or email";
    } elseif (!$isID && !$isEmail) {
        $LoginIDError = "Enter a valid student ID (22-12345-1) or university email (name@aiub.edu)";
    }
    $PasswordError = check_password($Password);

    if (!$LoginIDError && !$PasswordError) {
        if (attempt_login("student", $LoginID, $Password, isset($_POST["Remember"]))) {
            header("Location: StudentDashboard.php");
            exit;
        }
        $message = "&#9888; Wrong ID/email or password.";
    }
}

if (isset($_GET["registered"])) {
    $message = "Registration successful. Please log in.";
    $ok = true;
}
?>
<!DOCTYPE html>
<html lang="en-US">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Student Login</title>
        <link rel="stylesheet" href="../Design/Style.css">
        <script src="../JS/Common.js"></script>
        <script src="JS/StudentLogin.js"></script>
    </head>

    <body class="student">
        <!-- split layout: coloured side panel with the menu, white panel with the form -->
        <div class="login-wrap">

            <div class="login-side">
                <img src="../Images/logo.png" class="side-logo" alt="AIUB Logo">
                <h2>Welcome, Student</h2>
                <p>Sign in to use your GPA calculator, deadlines and opportunities.</p>

                <div class="side-nav">
                    <a href="../index.php">Home</a>
                    <a href="StudentLogin.php" class="active">Login</a>
                    <a href="StudentRegistration.php">Registration</a>
                    <a href="StudentDashboard.php">Dashboard</a>
                    <a href="GpaCalculator.php">GPA Calculator</a>
                    <a href="DeadlineTracker.php">Deadlines</a>
                    <a href="Opportunity.php">Opportunities</a>
                </div>
            </div>

            <div class="login-main">
                <h1>Student Login</h1>

                <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" onsubmit="return validateStudentLogin()" onreset="clearAllErrors()" novalidate>

                    <div class="field">
                        <label for="LoginID">Student ID or Email</label>
                        <input type="text" id="LoginID" placeholder="22-12345-1 or name@aiub.edu" name="LoginID" value="<?php echo htmlspecialchars($LoginID); ?>">
                        <p class="error" id="LoginIDError"><?php echo htmlspecialchars($LoginIDError); ?></p>
                    </div>

                    <div class="field">
                        <label for="Password">Password</label>
                        <input type="password" id="Password" placeholder="Enter password" name="Password">
                        <label class="choice"><input type="checkbox" onclick="togglePassword('Password', this)" name="None"> Show password</label>
                        <p class="error" id="PasswordError"><?php echo htmlspecialchars($PasswordError); ?></p>
                    </div>

                    <div class="field">
                        <label class="choice"><input type="checkbox" id="Remember" name="Remember" <?php if ($Remember !== "") echo "checked"; ?>> Remember me</label>
                    </div>

                    <?php if ($message !== "") { ?>
            <p id="ResultText" class="<?php echo $ok ? "success" : "failed"; ?>"><?php echo $message; ?></p>
            <?php } elseif ($_SERVER["REQUEST_METHOD"] == "POST" && !$ok) { ?>
            <p id="ResultText" class="failed">Please fix the errors marked in red.</p>
            <?php } else { ?>
            <p id="ResultText"></p>
            <?php } ?>

                    <input type="submit" id="submit" value="Login">
                    <input type="reset" id="reset" value="Reset" onclick="window.location.href = window.location.pathname; return false;">
                    <p class="hint">New student? <a href="StudentRegistration.php">Register here</a></p>
                </form>
            </div>

        </div>

        <div class="footer">
            <h5>Created By Tanim</h5>
        </div>
    </body>
</html>
