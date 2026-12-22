console.log("ManageCategory.js Connected");
function validateManageCategory() {
    let validName = validateTextLength("CategoryName", "CategoryNameError", "Category name", 3, 30);
    let validAction = validateRadio("action", "ActionError", "Action");
    let validDescription = validateTextLength("Description", "DescriptionError", "Description", 10, 100);
    let validConfirm = validateConfirm("ConfirmBox", "ConfirmBoxError");
    let isValid = validName && validAction && validDescription && validConfirm;
    if (!isValid) {
        showResult(false);
    }
    return isValid;   // true = send to PHP, which validates again
}
