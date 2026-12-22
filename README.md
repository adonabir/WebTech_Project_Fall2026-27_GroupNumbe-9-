# Academic Resource Hub (Web Technologies - JS + PHP Validation)

One shared project with 3 users. **Run with XAMPP:** copy the `AcademicHub` folder into `C:\xampp\htdocs\`, start Apache, then open `http://localhost/AcademicHub/index.php`.
(PHP pages do not work by double-clicking the file.)
Each button on the home page opens that user's Login page; the menu at the top of every page links that user's pages.

| User | Folder | Pages | Stylesheet |
|---|---|---|---|
| Student | `Student/` | Login, Registration, Dashboard, GPA Calculator, Deadline Tracker, Opportunities | `Design/Style.css` |
| Faculty | `Faculty/` | Login, Registration, Post Assignment, Set Schedule, Leave Application, Grade Submission | `Design/FacultyStyle.css` |
| Administrator | `Admin/` | Login, Dashboard, Create Faculty, Assign Role, Manage Users, Approve Resource, Manage Resources, Manage Content, Manage Courses, Manage Categories | `Design/AdminStyle.css` |

(The Moderator panel was dropped because that member left the course.)

## Folder structure

```
AcademicHub/
├── index.php              3 buttons -> Student / Faculty / Admin
├── Design/                 Style.css (Student + home) · FacultyStyle.css · AdminStyle.css
├── Images/logo.png
├── JS/
│   ├── Index.js            goToUser() used by the home buttons
│   └── Common.js           ONE shared validation library used by every page of every user
├── Student/   (+ JS/)      one .js file per page, same name as the page
├── Faculty/   (+ JS/)
└── Admin/     (+ JS/)      AdminCommon.js = login guard (checkAdminLogin) + validateConfirm
```

## PHP validation (Final term)

Each form is checked twice: by JavaScript in the browser, then again by PHP on the server.

- `includes/validation.php`: `test_input()` and the shared `check_...()` functions
- Top of each page: read `$_POST`, check every field, set the error variables
- Errors are printed beside the fields, typed values stay (sticky form), output is escaped with `htmlspecialchars()`
- Uploads are checked with `$_FILES` (type and size); files are not saved yet
- Registration pages keep the valid data in an object (`Student`, `Faculty`)
- Student and Admin login redirect with `header()` after success

To see only the PHP validation, turn JavaScript off: F12, then Ctrl+Shift+P, then "Disable JavaScript".

## Login, sessions and cookies

- `includes/auth.php`: PHP session login, `require_login()` for protected pages, "Remember me" signed cookie (30 days)
- `logout.php`: destroys the session and deletes both cookies
- Idle sessions expire after 30 minutes
- Accounts are stored in MySQL: start Apache and MySQL in XAMPP, then import `database.sql` in phpMyAdmin
- Registered users can log in; faculty get a Faculty ID after registration. Demo accounts:

| User | ID | Password |
|---|---|---|
| Student | 22-12345-1 or tanim@aiub.edu | Abcdef12 |
| Faculty | FAC-1234 | Faculty@123 |
| Admin | ADM-1001 | Admin@123 |

## Shared Common.js

The three members each had their own copy of `Common.js`. They are merged into one file that contains every
function used by all three (the Student one was the biggest, so it was used as the base). Things that were
made compatible:
- `validatePattern(id, errorId, label, regex)` works with 4 arguments (Faculty / Admin) and with a 5th
  `example` argument (Student).
- `validateFile` = a file is **required** (Faculty assignment, Admin upload).
  `validateOptionalFile` = no file is fine (Student profile photo).
- `showError`, `clearError`, `showResult`, `clearAllErrors` do nothing instead of crashing when the element is missing.

## Small fixes made while merging

- Faculty pages now load `../Design/FacultyStyle.css` (it was `Style.css`, which is the Student stylesheet here) and got a **Home** link in the menu.
- `Admin/AdminDashboard.php` was missing the `<p id="WelcomeText">` that `AdminDashboard.js` writes into
  (the page threw a JavaScript error on load).

## Student part (details)

Flow: **Registration** (valid) -> Login -> **Student Dashboard**. Protected by a PHP session (see above).

| Page | Matches this requirement | Special validation |
|---|---|---|
| Login | Account access | Student ID **or** university email (two regular expressions joined with OR); show password; remember me |
| Registration | Student account | University email must end with `.edu`; minimum age 16 (21 for Graduate program); guardian phone different from own; at least 1 resource; optional photo (jpg/png, 2 MB) |
| GPA Calculator | Calculate GPA and CGPA | Previous CGPA 0 - 4.00 (must be 0 when credits completed is 0); 5 course rows checked with a `for` loop (half-filled row = error); max 18 credits; calculates semester GPA and new CGPA |
| Deadline Tracker | Track midterms, finals, quizzes, assignments and deadlines | Course code like `CSC 3215`; allowed date window per type stored in an object (Final: 14 - 150 days ahead, Quiz: 1 - 30 ...); time 08:00 - 23:59; reminder must be less than days left; live character counter |
| Opportunities | Find scholarships and internships | Scholarship / Internship section shown by the chosen radio; minimum CGPA per scholarship category; statement 50+ characters; internship 1 - 6 months; resume required (PDF, 2 MB); optional portfolio link must start with `https://` |

Sample valid data: Student ID `22-12345-1`, email `tanim@aiub.edu`, phone `01712345678`, password `Abcdef12`, course code `CSC 3215`.
