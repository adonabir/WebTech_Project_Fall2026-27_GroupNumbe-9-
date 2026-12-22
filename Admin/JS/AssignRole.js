console.log("AssignRole.js Connected");
function validateAssignRole() {
    let validID = validatePattern("UserID", "UserIDError", "User ID", /^(FAC-[0-9]{4}|ADM-[0-9]{4}|[0-9]{2}-[0-9]{5}-[0-9])$/);
    let validCurrent = validateSelect("CurrentRole", "CurrentRoleError", "Current role");
    let validNew = validateSelect("NewRole", "NewRoleError", "New role");
    let validReason = validateTextLength("Reason", "ReasonError", "Reason", 10, 200);
    let validConfirm = validateConfirm("ConfirmBox", "ConfirmBoxError");
    if (validNew && document.getElementById("NewRole").value === document.getElementById("CurrentRole").value) {
        showError("NewRoleError", "New role must be different from current role");
        validNew = false;
    }
    let isValid = validID && validCurrent && validNew && validReason && validConfirm;
    if (!isValid) {
        showResult(false);
    }
    return isValid;   // true = send to PHP, which validates again
}
