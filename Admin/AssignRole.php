<?php
require "../includes/auth.php";
$userId = require_login("admin");
// Server-side validation of this page (runs when the form is submitted)
require "../includes/validation.php";

$message = "";
$ok = false;

$UserID = $CurrentRole = $NewRole = $Reason = $ConfirmBox = "";
$UserIDError = $CurrentRoleError = $NewRoleError = $ReasonError = $ConfirmBoxError = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $UserID      = strtoupper(test_input($_POST["UserID"] ?? ""));
    $CurrentRole = test_input($_POST["CurrentRole"] ?? "");
    $NewRole     = test_input($_POST["NewRole"] ?? "");
    $Reason      = test_input($_POST["Reason"] ?? "");
    $ConfirmBox  = test_input($_POST["ConfirmBox"] ?? "");

    $roles = ["Student", "Faculty", "Administrator"];
    $UserIDError      = check_pattern($UserID, "/^(FAC-[0-9]{4}|ADM-[0-9]{4}|[0-9]{2}-[0-9]{5}-[0-9])$/", "User ID");
    $CurrentRoleError = check_choice($CurrentRole, $roles, "Current role");
    $NewRoleError     = check_choice($NewRole, $roles, "New role");
    if (!$NewRoleError && $NewRole === $CurrentRole) {
        $NewRoleError = "New role must be different from current role";
    }
    $ReasonError     = check_length($Reason, "Reason", 10, 200);
    $ConfirmBoxError = check_checkbox($ConfirmBox, "Please tick the confirmation box");

    $ok = !$UserIDError && !$CurrentRoleError && !$NewRoleError && !$ReasonError && !$ConfirmBoxError;
    if ($ok) {
        $message = htmlspecialchars("Role of $UserID changed from $CurrentRole to $NewRole");
    }
}
?>
<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assign and Change Roles</title>
    <link rel="stylesheet" href="../Design/AdminStyle.css">
    <script src="../JS/Common.js"></script>
    <script src="JS/AdminCommon.js"></script>
    <script src="JS/AssignRole.js"></script>
</head>
<body>
    <div class="header">
        <img src="../Images/logo.png" alt="University Logo" class="logo" onerror="this.style.display='none'">
        <h1>Assign and Change Roles</h1>
    </div>
    <div class="topnav">
        <a href="../index.php">Home</a>
        <a href="AdminDashboard.php">Dashboard</a>
        <a href="CreateFaculty.php">Faculty</a>
        <a href="AssignRole.php" class="active">Roles</a>
        <a href="ManageUsers.php">Users</a>
        <a href="ApproveResource.php">Approve</a>
        <a href="ManageResources.php">Resources</a>
        <a href="ManageContent.php">Content</a>
        <a href="ManageCourses.php">Courses</a>
        <a href="ManageCategory.php">Categories</a>
        <a href="<?php echo htmlspecialchars(logout_url()); ?>">Logout</a>
    </div>
    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" onsubmit="return validateAssignRole()" onreset="clearAllErrors()" novalidate>
        <fieldset>
            <legend>Role Details</legend>
            <table>
                <tr>
                    <td><label for="UserID">User ID:</label></td>
                    <td><input type="text" id="UserID" placeholder="e.g. FAC-1234, 22-12345-1 or ADM-1234" name="UserID" value="<?php echo htmlspecialchars($UserID); ?>">
                        <p class="error" id="UserIDError"><?php echo htmlspecialchars($UserIDError); ?></p></td>
                </tr>
                <tr>
                    <td><label for="CurrentRole">Current Role:</label></td>
                    <td><select id="CurrentRole" name="CurrentRole"><option value="">-- Select --</option><option <?php if ($CurrentRole === "Student") echo "selected"; ?>>Student</option><option <?php if ($CurrentRole === "Faculty") echo "selected"; ?>>Faculty</option><option <?php if ($CurrentRole === "Administrator") echo "selected"; ?>>Administrator</option></select>
                        <p class="error" id="CurrentRoleError"><?php echo htmlspecialchars($CurrentRoleError); ?></p></td>
                </tr>
                <tr>
                    <td><label for="NewRole">New Role:</label></td>
                    <td><select id="NewRole" name="NewRole"><option value="">-- Select --</option><option <?php if ($NewRole === "Student") echo "selected"; ?>>Student</option><option <?php if ($NewRole === "Faculty") echo "selected"; ?>>Faculty</option><option <?php if ($NewRole === "Administrator") echo "selected"; ?>>Administrator</option></select>
                        <p class="error" id="NewRoleError"><?php echo htmlspecialchars($NewRoleError); ?></p></td>
                </tr>
                <tr>
                    <td><label for="Reason">Reason:</label></td>
                    <td><textarea id="Reason" placeholder="Why is the role changing?" name="Reason"><?php echo htmlspecialchars($Reason); ?></textarea>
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
            <input type="submit" class="btn" value="Change Role">
            <input type="reset" class="btn btn-gray" value="Reset" onclick="window.location.href = window.location.pathname; return false;">
        </div>
    </form>
</body>
</html>
