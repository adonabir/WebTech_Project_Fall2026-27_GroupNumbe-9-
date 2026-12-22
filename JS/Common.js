// ======================================================================
// Common.js  -  reusable validation functions
// Loaded by ALL pages of the project (Student, Faculty and Admin).
// Each page's own JS file (Student/JS/StudentLogin.js, Student/JS/GpaCalculator.js ...)
// calls these functions with that page's input ids, so the same rule is
// written only once.
//
// Concepts used: getElementById, .value, .trim(), if / else,
//   regular expressions with .test(), querySelectorAll + for loops
//   (radio buttons and checkboxes), arrays (push / join), innerHTML,
//   Date objects (dates and times), style.display (show / hide)
// Every validate... function returns true (valid) or false (invalid).
// ======================================================================
console.log("Common.js Connected");


// ---------- helpers ----------

// Write an error message into the <p class="error"> under a field
function showError(errorId, message)
{
    let box = document.getElementById(errorId);
    if (box)
    {
        box.innerHTML = message;
    }
}

// Remove the error message (field is valid)
function clearError(errorId)
{
    let box = document.getElementById(errorId);
    if (box)
    {
        box.innerHTML = "";
    }
}

// Make user text safe before putting it inside innerHTML (same idea as safeEmail in Lab 5)
function safeText(text)
{
    return text.replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;");
}

// Return the value of the checked radio button in a group ("" if none is checked)
function getRadioValue(groupName)
{
    let options = document.querySelectorAll('input[name="' + groupName + '"]');
    for (let i = 0; i < options.length; i++)
    {
        if (options[i].checked)
        {
            return options[i].value;
        }
    }
    return "";
}

// Turn "YYYY-MM-DD" (the value of <input type="date">) into a Date at midnight
function makeDate(value)
{
    let parts = value.split("-");
    return new Date(parts[0], parts[1] - 1, parts[2]);   // month starts from 0 in JS
}

// Today's date at midnight (so comparisons ignore the current hour)
function getToday()
{
    let today = new Date();
    today.setHours(0, 0, 0, 0);
    return today;
}

// Number of whole days from date1 to date2 (negative if date2 is earlier)
function daysBetween(date1, date2)
{
    let oneDay = 24 * 60 * 60 * 1000;   // milliseconds in one day
    return Math.round((date2 - date1) / oneDay);
}

// Turn "HH:MM" (the value of <input type="time">) into minutes after midnight
function timeToMinutes(value)
{
    let parts = value.split(":");
    return Number(parts[0]) * 60 + Number(parts[1]);
}


// ---------- 1. Name ----------
// Required, at least 3 characters, only letters, spaces and dots
function validateName(inputId, errorId)
{
    let name = document.getElementById(inputId).value.trim();
    let expression = /^[A-Za-z. ]+$/;

    if (name === "")
    {
        showError(errorId, "Please enter the name");
        return false;
    }
    if (name.length < 3)
    {
        showError(errorId, "Name must be at least 3 characters");
        return false;
    }
    if (!expression.test(name))
    {
        showError(errorId, "Name can contain only letters, spaces and dots");
        return false;
    }
    clearError(errorId);
    return true;
}


// ---------- 2. Email ----------
// Required, must look like something@something.something
function validateEmail(inputId, errorId)
{
    let email = document.getElementById(inputId).value.trim();
    let expression = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if (email === "")
    {
        showError(errorId, "Please enter the email");
        return false;
    }
    if (!expression.test(email))
    {
        showError(errorId, "Please enter a valid email (example: name@gmail.com)");
        return false;
    }
    clearError(errorId);
    return true;
}


// ---------- 3. Phone ----------
// Bangladeshi mobile number: 11 digits, starts with 013 - 019 (example: 01712345678)
function validatePhone(inputId, errorId)
{
    let phone = document.getElementById(inputId).value.trim();
    let expression = /^01[3-9][0-9]{8}$/;

    if (phone === "")
    {
        showError(errorId, "Please enter the phone number");
        return false;
    }
    if (!expression.test(phone))
    {
        showError(errorId, "Phone must be 11 digits and start with 013 - 019");
        return false;
    }
    clearError(errorId);
    return true;
}


// ---------- 4. Whole number in a range ----------
// Used for age, credits, semester, number of months ...
function validateNumber(inputId, errorId, label, min, max)
{
    let value = document.getElementById(inputId).value.trim();

    if (value === "")
    {
        showError(errorId, "Please enter the " + label.toLowerCase());
        return false;
    }

    let number = Number(value);
    if (!Number.isInteger(number))
    {
        showError(errorId, label + " must be a whole number");
        return false;
    }
    if (number < min || number > max)
    {
        showError(errorId, label + " must be between " + min + " and " + max);
        return false;
    }
    clearError(errorId);
    return true;
}


// ---------- 5. Pattern (IDs and license numbers) ----------
// Example: Admin ID must look like ADM-1234
function validatePattern(inputId, errorId, label, expression, example)
{
    let value = document.getElementById(inputId).value.trim().toUpperCase();

    if (value === "")
    {
        showError(errorId, "Please enter the " + label);   // label kept as-is so "ID" / "BMDC" stay capital
        return false;
    }
    if (!expression.test(value))
    {
        if (example === undefined)
        {
            showError(errorId, "Invalid " + label + " format");
        }
        else
        {
            showError(errorId, label + " must look like " + example);
        }
        return false;
    }
    clearError(errorId);
    return true;
}


// ---------- 6. Dropdown (select) ----------
// The first <option> has value="" so an empty value means "nothing selected"
function validateSelect(selectId, errorId, label)
{
    let value = document.getElementById(selectId).value;

    if (value === "")
    {
        showError(errorId, "Please select the " + label.toLowerCase());
        return false;
    }
    clearError(errorId);
    return true;
}


// ---------- 7. Radio buttons ----------
// One option of the group must be checked
function validateRadio(groupName, errorId, label)
{
    if (getRadioValue(groupName) === "")
    {
        showError(errorId, "Please select the " + label.toLowerCase());
        return false;
    }
    clearError(errorId);
    return true;
}


// ---------- 8. Checkboxes ----------
// At least `minimum` boxes of the group must be checked
function validateCheckbox(groupName, errorId, label, minimum)
{
    let boxes = document.querySelectorAll('input[name="' + groupName + '"]');
    let selected = [];

    for (let i = 0; i < boxes.length; i++)
    {
        if (boxes[i].checked)
        {
            selected.push(boxes[i].value);
        }
    }

    if (selected.length < minimum)
    {
        if (minimum === 1)
        {
            showError(errorId, "Please select at least one " + label);
        }
        else
        {
            showError(errorId, "Please select at least " + minimum + " " + label + "s");
        }
        return false;
    }
    console.log("Selected " + label + "s: " + selected.join(", "));
    clearError(errorId);
    return true;
}


// ---------- 9. Date of birth ----------
// Required, not in the future, and the person must be at least `minAge` years old
function validateDOB(inputId, errorId, minAge)
{
    let value = document.getElementById(inputId).value;   // format: "YYYY-MM-DD"

    if (value === "")
    {
        showError(errorId, "Please select the date of birth");
        return false;
    }

    let dob = makeDate(value);
    let today = new Date();

    if (dob > today)
    {
        showError(errorId, "Date of birth cannot be in the future");
        return false;
    }

    // calculate age in full years
    let age = today.getFullYear() - dob.getFullYear();
    let monthGap = today.getMonth() - dob.getMonth();
    if (monthGap < 0 || (monthGap === 0 && today.getDate() < dob.getDate()))
    {
        age--;   // birthday has not come yet this year
    }

    if (age < minAge)
    {
        showError(errorId, "You must be at least " + minAge + " years old");
        return false;
    }
    if (age > 100)
    {
        showError(errorId, "Please enter a valid date of birth");
        return false;
    }
    clearError(errorId);
    return true;
}


// ---------- 10. Text with a minimum (and optional maximum) length ----------
// Used for address, reason, diagnosis, description ...
// maxLength is optional: validateTextLength("Address", "AddressError", "Address", 10)
function validateTextLength(inputId, errorId, label, minLength, maxLength)
{
    let text = document.getElementById(inputId).value.trim();

    if (text === "")
    {
        showError(errorId, "Please enter the " + label.toLowerCase());
        return false;
    }
    if (text.length < minLength)
    {
        showError(errorId, label + " must be at least " + minLength + " characters");
        return false;
    }
    if (maxLength !== undefined && text.length > maxLength)
    {
        showError(errorId, label + " cannot be more than " + maxLength + " characters");
        return false;
    }
    clearError(errorId);
    return true;
}


// ---------- 11. Username ----------
// 4 - 15 characters, starts with a letter, only letters / numbers / underscore
function validateUsername(inputId, errorId)
{
    let username = document.getElementById(inputId).value.trim();
    let expression = /^[A-Za-z][A-Za-z0-9_]{3,14}$/;

    if (username === "")
    {
        showError(errorId, "Please enter a username");
        return false;
    }
    if (username.length < 4 || username.length > 15)
    {
        showError(errorId, "Username must be 4 - 15 characters");
        return false;
    }
    if (!expression.test(username))
    {
        showError(errorId, "Start with a letter; use only letters, numbers and _");
        return false;
    }
    clearError(errorId);
    return true;
}


// ---------- 12. Password ----------
// At least 8 characters with one uppercase, one lowercase and one number
// (no trim here: spaces are part of a password)
function validatePassword(inputId, errorId)
{
    let password = document.getElementById(inputId).value;

    if (password === "")
    {
        showError(errorId, "Please enter a password");
        return false;
    }
    if (password.length < 8)
    {
        showError(errorId, "Password must be at least 8 characters");
        return false;
    }
    if (!/[A-Z]/.test(password))
    {
        showError(errorId, "Password needs at least one uppercase letter");
        return false;
    }
    if (!/[a-z]/.test(password))
    {
        showError(errorId, "Password needs at least one lowercase letter");
        return false;
    }
    if (!/[0-9]/.test(password))
    {
        showError(errorId, "Password needs at least one number");
        return false;
    }
    clearError(errorId);
    return true;
}


// ---------- 13. Confirm password ----------
function validateConfirmPassword(passwordId, confirmId, errorId)
{
    let password = document.getElementById(passwordId).value;
    let confirm = document.getElementById(confirmId).value;

    if (confirm === "")
    {
        showError(errorId, "Please confirm the password");
        return false;
    }
    if (confirm !== password)
    {
        showError(errorId, "Passwords do not match");
        return false;
    }
    clearError(errorId);
    return true;
}


// ---------- 14. Optional file upload ----------
// If a file is chosen, it must have an allowed extension and be 2 MB or smaller
function validateFile(inputId, errorId, allowedTypes)
{
    let fileInput = document.getElementById(inputId);

    if (fileInput.files.length === 0)
    {
        showError(errorId, "Please select a file to upload");
        return false;
    }

    let file = fileInput.files[0];
    let fileName = file.name.toLowerCase();
    let extension = fileName.slice(fileName.lastIndexOf(".") + 1);

    if (!allowedTypes.includes(extension))
    {
        showError(errorId, "Only " + allowedTypes.join(", ") + " files are allowed");
        return false;
    }
    if (file.size > 2 * 1024 * 1024)
    {
        showError(errorId, "File must be 2 MB or smaller");
        return false;
    }
    clearError(errorId);
    return true;
}

// Same checks, but choosing no file at all is fine (optional upload, example: profile photo)
function validateOptionalFile(inputId, errorId, allowedTypes)
{
    if (document.getElementById(inputId).files.length === 0)
    {
        clearError(errorId);
        return true;
    }
    return validateFile(inputId, errorId, allowedTypes);
}

// ======================================================================
//  NEW functions added for the extended project (login, forms with
//  dates / times / decimals / cross-field rules)
// ======================================================================


// ---------- 15. Required field (any text) ----------
// Used on login pages, where we only check that something was typed
function validateRequired(inputId, errorId, label)
{
    let value = document.getElementById(inputId).value.trim();

    if (value === "")
    {
        showError(errorId, "Please enter the " + label.toLowerCase());
        return false;
    }
    clearError(errorId);
    return true;
}


// ---------- 16. Decimal number in a range ----------
// Like validateNumber, but allows a decimal point (temperature 98.6, bill amount 1250.50)
function validateDecimal(inputId, errorId, label, min, max)
{
    let value = document.getElementById(inputId).value.trim();
    let expression = /^[0-9]+(\.[0-9]{1,2})?$/;     // digits, optional . and 1 - 2 decimals

    if (value === "")
    {
        showError(errorId, "Please enter the " + label.toLowerCase());
        return false;
    }
    if (!expression.test(value))
    {
        showError(errorId, label + " must be a number (up to 2 decimal places)");
        return false;
    }

    let number = Number(value);
    if (number < min || number > max)
    {
        showError(errorId, label + " must be between " + min + " and " + max);
        return false;
    }
    clearError(errorId);
    return true;
}


// ---------- 17. Date inside a window around today ----------
// minDays / maxDays are counted from today:
//   0  = today,  1 = tomorrow,  -1 = yesterday
//   validateDateWindow("AppDate", "AppDateError", "Appointment date", 1, 30)
//       -> from tomorrow up to 30 days ahead
//   validateDateWindow("VisitDate", "VisitError", "Visit date", -365, 0)
//       -> within the last year, not in the future
function validateDateWindow(inputId, errorId, label, minDays, maxDays)
{
    let value = document.getElementById(inputId).value;

    if (value === "")
    {
        showError(errorId, "Please select the " + label.toLowerCase());
        return false;
    }

    let gap = daysBetween(getToday(), makeDate(value));   // days from today to the chosen date

    if (gap < minDays)
    {
        if (minDays === 0)
        {
            showError(errorId, label + " cannot be in the past");
        }
        else if (minDays > 0)
        {
            showError(errorId, label + " must be at least " + minDays + " day(s) from today");
        }
        else
        {
            showError(errorId, label + " cannot be more than " + (-minDays) + " days ago");
        }
        return false;
    }
    if (gap > maxDays)
    {
        if (maxDays === 0)
        {
            showError(errorId, label + " cannot be in the future");
        }
        else
        {
            showError(errorId, label + " cannot be more than " + maxDays + " days from today");
        }
        return false;
    }
    clearError(errorId);
    return true;
}


// ---------- 18. Date range (end date compared with start date) ----------
// End date must not be before the start date, and the range can be at most maxDays long.
// Call it only after both dates passed validateDateWindow (see GenerateReport.js).
function validateDateRange(startId, endId, errorId, maxDays)
{
    let start = makeDate(document.getElementById(startId).value);
    let end = makeDate(document.getElementById(endId).value);
    let totalDays = daysBetween(start, end) + 1;   // +1 so both start and end day are counted

    if (end < start)
    {
        showError(errorId, "End date cannot be before the start date");
        return false;
    }
    if (totalDays > maxDays)
    {
        showError(errorId, "The range cannot be longer than " + maxDays + " days");
        return false;
    }
    clearError(errorId);
    return true;
}


// ---------- 19. Time ----------
// Required, and optionally inside office hours: validateTime("Start", "StartError", "Start time", "08:00", "22:00")
function validateTime(inputId, errorId, label, earliest, latest)
{
    let value = document.getElementById(inputId).value;   // format: "HH:MM" (24-hour)

    if (value === "")
    {
        showError(errorId, "Please select the " + label.toLowerCase());
        return false;
    }
    if (earliest !== undefined && timeToMinutes(value) < timeToMinutes(earliest))
    {
        showError(errorId, label + " cannot be earlier than " + earliest);
        return false;
    }
    if (latest !== undefined && timeToMinutes(value) > timeToMinutes(latest))
    {
        showError(errorId, label + " cannot be later than " + latest);
        return false;
    }
    clearError(errorId);
    return true;
}


// ---------- 20. Two fields must be different ----------
// Example: a nurse cannot swap a shift with herself, new password cannot equal old one
function validateDifferent(firstId, secondId, errorId, message)
{
    let first = document.getElementById(firstId).value.trim().toUpperCase();
    let second = document.getElementById(secondId).value.trim().toUpperCase();

    if (first === second)
    {
        showError(errorId, message);
        return false;
    }
    return true;
}


// ---------- 21. Live character counter for a textarea ----------
// Called by oninput="showCharCount('Description', 'DescCount', 200)"
function showCharCount(inputId, counterId, maxLength)
{
    let length = document.getElementById(inputId).value.length;
    let counter = document.getElementById(counterId);

    counter.innerHTML = length + " / " + maxLength + " characters";
    if (length > maxLength)
    {
        counter.style.color = "red";
    }
    else
    {
        counter.style.color = "";
    }
}


// ---------- 22. Show / hide password (login pages) ----------
// Called by <input type="checkbox" onclick="togglePassword('Password', this)">
function togglePassword(inputId, checkbox)
{
    let input = document.getElementById(inputId);
    if (checkbox.checked)
    {
        input.type = "text";
    }
    else
    {
        input.type = "password";
    }
}


// ---------- final result + reset ----------

// Show the green success box or the red "fix the errors" box above the buttons
function showResult(isValid, successMessage)
{
    let result = document.getElementById("ResultText");
    if (!result)
    {
        return;
    }
    if (isValid)
    {
        result.className = "success";
        result.innerHTML = successMessage;
    }
    else
    {
        result.className = "failed";
        result.innerHTML = "Please fix the errors marked in red.";
    }
}

// Called when the Reset button is pressed: clear every error and the result box
function clearAllErrors()
{
    let errors = document.querySelectorAll(".error");
    for (let i = 0; i < errors.length; i++)
    {
        errors[i].innerHTML = "";
    }
    let result = document.getElementById("ResultText");
    if (result)
    {
        result.className = "";
        result.innerHTML = "";
    }
}
