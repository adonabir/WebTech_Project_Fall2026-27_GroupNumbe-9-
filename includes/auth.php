<?php
// ======================================================================
// auth.php - login session + "Remember me" cookie (shared by all users)
// ======================================================================
const SESSION_IDLE    = 1800;            // auto logout after 30 minutes idle
const REMEMBER_DAYS   = 30;
const REMEMBER_COOKIE = "academichub_remember";
const SECRET_KEY      = "6dfbecc53d6ac97c4a036ed38a81edcf9551786f350ea66e2d44c816f07ea82e";    // signs the cookie; keep private

// Accounts are stored in the MySQL "users" table (see database.sql)
require_once __DIR__ . "/db.php";

const LOGIN_PAGE = [
    "student" => "../Student/StudentLogin.php",
    "faculty" => "../Faculty/FacultyLogin.php",
    "admin"   => "../Admin/AdminLogin.php",
];

function is_https()
{
    return !empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off";
}

ini_set("session.use_strict_mode", "1");   // reject made-up session IDs
session_name("ACADEMICHUB");
session_set_cookie_params([
    "lifetime" => 0, "path" => "/", "secure" => is_https(),
    "httponly" => true, "samesite" => "Lax",
]);
session_start();

function set_remember_cookie($value, $expires)
{
    setcookie(REMEMBER_COOKIE, $value, [
        "expires" => $expires, "path" => "/", "secure" => is_https(),
        "httponly" => true, "samesite" => "Lax",   // JavaScript cannot read it
    ]);
}

// The password hash is part of the signature: changing a password cancels old cookies
function sign_remember($role, $id, $expires, $hash)
{
    return hash_hmac("sha256", "$role|$id|$expires|$hash", SECRET_KEY);
}

function start_login($role, $id)
{
    session_regenerate_id(true);           // prevents session fixation
    $_SESSION = [
        "role" => $role, "id" => $id, "seen" => time(),
        "token" => bin2hex(random_bytes(16)),   // protects the logout link
    ];
}

// Returns true when the ID and password are correct
function attempt_login($role, $id, $password, $remember)
{
    $user = find_user($role, $id);
    if ($user === null || !password_verify($password, $user["password_hash"])) {
        return false;
    }
    $id = $user["login_id"];      // same ID even when they typed the email
    start_login($role, $id);
    if ($remember) {
        $expires = time() + REMEMBER_DAYS * 86400;
        set_remember_cookie("$role|$id|$expires|" . sign_remember($role, $id, $expires, $user["password_hash"]), $expires);
    } else {
        set_remember_cookie("", 1);
    }
    return true;
}

// Logged-in ID for this role, or null
function current_user($role)
{
    if (isset($_SESSION["seen"]) && time() - $_SESSION["seen"] > SESSION_IDLE) {
        $_SESSION = [];
    }
    // No session (browser was closed): try the Remember me cookie
    if (!isset($_SESSION["id"]) && is_string($_COOKIE[REMEMBER_COOKIE] ?? null)) {
        $p = explode("|", $_COOKIE[REMEMBER_COOKIE]);
        $user = count($p) === 4 && (int) $p[2] > time() ? find_user($p[0], $p[1]) : null;
        if ($user !== null && hash_equals(sign_remember($p[0], $p[1], $p[2], $user["password_hash"]), $p[3])) {
            start_login($p[0], $p[1]);
        }
    }
    if (($_SESSION["role"] ?? "") !== $role) {
        return null;
    }
    $_SESSION["seen"] = time();
    return $_SESSION["id"];
}

// Put at the top of every protected page
function require_login($role)
{
    $id = current_user($role);
    if ($id === null) {
        header("Location: " . LOGIN_PAGE[$role]);
        exit;
    }
    return $id;
}

function logout_url()
{
    return "../logout.php?token=" . urlencode($_SESSION["token"] ?? "");
}
