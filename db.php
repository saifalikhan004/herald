<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "salon_booking";

error_reporting(E_ALL);
ini_set('display_errors', 1);

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>
