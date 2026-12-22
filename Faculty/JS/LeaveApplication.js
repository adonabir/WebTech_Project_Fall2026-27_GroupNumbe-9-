function validateLeaveForm() {
    let validType = validateSelect("LeaveType", "LeaveTypeError", "Leave type");
    let validFrom = validateDateWindow("FromDate", "FromError", "From date", 0, 90);
    let validTo = validateDateWindow("ToDate", "ToError", "To date", 0, 120);
    let validReason = validateTextLength("Reason", "ReasonError", "Reason", 10, 200);
    if (validFrom && validTo && document.getElementById("ToDate").value < document.getElementById("FromDate").value) {
        showError("ToError", "To date cannot be before the from date");
        validTo = false;
    }
    let isValid = validType && validFrom && validTo && validReason;
    if (!isValid) {
        showResult(false);
    }
    return isValid;   // true = send to PHP, which validates again
}
