<?php
require "../includes/auth.php";
$userId = require_login("admin");
// Server-side validation of this page (runs when the form is submitted)
require "../includes/validation.php";

$message = "";
$ok = false;

$ResourceID = $decision = $Remark = $ConfirmBox = "";
$ResourceIDError = $DecisionError = $RemarkError = $ConfirmBoxError = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $ResourceID = strtoupper(test_input($_POST["ResourceID"] ?? ""));
    $decision   = test_input($_POST["decision"] ?? "");
    $Remark     = test_input($_POST["Remark"] ?? "");
    $ConfirmBox = test_input($_POST["ConfirmBox"] ?? "");

    $ResourceIDError = check_pattern($ResourceID, "/^RES-[0-9]{4}$/", "Resource ID");
    $DecisionError   = check_choice($decision, ["Approve", "Reject"], "Decision");
    $RemarkError     = check_length($Remark, "Remark", 5, 200);
    $ConfirmBoxError = check_checkbox($ConfirmBox, "Please tick the confirmation box");

    $ok = !$ResourceIDError && !$DecisionError && !$RemarkError && !$ConfirmBoxError;
    if ($ok) {
        $message = htmlspecialchars("Resource $ResourceID has been " . strtolower($decision) . "d successfully!");
    }
}
?>
<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Approve or Reject Resources</title>
    <link rel="stylesheet" href="../Design/AdminStyle.css">
    <script src="../JS/Common.js"></script>
    <script src="JS/AdminCommon.js"></script>
    <script src="JS/ApproveResource.js"></script>
</head>
<body>
    <div class="header">
        <img src="../Images/logo.png" alt="University Logo" class="logo" onerror="this.style.display='none'">
        <h1>Approve or Reject Resources</h1>
    </div>
    <div class="topnav">
        <a href="../index.php">Home</a>
        <a href="AdminDashboard.php">Dashboard</a>
        <a href="CreateFaculty.php">Faculty</a>
        <a href="AssignRole.php">Roles</a>
        <a href="ManageUsers.php">Users</a>
        <a href="ApproveResource.php" class="active">Approve</a>
        <a href="ManageResources.php">Resources</a>
        <a href="ManageContent.php">Content</a>
        <a href="ManageCourses.php">Courses</a>
        <a href="ManageCategory.php">Categories</a>
        <a href="<?php echo htmlspecialchars(logout_url()); ?>">Logout</a>
    </div>
    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" onsubmit="return validateApproveResource()" onreset="clearAllErrors()" novalidate>
        <fieldset>
            <legend>Resource Review</legend>
            <table>
                <tr>
                    <td><label for="ResourceID">Resource ID:</label></td>
                    <td><input type="text" id="ResourceID" placeholder="e.g. RES-1234" name="ResourceID" value="<?php echo htmlspecialchars($ResourceID); ?>">
                        <p class="error" id="ResourceIDError"><?php echo htmlspecialchars($ResourceIDError); ?></p></td>
                </tr>
                <tr>
                    <td>Decision:</td>
                    <td><label class="choice"><input type="radio" name="decision" value="Approve" <?php if ($decision === "Approve") echo "checked"; ?>> Approve</label><label class="choice"><input type="radio" name="decision" value="Reject" <?php if ($decision === "Reject") echo "checked"; ?>> Reject</label>
                        <p class="error" id="DecisionError"><?php echo htmlspecialchars($DecisionError); ?></p></td>
                </tr>
                <tr>
                    <td><label for="Remark">Remark:</label></td>
                    <td><textarea id="Remark" placeholder="Write a short remark" name="Remark"><?php echo htmlspecialchars($Remark); ?></textarea>
                        <p class="error" id="RemarkError"><?php echo htmlspecialchars($RemarkError); ?></p></td>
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
            <input type="submit" class="btn" value="Submit Decision">
            <input type="reset" class="btn btn-gray" value="Reset" onclick="window.location.href = window.location.pathname; return false;">
        </div>
    </form>
</body>
</html>
