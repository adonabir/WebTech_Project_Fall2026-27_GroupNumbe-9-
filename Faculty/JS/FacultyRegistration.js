function validateFacultyForm() {
    let validName = validateName("FacultyName", "NameError");
    let validEmail = validateEmail("FacultyEmail", "EmailError");
    let validPhone = validatePhone("FacultyPhone", "PhoneError");
    let validGender = validateRadio("gender", "GenderError", "Gender");
    let validEmpType = validateRadio("emptype", "EmpTypeError", "Employment Type");
    let validDept = validateSelect("Department", "DeptError", "Department");
    let validDesig = validateSelect("Designation", "DesignationError", "Designation");
    let validUsername = validateUsername("UserName", "UserNameError");
    let validPassword = validatePassword("Password", "PasswordError");
    let validConfirm = validateConfirmPassword("Password", "ConfirmPassword", "ConfirmError");
    let isValid = validName && validEmail && validPhone && validGender && validEmpType && validDept && validDesig && validUsername && validPassword && validConfirm;
    if (!isValid) {
        showResult(false);
    }
    return isValid;   // true = send to PHP, which validates again
}
