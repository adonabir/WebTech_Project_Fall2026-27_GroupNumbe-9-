console.log("GpaCalculator.js Connected");

let totalCourses = 5;       // number of course rows on the page
let maxSemesterCredits = 18;

// Previous record: credits completed (whole number) and CGPA (decimal 0 - 4).
// Cross-field rule: with 0 credits completed the CGPA must also be 0.
function validatePreviousRecord()
{
    let validCredits = validateNumber("PrevCredits", "PrevCreditsError", "Credits completed", 0, 160);
    let validCGPA = validateDecimal("PrevCGPA", "PrevCGPAError", "CGPA", 0, 4);

    if (validCredits && validCGPA)
    {
        let credits = Number(document.getElementById("PrevCredits").value);
        let cgpa = Number(document.getElementById("PrevCGPA").value);

        if (credits === 0 && cgpa > 0)
        {
            showError("PrevCGPAError", "CGPA must be 0 when no credit is completed");
            return false;
        }
    }
    return validCredits && validCGPA;
}

// Check every course row with a for loop.
//   - a completely empty row is skipped
//   - a half-filled row (credit without grade or grade without credit) is an error
//   - at least one row must be filled, and the total credits cannot pass 18
function validateCourseRows()
{
    let filledRows = 0;
    let totalCredits = 0;
    let rowsOk = true;

    clearError("CoursesError");

    for (let i = 1; i <= totalCourses; i++)
    {
        let credit = document.getElementById("Credit" + i).value;
        let grade = document.getElementById("Grade" + i).value;

        if (credit === "" && grade === "")
        {
            clearError("CourseError" + i);
        }
        else if (credit === "" || grade === "")
        {
            showError("CourseError" + i, "Select both the credit and the grade of course " + i);
            rowsOk = false;
        }
        else
        {
            clearError("CourseError" + i);
            filledRows++;
            totalCredits = totalCredits + Number(credit);
        }
    }

    if (!rowsOk)
    {
        return false;
    }
    if (filledRows === 0)
    {
        showError("CoursesError", "Please enter at least one course");
        return false;
    }
    if (totalCredits > maxSemesterCredits)
    {
        showError("CoursesError", "Total credits cannot be more than " + maxSemesterCredits + " (you entered " + totalCredits + ")");
        return false;
    }
    return true;
}

// Called by <form onsubmit="return validateGpaForm()">
function validateGpaForm()
{
    let validID       = validatePattern("StudentID", "StudentIDError", "Student ID", /^[0-9]{2}-[0-9]{5}-[0-9]$/, "22-12345-1");
    let validPrevious = validatePreviousRecord();
    let validCourses  = validateCourseRows();

    let isValid = validID && validPrevious && validCourses;

    if (!isValid) {
        showResult(false);
    }
    return isValid;   // true = send to PHP, which validates again
}
