console.log("StudentLogin.js Connected");

// A student can log in with EITHER the student ID (22-12345-1) OR the university email (.edu).
// Two regular expressions joined with || (OR), same idea as the Patient login of the sample project.
let studentIDExpression = /^[0-9]{2}-[0-9]{5}-[0-9]$/;
let universityEmailExpression = /^[^\s@]+@[^\s@]+\.edu(\.[a-z]{2})?$/i;

function validateLoginID()
{
    let loginID = document.getElementById("LoginID").value.trim();

    if (loginID === "")
    {
        showError("LoginIDError", "Please enter your student ID or email");
        return false;
    }
    if (!studentIDExpression.test(loginID) && !universityEmailExpression.test(loginID))
    {
        showError("LoginIDError", "Enter a valid student ID (22-12345-1) or university email (name@aiub.edu)");
        return false;
    }
    clearError("LoginIDError");
    return true;
}

// Called by <form onsubmit="return validateStudentLogin()">
function validateStudentLogin()
{
    let validLoginID  = validateLoginID();
    let validPassword = validatePassword("Password", "PasswordError");

    let isValid = validLoginID && validPassword;

    if (!isValid) {
        showResult(false);
    }
    return isValid;   // true = send to PHP, which validates again
}
