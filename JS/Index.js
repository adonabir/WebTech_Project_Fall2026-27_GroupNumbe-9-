console.log("Index.js Connected");

// Called by the 3 buttons on index.html
// Takes the user type and opens that user's own folder (starting at its Login page).
// Every user folder (Student/, Faculty/, Admin/) has its own pages, linked to each other by the menu at the top.
function goToUser(user)
{
    switch (user)
    {
        case "student":
            window.location.href = "Student/StudentLogin.php";
            break;
        case "faculty":
            window.location.href = "Faculty/FacultyLogin.php";
            break;
        case "admin":
            window.location.href = "Admin/AdminLogin.php";
            break;
        default:
            alert("Unknown user type: " + user);
    }
}
