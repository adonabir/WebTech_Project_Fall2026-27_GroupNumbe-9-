<?php
require "includes/auth.php";

$role = $_SESSION["role"] ?? "";
if (isset($_SESSION["token"]) && !hash_equals($_SESSION["token"], (string) ($_GET["token"] ?? ""))) {
    header("Location: index.php");    // not our logout link
    exit;
}
$_SESSION = [];
session_destroy();
setcookie(session_name(), "", ["expires" => 1, "path" => "/"]);
set_remember_cookie("", 1);
header("Location: " . (isset(LOGIN_PAGE[$role]) ? substr(LOGIN_PAGE[$role], 3) : "index.php"));
exit;
