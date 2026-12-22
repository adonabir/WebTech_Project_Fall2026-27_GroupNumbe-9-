console.log("ManageCourses.js Connected");
function validateManageCourses() {
    let validCode = validatePattern("CourseCode", "CourseCodeError", "Course Code", /^[A-Z]{3} ?[0-9]{3,4}$/);
    let validTitle = validateTextLength("CourseTitle", "CourseTitleError", "Course title", 5, 50);
    let validCredits = validateNumber("Credits", "CreditsError", "Credits", 1, 6);
    let validDept = validateSelect("Department", "DepartmentError", "Department");
    let validAction = validateRadio("action", "ActionError", "Action");
    let validConfirm = validateConfirm("ConfirmBox", "ConfirmBoxError");
    let isValid = validCode && validTitle && validCredits && validDept && validAction && validConfirm;
    if (!isValid) {
        showResult(false);
    }
    return isValid;   // true = send to PHP, which validates again
}
