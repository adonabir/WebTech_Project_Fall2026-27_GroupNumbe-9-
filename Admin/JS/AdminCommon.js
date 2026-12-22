console.log("AdminCommon.js Loaded");

// Checks that the "I confirm" checkbox is ticked
function validateConfirm(boxId, errorId) {
    if (!document.getElementById(boxId).checked) {
        showError(errorId, "Please tick the confirmation box");
        return false;
    }
    clearError(errorId);
    return true;
}
