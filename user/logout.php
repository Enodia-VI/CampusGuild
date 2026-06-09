<?php

require_once __DIR__ . "/../includes/utils.php";
session_start();

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $_SESSION = [];
    session_destroy();
    header("Location: " . HOME_PATH);
    exit;
}


if(!isset($_SESSION['user_id'])) {
    header('Location:' . LOGIN_PATH);
    exit;
}

?>