<?php
session_start();

$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = ''; 
$DB_NAME = 'novastore';
$port = 3307;

$mysqli = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME, $port);
if ($mysqli->connect_errno) {
    die("Error conexión MySQL: (" . $mysqli->connect_errno . ") " . $mysqli->connect_error);
}

function check_login() {
    if (!isset($_SESSION['user_id'])) {
        header('Location: login.php');
        exit;
    }
}
?>

