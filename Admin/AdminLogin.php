<?php
// Server-side validation of this page (runs when the form is submitted)
require "../includes/validation.php";
require "../includes/auth.php";

if (current_user("admin") !== null) {
    header("Location: AdminDashboard.php");   // already logged in
    exit;
}

$message = "";
$ok = false;

$AdminID = $Password = $ShowPassword = "";
$AdminIDError = $PasswordError = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $AdminID  = strtoupper(test_input($_POST["AdminID"] ?? ""));
    $Password = raw_input($_POST["Password"] ?? "");

    $AdminIDError  = check_pattern($AdminID, "/^ADM-[0-9]{4}$/", "Admin ID");
    $PasswordError = check_password($Password);

    if (!$AdminIDError && !$PasswordError) {
        if (attempt_login("admin", $AdminID, $Password, isset($_POST["Remember"]))) {
            header("Location: AdminDashboard.php");
            exit;
        }
        $message = "&#9888; Wrong Admin ID or password.";
    }
    $ok = false;
}
?>
<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administrator Login</title>
    <link rel="stylesheet" href="../Design/AdminStyle.css">
    <script src="../JS/Common.js"></script>
    <script src="JS/AdminCommon.js"></script>
    <script src="JS/AdminLogin.js"></script>
</head>
<body>
    <div class="header">
        <img src="../Images/logo.png" alt="University Logo" class="logo" onerror="this.style.display='none'">
        <h1>Administrator Login</h1>
    </div>
    <div class="topnav">
        <a href="../index.php">Home</a>
        <a href="AdminLogin.php" class="active">Login</a>
    </div>
    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" onsubmit="return validateAdminLogin()" onreset="clearAllErrors()" novalidate>
        <fieldset>
            <legend>Sign In</legend>
            <table>
                <tr>
                    <td><label for="AdminID">Admin ID:</label></td>
                    <td><input type="text" id="AdminID" placeholder="Enter Admin ID" name="AdminID" value="<?php echo htmlspecialchars($AdminID); ?>">
                        <p class="error" id="AdminIDError"><?php echo htmlspecialchars($AdminIDError); ?></p></td>
                </tr>
                <tr>
                    <td><label for="Password">Password:</label></td>
                    <td><input type="password" id="Password" placeholder="Enter password" name="Password">
                        <label class="choice"><input type="checkbox" id="ShowPassword" onclick="togglePassword()" name="ShowPassword" <?php if ($ShowPassword !== "") echo "checked"; ?>> Show password</label>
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
            <input type="submit" class="btn" value="Login">
            <input type="reset" class="btn btn-gray" value="Reset" onclick="window.location.href = window.location.pathname; return false;">
        </div>
    </form>
</body>
</html>
