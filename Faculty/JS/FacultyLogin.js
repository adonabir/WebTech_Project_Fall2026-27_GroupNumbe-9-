function validateFacultyLogin() {
    let validID = validatePattern("FacultyID", "FacultyIDError", "Faculty ID", /^FAC-[0-9]{4}$/);
    let validPassword = validatePassword("Password", "PasswordError");
    let isValid = validID && validPassword;
    if (!isValid) {
        showResult(false);
    }
    return isValid;   // true = send to PHP, which validates again
}
