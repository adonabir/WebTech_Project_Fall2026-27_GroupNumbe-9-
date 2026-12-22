console.log("DeadlineTracker.js Connected");

// Allowed date window for each type, counted in days from today (an object of objects).
// A final exam must be planned at least 14 days ahead, a quiz can be tomorrow ...
let eventRules = {
    "Quiz":       { min: 1,  max: 30 },
    "Assignment": { min: 1,  max: 60 },
    "Project":    { min: 7,  max: 120 },
    "Midterm":    { min: 7,  max: 90 },
    "Final":      { min: 14, max: 150 }
};

// Called by <select id="EventType" onchange="showDateHint()">
// Writes the allowed range of the chosen type under the date field
function showDateHint()
{
    let type = document.getElementById("EventType").value;
    let hint = document.getElementById("DateHint");

    if (type === "")
    {
        hint.innerHTML = "Select the type first to see the allowed dates";
    }
    else
    {
        let rule = eventRules[type];
        hint.innerHTML = type + ": from " + rule.min + " to " + rule.max + " days from today";
    }
}

// Date rule depends on the type (uses validateDateWindow from Common.js)
function validateEventDate()
{
    let type = document.getElementById("EventType").value;
    let min = 0;
    let max = 365;

    if (type !== "")
    {
        min = eventRules[type].min;
        max = eventRules[type].max;
    }
    return validateDateWindow("EventDate", "EventDateError", "Date", min, max);
}

// Show the "remind before" row only when the checkbox is ticked
function toggleReminder()
{
    let row = document.getElementById("ReminderRow");
    if (document.getElementById("Remind").checked)
    {
        row.style.display = "table-row";
    }
    else
    {
        row.style.display = "none";
        clearError("RemindDaysError");
    }
}

// Reminder (only when the box is ticked): a day count must be chosen,
// and it must be LESS than the days left, or the reminder would already be in the past.
function validateReminder()
{
    if (!document.getElementById("Remind").checked)
    {
        return true;
    }
    if (!validateSelect("RemindDays", "RemindDaysError", "Reminder days"))
    {
        return false;
    }

    let dateValue = document.getElementById("EventDate").value;
    if (dateValue === "")
    {
        return true;    // the date error is already shown, nothing to compare
    }

    let daysLeft = daysBetween(getToday(), makeDate(dateValue));
    let remindDays = Number(document.getElementById("RemindDays").value);

    if (remindDays >= daysLeft)
    {
        showError("RemindDaysError", "Only " + daysLeft + " day(s) left, so choose a shorter reminder");
        return false;
    }
    return true;
}

// Notes are optional, but if something is typed it can be at most 150 characters
function validateOptionalNotes()
{
    let notes = document.getElementById("Notes").value.trim();

    if (notes === "")
    {
        clearError("NotesError");
        return true;
    }
    return validateTextLength("Notes", "NotesError", "Notes", 1, 150);
}

// Called by <form onsubmit="return validateDeadlineForm()">
function validateDeadlineForm()
{
    let validID       = validatePattern("StudentID", "StudentIDError", "Student ID", /^[0-9]{2}-[0-9]{5}-[0-9]$/, "22-12345-1");
    let validCode     = validatePattern("CourseCode", "CourseCodeError", "Course code", /^[A-Z]{3} [0-9]{4}$/, "CSC 3215");
    let validTitle    = validateTextLength("CourseTitle", "CourseTitleError", "Course title", 3, 50);
    let validType     = validateSelect("EventType", "EventTypeError", "Type");
    let validDate     = validateEventDate();
    let validTime     = validateTime("EventTime", "EventTimeError", "Time", "08:00", "23:59");
    let validMarks    = validateDecimal("Marks", "MarksError", "Total marks", 1, 100);
    let validPriority = validateRadio("priority", "PriorityError", "Priority");
    let validReminder = validateReminder();
    let validNotes    = validateOptionalNotes();

    let isValid = validID && validCode && validTitle && validType && validDate && validTime &&
                  validMarks && validPriority && validReminder && validNotes;

    if (!isValid) {
        showResult(false);
    }
    return isValid;   // true = send to PHP, which validates again
}

// Called by onreset: clear errors, hide the reminder row, reset the hint and the counter
function resetDeadlineForm()
{
    clearAllErrors();
    document.getElementById("ReminderRow").style.display = "none";
    document.getElementById("DateHint").innerHTML = "Select the type first to see the allowed dates";
    let counter = document.getElementById("NotesCount");
    counter.innerHTML = "0 / 150 characters";
    counter.style.color = "";
}
