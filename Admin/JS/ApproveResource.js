console.log("ApproveResource.js Connected");
function validateApproveResource() {
    let validID = validatePattern("ResourceID", "ResourceIDError", "Resource ID", /^RES-[0-9]{4}$/);
    let validDecision = validateRadio("decision", "DecisionError", "Decision");
    let validRemark = validateTextLength("Remark", "RemarkError", "Remark", 5, 200);
    let validConfirm = validateConfirm("ConfirmBox", "ConfirmBoxError");
    let isValid = validID && validDecision && validRemark && validConfirm;
    if (!isValid) {
        showResult(false);
    }
    return isValid;   // true = send to PHP, which validates again
}
