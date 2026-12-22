<?php
require "../includes/auth.php";
$userId = require_login("admin");
// Server-side validation of this page (runs when the form is submitted)
require "../includes/validation.php";

$message = "";
$ok = false;

$action = $ResourceTitle = $CourseCode = $Category = $Description = $ConfirmBox = "";
$ActionError = $ResourceTitleError = $CourseCodeError = $CategoryError = "";
$DescriptionError = $ResourceFileError = $ConfirmBoxError = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $action        = test_input($_POST["action"] ?? "");
    $ResourceTitle = test_input($_POST["ResourceTitle"] ?? "");
    $CourseCode    = strtoupper(test_input($_POST["CourseCode"] ?? ""));
    $Category      = test_input($_POST["Category"] ?? "");
    $Description   = test_input($_POST["Description"] ?? "");
    $ConfirmBox    = test_input($_POST["ConfirmBox"] ?? "");

    $ActionError        = check_choice($action, ["Upload", "Update", "Delete"], "Action");
    $ResourceTitleError = check_length($ResourceTitle, "Title", 5, 60);
    $CourseCodeError    = check_pattern($CourseCode, "/^[A-Z]{3}[0-9]{3,4}$/", "Course Code");
    $CategoryError      = check_choice($Category, ["Lecture Notes", "Formula Library", "Programming", "Question Bank"], "Category");
    $DescriptionError   = check_length($Description, "Description", 10, 200);
    if ($action === "Upload") {
        $ResourceFileError = check_file("ResourceFile", ["pdf", "docx", "pptx"]);
    }
    $ConfirmBoxError = check_checkbox($ConfirmBox, "Please tick the confirmation box");

    $ok = !$ActionError && !$ResourceTitleError && !$CourseCodeError && !$CategoryError
        && !$DescriptionError && !$ResourceFileError && !$ConfirmBoxError;
    if ($ok) {
        $message = htmlspecialchars("Resource '$ResourceTitle': $action completed successfully!");
    }
}
?>
<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Academic Resources</title>
    <link rel="stylesheet" href="../Design/AdminStyle.css">
    <script src="../JS/Common.js"></script>
    <script src="JS/AdminCommon.js"></script>
    <script src="JS/ManageResources.js"></script>
</head>
<body>
    <div class="header">
        <img src="../Images/logo.png" alt="University Logo" class="logo" onerror="this.style.display='none'">
        <h1>Manage Academic Resources</h1>
    </div>
    <div class="topnav">
        <a href="../index.php">Home</a>
        <a href="AdminDashboard.php">Dashboard</a>
        <a href="CreateFaculty.php">Faculty</a>
        <a href="AssignRole.php">Roles</a>
        <a href="ManageUsers.php">Users</a>
        <a href="ApproveResource.php">Approve</a>
        <a href="ManageResources.php" class="active">Resources</a>
        <a href="ManageContent.php">Content</a>
        <a href="ManageCourses.php">Courses</a>
        <a href="ManageCategory.php">Categories</a>
        <a href="<?php echo htmlspecialchars(logout_url()); ?>">Logout</a>
    </div>
    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" enctype="multipart/form-data" onsubmit="return validateManageResources()" onreset="clearAllErrors()" novalidate>
        <fieldset>
            <legend>Resource Details</legend>
            <table>
                <tr>
                    <td>Action:</td>
                    <td><label class="choice"><input type="radio" name="action" value="Upload" <?php if ($action === "Upload") echo "checked"; ?>> Upload</label><label class="choice"><input type="radio" name="action" value="Update" <?php if ($action === "Update") echo "checked"; ?>> Update</label><label class="choice"><input type="radio" name="action" value="Delete" <?php if ($action === "Delete") echo "checked"; ?>> Delete</label>
                        <p class="error" id="ActionError"><?php echo htmlspecialchars($ActionError); ?></p></td>
                </tr>
                <tr>
                    <td><label for="ResourceTitle">Resource Title:</label></td>
                    <td><input type="text" id="ResourceTitle" placeholder="Enter title" name="ResourceTitle" value="<?php echo htmlspecialchars($ResourceTitle); ?>">
                        <p class="error" id="ResourceTitleError"><?php echo htmlspecialchars($ResourceTitleError); ?></p></td>
                </tr>
                <tr>
                    <td><label for="CourseCode">Course Code:</label></td>
                    <td><input type="text" id="CourseCode" placeholder="e.g. CSE3215" name="CourseCode" value="<?php echo htmlspecialchars($CourseCode); ?>">
                        <p class="error" id="CourseCodeError"><?php echo htmlspecialchars($CourseCodeError); ?></p></td>
                </tr>
                <tr>
                    <td><label for="Category">Category:</label></td>
                    <td><select id="Category" name="Category"><option value="">-- Select --</option><option <?php if ($Category === "Lecture Notes") echo "selected"; ?>>Lecture Notes</option><option <?php if ($Category === "Formula Library") echo "selected"; ?>>Formula Library</option><option <?php if ($Category === "Programming") echo "selected"; ?>>Programming</option><option <?php if ($Category === "Question Bank") echo "selected"; ?>>Question Bank</option></select>
                        <p class="error" id="CategoryError"><?php echo htmlspecialchars($CategoryError); ?></p></td>
                </tr>
                <tr>
                    <td><label for="Description">Description:</label></td>
                    <td><textarea id="Description" placeholder="Short description" name="Description"><?php echo htmlspecialchars($Description); ?></textarea>
                        <p class="error" id="DescriptionError"><?php echo htmlspecialchars($DescriptionError); ?></p></td>
                </tr>
                <tr>
                    <td><label for="ResourceFile">Resource File:</label></td>
                    <td><input type="file" id="ResourceFile" name="ResourceFile">
                        <p class="hint">upload a file</p>
                        <p class="error" id="ResourceFileError"><?php echo htmlspecialchars($ResourceFileError); ?></p></td>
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
            <input type="submit" class="btn" value="Save Resource">
            <input type="reset" class="btn btn-gray" value="Reset" onclick="window.location.href = window.location.pathname; return false;">
        </div>
    </form>
</body>
</html>
