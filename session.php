<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once  __DIR__ . "/includes/utils.php";
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . "/config/database.php";

$userIsLogged = $_SESSION['user_id'] ?? null;
$user_id = $_SESSION['user_id'] ?? null;
$user_role = $_SESSION['user_role'] ?? null;

$userData = null;
$classData = null;

if (isset($user_id)) {
    $dbh = new DatabaseHelper("localhost", "root", "", "campusguild", 3306);
    $userData = $dbh->getUserDataFromID($user_id);
    $classData = $dbh->getClassDataFromUserID($user_id);
}

