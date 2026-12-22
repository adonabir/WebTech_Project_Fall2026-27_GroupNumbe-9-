console.log("StudentRegistration.js Connected");

// Student-only rule: the email must be a university email (ends with .edu)
// First the normal email check from Common.js, then the extra .edu check
function validateUniversityEmail()
{
    if (!validateEmail("StudentEmail", "EmailError"))
    {
        return false;
    }

    let email = document.getElementById("StudentEmail").value.trim();
    if (!/\.edu(\.[a-z]{2})?$/i.test(email))
    {
        showError("EmailError", "Please use your university email (example: name@aiub.edu)");
        return false;
    }
    return true;
}

// Student-only rule: the age limit depends on the chosen program
// Undergraduate = 16 years, Graduate = 21 years
function validateStudentDOB()
{
    let minAge = 16;
    if (getRadioValue("program") === "Graduate")
    {
        minAge = 21;
    }
    return validateDOB("DOB", "DOBError", minAge);
}

// Guardian phone must be a valid number AND different from the student's own number
function validateGuardianPhone()
{
    if (!validatePhone("GuardianPhone", "GuardianError"))
    {
        return false;
    }
    return validateDifferent("StudentPhone", "GuardianPhone", "GuardianError",
                             "Guardian phone must be different from the student's phone");
}

function validateTerms()
{
    if (!document.getElementById("Terms").checked)
    {
        showError("TermsError", "Please agree to the platform rules");
        return false;
    }
    clearError("TermsError");
    return true;
}

// Called by <form onsubmit="return validateStudentForm()">
function validateStudentForm()
{
    let validName       = validateName("StudentName", "NameError");
    let validID         = validatePattern("StudentID", "StudentIDError", "Student ID", /^[0-9]{2}-[0-9]{5}-[0-9]$/, "22-12345-1");
    let validEmail      = validateUniversityEmail();
    let validPhone      = validatePhone("StudentPhone", "PhoneError");
    let validGender     = validateRadio("gender", "GenderError", "Gender");
    let validProgram    = validateRadio("program", "ProgramError", "Program");
    let validDOB        = validateStudentDOB();
    let validAddress    = validateTextLength("Address", "AddressError", "Address", 10);
    let validDepartment = validateSelect("Department", "DepartmentError", "Department");
    let validSemester   = validateNumber("Semester", "SemesterError", "Semester", 1, 12);
    let validResource   = validateCheckbox("resource[]", "ResourceError", "resource", 1);
    let validGuardian   = validateGuardianPhone();
    let validPhoto      = validateOptionalFile("Photo", "PhotoError", ["jpg", "jpeg", "png"]);
    let validUsername   = validateUsername("UserName", "UserNameError");
    let validPassword   = validatePassword("Password", "PasswordError");
    let validConfirm    = validateConfirmPassword("Password", "ConfirmPassword", "ConfirmError");
    let validTerms      = validateTerms();

    let isValid = validName && validID && validEmail && validPhone && validGender && validProgram &&
                  validDOB && validAddress && validDepartment && validSemester && validResource &&
                  validGuardian && validPhoto && validUsername && validPassword && validConfirm &&
                  validTerms;

    if (!isValid) {
        showResult(false);
    }
    return isValid;   // true = send to PHP, which validates again
}
