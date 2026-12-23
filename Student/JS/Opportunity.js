console.log("Opportunity.js Connected");

// Minimum CGPA of each scholarship category (an object: category -> number)
let minimumCGPA = {
    "Merit-based": 3.50,
    "Research":    3.25,
    "Need-based":  2.50,
    "Sports":      2.00
};

// Show the scholarship section or the internship section, hide the other one
function showOpportunitySection()
{
    let kind = getRadioValue("kind");
    let scholarship = document.getElementById("ScholarshipSection");
    let internship = document.getElementById("InternshipSection");

    if (kind === "Scholarship")
    {
        scholarship.style.display = "block";
        internship.style.display = "none";
    }
    else
    {
        internship.style.display = "block";
        scholarship.style.display = "none";
    }
}

// ---------- scholarship ----------

// The student's CGPA must reach the minimum of the chosen category.
// "cgpaIsValid" tells us whether the CGPA field itself already passed (no use comparing a bad number).
function validateCategory(cgpaIsValid)
{
    if (!validateSelect("Category", "CategoryError", "Category"))
    {
        return false;
    }
    if (cgpaIsValid)
    {
        let category = document.getElementById("Category").value;
        let cgpa = Number(document.getElementById("CGPA").value);

        if (cgpa < minimumCGPA[category])
        {
            showError("CategoryError", category + " scholarship needs a CGPA of at least " + minimumCGPA[category].toFixed(2));
            return false;
        }
    }
    return true;
}

function validateScholarship(cgpaIsValid)
{
    let validCategory  = validateCategory(cgpaIsValid);
    let validStatement = validateTextLength("Statement", "StatementError", "Statement", 50, 400);
    return validCategory && validStatement;
}

// ---------- internship ----------

// The resume is REQUIRED here, so we first check that a file was chosen,
// then use validateFile from Common.js for the type (pdf only) and the size (2 MB)
function validateResume()
{
    let fileInput = document.getElementById("Resume");

    if (fileInput.files.length === 0)
    {
        showError("ResumeError", "Please upload your resume");
        return false;
    }
    return validateFile("Resume", "ResumeError", ["pdf"]);
}

// Optional link: empty is fine, but if typed it must start with http:// or https://
function validatePortfolio()
{
    let link = document.getElementById("Portfolio").value.trim();

    if (link === "")
    {
        clearError("PortfolioError");
        return true;
    }
    if (!/^https?:\/\/[^\s\/$.?#][^\s]*\.[^\s]{2,}$/i.test(link))
    {
        showError("PortfolioError", "Link must start with http:// or https:// (example: https://github.com/yourname)");
        return false;
    }
    clearError("PortfolioError");
    return true;
}

function validateInternship()
{
    let validField    = validateSelect("Field", "FieldError", "Field");
    let validDuration = validateNumber("Duration", "DurationError", "Duration", 1, 6);
    let validMode     = validateRadio("mode", "ModeError", "Work mode");
    let validResume   = validateResume();
    let validLink     = validatePortfolio();
    return validField && validDuration && validMode && validResume && validLink;
}

// ---------- common part ----------

// Only the section of the chosen kind is checked
function validateKindDetails(cgpaIsValid)
{
    if (!validateRadio("kind", "KindError", "Opportunity type"))
    {
        return false;
    }
    if (getRadioValue("kind") === "Scholarship")
    {
        return validateScholarship(cgpaIsValid);
    }
    return validateInternship();
}

function validateTerms()
{
    if (!document.getElementById("Terms").checked)
    {
        showError("TermsError", "Please confirm before applying");
        return false;
    }
    clearError("TermsError");
    return true;
}

// Called by <form onsubmit="return validateOpportunityForm()">
function validateOpportunityForm()
{
    let validID       = validatePattern("StudentID", "StudentIDError", "Student ID", /^[0-9]{2}-[0-9]{5}-[0-9]$/, "22-12345-1");
    let validCGPA     = validateDecimal("CGPA", "CGPAError", "CGPA", 0, 4);
    let validTitle    = validateTextLength("Title", "TitleError", "Title", 5, 80);
    let validDeadline = validateDateWindow("Deadline", "DeadlineError", "Deadline", 0, 365);
    let validDetails  = validateKindDetails(validCGPA);
    let validTerms    = validateTerms();

    let isValid = validID && validCGPA && validTitle && validDeadline && validDetails && validTerms;

    if (!isValid) {
        showResult(false);
    }
    return isValid;   // true = send to PHP, which validates again
}

// Called by onreset: clear errors, hide both sections and reset the counter
function resetOpportunityForm()
{
    clearAllErrors();
    document.getElementById("ScholarshipSection").style.display = "none";
    document.getElementById("InternshipSection").style.display = "none";
    let counter = document.getElementById("StatementCount");
    counter.innerHTML = "0 / 400 characters";
    counter.style.color = "";
}
