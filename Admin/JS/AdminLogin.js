console.log("AdminLogin.js Connected");
function togglePassword() {
    let box = document.getElementById("Password");
    if (document.getElementById("ShowPassword").checked) {
        box.type = "text";
    } else {
        box.type = "password";
    }
}
function validateAdminLogin() {
    let validID = validatePattern("AdminID", "AdminIDError", "Admin ID", /^ADM-[0-9]{4}$/);
    let validPassword = validatePassword("Password", "PasswordError");
    if (!(validID && validPassword)) {
        showResult(false);
        return false;
    }
    return true;   // PHP checks the ID and password and redirects
}
