console.log("ManageUsers.js Connected");
function validateManageUsers() {
    let validID = validatePattern("UserID", "UserIDError", "User ID", /^(FAC-[0-9]{4}|ADM-[0-9]{4}|[0-9]{2}-[0-9]{5}-[0-9])$/);
    let validAction = validateRadio("action", "ActionError", "Action");
    let validDate = validateDateWindow("EffectiveDate", "EffectiveDateError", "Effective date", 0, 30);
    let validReason = validateTextLength("Reason", "ReasonError", "Reason", 10, 200);
    let validConfirm = validateConfirm("ConfirmBox", "ConfirmBoxError");
    let isValid = validID && validAction && validDate && validReason && validConfirm;
    if (!isValid) {
        showResult(false);
    }
    return isValid;   // true = send to PHP, which validates again
}
