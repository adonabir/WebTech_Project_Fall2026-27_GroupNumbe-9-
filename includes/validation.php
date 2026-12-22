<?php
// ======================================================================
// validation.php - shared PHP validation functions (server side)
// Same job as JS/Common.js, but it runs on the server.
// Every check_...() returns "" when the value is fine,
// otherwise it returns the error message.
// ======================================================================
date_default_timezone_set("Asia/Dhaka");

// Week 09, step 1: clean every submitted value
function test_input($data)
{
    if (!is_string($data)) {
        return "";
    }
    $data = trim($data);
    $data = stripslashes($data);
    return $data;
}

// Passwords are not trimmed (a space can be part of a password)
function raw_input($data)
{
    return is_string($data) ? $data : "";
}

function check_required($value, $label)
{
    if ($value === "") {
        return "Please enter the " . $label;
    }
    return "";
}

function check_name($name)
{
    if ($name === "") {
        return "Please enter the name";
    } elseif (strlen($name) < 3) {
        return "Name must be at least 3 characters";
    } elseif (!preg_match("/^[A-Za-z. ]+$/", $name)) {
        return "Name can contain only letters, spaces and dots";
    }
    return "";
}

function check_email($email)
{
    if ($email === "") {
        return "Please enter the email";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return "Invalid email format";
    }
    return "";
}

function check_phone($phone)
{
    if ($phone === "") {
        return "Please enter the phone number";
    } elseif (!preg_match("/^01[3-9][0-9]{8}$/", $phone)) {
        return "Phone must be 11 digits and start with 013 - 019";
    }
    return "";
}

// IDs, course codes, room numbers ...
function check_pattern($value, $pattern, $label, $example = "")
{
    if ($value === "") {
        return "Please enter the " . $label;
    } elseif (!preg_match($pattern, $value)) {
        return $example === "" ? "Invalid " . $label . " format" : $label . " must look like " . $example;
    }
    return "";
}

// Whole number in a range
function check_number($value, $label, $min, $max)
{
    if ($value === "") {
        return "Please enter the " . strtolower($label);
    } elseif (filter_var($value, FILTER_VALIDATE_INT) === false) {
        return $label . " must be a whole number";
    } elseif ($value < $min || $value > $max) {
        return "$label must be between $min and $max";
    }
    return "";
}

// Number with up to 2 decimal places (CGPA, marks)
function check_decimal($value, $label, $min, $max)
{
    if ($value === "") {
        return "Please enter the " . strtolower($label);
    } elseif (!preg_match("/^[0-9]+(\.[0-9]{1,2})?$/", $value)) {
        return $label . " must be a number (up to 2 decimal places)";
    } elseif ($value < $min || $value > $max) {
        return "$label must be between $min and $max";
    }
    return "";
}

// Radio buttons and <select>: the value must be one of the offered options
function check_choice($value, $allowed, $label)
{
    if (!in_array($value, $allowed, true)) {
        return "Please select the " . strtolower($label);
    }
    return "";
}

function check_checkbox($value, $message)
{
    return $value === "" ? $message : "";
}

function check_length($text, $label, $min, $max = null)
{
    $text = str_replace("\r\n", "\n", $text);   // a new line counts as 1 character, as in the browser
    if ($text === "") {
        return "Please enter the " . strtolower($label);
    } elseif (strlen($text) < $min) {
        return "$label must be at least $min characters";
    } elseif ($max !== null && strlen($text) > $max) {
        return "$label cannot be more than $max characters";
    }
    return "";
}

function check_username($username)
{
    if ($username === "") {
        return "Please enter a username";
    } elseif (strlen($username) < 4 || strlen($username) > 15) {
        return "Username must be 4 - 15 characters";
    } elseif (!preg_match("/^[A-Za-z][A-Za-z0-9_]{3,14}$/", $username)) {
        return "Start with a letter; use only letters, numbers and _";
    }
    return "";
}

function check_password($password)
{
    if ($password === "") {
        return "Please enter a password";
    } elseif (strlen($password) < 8) {
        return "Password must be at least 8 characters";
    } elseif (!preg_match("/[A-Z]/", $password)) {
        return "Password needs at least one uppercase letter";
    } elseif (!preg_match("/[a-z]/", $password)) {
        return "Password needs at least one lowercase letter";
    } elseif (!preg_match("/[0-9]/", $password)) {
        return "Password needs at least one number";
    }
    return "";
}

function check_confirm($password, $confirm)
{
    if ($confirm === "") {
        return "Please confirm the password";
    } elseif ($confirm !== $password) {
        return "Passwords do not match";
    }
    return "";
}

// ---------- dates and times ----------

// true only for a real date written as YYYY-MM-DD
function is_date($value)
{
    $date = DateTime::createFromFormat("!Y-m-d", $value);
    return $date && $date->format("Y-m-d") === $value;
}

// days from today to the date (negative = past)
function days_from_today($value)
{
    return (int) (new DateTime("today"))->diff(new DateTime($value))->format("%r%a");
}

function check_date_window($value, $label, $min, $max)
{
    if ($value === "") {
        return "Please select the " . strtolower($label);
    } elseif (!is_date($value)) {
        return "Please enter a valid date";
    }
    $gap = days_from_today($value);
    if ($gap < $min) {
        return $min == 0 ? "$label cannot be in the past" : "$label must be at least $min day(s) from today";
    } elseif ($gap > $max) {
        return "$label cannot be more than $max days from today";
    }
    return "";
}

function check_dob($value, $minAge)
{
    if ($value === "") {
        return "Please select the date of birth";
    } elseif (!is_date($value)) {
        return "Please enter a valid date";
    } elseif (days_from_today($value) > 0) {
        return "Date of birth cannot be in the future";
    }
    $age = (new DateTime($value))->diff(new DateTime("today"))->y;
    if ($age < $minAge) {
        return "You must be at least $minAge years old";
    } elseif ($age > 100) {
        return "Please enter a valid date of birth";
    }
    return "";
}

// "HH:MM" strings can be compared directly
function check_time($value, $label, $earliest, $latest)
{
    if ($value === "") {
        return "Please select the " . strtolower($label);
    } elseif (!preg_match("/^([01][0-9]|2[0-3]):[0-5][0-9]$/", $value)) {
        return "Please enter a valid time";
    } elseif ($value < $earliest) {
        return "$label cannot be earlier than $earliest";
    } elseif ($value > $latest) {
        return "$label cannot be later than $latest";
    }
    return "";
}

// ---------- file upload ($_FILES) ----------
function check_file($field, $allowed, $required = true)
{
    $file = $_FILES[$field] ?? null;

    if ($file === null || $file["error"] === UPLOAD_ERR_NO_FILE) {
        return $required ? "Please select a file to upload" : "";
    } elseif ($file["error"] === UPLOAD_ERR_INI_SIZE || $file["size"] > 2 * 1024 * 1024) {
        return "File must be 2 MB or smaller";
    } elseif ($file["error"] !== UPLOAD_ERR_OK) {
        return "Upload failed";
    } elseif (!in_array(strtolower(pathinfo($file["name"], PATHINFO_EXTENSION)), $allowed)) {
        return "Only " . implode(", ", $allowed) . " files are allowed";
    }
    return "";
}
