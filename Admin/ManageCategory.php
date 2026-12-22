<?php
require "../includes/auth.php";
$userId = require_login("admin");
// Server-side validation of this page (runs when the form is submitted)
require "../includes/validation.php";

$message = "";
$ok = false;

$CategoryName = $action = $Description = $ConfirmBox = "";
$CategoryNameError = $ActionError = $DescriptionError = $ConfirmBoxError = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $CategoryName = test_input($_POST["CategoryName"] ?? "");
    $action       = test_input($_POST["action"] ?? "");
    $Description  = test_input($_POST["Description"] ?? "");
    $ConfirmBox   = test_input($_POST["ConfirmBox"] ?? "");

    $CategoryNameError = check_length($CategoryName, "Category name", 3, 30);
    $ActionError       = check_choice($action, ["Add", "Rename", "Delete"], "Action");
    $DescriptionError  = check_length($Description, "Description", 10, 100);
    $ConfirmBoxError   = check_checkbox($ConfirmBox, "Please tick the confirmation box");

    $ok = !$CategoryNameError && !$ActionError && !$DescriptionError && !$ConfirmBoxError;
    if ($ok) {
        $message = htmlspecialchars("Category '$CategoryName': $action completed successfully!");
    }
}
?>
<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Resource Categories</title>
    <link rel="stylesheet" href="../Design/AdminStyle.css">
    <script src="../JS/Common.js"></script>
    <script src="JS/AdminCommon.js"></script>
    <script src="JS/ManageCategory.js"></script>
</head>
<body>
    <div class="header">
        <img src="../Images/logo.png" alt="University Logo" class="logo" onerror="this.style.display='none'">
        <h1>Manage Resource Categories</h1>
    </div>
    <div class="topnav">
        <a href="../index.php">Home</a>
        <a href="AdminDashboard.php">Dashboard</a>
        <a href="CreateFaculty.php">Faculty</a>
        <a href="AssignRole.php">Roles</a>
        <a href="ManageUsers.php">Users</a>
        <a href="ApproveResource.php">Approve</a>
        <a href="ManageResources.php">Resources</a>
        <a href="ManageContent.php">Content</a>
        <a href="ManageCourses.php">Courses</a>
        <a href="ManageCategory.php" class="active">Categories</a>
        <a href="<?php echo htmlspecialchars(logout_url()); ?>">Logout</a>
    </div>
    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" onsubmit="return validateManageCategory()" onreset="clearAllErrors()" novalidate>
        <fieldset>
            <legend>Category Details</legend>
            <table>
                <tr>
                    <td><label for="CategoryName">Category Name:</label></td>
                    <td><input type="text" id="CategoryName" placeholder="Enter category name" name="CategoryName" value="<?php echo htmlspecialchars($CategoryName); ?>">
                        <p class="error" id="CategoryNameError"><?php echo htmlspecialchars($CategoryNameError); ?></p></td>
                </tr>
                <tr>
                    <td>Action:</td>
                    <td><label class="choice"><input type="radio" name="action" value="Add" <?php if ($action === "Add") echo "checked"; ?>> Add</label><label class="choice"><input type="radio" name="action" value="Rename" <?php if ($action === "Rename") echo "checked"; ?>> Rename</label><label class="choice"><input type="radio" name="action" value="Delete" <?php if ($action === "Delete") echo "checked"; ?>> Delete</label>
                        <p class="error" id="ActionError"><?php echo htmlspecialchars($ActionError); ?></p></td>
                </tr>
                <tr>
                    <td><label for="Description">Description:</label></td>
                    <td><textarea id="Description" placeholder="Short description" name="Description"><?php echo htmlspecialchars($Description); ?></textarea>
                        <p class="error" id="DescriptionError"><?php echo htmlspecialchars($DescriptionError); ?></p></td>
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
            <input type="submit" class="btn" value="Save Category">
            <input type="reset" class="btn btn-gray" value="Reset" onclick="window.location.href = window.location.pathname; return false;">
        </div>
    </form>
</body>
</html>
