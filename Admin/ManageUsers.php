<?php
require "../includes/auth.php";
$userId = require_login("admin");
// Server-side validation of this page (runs when the form is submitted)
require "../includes/validation.php";

$message = "";
$ok = false;

$UserID = $action = $EffectiveDate = $Reason = $ConfirmBox = "";
$UserIDError = $ActionError = $EffectiveDateError = $ReasonError = $ConfirmBoxError = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $UserID        = strtoupper(test_input($_POST["UserID"] ?? ""));
    $action        = test_input($_POST["action"] ?? "");
    $EffectiveDate = test_input($_POST["EffectiveDate"] ?? "");
    $Reason        = test_input($_POST["Reason"] ?? "");
    $ConfirmBox    = test_input($_POST["ConfirmBox"] ?? "");

    $UserIDError        = check_pattern($UserID, "/^(FAC-[0-9]{4}|ADM-[0-9]{4}|[0-9]{2}-[0-9]{5}-[0-9])$/", "User ID");
    $ActionError        = check_choice($action, ["Suspend", "Deactivate", "Activate"], "Action");
    $EffectiveDateError = check_date_window($EffectiveDate, "Effective date", 0, 30);
    $ReasonError        = check_length($Reason, "Reason", 10, 200);
    $ConfirmBoxError    = check_checkbox($ConfirmBox, "Please tick the confirmation box");

    $ok = !$UserIDError && !$ActionError && !$EffectiveDateError && !$ReasonError && !$ConfirmBoxError;
    if ($ok) {
        $message = htmlspecialchars("Action '$action' applied to account $UserID");
    }
}
?>
<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users and Accounts</title>
    <link rel="stylesheet" href="../Design/AdminStyle.css">
    <script src="../JS/Common.js"></script>
    <script src="JS/AdminCommon.js"></script>
    <script src="JS/ManageUsers.js"></script>
</head>
<body>
    <div class="header">
        <img src="../Images/logo.png" alt="University Logo" class="logo" onerror="this.style.display='none'">
        <h1>Manage Users and Accounts</h1>
    </div>
    <div class="topnav">
        <a href="../index.php">Home</a>
        <a href="AdminDashboard.php">Dashboard</a>
        <a href="CreateFaculty.php">Faculty</a>
        <a href="AssignRole.php">Roles</a>
        <a href="ManageUsers.php" class="active">Users</a>
        <a href="ApproveResource.php">Approve</a>
        <a href="ManageResources.php">Resources</a>
        <a href="ManageContent.php">Content</a>
        <a href="ManageCourses.php">Courses</a>
        <a href="ManageCategory.php">Categories</a>
        <a href="<?php echo htmlspecialchars(logout_url()); ?>">Logout</a>
    </div>
    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" onsubmit="return validateManageUsers()" onreset="clearAllErrors()" novalidate>
        <fieldset>
            <legend>Account Action</legend>
            <table>
                <tr>
                    <td><label for="UserID">User ID:</label></td>
                    <td><input type="text" id="UserID" placeholder="e.g. FAC-1234, 22-12345-1 or ADM-1234" name="UserID" value="<?php echo htmlspecialchars($UserID); ?>">
                        <p class="error" id="UserIDError"><?php echo htmlspecialchars($UserIDError); ?></p></td>
                </tr>
                <tr>
                    <td>Action:</td>
                    <td><label class="choice"><input type="radio" name="action" value="Suspend" <?php if ($action === "Suspend") echo "checked"; ?>> Suspend</label><label class="choice"><input type="radio" name="action" value="Deactivate" <?php if ($action === "Deactivate") echo "checked"; ?>> Deactivate</label><label class="choice"><input type="radio" name="action" value="Activate" <?php if ($action === "Activate") echo "checked"; ?>> Activate</label>
                        <p class="error" id="ActionError"><?php echo htmlspecialchars($ActionError); ?></p></td>
                </tr>
                <tr>
                    <td><label for="EffectiveDate">Effective Date:</label></td>
                    <td><input type="date" id="EffectiveDate" name="EffectiveDate" value="<?php echo htmlspecialchars($EffectiveDate); ?>">
                        <p class="hint">Today up to 30 days ahead</p>
                        <p class="error" id="EffectiveDateError"><?php echo htmlspecialchars($EffectiveDateError); ?></p></td>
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
