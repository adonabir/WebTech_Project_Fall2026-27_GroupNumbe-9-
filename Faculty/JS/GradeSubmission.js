function validateGradeForm() {
    let validName = validateName("StudentName", "StudentNameError");
    let validID = validatePattern("StudentID", "StudentIDError", "Student ID", /^[0-9]{2}-[0-9]{5}-[0-9]{1}$/);
    let validCode = validatePattern("CourseCode", "CourseCodeError", "Course Code", /^[A-Z]{3}[0-9]{3}$/);
    let validScore = validateNumber("Score", "ScoreError", "Score", 0, 100);
    let validAssess = validateRadio("assessment", "AssessmentError", "Assessment type");
    let isValid = validName && validID && validCode && validScore && validAssess;
    if (!isValid) {
        showResult(false);
    }
    return isValid;   // true = send to PHP, which validates again
}
