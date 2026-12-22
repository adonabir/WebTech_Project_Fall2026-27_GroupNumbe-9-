console.log("ManageResources.js Connected");
function validateManageResources() {
    let validAction = validateRadio("action", "ActionError", "Action");
    let validTitle = validateTextLength("ResourceTitle", "ResourceTitleError", "Title", 5, 60);
    let validCode = validatePattern("CourseCode", "CourseCodeError", "Course Code", /^[A-Z]{3}[0-9]{3,4}$/);
    let validCategory = validateSelect("Category", "CategoryError", "Category");
    let validDescription = validateTextLength("Description", "DescriptionError", "Description", 10, 200);
    let validFile = true;
    if (getRadioValue("action") === "Upload") {
        validFile = validateFile("ResourceFile", "ResourceFileError", ["pdf", "docx", "pptx"]);
    } else {
        clearError("ResourceFileError");
    }
    let validConfirm = validateConfirm("ConfirmBox", "ConfirmBoxError");
    let isValid = validAction && validTitle && validCode && validCategory && validDescription && validFile && validConfirm;
    if (!isValid) {
        showResult(false);
    }
    return isValid;   // true = send to PHP, which validates again
}
