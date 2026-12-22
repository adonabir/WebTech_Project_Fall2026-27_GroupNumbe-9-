<?php
require "../includes/auth.php";
$userId = require_login("admin");
// Server-side validation of this page (runs when the form is submitted)
require "../includes/validation.php";

$message = "";
$ok = false;

$ContentID = $ContentType = $action = $Reason = $ConfirmBox = "";
$ContentIDError = $ContentTypeError = $ActionError = $ReasonError = $ConfirmBoxError = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $ContentID   = strtoupper(test_input($_POST["ContentID"] ?? ""));
    $ContentType = test_input($_POST["ContentType"] ?? "");
    $action      = test_input($_POST["action"] ?? "");
    $Reason      = test_input($_POST["Reason"] ?? "");
    $ConfirmBox  = test_input($_POST["ConfirmBox"] ?? "");

    $ContentIDError   = check_pattern($ContentID, "/^CNT-[0-9]{4}$/", "Content ID");
    $ContentTypeError = check_choice($ContentType, ["Resource", "Academic Notice", "Reported Content"], "Content type");
    $ActionError      = check_choice($action, ["Keep", "Hide", "Delete"], "Action");
    $ReasonError      = check_length($Reason, "Reason", 10, 200);
    $ConfirmBoxError  = check_checkbox($ConfirmBox, "Please tick the confirmation box");

    $ok = !$ContentIDError && !$ContentTypeError && !$ActionError && !$ReasonError && !$ConfirmBoxError;
    if ($ok) {
        $message = htmlspecialchars("Action '$action' applied to content $ContentID");
    }
}
?>
<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage All Content</title>
    <link rel="stylesheet" href="../Design/AdminStyle.css">
    <script src="../JS/Common.js"></script>
    <script src="JS/AdminCommon.js"></script>
    <script src="JS/ManageContent.js"></script>
</head>
<body>
    <div class="header">
        <img src="../Images/logo.png" alt="University Logo" class="logo" onerror="this.style.display='none'">
        <h1>Manage All Content</h1>
    </div>
    <div class="topnav">
        <a href="../index.php">Home</a>
        <a href="AdminDashboard.php">Dashboard</a>
        <a href="CreateFaculty.php">Faculty</a>
        <a href="AssignRole.php">Roles</a>
        <a href="ManageUsers.php">Users</a>
        <a href="ApproveResource.php">Approve</a>
        <a href="ManageResources.php">Resources</a>
        <a href="ManageContent.php" class="active">Content</a>
        <a href="ManageCourses.php">Courses</a>
        <a href="ManageCategory.php">Categories</a>
        <a href="<?php echo htmlspecialchars(logout_url()); ?>">Logout</a>
    </div>
    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" onsubmit="return validateManageContent()" onreset="clearAllErrors()" novalidate>
        <fieldset>
            <legend>Content Details</legend>
            <table>
                <tr>
                    <td><label for="ContentID">Content ID:</label></td>
                    <td><input type="text" id="ContentID" placeholder="e.g. CNT-1234" name="ContentID" value="<?php echo htmlspecialchars($ContentID); ?>">
                        <p class="error" id="ContentIDError"><?php echo htmlspecialchars($ContentIDError); ?></p></td>
                </tr>
                <tr>
                    <td><label for="ContentType">Content Type:</label></td>
                    <td><select id="ContentType" name="ContentType"><option value="">-- Select --</option><option <?php if ($ContentType === "Resource") echo "selected"; ?>>Resource</option><option <?php if ($ContentType === "Academic Notice") echo "selected"; ?>>Academic Notice</option><option <?php if ($ContentType === "Reported Content") echo "selected"; ?>>Reported Content</option></select>
                        <p class="error" id="ContentTypeError"><?php echo htmlspecialchars($ContentTypeError); ?></p></td>
                </tr>
                <tr>
                    <td>Action:</td>
                    <td><label class="choice"><input type="radio" name="action" value="Keep" <?php if ($action === "Keep") echo "checked"; ?>> Keep</label><label class="choice"><input type="radio" name="action" value="Hide" <?php if ($action === "Hide") echo "checked"; ?>> Hide</label><label class="choice"><input type="radio" name="action" value="Delete" <?php if ($action === "Delete") echo "checked"; ?>> Delete</label>
                        <p class="error" id="ActionError"><?php echo htmlspecialchars($ActionError); ?></p></td>
                </tr>
                <tr>
                    <td><label for="Reason">Reason:</label></td>
                    <td><textarea id="Reason" placeholder="Enter reason" name="Reason"><?php echo htmlspecialchars($Reason); ?></textarea>
                        <p class="error" id="ReasonError"><?php echo htmlspecialchars($ReasonError); ?></p></td>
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
            <input type="submit" class="btn" value="Apply Action">
            <input type="reset" class="btn btn-gray" value="Reset" onclick="window.location.href = window.location.pathname; return false;">
        </div>
    </form>
</body>
</html>
