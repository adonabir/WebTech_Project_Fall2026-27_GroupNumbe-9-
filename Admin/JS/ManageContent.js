console.log("ManageContent.js Connected");
function validateManageContent() {
    let validID = validatePattern("ContentID", "ContentIDError", "Content ID", /^CNT-[0-9]{4}$/);
    let validType = validateSelect("ContentType", "ContentTypeError", "Content type");
    let validAction = validateRadio("action", "ActionError", "Action");
    let validReason = validateTextLength("Reason", "ReasonError", "Reason", 10, 200);
    let validConfirm = validateConfirm("ConfirmBox", "ConfirmBoxError");
    let isValid = validID && validType && validAction && validReason && validConfirm;
    if (!isValid) {
        showResult(false);
    }
    return isValid;   // true = send to PHP, which validates again
}
