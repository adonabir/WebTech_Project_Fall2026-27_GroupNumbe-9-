function validateScheduleForm() {
    let validRoom = validatePattern("RoomNo", "RoomError", "Office Room No", /^R-[0-9]{3}$/);
    let validDay = validateSelect("Day", "DayError", "Day");
    let validStart = validateTime("StartTime", "StartError", "Start time", "08:00", "20:00");
    let validEnd = validateTime("EndTime", "EndError", "End time", "09:00", "21:00");
    if (validStart && validEnd && document.getElementById("EndTime").value <= document.getElementById("StartTime").value) {
        showError("EndError", "End time must be after the start time");
        validEnd = false;
    }
    let isValid = validRoom && validDay && validStart && validEnd;
    if (!isValid) {
        showResult(false);
    }
    return isValid;   // true = send to PHP, which validates again
}
