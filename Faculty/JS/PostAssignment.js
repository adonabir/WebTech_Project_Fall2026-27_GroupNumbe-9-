function validateAssignmentForm() {
    let validCode = validatePattern("CourseCode", "CourseCodeError", "Course Code", /^[A-Z]{3}[0-9]{3}$/);
    let validTitle = validateTextLength("AssignmentTitle", "TitleError", "Assignment title", 5, 50);
    let validMarks = validateNumber("TotalMarks", "MarksError", "Total marks", 10, 100);
    let validDeadline = validateDateWindow("Deadline", "DeadlineError", "Deadline", 1, 60);
    let validFile = validateFile("Attachment", "FileError", ["pdf"]);
    let isValid = validCode && validTitle && validMarks && validDeadline && validFile;
    if (!isValid) {
        showResult(false);
    }
    return isValid;   // true = send to PHP, which validates again
}
