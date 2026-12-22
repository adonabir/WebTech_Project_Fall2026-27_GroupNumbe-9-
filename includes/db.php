<?php
// MySQL connection (XAMPP defaults: user "root", empty password)
function db()
{
    static $conn = null;
    if ($conn === null) {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        try {
            $conn = new mysqli("127.0.0.1", "root", "", "academichub");
            $conn->set_charset("utf8mb4");
        } catch (mysqli_sql_exception $e) {
            die("Database connection failed. Start MySQL in XAMPP and import database.sql.");
        }
    }
    return $conn;
}

// Find one account by login ID or email (prepared statement: no SQL injection)
function find_user($role, $login)
{
    $q = db()->prepare("SELECT login_id, password_hash FROM users WHERE role = ? AND (login_id = ? OR email = ?)");
    $q->bind_param("sss", $role, $login, $login);
    $q->execute();
    return $q->get_result()->fetch_assoc();
}

// Returns false if the ID, email or username is already taken
function create_user($role, $loginId, $email, $username, $name, $password, $profile)
{
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $json = json_encode($profile);
    try {
        $q = db()->prepare("INSERT INTO users (role, login_id, email, username, full_name, password_hash, profile) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $q->bind_param("sssssss", $role, $loginId, $email, $username, $name, $hash, $json);
        $q->execute();
        return true;
    } catch (mysqli_sql_exception $e) {
        if ($e->getCode() === 1062) {   // duplicate entry
            return false;
        }
        throw $e;
    }
}

// Faculty get an ID automatically: FAC-0000 to FAC-9999
function create_faculty($email, $username, $name, $password, $profile)
{
    $q = db()->prepare("SELECT id FROM users WHERE email = ? OR username = ?");
    $q->bind_param("ss", $email, $username);
    $q->execute();
    if ($q->get_result()->fetch_assoc()) {
        return null;
    }
    for ($i = 0; $i < 20; $i++) {
        $id = sprintf("FAC-%04d", random_int(0, 9999));
        if (create_user("faculty", $id, $email, $username, $name, $password, $profile)) {
            return $id;
        }
    }
    return null;
}
