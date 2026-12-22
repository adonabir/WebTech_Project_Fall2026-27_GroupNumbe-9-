console.log("CreateFaculty.js Connected");
function validateCreateFaculty() {
    let validName = validateName("FacultyName", "FacultyNameError");
    let validEmail = validateEmail("FacultyEmail", "FacultyEmailError");
    let validPhone = validatePhone("FacultyPhone", "FacultyPhoneError");
    let validGender = validateRadio("gender", "GenderError", "Gender");
    let validDept = validateSelect("Department", "DepartmentError", "Department");
    let validDesig = validateSelect("Designation", "DesignationError", "Designation");
    let validUsername = validateUsername("UserName", "UserNameError");
    let validPassword = validatePassword("Password", "PasswordError");
    let validConfirmPass = validateConfirmPassword("Password", "ConfirmPassword", "ConfirmPasswordError");
    let validConfirm = validateConfirm("ConfirmBox", "ConfirmBoxError");
    let isValid = validName && validEmail && validPhone && validGender && validDept && validDesig && validUsername && validPassword && validConfirmPass && validConfirm;
    if (!isValid) {
        showResult(false);
    }
    return isValid;   // true = send to PHP, which validates again
}
