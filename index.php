<!DOCTYPE html>
<html lang="en-US">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Academic Resource Hub</title>
        <link rel="stylesheet" href="Design/Style.css">
        <script src="JS/Index.js"></script>
    </head>

    <body>
        <!-- banner: logo + title on the left, outside links on the right -->
        <div class="hero">
            <img src="Images/logo.png" class="hero-logo" alt="AIUB Logo">
            <div class="hero-text">
                <h1>Academic Resource Hub</h1>
                <p>Notes, GPA tools, deadlines and opportunities in one place</p>
            </div>
            <div class="hero-links">
                <a href="index.php">Home</a>
                <a href="https://www.aiub.edu/">AIUB Home</a>
                <a href="https://portal.aiub.edu/">Portal</a>
            </div>
        </div>

        <div class="page">
            <h3 class="section-title">Choose your panel</h3>

            <!-- Three users: one row + one button each. The button calls goToUser() in JS/Index.js
                 and opens that user's own folder (Student/, Faculty/, Admin/) -->
            <div class="role-row student">
                <div class="role-badge">S</div>
                <div class="role-info">
                    <h2>Student</h2>
                    <p>Login, registration, GPA / CGPA calculator, exam deadlines and scholarships / internships.</p>
                </div>
                <button type="button" class="user-btn" onclick="goToUser('student')">Student Panel</button>
            </div>

            <div class="role-row faculty">
                <div class="role-badge">F</div>
                <div class="role-info">
                    <h2>Faculty</h2>
                    <p>Post assignments, set consultation schedule, apply for leave and submit grades.</p>
                </div>
                <button type="button" class="user-btn" onclick="goToUser('faculty')">Faculty Panel</button>
            </div>

            <div class="role-row admin">
                <div class="role-badge">A</div>
                <div class="role-info">
                    <h2>Administrator</h2>
                    <p>Create faculty accounts, assign roles, manage users, resources, courses and categories.</p>
                </div>
                <button type="button" class="user-btn" onclick="goToUser('admin')">Admin Panel</button>
            </div>
        </div>

        <div class="footer">
            <h5>Created By Tanim</h5>
        </div>
    </body>
</html>
