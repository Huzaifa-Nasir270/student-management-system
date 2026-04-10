<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database Connection Configuration
$servername = "localhost";
$username = "root";
$password = "";
$database = "sms_db";

$conn = mysqli_connect($servername, $username, $password, $database);

// Check connection
if (!$conn) {
    echo "Connection Failed: " . mysqli_connect_error();
    die();
}

// Set charset to UTF-8
mysqli_set_charset($conn, "utf8");
?>